@extends('layouts.admin')
@section('title', 'Đơn '.$order->code)
@section('heading', 'Đơn hàng '.$order->code)
@section('actions')
    <x-status-tag :status="$order->status" />
    <a class="btn btn-outline" href="{{ route('admin.orders.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
<div class="admin-cols" style="margin-top:0">
    <div class="card">
        <h2 class="card-title">Sản phẩm trong đơn</h2>
        <div class="table-wrap" style="border:0">
            <table class="table">
                <thead><tr><th>Sản phẩm</th><th class="num">Đơn giá</th><th class="num">SL</th><th class="num">Thành tiền</th><th class="num">Kho hiện còn</th></tr></thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td class="num">@money($item->unit_price)</td>
                            <td class="num">{{ $item->quantity }}</td>
                            <td class="num">@money($item->line_total)</td>
                            <td class="num">{{ $item->product ? $item->product->stock : 'Đã xóa' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="summary" style="max-width:340px;margin:1rem 0 0 auto">
            <dl>
                <dt>Tạm tính</dt><dd>@money($order->subtotal)</dd>
                <dt>Phí giao hàng</dt><dd>{{ $order->shipping_fee === 0 ? 'Miễn phí' : number_format($order->shipping_fee, 0, ',', '.').' ₫' }}</dd>
                <dt class="total">Tổng cộng</dt><dd class="total">@money($order->total)</dd>
            </dl>
        </div>
    </div>

    <div class="stack">
        <div class="card">
            <h2 class="card-title">Cập nhật trạng thái</h2>
            @if (empty($order->status->nextStatuses()))
                <p class="muted" style="margin:0">Đơn đã ở trạng thái cuối ({{ $order->status->label() }}) nên không đổi được nữa.</p>
                @if ($order->cancel_reason) <p style="margin:.5rem 0 0">Lý do hủy: {{ $order->cancel_reason }}</p> @endif
            @else
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" novalidate>
                    @csrf @method('PATCH')
                    <x-field name="status" label="Chuyển sang" type="select" required data-status-select="cancel-box">
                        @foreach ($order->status->nextStatuses() as $next)
                            <option value="{{ $next->value }}" @selected(old('status') === $next->value)>{{ $next->label() }}</option>
                        @endforeach
                    </x-field>
                    <div id="cancel-box" style="margin-top:.9rem">
                        <x-field name="cancel_reason" label="Lý do hủy" maxlength="255" hint="Bắt buộc khi hủy đơn. Hàng sẽ được cộng lại vào kho." />
                    </div>
                    <button class="btn btn-primary btn-block" style="margin-top:1rem" type="submit">Cập nhật trạng thái</button>
                </form>
                <p class="hint">Thứ tự: chờ xác nhận, đã xác nhận, đang giao, hoàn thành. Có thể hủy trước khi hoàn thành.</p>
            @endif
        </div>
        <div class="card">
            <h2 class="card-title">Người nhận</h2>
            <p style="margin:0"><strong>{{ $order->receiver_name }}</strong>, {{ $order->receiver_phone }}</p>
            <p style="margin:.2rem 0 0">{{ $order->shipping_address }}</p>
            @if ($order->note) <p class="muted small" style="margin:.5rem 0 0">Ghi chú: {{ $order->note }}</p> @endif
            <p class="muted small" style="margin:.5rem 0 0">{{ $order->paymentLabel() }}. Đặt lúc {{ $order->created_at->format('d/m/Y H:i') }}.</p>
            <p class="muted small" style="margin:.2rem 0 0">Tài khoản đặt: {{ $order->user?->email ?? 'đã xóa' }}</p>
        </div>
    </div>
</div>
@endsection
