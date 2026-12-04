<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PrescriptionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'consultation_uuid' => $this->consultation_uuid,
            'patient_uuid' => $this->patient_uuid,
            'doctor_uuid' => $this->doctor_uuid,
            'prescription_number' => $this->prescription_number,
            'status' => $this->status,
            'notes' => $this->notes,
            'valid_until' => $this->valid_until,
            'dispensed_at' => $this->dispensed_at,
            'dispensed_by_uuid' => $this->dispensed_by_uuid,
            'patient' => $this->whenLoaded('patient'),
            'doctor' => $this->whenLoaded('doctor'),
            'items' => PrescriptionItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
