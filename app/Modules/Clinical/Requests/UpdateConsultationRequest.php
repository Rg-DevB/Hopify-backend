<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'chief_complaint' => ['sometimes', 'nullable', 'string'],
            'history_of_illness' => ['sometimes', 'nullable', 'string'],
            'review_of_systems' => ['sometimes', 'nullable', 'string'],
            'physical_examination' => ['sometimes', 'nullable', 'string'],
            'assessment' => ['sometimes', 'nullable', 'string'],
            'plan' => ['sometimes', 'nullable', 'string'],
            'follow_up_date' => ['sometimes', 'nullable', 'date'],
            'follow_up_instructions' => ['sometimes', 'nullable', 'string'],
            'consultation_date' => ['sometimes', 'nullable', 'date'],
        ];
    }
}
