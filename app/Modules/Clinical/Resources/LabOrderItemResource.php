<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LabOrderItemResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'lab_order_uuid' => $this->lab_order_uuid,
            'lab_test_uuid' => $this->lab_test_uuid,
            'status' => $this->status,
            'lab_test' => $this->whenLoaded('labTest'),
            'result' => new LabResultResource($this->whenLoaded('result')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
