<?php

declare(strict_types=1);

namespace App\Modules\Foundation\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'email' => $this->email,
            'roles' => $this->getRoleNames(),
            'permissions' => $this->getAllPermissions()->pluck('name'),
            'employee_uuid' => $this->employee_uuid,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
