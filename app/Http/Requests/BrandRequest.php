<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isStaff();
    }

    public function rules(): array
    {
        return [
            // Tên hãng không được trùng; khi sửa thì bỏ qua chính bản ghi đang sửa
            'name' => ['required', 'string', 'min:2', 'max:80', Rule::unique('brands', 'name')->ignore($this->route('brand'))],
            'country' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return ['name.unique' => 'Tên hãng này đã tồn tại.'];
    }
}
