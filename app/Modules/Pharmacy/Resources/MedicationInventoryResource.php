<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MedicationInventoryResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'medication_uuid' => $this->medication_uuid,
            'batch_number' => $this->batch_number,
            'quantity' => $this->quantity,
            'unit_cost' => $this->unit_cost,
            'reorder_level' => $this->reorder_level,
            'is_low_stock' => $this->isLowStock(),
            'expires_at' => $this->expires_at?->format('Y-m-d'),
            'received_at' => $this->received_at?->format('Y-m-d'),
            'supplier' => $this->supplier,
            'storage_location' => $this->storage_location,
            'medication' => $this->whenLoaded('medication'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
