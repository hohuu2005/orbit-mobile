@extends('layouts.admin')
@section('title', 'Sản phẩm')
@section('heading', 'Sản phẩm')
@section('actions')
    <a class="btn btn-primary" href="{{ route('admin.products.create') }}">Thêm sản phẩm</a>
@endsection

@section('content')
<form class="filter-bar" method="GET" action="{{ route('admin.products.index') }}">
    <div class="field grow">
        <label for="q">Tìm theo tên hoặc mã</label>
        <input class="input" id="q" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Ví dụ: Galaxy hoặc OB-0007">
    </div>
    <div class="field">
        <label for="brand_id">Hãng</label>
        <select class="select" id="brand_id" name="brand_id">
            <option value="">Tất cả</option>
            @foreach ($brands as $brand) <option value="{{ $brand->id }}" @selected($filters['brand_id'] === $brand->id)>{{ $brand->name }}</option> @endforeach
        </select>
    </div>
    <div class="field">
        <label for="category_id">Danh mục</label>
        <select class="select" id="category_id" name="category_id">
            <option value="">Tất cả</option>
            @foreach ($categories as $category) <option value="{{ $category->id }}" @selected($filters['category_id'] === $category->id)>{{ $category->name }}</option> @endforeach
        </select>
    </div>
    <div class="field">
        <label for="state">Tình trạng</label>
        <select class="select" id="state" name="state">
            <option value="">Tất cả</option>
            @foreach ($states as $key => $label) <option value="{{ $key }}" @selected($filters['state'] === $key)>{{ $label }}</option> @endforeach
        </select>
    </div>
    <div class="field">
        <label for="sort">Sắp xếp</label>
        <select class="select" id="sort" name="sort">
            @foreach ($sorts as $key => $label) <option value="{{ $key }}" @selected($filters['sort'] === $key)>{{ $label }}</option> @endforeach
        </select>
    </div>
    <button class="btn btn-ink" type="submit">Lọc</button>
    <a class="btn btn-outline" href="{{ route('admin.products.index') }}">Đặt lại</a>
</form>

@if ($products->isEmpty())
    <div class="card empty"><strong>Không có sản phẩm nào khớp</strong>Thử đổi điều kiện lọc, hoặc bấm "Thêm sản phẩm".</div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Sản phẩm</th><th>Hãng</th><th>Danh mục</th><th class="num">Giá bán</th><th class="num">Tồn kho</th><th class="num">Đã bán</th><th>Tình trạng</th><th></th></tr></thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>
                            <div class="cell-product">
                                <div class="thumb-sm" style="--tint: {{ $product->color_hex }}"><x-product-visual :product="$product" /></div>
                                <div><strong>{{ $product->name }}</strong><div class="muted small">{{ $product->sku }}</div></div>
                            </div>
                        </td>
                        <td>{{ $product->brand->name }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td class="num">@money($product->final_price)
                            @if ($product->isOnSale()) <div class="muted small" style="text-decoration:line-through">@money($product->price)</div> @endif</td>
                        <td class="num">
                            @if ($product->stock === 0) <span class="tag tag-danger">Hết hàng</span>
                            @elseif ($product->stock <= 5) <span class="tag tag-warn">{{ $product->stock }}</span>
                            @else {{ $product->stock }} @endif
                        </td>
                        <td class="num">{{ $product->sold_count }}</td>
                        <td><span @class(['tag', 'tag-ok' => $product->is_active])>{{ $product->is_active ? 'Đang bán' : 'Ngừng bán' }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-outline btn-sm" href="{{ route('admin.products.edit', $product) }}">Sửa</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Xóa sản phẩm {{ $product->name }}?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
@endif
@endsection
