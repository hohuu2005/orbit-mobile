@extends('layouts.admin')
@section('title', $brand->exists ? 'Sửa hãng' : 'Thêm hãng')
@section('heading', $brand->exists ? 'Sửa hãng' : 'Thêm hãng')
@section('actions')
    <a class="btn btn-outline" href="{{ route('admin.brands.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
<form class="card" style="max-width:640px" method="POST" novalidate
      action="{{ $brand->exists ? route('admin.brands.update', $brand) : route('admin.brands.store') }}">
    @csrf
    @if ($brand->exists) @method('PUT') @endif
    <x-field name="name" label="Tên hãng" :value="$brand->name" required maxlength="80" hint="Tên không được trùng với hãng đã có" />
        <x-field name="country" label="Quốc gia" :value="$brand->country" maxlength="60" />
    <x-field name="description" label="Mô tả" type="textarea" :value="$brand->description" maxlength="500" />
    <div class="row" style="margin-top:1rem">
        <button class="btn btn-primary" type="submit">{{ $brand->exists ? 'Lưu thay đổi' : 'Thêm hãng' }}</button>
        <a class="btn btn-outline" href="{{ route('admin.brands.index') }}">Hủy</a>
    </div>
</form>
@endsection
