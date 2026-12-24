@extends('layouts.admin')
@section('title', 'Người dùng')
@section('heading', 'Người dùng')

@section('content')
<form class="filter-bar" method="GET" action="{{ route('admin.users.index') }}">
    <div class="field grow">
        <label for="q">Tìm theo tên, email hoặc số điện thoại</label>
        <input class="input" id="q" type="search" name="q" value="{{ $filters['q'] }}">
    </div>
    <div class="field">
        <label for="role">Vai trò</label>
        <select class="select" id="role" name="role">
            <option value="">Tất cả</option>
            @foreach ($roles as $role) <option value="{{ $role->value }}" @selected($filters['role'] === $role->value)>{{ $role->label() }}</option> @endforeach
        </select>
    </div>
    <button class="btn btn-ink" type="submit">Lọc</button>
    <a class="btn btn-outline" href="{{ route('admin.users.index') }}">Đặt lại</a>
</form>

@if ($users->isEmpty())
    <div class="card empty"><strong>Không có người dùng nào khớp</strong>Thử đổi điều kiện lọc.</div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Người dùng</th><th>Số điện thoại</th><th class="num">Số đơn</th><th>Vai trò</th><th>Tài khoản</th><th></th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    @php $isMe = $user->is(auth()->user()); @endphp
                    <tr>
                        <td><strong>{{ $user->name }}</strong> @if ($isMe) <span class="tag tag-primary">Bạn</span> @endif<div class="muted small">{{ $user->email }}</div></td>
                        <td>{{ $user->phone ?: 'Chưa có' }}</td>
                        <td class="num">{{ $user->orders_count }}</td>
                        <td>
                            @if ($isMe)
                                {{ $user->role->label() }}
                            @else
                                <form class="row" method="POST" action="{{ route('admin.users.role', $user) }}">
                                    @csrf @method('PATCH')
                                    <label class="sr-only" for="role-{{ $user->id }}">Vai trò của {{ $user->name }}</label>
                                    <select class="select" id="role-{{ $user->id }}" name="role" style="width:auto">
                                        @foreach ($roles as $role) <option value="{{ $role->value }}" @selected($user->role === $role)>{{ $role->label() }}</option> @endforeach
                                    </select>
                                    <button class="btn btn-outline btn-sm" type="submit">Lưu</button>
                                </form>
                            @endif
                        </td>
                        <td><span @class(['tag', 'tag-ok' => $user->is_active, 'tag-danger' => ! $user->is_active])>{{ $user->is_active ? 'Hoạt động' : 'Đã khóa' }}</span></td>
                        <td class="right">
                            @unless ($isMe)
                                <form method="POST" action="{{ route('admin.users.toggle', $user) }}" data-confirm="{{ $user->is_active ? 'Khóa' : 'Mở khóa' }} tài khoản {{ $user->email }}?">
                                    @csrf @method('PATCH')
                                    <button @class(['btn', 'btn-sm', 'btn-danger' => $user->is_active, 'btn-outline' => ! $user->is_active]) type="submit">{{ $user->is_active ? 'Khóa' : 'Mở khóa' }}</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
@endif
@endsection
