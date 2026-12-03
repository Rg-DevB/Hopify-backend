<?php

namespace App\Modules\Patient\Requests;

use App\Shared\Enums\AllergySeverity;
use App\Shared\Enums\AllergyType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreAllergyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Les autorisations fines seront gérées par les Policies
    }

    public function rules(): array
    {
        return [
            'allergen' => ['required', 'string', 'max:255'],
            'type' => ['sometimes', new Enum(AllergyType::class)],
            'severity' => ['sometimes', new Enum(AllergySeverity::class)],
            'reaction' => ['nullable', 'string', 'max:255'],
            'diagnosed_at' => ['nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
