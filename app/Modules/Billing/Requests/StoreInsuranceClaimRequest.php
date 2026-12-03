<?php

declare(strict_types=1);

namespace App\Modules\Billing\Requests;

use App\Shared\Enums\ClaimStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreInsuranceClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'invoice_uuid' => ['required', 'uuid', 'exists:invoices,uuid'],
            'insurance_company_uuid' => ['required', 'uuid', 'exists:insurance_companies,uuid'],
            'patient_insurance_uuid' => ['nullable', 'uuid', 'exists:patient_insurances,uuid'],
            'claim_number' => ['nullable', 'string', 'max:100'],
            'claimed_amount' => ['required', 'numeric', 'min:0'],
            'approved_amount' => ['sometimes', 'numeric', 'min:0'],
            'rejected_amount' => ['sometimes', 'numeric', 'min:0'],
            'status' => ['sometimes', new Enum(ClaimStatus::class)],
            'rejection_reason' => ['nullable', 'string'],
            'submitted_at' => ['nullable', 'date'],
            'responded_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
