<?php

namespace App\Modules\Patient\Requests;

use App\Shared\Enums\AntecedentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreMedicalAntecedentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Les autorisations fines seront gérées par les Policies
    }

    public function rules(): array
    {
        return [
            'type' => ['sometimes', new Enum(AntecedentType::class)],
            'condition' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'diagnosed_at' => ['nullable', 'date'],
            'status' => ['sometimes', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
