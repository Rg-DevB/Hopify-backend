<?php

namespace App\Modules\Patient\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MedicalAntecedentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'patient_uuid' => $this->patient_uuid,
            'type' => $this->type,
            'condition' => $this->condition,
            'description' => $this->description,
            'diagnosed_at' => $this->diagnosed_at,
            'status' => $this->status,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
