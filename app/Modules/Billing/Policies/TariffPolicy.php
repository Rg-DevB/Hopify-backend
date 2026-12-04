<?php

declare(strict_types=1);

namespace App\Modules\Billing\Policies;

use App\Modules\Billing\Models\Tariff;
use App\Modules\Foundation\Models\User;
use App\Shared\Traits\TenantAwarePolicy;

class TariffPolicy
{
    use TenantAwarePolicy;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('tariffs.view');
    }

    public function view(User $user, Tariff $model): bool
    {
        return $user->hasPermissionTo('tariffs.view')
            && $this->belongsToSameTenant($user, $model);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('tariffs.create');
    }

    public function update(User $user, Tariff $model): bool
    {
        return $user->hasPermissionTo('tariffs.update')
            && $this->belongsToSameTenant($user, $model);
    }

    public function delete(User $user, Tariff $model): bool
    {
        return $user->hasPermissionTo('tariffs.delete')
            && $this->belongsToSameTenant($user, $model);
    }
}
