@extends('layouts.app')
@section('title', 'Đặt hàng')

@section('content')
<div class="container section">
    <h1 style="font-size:2.2rem;margin-bottom:1rem">Đặt hàng</h1>
    <form method="POST" action="{{ route('checkout.store') }}" class="split" novalidate>
        @csrf
        <div class="stack">
            <div class="card">
                <h2 class="card-title">Thông tin nhận hàng</h2>
                <div class="form-grid">
                    <x-field name="receiver_name" label="Họ tên người nhận" :value="$user->name" required maxlength="100" autocomplete="name" />
                    <x-field name="receiver_phone" label="Số điện thoại" :value="$user->phone" required inputmode="numeric" maxlength="10" hint="10 chữ số, bắt đầu bằng số 0" autocomplete="tel" />
                    <x-field name="shipping_address" label="Địa chỉ giao hàng" :value="$user->address" required wrap="span-2" maxlength="255" hint="Số nhà, đường, phường/xã, tỉnh/thành" autocomplete="street-address" />
                    <x-field name="note" label="Ghi chú cho cửa hàng" type="textarea" wrap="span-2" maxlength="500" />
                </div>
            </div>

            <div class="card">
                <h2 class="card-title">Hình thức thanh toán</h2>
                <label class="pay-option">
                    <input type="radio" name="payment_method" value="cod" @checked(old('payment_method', 'cod') === 'cod')>
                    <span><strong>Thanh toán khi nhận hàng</strong><br><span class="muted small">Trả tiền mặt cho nhân viên giao hàng.</span></span>
                </label>
                <label class="pay-option">
                    <input type="radio" name="payment_method" value="bank" @checked(old('payment_method') === 'bank')>
                    <span><strong>Chuyển khoản ngân hàng</strong><br><span class="muted small">Cửa hàng liên hệ xác nhận sau khi nhận được chuyển khoản.</span></span>
                </label>
                @error('payment_method') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <aside class="card summary">
            <h2 class="card-title">Đơn hàng của bạn</h2>
            @foreach ($items as $item)
                <div class="row-between small" style="padding:.35rem 0;border-bottom:1px solid var(--line)">
                    <span>{{ $item->product->name }} <span class="muted">x {{ $item->quantity }}</span></span>
                    <span class="nowrap">@money($item->line_total)</span>
                </div>
            @endforeach
            <dl style="margin-top:.9rem">
                <dt>Tạm tính</dt><dd>@money($subtotal)</dd>
                <dt>Phí giao hàng</dt><dd>{{ $shipping === 0 ? 'Miễn phí' : number_format($shipping, 0, ',', '.').' ₫' }}</dd>
                <dt class="total">Tổng cộng</dt><dd class="total">@money($total)</dd>
            </dl>
            <button class="btn btn-primary btn-block" style="margin-top:1.1rem" type="submit">Xác nhận đặt hàng</button>
            <a class="btn btn-outline btn-block" style="margin-top:.5rem" href="{{ route('cart.index') }}">Quay lại giỏ hàng</a>
        </aside>
    </form>
</div>
@endsection
