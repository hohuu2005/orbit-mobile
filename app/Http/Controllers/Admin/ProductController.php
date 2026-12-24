<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public const SORTS = [
        'newest' => 'Mới thêm',
        'name' => 'Tên A-Z',
        'price_asc' => 'Giá tăng dần',
        'price_desc' => 'Giá giảm dần',
        'stock_asc' => 'Tồn kho ít nhất',
        'sold' => 'Bán nhiều nhất',
    ];

    public const STATES = [
        'active' => 'Đang bán',
        'hidden' => 'Ngừng bán',
        'low' => 'Sắp hết hàng',
        'out' => 'Hết hàng',
    ];

    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'brand_id' => $request->integer('brand_id'),
            'category_id' => $request->integer('category_id'),
            'state' => array_key_exists($request->query('state'), self::STATES) ? $request->query('state') : '',
            'sort' => array_key_exists($request->query('sort'), self::SORTS) ? $request->query('sort') : 'newest',
        ];

        $query = Product::with(['brand', 'category']);

        if ($filters['q'] !== '') {
            $keyword = '%'.$filters['q'].'%';
            $query->where(fn ($w) => $w->where('name', 'like', $keyword)->orWhere('sku', 'like', $keyword));
        }
        if ($filters['brand_id'] > 0) {
            $query->where('brand_id', $filters['brand_id']);
        }
        if ($filters['category_id'] > 0) {
            $query->where('category_id', $filters['category_id']);
        }
        match ($filters['state']) {
            'active' => $query->where('is_active', true),
            'hidden' => $query->where('is_active', false),
            'low' => $query->whereBetween('stock', [1, DashboardController::LOW_STOCK]),
            'out' => $query->where('stock', 0),
            default => null,
        };
        match ($filters['sort']) {
            'name' => $query->orderBy('name'),
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'stock_asc' => $query->orderBy('stock')->orderBy('name'),
            'sold' => $query->orderByDesc('sold_count'),
            default => $query->orderByDesc('id'),
        };

        return view('admin.products.index', [
            'products' => $query->paginate(10)->withQueryString(),
            'filters' => $filters,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('id')->get(),
            'sorts' => self::SORTS,
            'states' => self::STATES,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'color_hex' => '#5B3DF5', 'stock' => 0]),
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('id')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $data['slug'] = $this->uniqueSlug($data['name']);
        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($request->file('image'), $data['slug']);
        }

        $product = Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Đã thêm sản phẩm "'.$product->name.'".');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('id')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        if ($data['name'] !== $product->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }
        if ($request->boolean('remove_image') || $request->hasFile('image')) {
            $this->deleteImage($product->image);
            $data['image'] = null;
        }
        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($request->file('image'), $data['slug'] ?? $product->slug);
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Đã cập nhật sản phẩm "'.$product->name.'".');
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Sản phẩm đã có trong đơn hàng thì không xóa hẳn, chỉ chuyển sang ngừng bán để giữ lịch sử
        if ($product->orderItems()->exists()) {
            $product->update(['is_active' => false]);

            return back()->with('success', '"'.$product->name.'" đã có trong đơn hàng nên được chuyển sang trạng thái ngừng bán thay vì xóa.');
        }

        $this->deleteImage($product->image);
        $product->delete();

        return back()->with('success', 'Đã xóa sản phẩm "'.$product->name.'".');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'san-pham';
        $slug = $base;
        $i = 2;
        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /** Lưu ảnh vào public/uploads/products và trả về đường dẫn tương đối. */
    private function saveImage(UploadedFile $file, string $slug): string
    {
        $name = $slug.'-'.Str::lower(Str::random(6)).'.'.$file->extension();
        $file->move(public_path('uploads/products'), $name);

        return 'uploads/products/'.$name;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
