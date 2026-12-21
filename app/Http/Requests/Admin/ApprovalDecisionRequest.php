<?php

namespace App\Http\Requests\Admin;

use App\Enums\ApprovalStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApprovalDecisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'decision' => [
                'required',
                Rule::in([ApprovalStatus::Approved->value, ApprovalStatus::Rejected->value]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'decision.required' => 'تصمیم تأیید الزامی است.',
            'decision.in' => 'تصمیم تأیید معتبر نیست.',
        ];
    }
}
