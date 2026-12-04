<?php

declare(strict_types=1);

namespace App\Modules\Billing\Requests;

use App\Shared\Enums\InvoiceStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', new Enum(InvoiceStatus::class)],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'insurance_amount' => ['sometimes', 'numeric', 'min:0'],
        ];
    }
}
