<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role' => ['required', Rule::enum(UserRole::class)],
            'is_active' => ['required', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function messages(): array
    {
        return [
            'role.required' => 'نقش کاربر الزامی است.',
            'role.enum' => 'نقش کاربر معتبر نیست.',
            'is_active.required' => 'وضعیت کاربر الزامی است.',
            'is_active.boolean' => 'وضعیت کاربر معتبر نیست.',
        ];
    }
}
