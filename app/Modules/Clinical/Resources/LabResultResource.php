<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LabResultResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'lab_order_item_uuid' => $this->lab_order_item_uuid,
            'value' => $this->value,
            'unit' => $this->unit,
            'reference_range' => $this->reference_range,
            'is_abnormal' => $this->is_abnormal,
            'abnormality_level' => $this->abnormality_level,
            'notes' => $this->notes,
            'resulted_at' => $this->resulted_at,
            'resulted_by_uuid' => $this->resulted_by_uuid,
            'validated_by_uuid' => $this->validated_by_uuid,
            'validated_at' => $this->validated_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
