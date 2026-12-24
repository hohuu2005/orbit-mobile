@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container">
    <nav class="breadcrumb" aria-label="Đường dẫn">
        <a href="{{ route('home') }}">Trang chủ</a> /
        <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a> /
        <a href="{{ route('shop.index', ['brand' => $product->brand->slug]) }}">{{ $product->brand->name }}</a>
    </nav>

    <div class="detail section" style="padding-top:1rem">
        <div class="detail-visual" style="--tint: {{ $product->color_hex ?: '#5B3DF5' }}">
            <x-product-visual :product="$product" />
        </div>

        <div>
            <p class="muted" style="margin-bottom:.3rem">{{ $product->brand->name }}, mã {{ $product->sku }}</p>
            <h1>{{ $product->name }}</h1>

            <div class="detail-price">
                <span class="price">@money($product->final_price)</span>
                @if ($product->isOnSale())
                    <span class="price-old">@money($product->price)</span>
                    <span class="flag">Giảm {{ $product->discount_percent }}%</span>
                @endif
            </div>

            <p>
                @if (! $product->inStock())
                    <span class="tag tag-danger">Tạm hết hàng</span>
                @elseif ($product->stock <= 5)
                    <span class="tag tag-warn">Chỉ còn {{ $product->stock }} chiếc</span>
                @else
                    <span class="tag tag-ok">Còn hàng</span>
                @endif
                @if ($product->color_name)
                    <span style="margin-left:.6rem"><span class="swatch" style="background: {{ $product->color_hex }}"></span>Màu {{ $product->color_name }}</span>
                @endif
            </p>

            @if ($product->inStock())
                <form method="POST" action="{{ route('cart.add', $product) }}" class="row" style="margin:1.1rem 0 .6rem">
                    @csrf
                    <span class="qty">
                        <label for="quantity">Số lượng</label>
                        <input class="input" id="quantity" type="number" name="quantity" value="1" min="1" max="{{ min(5, $product->stock) }}" required>
                    </span>
                    <button class="btn btn-primary" type="submit">Thêm vào giỏ</button>
                    <button class="btn btn-ink" type="submit" name="buy_now" value="1">Mua ngay</button>
                </form>
                @error('quantity') <div class="field-error">{{ $message }}</div> @enderror
                <p class="hint">Mỗi đơn mua tối đa 5 chiếc cùng một sản phẩm. Đơn từ 2.000.000 ₫ được miễn phí giao hàng.</p>
            @else
                <p class="muted" style="margin-top:1rem">Sản phẩm sẽ mở bán lại khi cửa hàng nhập thêm hàng.</p>
            @endif

            <form method="POST" action="{{ route('compare.add', $product) }}" style="margin-top:.6rem">
                @csrf
                <button class="btn btn-outline btn-sm" type="submit">Thêm vào danh sách so sánh</button>
            </form>

            <div class="card" style="margin-top:1.4rem">
                <h2 class="card-title">Thông số kỹ thuật</h2>
                <table class="spec-table">
                    <tbody>
                        @foreach ([
                            'Chip xử lý' => $product->chip,
                            'RAM' => $product->ram_gb ? $product->ram_gb.' GB' : null,
                            'Bộ nhớ trong' => $product->storage_gb ? $product->storage_gb.' GB' : null,
                            'Màn hình' => $product->screen_inch ? rtrim(rtrim(number_format($product->screen_inch, 1, ',', ''), '0'), ',').' inch' : null,
                            'Pin' => $product->battery_mah ? number_format($product->battery_mah, 0, ',', '.').' mAh' : null,
                            'Camera chính' => $product->camera_mp ? $product->camera_mp.' MP' : null,
                            'Danh mục' => $product->category->name,
                            'Hãng' => $product->brand->name.($product->brand->country ? ' ('.$product->brand->country.')' : ''),
                        ] as $label => $value)
                            @if ($value) <tr><th scope="row">{{ $label }}</th><td>{{ $value }}</td></tr> @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($product->description)
                <div class="card" style="margin-top:1rem">
                    <h2 class="card-title">Mô tả</h2>
                    <p style="white-space:pre-line;margin:0">{{ $product->description }}</p>
                </div>
            @endif
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="section" style="padding-top:0">
            <div class="section-head"><h2>Cùng tầm giá</h2></div>
            <div class="grid-products">
                @foreach ($related as $item) <x-product-card :product="$item" /> @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
