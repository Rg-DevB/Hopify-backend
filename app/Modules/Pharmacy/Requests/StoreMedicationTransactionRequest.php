<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMedicationTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'medication_uuid' => ['required', 'uuid', 'exists:medications,uuid'],
            'type' => ['required', Rule::in(['in', 'out', 'adjustment', 'return', 'expired'])],
            'quantity' => ['required', 'numeric', 'min:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'reference_type' => ['nullable', 'string', 'max:100'],
            'reference_uuid' => ['nullable', 'uuid'],
            'batch_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
            'created_by_uuid' => ['required', 'uuid', 'exists:users,uuid'],
        ];
    }
}
