<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isStaff();
    }

    protected function prepareForValidation(): void
    {
        // Mã sản phẩm luôn viết hoa, bỏ khoảng trắng thừa; ô giá khuyến mãi để trống nghĩa là không giảm
        $this->merge([
            'sku' => strtoupper(trim((string) $this->input('sku'))),
            'sale_price' => $this->input('sale_price') === '' ? null : $this->input('sale_price'),
            'is_featured' => $this->boolean('is_featured'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'sku' => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9\-]+$/', Rule::unique('products', 'sku')->ignore($product)],
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'brand_id' => ['required', 'integer', 'exists:brands,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'price' => ['required', 'integer', 'min:1000', 'max:999999999'],
            'sale_price' => ['nullable', 'integer', 'min:1000', 'lt:price'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'color_name' => ['nullable', 'string', 'max:40'],
            'color_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'chip' => ['nullable', 'string', 'max:80'],
            'ram_gb' => ['nullable', 'integer', 'min:1', 'max:64'],
            'storage_gb' => ['nullable', 'integer', 'min:1', 'max:4096'],
            'screen_inch' => ['nullable', 'numeric', 'min:0.5', 'max:20'],
            'battery_mah' => ['nullable', 'integer', 'min:50', 'max:100000'],
            'camera_mp' => ['nullable', 'integer', 'min:1', 'max:500'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'brand_id.required' => 'Hãy chọn hãng.',
            'category_id.required' => 'Hãy chọn danh mục.',
            'sku.unique' => 'Mã sản phẩm này đã được dùng cho sản phẩm khác.',
            'sku.regex' => 'Mã sản phẩm chỉ gồm chữ in hoa, chữ số và dấu gạch ngang, ví dụ OB-0034.',
            'sale_price.lt' => 'Giá khuyến mãi phải thấp hơn giá niêm yết.',
            'color_hex.regex' => 'Mã màu phải có dạng #RRGGBB, ví dụ #5B3DF5.',
            'image.max' => 'Ảnh sản phẩm không được lớn hơn 2 MB.',
        ];
    }
}
