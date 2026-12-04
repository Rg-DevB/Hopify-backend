<?php

declare(strict_types=1);

namespace App\Modules\Billing\Policies;

use App\Modules\Billing\Models\InsuranceClaim;
use App\Modules\Foundation\Models\User;
use App\Shared\Traits\TenantAwarePolicy;

class InsuranceClaimPolicy
{
    use TenantAwarePolicy;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('insurance_claims.view');
    }

    public function view(User $user, InsuranceClaim $model): bool
    {
        return $user->hasPermissionTo('insurance_claims.view')
            && $this->belongsToSameTenant($user, $model);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('insurance_claims.create');
    }

    public function update(User $user, InsuranceClaim $model): bool
    {
        return $user->hasPermissionTo('insurance_claims.update')
            && $this->belongsToSameTenant($user, $model);
    }

    public function delete(User $user, InsuranceClaim $model): bool
    {
        return $user->hasPermissionTo('insurance_claims.delete')
            && $this->belongsToSameTenant($user, $model);
    }
}
