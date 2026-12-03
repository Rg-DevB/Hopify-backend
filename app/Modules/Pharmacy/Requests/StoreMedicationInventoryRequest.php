<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMedicationInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'medication_uuid' => ['required', 'uuid', 'exists:medications,uuid'],
            'batch_number' => ['nullable', 'string', 'max:100'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'reorder_level' => ['sometimes', 'numeric', 'min:0'],
            'expires_at' => ['nullable', 'date'],
            'received_at' => ['nullable', 'date'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'storage_location' => ['nullable', 'string', 'max:255'],
        ];
    }
}
