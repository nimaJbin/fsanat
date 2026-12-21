<?php

namespace App\Http\Requests\Customer;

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
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20', 'regex:/^[0-9۰-۹+\-\s]{7,20}$/u'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'shipping_province' => ['required', 'string', 'max:100'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'نام گیرنده الزامی است.',
            'customer_phone.required' => 'شمارهٔ تماس الزامی است.',
            'customer_phone.regex' => 'شمارهٔ تماس معتبر وارد کنید.',
            'shipping_province.required' => 'استان الزامی است.',
            'shipping_city.required' => 'شهر الزامی است.',
            'shipping_address.required' => 'نشانی ارسال الزامی است.',
            'shipping_postal_code.required' => 'کد پستی الزامی است.',
        ];
    }
}
