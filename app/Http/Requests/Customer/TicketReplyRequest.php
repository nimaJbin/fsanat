<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class TicketReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => 'متن پاسخ الزامی است.',
            'body.max' => 'متن پاسخ نباید بیش از ۵۰۰۰ نویسه باشد.',
        ];
    }
}
