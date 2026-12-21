<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categories' => ['required', 'file', 'extensions:json', 'max:4096'],
            'inventory' => ['required', 'file', 'extensions:json', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'categories.required' => 'فایل دستهبندیها الزامی است.',
            'categories.extensions' => 'فایل دستهبندیها باید JSON باشد.',
            'inventory.required' => 'فایل کالاها الزامی است.',
            'inventory.extensions' => 'فایل کالاها باید JSON باشد.',
        ];
    }
}
