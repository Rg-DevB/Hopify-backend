<?php

declare(strict_types=1);

namespace App\Modules\Billing\Requests;

use App\Shared\Enums\InvoiceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Les autorisations fines seront gérées par les Policies
    }

    public function rules(): array
    {
        return [
            'patient_uuid' => ['required', 'uuid', 'exists:patients,uuid'],
            'invoice_number' => ['nullable', 'string', 'max:50', 'unique:invoices,invoice_number'],
            'type' => ['required', new Enum(InvoiceType::class)],
            'currency' => ['sometimes', 'string', 'size:3'],
            'discount_amount' => ['sometimes', 'numeric', 'min:0'],
            'insurance_amount' => ['sometimes', 'numeric', 'min:0'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'created_by_uuid' => ['required', 'uuid', 'exists:users,uuid'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.tariff_uuid' => ['nullable', 'uuid', 'exists:tariffs,uuid'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.reference_type' => ['nullable', 'string', 'max:100'],
            'items.*.reference_uuid' => ['nullable', 'uuid'],
            'items.*.quantity' => ['sometimes', 'numeric', 'min:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount_percent' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'items.*.tax_rate' => ['sometimes', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
