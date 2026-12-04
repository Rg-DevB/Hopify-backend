<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MedicationTransactionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'medication_uuid' => $this->medication_uuid,
            'type' => $this->type,
            'quantity' => $this->quantity,
            'unit_cost' => $this->unit_cost,
            'reference_type' => $this->reference_type,
            'reference_uuid' => $this->reference_uuid,
            'batch_number' => $this->batch_number,
            'notes' => $this->notes,
            'created_by_uuid' => $this->created_by_uuid,
            'medication' => $this->whenLoaded('medication'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
