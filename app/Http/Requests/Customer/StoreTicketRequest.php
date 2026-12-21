<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'subject.required' => 'موضوع تیکت الزامی است.',
            'subject.max' => 'موضوع تیکت نباید بیش از ۲۵۵ نویسه باشد.',
            'body.required' => 'متن تیکت الزامی است.',
            'body.max' => 'متن تیکت نباید بیش از ۵۰۰۰ نویسه باشد.',
        ];
    }
}
