<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    /** Giá khách thực trả, dùng trong câu lệnh SQL để lọc và sắp xếp. */
    private const FINAL_PRICE = 'COALESCE(sale_price, price)';

    public const SORTS = [
        'newest' => 'Mới nhất',
        'bestseller' => 'Bán chạy',
        'price_asc' => 'Giá thấp đến cao',
        'price_desc' => 'Giá cao đến thấp',
        'discount' => 'Giảm giá nhiều',
    ];

    public const PRIORITIES = [
        'pin' => ['Pin lâu', 'battery_mah', 'Dung lượng pin lớn nhất trong tầm giá'],
        'camera' => ['Chụp ảnh đẹp', 'camera_mp', 'Camera độ phân giải cao nhất trong tầm giá'],
        'hieu-nang' => ['Chơi game mượt', 'ram_gb', 'RAM lớn nhất trong tầm giá'],
        'man-hinh' => ['Màn hình lớn', 'screen_inch', 'Màn hình lớn nhất trong tầm giá'],
        'bo-nho' => ['Lưu trữ nhiều', 'storage_gb', 'Bộ nhớ trong lớn nhất trong tầm giá'],
    ];

    /** Danh sách sản phẩm: tìm kiếm, lọc, sắp xếp, phân trang. */
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'brand' => (string) $request->query('brand', ''),
            'category' => (string) $request->query('category', ''),
            'price_min' => max(0, $request->integer('price_min')),
            'price_max' => max(0, $request->integer('price_max')),
            'ram' => max(0, $request->integer('ram')),
            'in_stock' => $request->boolean('in_stock'),
            'sort' => array_key_exists($request->query('sort'), self::SORTS) ? $request->query('sort') : 'newest',
        ];

        $query = Product::active()->with(['brand', 'category']);

        if ($filters['q'] !== '') {
            $keyword = '%'.$filters['q'].'%';
            $query->where(fn ($w) => $w->where('name', 'like', $keyword)
                ->orWhere('sku', 'like', $keyword)
                ->orWhere('chip', 'like', $keyword));
        }
        if ($filters['brand'] !== '') {
            $query->whereHas('brand', fn ($b) => $b->where('slug', $filters['brand']));
        }
        if ($filters['category'] !== '') {
            $query->whereHas('category', fn ($c) => $c->where('slug', $filters['category']));
        }
        if ($filters['price_min'] > 0) {
            $query->whereRaw(self::FINAL_PRICE.' >= ?', [$filters['price_min']]);
        }
        if ($filters['price_max'] > 0) {
            $query->whereRaw(self::FINAL_PRICE.' <= ?', [$filters['price_max']]);
        }
        if ($filters['ram'] > 0) {
            $query->where('ram_gb', '>=', $filters['ram']);
        }
        if ($filters['in_stock']) {
            $query->where('stock', '>', 0);
        }

        match ($filters['sort']) {
            'bestseller' => $query->orderByDesc('sold_count')->orderByDesc('id'),
            'price_asc' => $query->orderByRaw(self::FINAL_PRICE.' ASC'),
            'price_desc' => $query->orderByRaw(self::FINAL_PRICE.' DESC'),
            // Tỷ lệ giá bán / giá niêm yết càng nhỏ thì giảm càng sâu
            'discount' => $query->orderByRaw(self::FINAL_PRICE.' * 1.0 / price ASC')->orderByDesc('id'),
            default => $query->orderByDesc('id'),
        };

        return view('shop.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'filters' => $filters,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('id')->get(),
            'sorts' => self::SORTS,
        ]);
    }

    public function show(Product $product): View
    {
        // Sản phẩm ngừng kinh doanh thì khách không xem được
        abort_unless($product->is_active, 404);

        $product->load(['brand', 'category']);

        // Gợi ý 4 máy cùng danh mục có giá gần nhất. Tính độ lệch giá bằng PHP (không trừ trong SQL)
        // vì cột giá là số không âm: MySQL báo lỗi nếu phép trừ ra kết quả âm.
        $related = Product::active()->with(['brand', 'category'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->get()
            ->sortBy(fn (Product $other) => abs($other->final_price - $product->final_price))
            ->take(4)->values();

        return view('shop.show', compact('product', 'related'));
    }

    /**
     * Trợ lý chọn máy: khách nhập ngân sách và nhu cầu, hệ thống xếp hạng điện thoại
     * trong tầm giá theo thông số phù hợp với nhu cầu đó.
     */
    public function advisor(Request $request): View
    {
        $budget = max(0, $request->integer('budget'));
        $priority = array_key_exists($request->query('priority'), self::PRIORITIES) ? $request->query('priority') : null;
        $results = collect();

        if ($budget > 0 && $priority) {
            [, $column] = self::PRIORITIES[$priority];
            $results = Product::active()->with('brand')
                ->whereHas('category', fn ($c) => $c->where('slug', 'dien-thoai'))
                ->where('stock', '>', 0)
                ->whereNotNull($column)
                ->whereRaw(self::FINAL_PRICE.' <= ?', [$budget])
                ->orderByDesc($column)
                ->orderByRaw(self::FINAL_PRICE.' ASC')
                ->take(6)->get();
        }

        return view('shop.advisor', [
            'budget' => $budget,
            'priority' => $priority,
            'priorities' => self::PRIORITIES,
            'results' => $results,
            'asked' => $request->has('budget'),
        ]);
    }
}
