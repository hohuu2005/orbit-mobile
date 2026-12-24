@extends('layouts.admin')
@section('title', 'Danh mục')
@section('heading', 'Danh mục')
@section('actions')
    <a class="btn btn-primary" href="{{ route('admin.categories.create') }}">Thêm danh mục</a>
@endsection

@section('content')
<form class="filter-bar" method="GET" action="{{ route('admin.categories.index') }}">
    <div class="field grow">
        <label for="q">Tìm theo tên</label>
        <input class="input" id="q" type="search" name="q" value="{{ $q }}" placeholder="Nhập tên danh mục">
    </div>
    <button class="btn btn-ink" type="submit">Tìm</button>
    @if ($q !== '') <a class="btn btn-outline" href="{{ route('admin.categories.index') }}">Xóa tìm kiếm</a> @endif
</form>

@if ($categories->isEmpty())
    <div class="card empty"><strong>Không có danh mục nào</strong>{{ $q !== '' ? 'Không có kết quả cho từ khóa này.' : 'Bấm "Thêm danh mục" để tạo mục đầu tiên.' }}</div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Tên</th><th>Mô tả</th><th class="num">Số sản phẩm</th><th></th></tr></thead>
            <tbody>
                @foreach ($categories as $item)
                    <tr>
                        <td><strong>{{ $item->name }}</strong><div class="muted small">{{ $item->slug }}</div></td>
                        
                        <td>{{ \Illuminate\Support\Str::limit($item->description, 70) ?: 'Chưa có mô tả' }}</td>
                        <td class="num">{{ $item->products_count }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-outline btn-sm" href="{{ route('admin.categories.edit', $item) }}">Sửa</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $item) }}" data-confirm="Xóa danh mục {{ $item->name }}?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $categories->links() }}
@endif
@endsection
