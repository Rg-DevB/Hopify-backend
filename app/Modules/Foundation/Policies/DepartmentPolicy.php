<?php

declare(strict_types=1);

namespace App\Modules\Foundation\Policies;

use App\Modules\Foundation\Models\Department;
use App\Modules\Foundation\Models\User;
use App\Shared\Traits\TenantAwarePolicy;

class DepartmentPolicy
{
    use TenantAwarePolicy;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('departments.view');
    }

    public function view(User $user, Department $department): bool
    {
        return $user->hasPermissionTo('departments.view')
            && $this->belongsToSameTenant($user, $department);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('departments.create');
    }

    public function update(User $user, Department $department): bool
    {
        return $user->hasPermissionTo('departments.update')
            && $this->belongsToSameTenant($user, $department);
    }

    public function delete(User $user, Department $department): bool
    {
        return $user->hasPermissionTo('departments.delete')
            && $this->belongsToSameTenant($user, $department);
    }
}
