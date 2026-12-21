<?php

namespace App\Http\Requests\Admin;

use App\Enums\ShipmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(ShipmentStatus::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'وضعیت ارسال الزامی است.',
            'status.enum' => 'وضعیت ارسال معتبر نیست.',
        ];
    }
}
