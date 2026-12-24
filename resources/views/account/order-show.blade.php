@extends('layouts.app')
@section('title', 'Đơn hàng '.$order->code)

@section('content')
@php
    $flow = [\App\Enums\OrderStatus::Pending, \App\Enums\OrderStatus::Confirmed, \App\Enums\OrderStatus::Shipping, \App\Enums\OrderStatus::Completed];
    $reached = array_search($order->status, $flow, true);
@endphp
<div class="container section">
    <nav class="breadcrumb" style="padding-top:0"><a href="{{ route('account.orders') }}">Đơn hàng của tôi</a> / {{ $order->code }}</nav>
    <div class="section-head">
        <h1 style="font-size:2.2rem">Đơn hàng {{ $order->code }}</h1>
        <x-status-tag :status="$order->status" />
    </div>

    @if ($order->status === \App\Enums\OrderStatus::Cancelled)
        <div class="flash flash-error">Đơn hàng đã hủy.@if ($order->cancel_reason) Lý do: {{ $order->cancel_reason }}.@endif</div>
    @else
        <div class="card" style="margin-bottom:1rem">
            <ol class="steps">
                @foreach ($flow as $index => $step)
                    <li @class(['is-done' => $reached !== false && $index <= $reached])>{{ $step->label() }}</li>
                @endforeach
            </ol>
        </div>
    @endif

    <div class="split">
        <div class="card">
            <h2 class="card-title">Sản phẩm đã đặt</h2>
            <div class="table-wrap" style="border:0">
                <table class="table">
                    <thead><tr><th>Sản phẩm</th><th class="num">Đơn giá</th><th class="num">SL</th><th class="num">Thành tiền</th></tr></thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>
                                    @if ($item->product && $item->product->is_active)
                                        <a href="{{ route('shop.show', $item->product) }}">{{ $item->product_name }}</a>
                                    @else
                                        {{ $item->product_name }}
                                    @endif
                                </td>
                                <td class="num">@money($item->unit_price)</td>
                                <td class="num">{{ $item->quantity }}</td>
                                <td class="num">@money($item->line_total)</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <aside class="stack">
            <div class="card summary">
                <h2 class="card-title">Thanh toán</h2>
                <dl>
                    <dt>Tạm tính</dt><dd>@money($order->subtotal)</dd>
                    <dt>Phí giao hàng</dt><dd>{{ $order->shipping_fee === 0 ? 'Miễn phí' : number_format($order->shipping_fee, 0, ',', '.').' ₫' }}</dd>
                    <dt class="total">Tổng cộng</dt><dd class="total">@money($order->total)</dd>
                </dl>
                <p class="small muted" style="margin:.8rem 0 0">{{ $order->paymentLabel() }}</p>
            </div>
            <div class="card">
                <h2 class="card-title">Giao tới</h2>
                <p style="margin:0"><strong>{{ $order->receiver_name }}</strong>, {{ $order->receiver_phone }}</p>
                <p style="margin:.2rem 0 0">{{ $order->shipping_address }}</p>
                @if ($order->note) <p class="muted small" style="margin:.5rem 0 0">Ghi chú: {{ $order->note }}</p> @endif
                <p class="muted small" style="margin:.5rem 0 0">Đặt lúc {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
            @if ($order->canBeCancelledByCustomer())
                <form class="card" method="POST" action="{{ route('account.orders.cancel', $order) }}" data-confirm="Bạn chắc chắn muốn hủy đơn {{ $order->code }}?">
                    @csrf @method('PATCH')
                    <h2 class="card-title">Hủy đơn hàng</h2>
                    <x-field name="cancel_reason" label="Lý do hủy (không bắt buộc)" maxlength="255" />
                    <button class="btn btn-danger btn-block" style="margin-top:.8rem" type="submit">Hủy đơn hàng này</button>
                    <p class="hint">Chỉ hủy được khi đơn còn ở trạng thái chờ xác nhận.</p>
                </form>
            @endif
        </aside>
    </div>
</div>
@endsection
