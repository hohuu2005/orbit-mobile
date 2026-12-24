@extends('layouts.app')
@php
    $currentCategory = $categories->firstWhere('slug', $filters['category']);
    $heading = $filters['q'] !== '' ? 'Kết quả cho "'.$filters['q'].'"' : ($currentCategory?->name ?? 'Tất cả sản phẩm');
@endphp
@section('title', $heading)

@section('content')
@php
    $hasFilter = $filters['q'] !== '' || $filters['brand'] !== '' || $filters['category'] !== '' || $filters['price_min'] || $filters['price_max'] || $filters['ram'] || $filters['in_stock'];
@endphp
<div class="container section">
    <div class="shop-layout">
        <aside class="card filters" aria-label="Bộ lọc sản phẩm">
            <form id="filter-form" method="GET" action="{{ route('shop.index') }}">
                @if ($filters['q'] !== '') <input type="hidden" name="q" value="{{ $filters['q'] }}"> @endif

                <fieldset>
                    <legend>Danh mục</legend>
                    <label class="opt"><input type="radio" name="category" value="" @checked($filters['category'] === '')> Tất cả</label>
                    @foreach ($categories as $category)
                        <label class="opt"><input type="radio" name="category" value="{{ $category->slug }}" @checked($filters['category'] === $category->slug)> {{ $category->name }}</label>
                    @endforeach
                </fieldset>

                <fieldset>
                    <legend>Hãng</legend>
                    <label class="sr-only" for="filter-brand">Hãng</label>
                    <select class="select" id="filter-brand" name="brand">
                        <option value="">Tất cả hãng</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->slug }}" @selected($filters['brand'] === $brand->slug)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </fieldset>

                <fieldset>
                    <legend>Khoảng giá (đồng)</legend>
                    <div class="price-pair">
                        <div><label class="sr-only" for="price-min">Giá từ</label><input class="input" id="price-min" type="number" name="price_min" min="0" step="500000" placeholder="Từ" value="{{ $filters['price_min'] ?: '' }}"></div>
                        <div><label class="sr-only" for="price-max">Giá đến</label><input class="input" id="price-max" type="number" name="price_max" min="0" step="500000" placeholder="Đến" value="{{ $filters['price_max'] ?: '' }}"></div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>RAM tối thiểu</legend>
                    @foreach ([0 => 'Bất kỳ', 8 => 'Từ 8 GB', 12 => 'Từ 12 GB', 16 => 'Từ 16 GB'] as $value => $label)
                        <label class="opt"><input type="radio" name="ram" value="{{ $value }}" @checked($filters['ram'] === $value)> {{ $label }}</label>
                    @endforeach
                </fieldset>

                <fieldset>
                    <legend>Tình trạng</legend>
                    <label class="opt"><input type="checkbox" name="in_stock" value="1" @checked($filters['in_stock'])> Chỉ hiện máy còn hàng</label>
                </fieldset>

                <button class="btn btn-ink btn-block" type="submit">Áp dụng bộ lọc</button>
                @if ($hasFilter)
                    <a class="btn btn-outline btn-block" style="margin-top:.5rem" href="{{ route('shop.index') }}">Xóa bộ lọc</a>
                @endif
            </form>
        </aside>

        <div>
            <div class="toolbar">
                <div>
                    <h1 style="font-size:2rem">{{ $heading }}</h1>
                    <p class="muted" style="margin:.2rem 0 0">Tìm thấy {{ $products->total() }} sản phẩm</p>
                </div>
                <div class="row">
                    <label for="sort">Sắp xếp</label>
                    <select class="select" id="sort" name="sort" form="filter-form" style="width:auto" data-autosubmit>
                        @foreach ($sorts as $key => $label)
                            <option value="{{ $key }}" @selected($filters['sort'] === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if ($products->isEmpty())
                <div class="card empty">
                    <strong>Không có sản phẩm nào khớp</strong>
                    Thử bỏ bớt điều kiện lọc hoặc tìm bằng từ khóa ngắn hơn.
                    <div style="margin-top:1rem"><a class="btn btn-primary" href="{{ route('shop.index') }}">Xem tất cả sản phẩm</a></div>
                </div>
            @else
                <div class="grid-products">
                    @foreach ($products as $product) <x-product-card :product="$product" /> @endforeach
                </div>
                {{ $products->links() }}
            @endif
        </div>
    </div>
</div>
@endsection
