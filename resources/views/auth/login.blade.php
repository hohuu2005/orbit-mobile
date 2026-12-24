@extends('layouts.app')
@section('title', 'Đăng nhập')

@section('content')
<div class="container auth-wrap">
    <div class="card auth-card">
        <h1>Đăng nhập</h1>
        <p class="muted">Đăng nhập để đặt hàng và theo dõi đơn.</p>
        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf
            <x-field name="email" label="Email" type="email" required autocomplete="email" autofocus />
            <x-field name="password" label="Mật khẩu" type="password" required autocomplete="current-password" />
            <label class="check" style="margin-top:.8rem"><input type="checkbox" name="remember" value="1"> Ghi nhớ đăng nhập trên máy này</label>
            <button class="btn btn-primary btn-block" style="margin-top:1rem" type="submit">Đăng nhập</button>
        </form>
        <p style="margin:1rem 0 0">Chưa có tài khoản? <a href="{{ route('register') }}">Tạo tài khoản</a></p>
        @if (app()->environment('local'))
            <div class="demo-accounts">
                Tài khoản mẫu (mật khẩu <code>12345678</code>):<br>
                Quản trị viên <code>admin@orbit.test</code><br>
                Nhân viên <code>staff@orbit.test</code><br>
                Khách hàng <code>khach@orbit.test</code>
            </div>
        @endif
    </div>
</div>
@endsection
