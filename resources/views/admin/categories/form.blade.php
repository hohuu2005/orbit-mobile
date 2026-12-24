@extends('layouts.admin')
@section('title', $category->exists ? 'Sửa danh mục' : 'Thêm danh mục')
@section('heading', $category->exists ? 'Sửa danh mục' : 'Thêm danh mục')
@section('actions')
    <a class="btn btn-outline" href="{{ route('admin.categories.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
<form class="card" style="max-width:640px" method="POST" novalidate
      action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
    @csrf
    @if ($category->exists) @method('PUT') @endif
    <x-field name="name" label="Tên danh mục" :value="$category->name" required maxlength="80" hint="Tên không được trùng với danh mục đã có" />

    <x-field name="description" label="Mô tả" type="textarea" :value="$category->description" maxlength="500" />
    <div class="row" style="margin-top:1rem">
        <button class="btn btn-primary" type="submit">{{ $category->exists ? 'Lưu thay đổi' : 'Thêm danh mục' }}</button>
        <a class="btn btn-outline" href="{{ route('admin.categories.index') }}">Hủy</a>
    </div>
</form>
@endsection
