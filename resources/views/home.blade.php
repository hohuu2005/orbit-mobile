@extends('layouts.app')
@section('title', 'Điện thoại chính hãng, chọn máy theo nhu cầu')

@section('content')
<section class="hero">
    <div class="container">
        <div>
            <h1>Nói ngân sách, ORBIT chọn máy cho bạn</h1>
            <p class="hero-lead">Kéo thanh ngân sách, chọn điều bạn cần nhất. Hệ thống xếp hạng các máy còn hàng trong tầm giá theo đúng thông số đó.</p>

            <form class="advisor" method="GET" action="{{ route('shop.advisor') }}">
                <div class="advisor-row">
                    <label for="hero-budget"><strong>Ngân sách tối đa</strong></label>
                    <output id="hero-budget-out" for="hero-budget">15 triệu</output>
                </div>
                <input id="hero-budget" type="range" name="budget" min="3000000" max="45000000" step="500000" value="15000000" data-budget="hero-budget-out">
                <fieldset style="border:0;padding:0;margin:0 0 1rem">
                    <legend class="label">Bạn cần nhất điều gì?</legend>
                    <div class="chips">
                        @foreach (\App\Http\Controllers\ShopController::PRIORITIES as $key => [$label])
                            <label class="chip"><input type="radio" name="priority" value="{{ $key }}" @checked($loop->first)><span>{{ $label }}</span></label>
                        @endforeach
                    </div>
                </fieldset>
                <button class="btn btn-primary btn-block" type="submit">Tìm máy hợp với tôi</button>
            </form>
        </div>

        @if ($hero)
            <a class="hero-product" href="{{ route('shop.show', $hero) }}">
                <x-product-visual :product="$hero" />
                <span class="name">{{ $hero->name }}</span>
                <span class="price">@money($hero->final_price)</span>
            </a>
        @endif
    </div>
</section>

<section class="section band">
    <div class="container">
        <div class="section-head">
            <h2>Chọn theo hãng</h2>
            <a href="{{ route('shop.index') }}">Xem tất cả sản phẩm</a>
        </div>
        <div class="brand-strip">
            @foreach ($brands as $brand)
                <a class="brand-tile" href="{{ route('shop.index', ['brand' => $brand->slug]) }}">
                    <strong>{{ $brand->name }}</strong>
                    <span class="muted small">{{ $brand->products_count }} máy</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

@if ($deals->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Đang giảm sâu nhất</h2>
            <a href="{{ route('shop.index', ['sort' => 'discount']) }}">Xem mọi sản phẩm giảm giá</a>
        </div>
        <div class="grid-products">
            @foreach ($deals as $product) <x-product-card :product="$product" /> @endforeach
        </div>
    </div>
</section>
@endif

@if ($featured->isNotEmpty())
<section class="section band">
    <div class="container">
        <div class="section-head"><h2>Máy nổi bật</h2></div>
        <div class="grid-products">
            @foreach ($featured as $product) <x-product-card :product="$product" /> @endforeach
        </div>
    </div>
</section>
@endif

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Mới về cửa hàng</h2>
            <a href="{{ route('shop.index', ['sort' => 'newest']) }}">Xem thêm</a>
        </div>
        @if ($newest->isEmpty())
            <div class="card empty"><strong>Cửa hàng chưa có sản phẩm</strong>Quản trị viên hãy thêm sản phẩm trong trang quản trị, hoặc chạy lệnh nạp dữ liệu mẫu.</div>
        @else
            <div class="grid-products">
                @foreach ($newest as $product) <x-product-card :product="$product" /> @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
