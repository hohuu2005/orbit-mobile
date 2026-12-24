<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $brands = Brand::withCount('products')
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->orderBy('name')
            ->paginate(10)->withQueryString();

        return view('admin.brands.index', compact('brands', 'q'));
    }

    public function create(): View
    {
        return view('admin.brands.form', ['brand' => new Brand()]);
    }

    public function store(BrandRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        Brand::create($data);

        return redirect()->route('admin.brands.index')->with('success', 'Đã thêm hãng "'.$data['name'].'".');
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brands.form', compact('brand'));
    }

    public function update(BrandRequest $request, Brand $brand): RedirectResponse
    {
        $data = $request->validated();
        if ($data['name'] !== $brand->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $brand->id);
        }
        $brand->update($data);

        return redirect()->route('admin.brands.index')->with('success', 'Đã cập nhật hãng "'.$brand->name.'".');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        // Quy tắc nghiệp vụ: không xóa hãng khi còn sản phẩm thuộc hãng đó
        $count = $brand->products()->count();
        if ($count > 0) {
            return back()->with('error', 'Không xóa được hãng "'.$brand->name.'" vì còn '.$count.' sản phẩm. Hãy chuyển hoặc xóa các sản phẩm đó trước.');
        }

        $brand->delete();

        return back()->with('success', 'Đã xóa hãng "'.$brand->name.'".');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'hang';
        $slug = $base;
        $i = 2;
        while (Brand::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
