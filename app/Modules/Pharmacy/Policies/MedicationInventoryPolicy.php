<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Policies;

use App\Modules\Foundation\Models\User;
use App\Modules\Pharmacy\Models\MedicationInventory;
use App\Shared\Traits\TenantAwarePolicy;

class MedicationInventoryPolicy
{
    use TenantAwarePolicy;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('pharmacy.view');
    }

    public function view(User $user, MedicationInventory $model): bool
    {
        return $user->hasPermissionTo('pharmacy.view')
            && $this->belongsToSameTenant($user, $model);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('pharmacy.create');
    }

    public function update(User $user, MedicationInventory $model): bool
    {
        return $user->hasPermissionTo('pharmacy.update')
            && $this->belongsToSameTenant($user, $model);
    }

    public function delete(User $user, MedicationInventory $model): bool
    {
        return $user->hasPermissionTo('pharmacy.delete')
            && $this->belongsToSameTenant($user, $model);
    }
}
