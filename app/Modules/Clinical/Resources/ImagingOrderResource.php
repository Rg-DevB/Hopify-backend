<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ImagingOrderResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'consultation_uuid' => $this->consultation_uuid,
            'patient_uuid' => $this->patient_uuid,
            'ordered_by_uuid' => $this->ordered_by_uuid,
            'modality' => $this->modality,
            'body_part' => $this->body_part,
            'urgency' => $this->urgency,
            'status' => $this->status,
            'clinical_indication' => $this->clinical_indication,
            'notes' => $this->notes,
            'patient' => $this->whenLoaded('patient'),
            'ordered_by' => $this->whenLoaded('orderedBy'),
            'result' => new ImagingResultResource($this->whenLoaded('result')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
