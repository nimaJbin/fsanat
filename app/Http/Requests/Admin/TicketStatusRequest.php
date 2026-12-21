<?php

namespace App\Http\Requests\Admin;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TicketStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(Ticket::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'وضعیت تیکت الزامی است.',
            'status.in' => 'وضعیت تیکت معتبر نیست.',
        ];
    }
}
