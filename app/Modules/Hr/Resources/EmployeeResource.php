<?php

declare(strict_types=1);

namespace App\Modules\Hr\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'department_uuid' => $this->department_uuid,
            'employee_number' => $this->employee_number,
            'fname' => $this->fname,
            'lname' => $this->lname,
            'full_name' => $this->full_name,
            'role_type' => $this->role_type,
            'specialization' => $this->specialization,
            'license_number' => $this->license_number,
            'phone' => $this->phone,
            'email' => $this->email,
            'dob' => $this->dob?->format('Y-m-d'),
            'hire_date' => $this->hire_date?->format('Y-m-d'),
            'termination_date' => $this->termination_date?->format('Y-m-d'),
            'photo_path' => $this->photo_path,
            'signature_path' => $this->signature_path,
            'is_active' => $this->is_active,
            'department' => $this->whenLoaded('department'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
