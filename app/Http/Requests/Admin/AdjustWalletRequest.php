<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdjustWalletRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'direction' => ['required', Rule::in(['credit', 'debit'])],
            'amount_rial' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'direction.required' => 'جهت تراکنش الزامی است.',
            'direction.in' => 'جهت تراکنش معتبر نیست.',
            'amount_rial.required' => 'مبلغ الزامی است.',
            'amount_rial.integer' => 'مبلغ باید عدد صحیح باشد.',
            'amount_rial.min' => 'مبلغ باید بزرگتر از صفر باشد.',
        ];
    }
}
