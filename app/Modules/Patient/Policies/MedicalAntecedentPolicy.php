<?php

declare(strict_types=1);

namespace App\Modules\Patient\Policies;

use App\Modules\Foundation\Models\User;
use App\Modules\Patient\Models\MedicalAntecedent;
use App\Shared\Traits\TenantAwarePolicy;

class MedicalAntecedentPolicy
{
    use TenantAwarePolicy;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('patients.view');
    }

    public function view(User $user, MedicalAntecedent $antecedent): bool
    {
        return $user->hasPermissionTo('patients.view')
            && $this->belongsToSameTenant($user, $antecedent);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('patients.create')
            || $user->hasPermissionTo('patients.update');
    }

    public function update(User $user, MedicalAntecedent $antecedent): bool
    {
        return $user->hasPermissionTo('patients.update')
            && $this->belongsToSameTenant($user, $antecedent);
    }

    public function delete(User $user, MedicalAntecedent $antecedent): bool
    {
        return $user->hasPermissionTo('patients.update')
            && $this->belongsToSameTenant($user, $antecedent);
    }
}
