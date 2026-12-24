{{-- Thông báo kết quả thao tác và danh sách lỗi nhập liệu --}}
@if (session('success'))
    <div class="flash flash-success" role="status">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="flash flash-error" role="alert">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="flash flash-error" role="alert">
        Có {{ $errors->count() }} chỗ cần sửa:
        <ul>@foreach ($errors->all() as $message) <li>{{ $message }}</li> @endforeach</ul>
    </div>
@endif
