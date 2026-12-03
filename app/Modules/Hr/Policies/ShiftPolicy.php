<?php

declare(strict_types=1);

namespace App\Modules\Hr\Policies;

use App\Modules\Foundation\Models\User;
use App\Modules\Hr\Models\Shift;
use App\Shared\Traits\TenantAwarePolicy;

class ShiftPolicy
{
    use TenantAwarePolicy;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('shifts.view');
    }

    public function view(User $user, Shift $model): bool
    {
        return $user->hasPermissionTo('shifts.view')
            && $this->belongsToSameTenant($user, $model);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('shifts.create');
    }

    public function update(User $user, Shift $model): bool
    {
        return $user->hasPermissionTo('shifts.update')
            && $this->belongsToSameTenant($user, $model);
    }

    public function delete(User $user, Shift $model): bool
    {
        return $user->hasPermissionTo('shifts.delete')
            && $this->belongsToSameTenant($user, $model);
    }
}
