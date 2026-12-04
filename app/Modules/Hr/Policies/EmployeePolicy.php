<?php

declare(strict_types=1);

namespace App\Modules\Hr\Policies;

use App\Modules\Foundation\Models\User;
use App\Modules\Hr\Models\Employee;
use App\Shared\Traits\TenantAwarePolicy;

class EmployeePolicy
{
    use TenantAwarePolicy;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('employees.view');
    }

    public function view(User $user, Employee $model): bool
    {
        return $user->hasPermissionTo('employees.view')
            && $this->belongsToSameTenant($user, $model);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('employees.create');
    }

    public function update(User $user, Employee $model): bool
    {
        return $user->hasPermissionTo('employees.update')
            && $this->belongsToSameTenant($user, $model);
    }

    public function delete(User $user, Employee $model): bool
    {
        return $user->hasPermissionTo('employees.delete')
            && $this->belongsToSameTenant($user, $model);
    }
}
