<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $profileId = $this->user()?->customerProfile?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9۰-۹+\-\s]{7,20}$/u',
                Rule::unique('customer_profiles', 'phone')->ignore($profileId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'نام الزامی است.',
            'phone.required' => 'شمارهٔ تماس الزامی است.',
            'phone.regex' => 'شمارهٔ تماس معتبر وارد کنید.',
            'phone.unique' => 'این شمارهٔ تماس قبلاً ثبت شده است.',
        ];
    }
}
