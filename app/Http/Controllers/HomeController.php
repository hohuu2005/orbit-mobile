<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $base = Product::active()->with('brand');

        return view('home', [
            'hero' => (clone $base)->where('is_featured', true)->orderByDesc('price')->first(),
            'featured' => (clone $base)->where('is_featured', true)->latest('id')->take(4)->get(),
            // Giảm giá sâu nhất: sắp theo tỷ lệ giảm
            'deals' => (clone $base)->whereNotNull('sale_price')->whereColumn('sale_price', '<', 'price')
                ->where('stock', '>', 0)
                ->orderByRaw('sale_price * 1.0 / price ASC')->take(4)->get(),
            'newest' => (clone $base)->latest('id')->take(8)->get(),
            'brands' => Brand::withCount(['products' => fn ($q) => $q->where('is_active', true)])
                ->orderByDesc('products_count')->take(8)->get(),
            'categories' => Category::orderBy('id')->get(),
        ]);
    }
}
