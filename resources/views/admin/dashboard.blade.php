@extends('layouts.admin')
@section('title', 'Tổng quan')
@section('heading', 'Tổng quan')

@section('content')
<div class="stat-grid">
    <div class="stat is-accent"><div class="stat-label">Doanh thu (đơn hoàn thành)</div><div class="stat-value">@money($revenue)</div></div>
    <div class="stat"><div class="stat-label">Tổng số đơn hàng</div><div class="stat-value">{{ $orderCount }}</div></div>
    <div class="stat"><div class="stat-label">Đơn chờ xác nhận</div><div class="stat-value">{{ $pendingCount }}</div>
        @if ($pendingCount > 0) <a class="small" href="{{ route('admin.orders.index', ['status' => 'pending']) }}">Xử lý ngay</a> @endif</div>
    <div class="stat"><div class="stat-label">Sản phẩm</div><div class="stat-value">{{ $productCount }}</div></div>
    <div class="stat"><div class="stat-label">Khách hàng</div><div class="stat-value">{{ $customerCount }}</div></div>
</div>

<div class="admin-cols">
    <div class="card">
        <h2 class="card-title">Doanh thu 7 ngày gần nhất</h2>
        <div class="bars" role="img" aria-label="Biểu đồ cột doanh thu theo ngày, số liệu chi tiết ở bảng bên dưới">
            @foreach ($days as $day)
                <div class="bar">
                    <span class="bar-val">{{ $day['revenue'] > 0 ? number_format($day['revenue'] / 1000000, 1, ',', '.').' tr' : '0' }}</span>
                    <span class="bar-fill" style="height: {{ round($day['revenue'] / $maxRevenue * 78) }}%"></span>
                    <span>{{ $day['label'] }}</span>
                </div>
            @endforeach
        </div>
        <p class="hint">Đơn vị: triệu đồng. Tính theo ngày đơn chuyển sang trạng thái hoàn thành.</p>
    </div>
    <div class="card">
        <h2 class="card-title">Đơn hàng theo trạng thái</h2>
        <ul class="status-list">
            @foreach ($statuses as $status)
                <li>
                    <a href="{{ route('admin.orders.index', ['status' => $status->value]) }}"><x-status-tag :status="$status" /></a>
                    <strong>{{ $byStatus[$status->value] ?? 0 }}</strong>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<div class="admin-cols">
    <div class="card">
        <div class="row-between"><h2 class="card-title">Đơn hàng mới nhất</h2><a class="small" href="{{ route('admin.orders.index') }}">Tất cả đơn hàng</a></div>
        @if ($recentOrders->isEmpty())
            <p class="muted">Chưa có đơn hàng nào.</p>
        @else
            <div class="table-wrap" style="border:0">
                <table class="table">
                    <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th class="num">Tổng tiền</th><th>Trạng thái</th></tr></thead>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->code }}</a></td>
                                <td>{{ $order->receiver_name }}</td>
                                <td class="num">@money($order->total)</td>
                                <td><x-status-tag :status="$order->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <div class="stack">
        <div class="card">
            <div class="row-between"><h2 class="card-title">Sắp hết hàng</h2><a class="small" href="{{ route('admin.products.index', ['sort' => 'stock_asc']) }}">Xem kho</a></div>
            @if ($lowStock->isEmpty())
                <p class="muted">Không có sản phẩm nào tồn từ 5 chiếc trở xuống.</p>
            @else
                <ul class="status-list">
                    @foreach ($lowStock as $product)
                        <li>
                            <a href="{{ route('admin.products.edit', $product) }}">{{ $product->name }}</a>
                            <span @class(['tag', 'tag-danger' => $product->stock === 0, 'tag-warn' => $product->stock > 0])>{{ $product->stock === 0 ? 'Hết hàng' : 'Còn '.$product->stock }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
        <div class="card">
            <h2 class="card-title">Bán chạy nhất</h2>
            @if ($topProducts->isEmpty())
                <p class="muted">Chưa có đơn hoàn thành nào.</p>
            @else
                <ul class="status-list">
                    @foreach ($topProducts as $product)
                        <li><span>{{ $product->name }}</span><strong>{{ $product->sold_count }} chiếc</strong></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
