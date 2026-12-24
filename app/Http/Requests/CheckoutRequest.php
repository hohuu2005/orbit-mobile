<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'receiver_name' => ['required', 'string', 'min:2', 'max:100'],
            'receiver_phone' => ['required', 'regex:/^0\d{9}$/'],
            'shipping_address' => ['required', 'string', 'min:10', 'max:255'],
            'note' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:cod,bank'],
        ];
    }

    public function messages(): array
    {
        return [
            'receiver_phone.regex' => 'Số điện thoại phải gồm 10 chữ số và bắt đầu bằng số 0.',
            'shipping_address.min' => 'Địa chỉ giao hàng cần ghi rõ số nhà, đường, phường/xã, tỉnh/thành (ít nhất 10 ký tự).',
            'payment_method.in' => 'Hãy chọn một hình thức thanh toán.',
        ];
    }
}
