@extends('layouts.admin')
@section('title', $product->exists ? 'Sửa sản phẩm' : 'Thêm sản phẩm')
@section('heading', $product->exists ? 'Sửa sản phẩm' : 'Thêm sản phẩm')
@section('actions')
    @if ($product->exists && $product->is_active)
        <a class="btn btn-outline" href="{{ route('shop.show', $product) }}">Xem trên cửa hàng</a>
    @endif
    <a class="btn btn-outline" href="{{ route('admin.products.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
<form method="POST" enctype="multipart/form-data" novalidate
      action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if ($product->exists) @method('PUT') @endif

    <div class="admin-cols" style="margin-top:0">
        <div class="stack">
            <div class="card">
                <h2 class="card-title">Thông tin chung</h2>
                <div class="form-grid">
                    <x-field name="sku" label="Mã sản phẩm" :value="$product->sku" required maxlength="30" hint="Chữ in hoa, số, gạch ngang. Không trùng. Ví dụ OB-0034" />
                    <x-field name="name" label="Tên sản phẩm" :value="$product->name" required maxlength="150" />
                    <x-field name="brand_id" label="Hãng" type="select" :value="$product->brand_id" required>
                        <option value="">Chọn hãng</option>
                        @foreach ($brands as $brand) <option value="{{ $brand->id }}" @selected((int) old('brand_id', $product->brand_id) === $brand->id)>{{ $brand->name }}</option> @endforeach
                    </x-field>
                    <x-field name="category_id" label="Danh mục" type="select" :value="$product->category_id" required>
                        <option value="">Chọn danh mục</option>
                        @foreach ($categories as $category) <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->name }}</option> @endforeach
                    </x-field>
                    <x-field name="description" label="Mô tả" type="textarea" :value="$product->description" wrap="span-2" maxlength="5000" />
                </div>
            </div>

            <div class="card">
                <h2 class="card-title">Giá và kho</h2>
                <div class="form-grid form-grid-3">
                    <x-field name="price" label="Giá niêm yết (đồng)" type="number" :value="$product->price" required min="1000" step="1000" />
                    <x-field name="sale_price" label="Giá khuyến mãi (đồng)" type="number" :value="$product->sale_price" min="1000" step="1000" hint="Để trống nếu không giảm giá" />
                    <x-field name="stock" label="Số lượng tồn kho" type="number" :value="$product->stock" required min="0" step="1" />
                </div>
            </div>

            <div class="card">
                <h2 class="card-title">Thông số kỹ thuật</h2>
                <div class="form-grid form-grid-3">
                    <x-field name="chip" label="Chip xử lý" :value="$product->chip" maxlength="80" />
                    <x-field name="ram_gb" label="RAM (GB)" type="number" :value="$product->ram_gb" min="1" max="64" />
                    <x-field name="storage_gb" label="Bộ nhớ trong (GB)" type="number" :value="$product->storage_gb" min="1" max="4096" />
                    <x-field name="screen_inch" label="Màn hình (inch)" type="number" :value="$product->screen_inch" min="0.5" max="20" step="0.1" />
                    <x-field name="battery_mah" label="Pin (mAh)" type="number" :value="$product->battery_mah" min="50" />
                    <x-field name="camera_mp" label="Camera chính (MP)" type="number" :value="$product->camera_mp" min="1" max="500" />
                </div>
            </div>
        </div>

        <div class="stack">
            <div class="card">
                <h2 class="card-title">Hình ảnh và màu</h2>
                @if ($product->exists)
                    <div class="detail-visual" style="--tint: {{ $product->color_hex }};padding:1rem;margin-bottom:1rem">
                        <div style="height:180px;display:grid;place-items:center"><x-product-visual :product="$product" /></div>
                    </div>
                @endif
                <div class="field">
                    <label for="image">Ảnh sản phẩm</label>
                    <input class="input @error('image') is-invalid @enderror" id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                    <div class="hint">JPG, PNG hoặc WEBP, tối đa 2 MB. Không có ảnh thì cửa hàng tự vẽ hình minh họa theo màu máy.</div>
                    @error('image') <div class="field-error">{{ $message }}</div> @enderror
                </div>
                @if ($product->image)
                    <label class="check" style="margin-top:.6rem"><input type="checkbox" name="remove_image" value="1"> Xóa ảnh hiện tại</label>
                @endif
                <x-field name="color_name" label="Tên màu" :value="$product->color_name" maxlength="40" />
                <div class="field">
                    <label for="f-default-color_hex" class="required">Mã màu máy</label>
                    <div class="color-row">
                        <input type="color" value="{{ old('color_hex', $product->color_hex ?: '#5B3DF5') }}" data-color-picker="f-default-color_hex" aria-label="Chọn màu">
                        <input class="input @error('color_hex') is-invalid @enderror" id="f-default-color_hex" name="color_hex" value="{{ old('color_hex', $product->color_hex ?: '#5B3DF5') }}" maxlength="7" required>
                    </div>
                    @error('color_hex') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="card">
                <h2 class="card-title">Hiển thị</h2>
                <input type="hidden" name="is_active" value="0">
                <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Đang bán trên cửa hàng</label>
                <input type="hidden" name="is_featured" value="0">
                <label class="check" style="margin-top:.5rem"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Đưa vào mục "Máy nổi bật"</label>
            </div>

            <div class="row">
                <button class="btn btn-primary" type="submit">{{ $product->exists ? 'Lưu thay đổi' : 'Thêm sản phẩm' }}</button>
                <a class="btn btn-outline" href="{{ route('admin.products.index') }}">Hủy</a>
            </div>
        </div>
    </div>
</form>
@endsection
