@extends('layouts.app')
@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="container section">
    <div class="section-head">
        <h1 style="font-size:2.2rem">Đơn hàng của tôi</h1>
        <a href="{{ route('account.profile') }}">Thông tin cá nhân</a>
    </div>

    @if ($orders->isEmpty())
        <div class="card empty">
            <strong>Bạn chưa có đơn hàng nào</strong>
            Đơn hàng sẽ xuất hiện ở đây sau khi bạn đặt mua.
            <div style="margin-top:1rem"><a class="btn btn-primary" href="{{ route('shop.index') }}">Xem sản phẩm</a></div>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Mã đơn</th><th>Ngày đặt</th><th class="num">Số món</th><th class="num">Tổng tiền</th><th>Trạng thái</th><th></th></tr></thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><strong>{{ $order->code }}</strong></td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="num">{{ $order->items_count }}</td>
                            <td class="num">@money($order->total)</td>
                            <td><x-status-tag :status="$order->status" /></td>
                            <td class="right"><a class="btn btn-outline btn-sm" href="{{ route('account.orders.show', $order) }}">Xem chi tiết</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $orders->links() }}
    @endif
</div>
@endsection
