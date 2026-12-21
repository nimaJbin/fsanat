<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CreateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'carrier' => ['required', 'string', 'max:100'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'carrier.required' => 'نام حامل الزامی است.',
            'carrier.max' => 'نام حامل نباید بیشتر از ۱۰۰ کاراکتر باشد.',
            'tracking_number.max' => 'شماره رهگیری نباید بیشتر از ۱۰۰ کاراکتر باشد.',
        ];
    }
}
