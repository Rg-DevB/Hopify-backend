<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DrugInteractionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'medication_uuid_1' => $this->medication_uuid_1,
            'medication_uuid_2' => $this->medication_uuid_2,
            'severity' => $this->severity,
            'description' => $this->description,
            'clinical_management' => $this->clinical_management,
            'medication_1' => $this->whenLoaded('medication1'),
            'medication_2' => $this->whenLoaded('medication2'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
