@extends('layouts.app')
@section('title', 'Giỏ hàng')

@section('content')
<div class="container section">
    <h1 style="font-size:2.2rem;margin-bottom:1rem">Giỏ hàng</h1>

    @if ($items->isEmpty())
        <div class="card empty">
            <strong>Giỏ hàng đang trống</strong>
            Chọn một chiếc máy bạn thích rồi bấm "Thêm vào giỏ".
            <div style="margin-top:1rem"><a class="btn btn-primary" href="{{ route('shop.index') }}">Xem sản phẩm</a></div>
        </div>
    @else
        <div class="split">
            <div class="card">
                @foreach ($items as $item)
                    @php $product = $item->product; @endphp
                    <div class="line-item">
                        <div class="thumb" style="--tint: {{ $product->color_hex }}"><x-product-visual :product="$product" /></div>
                        <div>
                            <a href="{{ route('shop.show', $product) }}"><strong>{{ $product->name }}</strong></a>
                            <div class="muted small">Đơn giá @money($product->final_price), kho còn {{ $product->stock }} chiếc</div>
                            <div class="row" style="margin-top:.5rem">
                                <form method="POST" action="{{ route('cart.update', $product) }}" class="row">
                                    @csrf @method('PATCH')
                                    <label class="sr-only" for="qty-{{ $product->id }}">Số lượng {{ $product->name }}</label>
                                    <input class="input" id="qty-{{ $product->id }}" type="number" name="quantity" value="{{ $item->quantity }}" min="0" max="{{ $maxQty }}" style="width:4.5rem;text-align:center" required>
                                    <button class="btn btn-outline btn-sm" type="submit">Cập nhật</button>
                                </form>
                                <form method="POST" action="{{ route('cart.remove', $product) }}">
                                    @csrf @method('DELETE')
                                    <button class="link-btn small" type="submit">Bỏ khỏi giỏ</button>
                                </form>
                            </div>
                        </div>
                        <div class="line-end"><span class="price">@money($item->line_total)</span></div>
                    </div>
                @endforeach
            </div>

            <aside class="card summary">
                <h2 class="card-title">Tóm tắt đơn hàng</h2>
                <dl>
                    <dt>Tạm tính</dt><dd>@money($subtotal)</dd>
                    <dt>Phí giao hàng</dt><dd>{{ $shipping === 0 ? 'Miễn phí' : number_format($shipping, 0, ',', '.').' ₫' }}</dd>
                    <dt class="total">Tổng cộng</dt><dd class="total">@money($total)</dd>
                </dl>
                @if ($shipping > 0)
                    <p class="hint" style="margin-top:.8rem">Mua thêm @money($freeFrom - $subtotal) để được miễn phí giao hàng.</p>
                    <div class="progress" role="img" aria-label="Tiến độ tới mức miễn phí giao hàng"><span style="width: {{ min(100, round($subtotal / $freeFrom * 100)) }}%"></span></div>
                @endif
                <a class="btn btn-primary btn-block" style="margin-top:1.1rem" href="{{ route('checkout.create') }}">Tiến hành đặt hàng</a>
                @guest <p class="hint">Bạn cần đăng nhập để đặt hàng. Giỏ hàng vẫn được giữ nguyên.</p> @endguest
                <a class="btn btn-outline btn-block" style="margin-top:.5rem" href="{{ route('shop.index') }}">Chọn thêm sản phẩm</a>
            </aside>
        </div>
    @endif
</div>
@endsection
