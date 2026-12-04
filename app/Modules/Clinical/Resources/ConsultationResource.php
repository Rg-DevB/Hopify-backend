<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsultationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'patient_uuid' => $this->patient_uuid,
            'doctor_uuid' => $this->doctor_uuid,
            'appointment_uuid' => $this->appointment_uuid,
            'hospitalization_uuid' => $this->hospitalization_uuid,
            'chief_complaint' => $this->chief_complaint,
            'history_of_illness' => $this->history_of_illness,
            'review_of_systems' => $this->review_of_systems,
            'physical_examination' => $this->physical_examination,
            'assessment' => $this->assessment,
            'plan' => $this->plan,
            'follow_up_date' => $this->follow_up_date,
            'follow_up_instructions' => $this->follow_up_instructions,
            'is_finalized' => $this->is_finalized,
            'finalized_at' => $this->finalized_at,
            'finalized_by_uuid' => $this->finalized_by_uuid,
            'consultation_date' => $this->consultation_date,
            'patient' => $this->whenLoaded('patient'),
            'doctor' => $this->whenLoaded('doctor'),
            'vital_signs' => $this->whenLoaded('vitalSigns'),
            'diagnoses' => $this->whenLoaded('diagnoses'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
