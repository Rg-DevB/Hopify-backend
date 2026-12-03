<?php

declare(strict_types=1);

namespace App\Modules\Patient\Policies;

use App\Modules\Foundation\Models\User;
use App\Modules\Patient\Models\Allergy;
use App\Shared\Traits\TenantAwarePolicy;

class AllergyPolicy
{
    use TenantAwarePolicy;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('patients.view');
    }

    public function view(User $user, Allergy $allergy): bool
    {
        return $user->hasPermissionTo('patients.view')
            && $this->belongsToSameTenant($user, $allergy);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('patients.create')
            || $user->hasPermissionTo('patients.update');
    }

    public function update(User $user, Allergy $allergy): bool
    {
        return $user->hasPermissionTo('patients.update')
            && $this->belongsToSameTenant($user, $allergy);
    }

    public function delete(User $user, Allergy $allergy): bool
    {
        return $user->hasPermissionTo('patients.update')
            && $this->belongsToSameTenant($user, $allergy);
    }
}
