@extends('layouts.app')
@section('title', 'Tạo tài khoản')

@section('content')
<div class="container auth-wrap">
    <div class="card auth-card">
        <h1>Tạo tài khoản</h1>
        <p class="muted">Tài khoản mới là tài khoản khách hàng.</p>
        <form method="POST" action="{{ route('register.store') }}" novalidate>
            @csrf
            <x-field name="name" label="Họ tên" required maxlength="100" autocomplete="name" autofocus />
            <x-field name="email" label="Email" type="email" required maxlength="150" autocomplete="email" />
            <x-field name="phone" label="Số điện thoại" required inputmode="numeric" maxlength="10" hint="10 chữ số, bắt đầu bằng số 0" autocomplete="tel" />
            <x-field name="password" label="Mật khẩu" type="password" required hint="Ít nhất 8 ký tự" autocomplete="new-password" />
            <x-field name="password_confirmation" label="Nhập lại mật khẩu" type="password" required autocomplete="new-password" />
            <button class="btn btn-primary btn-block" style="margin-top:1rem" type="submit">Tạo tài khoản</button>
        </form>
        <p style="margin:1rem 0 0">Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a></p>
    </div>
</div>
@endsection
