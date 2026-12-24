@extends('layouts.admin')
@section('title', 'Đơn hàng')
@section('heading', 'Đơn hàng')

@section('content')
<form class="filter-bar" method="GET" action="{{ route('admin.orders.index') }}">
    <div class="field grow">
        <label for="q">Tìm theo mã đơn, tên hoặc số điện thoại người nhận</label>
        <input class="input" id="q" type="search" name="q" value="{{ $filters['q'] }}">
    </div>
    <div class="field">
        <label for="status">Trạng thái</label>
        <select class="select" id="status" name="status">
            <option value="">Tất cả</option>
            @foreach ($statuses as $status) <option value="{{ $status->value }}" @selected($filters['status'] === $status->value)>{{ $status->label() }}</option> @endforeach
        </select>
    </div>
    <div class="field">
        <label for="sort">Sắp xếp</label>
        <select class="select" id="sort" name="sort">
            @foreach (['newest' => 'Mới nhất', 'oldest' => 'Cũ nhất', 'total_desc' => 'Giá trị cao nhất'] as $key => $label)
                <option value="{{ $key }}" @selected($filters['sort'] === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-ink" type="submit">Lọc</button>
    <a class="btn btn-outline" href="{{ route('admin.orders.index') }}">Đặt lại</a>
</form>

@if ($orders->isEmpty())
    <div class="card empty"><strong>Không có đơn hàng nào khớp</strong>Thử đổi điều kiện lọc.</div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Mã đơn</th><th>Người nhận</th><th>Ngày đặt</th><th class="num">Số món</th><th class="num">Tổng tiền</th><th>Thanh toán</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td><strong>{{ $order->code }}</strong></td>
                        <td>{{ $order->receiver_name }}<div class="muted small">{{ $order->receiver_phone }}</div></td>
                        <td class="nowrap">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="num">{{ $order->items_count }}</td>
                        <td class="num">@money($order->total)</td>
                        <td>{{ $order->payment_method === 'bank' ? 'Chuyển khoản' : 'Khi nhận hàng' }}</td>
                        <td><x-status-tag :status="$order->status" /></td>
                        <td class="right"><a class="btn btn-outline btn-sm" href="{{ route('admin.orders.show', $order) }}">Xử lý</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
@endif
@endsection
