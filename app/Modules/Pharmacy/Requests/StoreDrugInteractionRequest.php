<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Requests;

use App\Shared\Enums\DrugInteractionSeverity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreDrugInteractionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'medication_uuid_1' => ['required', 'uuid', 'exists:medications,uuid'],
            'medication_uuid_2' => ['required', 'uuid', 'exists:medications,uuid', 'different:medication_uuid_1'],
            'severity' => ['required', new Enum(DrugInteractionSeverity::class)],
            'description' => ['required', 'string'],
            'clinical_management' => ['nullable', 'string'],
        ];
    }
}
