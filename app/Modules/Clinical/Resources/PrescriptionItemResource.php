<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PrescriptionItemResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'prescription_uuid' => $this->prescription_uuid,
            'medication_uuid' => $this->medication_uuid,
            'dosage' => $this->dosage,
            'frequency' => $this->frequency,
            'route' => $this->route,
            'duration_days' => $this->duration_days,
            'quantity' => $this->quantity,
            'instructions' => $this->instructions,
            'is_substitutable' => $this->is_substitutable,
            'medication' => $this->whenLoaded('medication'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
