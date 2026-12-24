<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * So sánh tối đa 3 sản phẩm. Danh sách lưu trong session dưới dạng mảng id.
 */
class CompareController extends Controller
{
    public const MAX = 3;

    public function index(): View
    {
        $ids = session('compare', []);
        $products = Product::active()->with(['brand', 'category'])->whereIn('id', $ids)->get()
            ->sortBy(fn ($p) => array_search($p->id, $ids))->values();

        return view('shop.compare', compact('products'));
    }

    public function add(Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $ids = session('compare', []);
        if (in_array($product->id, $ids, true)) {
            return back()->with('success', 'Sản phẩm đã có trong danh sách so sánh.');
        }
        if (count($ids) >= self::MAX) {
            return back()->with('error', 'Chỉ so sánh được tối đa '.self::MAX.' sản phẩm. Hãy bỏ bớt một sản phẩm trước.');
        }

        $ids[] = $product->id;
        session(['compare' => $ids]);

        return back()->with('success', 'Đã thêm "'.$product->name.'" vào danh sách so sánh.');
    }

    public function remove(Product $product): RedirectResponse
    {
        session(['compare' => array_values(array_diff(session('compare', []), [$product->id]))]);

        return back()->with('success', 'Đã bỏ "'.$product->name.'" khỏi danh sách so sánh.');
    }
}
