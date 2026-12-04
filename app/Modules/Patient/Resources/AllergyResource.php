<?php

namespace App\Modules\Patient\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AllergyResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'patient_uuid' => $this->patient_uuid,
            'allergen' => $this->allergen,
            'type' => $this->type,
            'severity' => $this->severity,
            'reaction' => $this->reaction,
            'diagnosed_at' => $this->diagnosed_at,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
