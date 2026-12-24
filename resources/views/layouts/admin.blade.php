<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Quản trị') | ORBIT Mobile</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="admin">
    <aside class="admin-side">
        <a class="logo" href="{{ route('admin.dashboard') }}"><x-logo /> ORBIT</a>
        <nav class="admin-nav" aria-label="Quản trị">
            <a href="{{ route('admin.dashboard') }}" @class(['is-current' => request()->routeIs('admin.dashboard')])>Tổng quan</a>
            <div class="nav-group">Bán hàng</div>
            <a href="{{ route('admin.orders.index') }}" @class(['is-current' => request()->routeIs('admin.orders.*')])>Đơn hàng</a>
            <div class="nav-group">Hàng hóa</div>
            <a href="{{ route('admin.products.index') }}" @class(['is-current' => request()->routeIs('admin.products.*')])>Sản phẩm</a>
            <a href="{{ route('admin.brands.index') }}" @class(['is-current' => request()->routeIs('admin.brands.*')])>Hãng</a>
            <a href="{{ route('admin.categories.index') }}" @class(['is-current' => request()->routeIs('admin.categories.*')])>Danh mục</a>
            @can('manage-users')
                <div class="nav-group">Hệ thống</div>
                <a href="{{ route('admin.users.index') }}" @class(['is-current' => request()->routeIs('admin.users.*')])>Người dùng</a>
            @endcan
        </nav>
        <div class="side-foot">
            <div>{{ auth()->user()->name }}</div>
            <div class="small" style="color:#C9CBE2">{{ auth()->user()->role->label() }}</div>
            <div class="row" style="margin-top:.5rem">
                <a href="{{ route('home') }}" style="color:#fff">Xem cửa hàng</a>
                <form method="POST" action="{{ route('logout') }}">@csrf <button class="link-btn" type="submit">Đăng xuất</button></form>
            </div>
        </div>
    </aside>
    <main class="admin-main" id="main">
        <div class="admin-head">
            <h1>@yield('heading')</h1>
            <div class="row">@yield('actions')</div>
        </div>
        @include('partials.flash')
        @yield('content')
    </main>
</div>
<script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
