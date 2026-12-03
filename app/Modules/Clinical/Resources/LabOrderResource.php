<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LabOrderResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'consultation_uuid' => $this->consultation_uuid,
            'patient_uuid' => $this->patient_uuid,
            'ordered_by_uuid' => $this->ordered_by_uuid,
            'order_number' => $this->order_number,
            'status' => $this->status,
            'priority' => $this->priority,
            'clinical_notes' => $this->clinical_notes,
            'collected_at' => $this->collected_at,
            'collected_by_uuid' => $this->collected_by_uuid,
            'patient' => $this->whenLoaded('patient'),
            'ordered_by' => $this->whenLoaded('orderedBy'),
            'items' => LabOrderItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
