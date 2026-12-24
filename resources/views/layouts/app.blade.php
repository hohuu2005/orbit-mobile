<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Điện thoại chính hãng') | ORBIT Mobile</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <a class="sr-only" href="#main">Bỏ qua phần đầu trang</a>
    <header class="topbar">
        <div class="container">
            <a class="logo" href="{{ route('home') }}" aria-label="ORBIT Mobile, về trang chủ"><x-logo /> ORBIT</a>

            <form class="search" method="GET" action="{{ route('shop.index') }}" role="search">
                <label class="sr-only" for="top-q">Tìm sản phẩm</label>
                <input id="top-q" type="search" name="q" value="{{ request()->routeIs('shop.index') ? request('q') : '' }}" placeholder="Tìm theo tên máy, chip, mã sản phẩm" maxlength="80">
                <button type="submit">Tìm</button>
            </form>

            <nav class="top-actions" aria-label="Tài khoản và giỏ hàng">
                <a class="top-link is-compare" href="{{ route('compare.index') }}"><span class="txt">So sánh</span> <span class="badge-count">{{ $compareCount }}</span></a>
                <a class="top-link" href="{{ route('cart.index') }}"><span class="txt">Giỏ hàng</span> <span class="badge-count">{{ $cartCount }}</span></a>
                @auth
                    <details class="menu">
                        <summary class="top-link">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}</summary>
                        <div class="menu-panel">
                            <div class="menu-name">{{ auth()->user()->role->label() }}</div>
                            @if (auth()->user()->isStaff())
                                <a href="{{ route('admin.dashboard') }}">Trang quản trị</a>
                            @endif
                            <a href="{{ route('account.orders') }}">Đơn hàng của tôi</a>
                            <a href="{{ route('account.profile') }}">Thông tin cá nhân</a>
                            <form method="POST" action="{{ route('logout') }}">@csrf <button type="submit">Đăng xuất</button></form>
                        </div>
                    </details>
                @else
                    <a class="top-link" href="{{ route('login') }}">Đăng nhập</a>
                @endauth
            </nav>
        </div>
    </header>

    <nav class="subnav" aria-label="Danh mục sản phẩm">
        <div class="container">
            <a href="{{ route('shop.index') }}" @class(['is-current' => request()->routeIs('shop.index') && ! request('category')])>Tất cả sản phẩm</a>
            @foreach ($navCategories as $navCategory)
                <a href="{{ route('shop.index', ['category' => $navCategory->slug]) }}" @class(['is-current' => request('category') === $navCategory->slug])>{{ $navCategory->name }}</a>
            @endforeach
            <a class="subnav-advisor" href="{{ route('shop.advisor') }}">Trợ lý chọn máy</a>
        </div>
    </nav>

    <main id="main">
        @hasSection('flash-off')
        @else
            <div class="container">@include('partials.flash')</div>
        @endif
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div>
                <h3>ORBIT Mobile</h3>
                <p>Cửa hàng điện thoại trực tuyến. Đồ án môn Phần mềm nguồn mở, xây dựng bằng PHP Laravel.</p>
                <p class="small">Dữ liệu sản phẩm và giá chỉ để minh họa.</p>
            </div>
            <div>
                <h3>Mua hàng</h3>
                <ul>
                    <li><a href="{{ route('shop.index') }}">Tất cả sản phẩm</a></li>
                    <li><a href="{{ route('shop.advisor') }}">Trợ lý chọn máy</a></li>
                    <li><a href="{{ route('compare.index') }}">So sánh sản phẩm</a></li>
                </ul>
            </div>
            <div>
                <h3>Tài khoản</h3>
                <ul>
                    @auth
                        <li><a href="{{ route('account.orders') }}">Đơn hàng của tôi</a></li>
                        <li><a href="{{ route('account.profile') }}">Thông tin cá nhân</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Đăng nhập</a></li>
                        <li><a href="{{ route('register') }}">Tạo tài khoản</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </footer>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
