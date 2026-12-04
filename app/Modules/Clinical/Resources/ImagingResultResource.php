<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ImagingResultResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'imaging_order_uuid' => $this->imaging_order_uuid,
            'radiologist_uuid' => $this->radiologist_uuid,
            'file_path' => $this->file_path,
            'thumbnail_path' => $this->thumbnail_path,
            'report' => $this->report,
            'impression' => $this->impression,
            'is_critical' => $this->is_critical,
            'resulted_at' => $this->resulted_at,
            'reported_at' => $this->reported_at,
            'radiologist' => $this->whenLoaded('radiologist'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
