@extends('layouts.app')
@section('title', 'Thông tin cá nhân')

@section('content')
<div class="container section">
    <div class="section-head">
        <h1 style="font-size:2.2rem">Thông tin cá nhân</h1>
        <a href="{{ route('account.orders') }}">Đơn hàng của tôi</a>
    </div>
    <div class="form-grid" style="align-items:start">
        <form class="card" method="POST" action="{{ route('account.profile.update') }}" novalidate>
            @csrf @method('PUT')
            <h2 class="card-title">Hồ sơ</h2>
            <x-field name="name" label="Họ tên" :value="$user->name" required maxlength="100" />
            <x-field name="email" label="Email" type="email" :value="$user->email" required maxlength="150" />
            <x-field name="phone" label="Số điện thoại" :value="$user->phone" inputmode="numeric" maxlength="10" hint="10 chữ số, bắt đầu bằng số 0" />
            <x-field name="address" label="Địa chỉ giao hàng mặc định" :value="$user->address" maxlength="255" />
            <button class="btn btn-primary" style="margin-top:1rem" type="submit">Lưu thông tin</button>
        </form>

        <form class="card" method="POST" action="{{ route('account.password.update') }}" novalidate>
            @csrf @method('PUT')
            <h2 class="card-title">Đổi mật khẩu</h2>
            <x-field name="current_password" label="Mật khẩu hiện tại" type="password" bag="password" required autocomplete="current-password" />
            <x-field name="password" label="Mật khẩu mới" type="password" bag="password" required hint="Ít nhất 8 ký tự" autocomplete="new-password" />
            <x-field name="password_confirmation" label="Nhập lại mật khẩu mới" type="password" bag="password" required autocomplete="new-password" />
            <button class="btn btn-ink" style="margin-top:1rem" type="submit">Đổi mật khẩu</button>
        </form>
    </div>
</div>
@endsection
