<?php

declare(strict_types=1);

namespace App\Modules\Billing\Policies;

use App\Modules\Billing\Models\Payment;
use App\Modules\Foundation\Models\User;
use App\Shared\Traits\TenantAwarePolicy;

class PaymentPolicy
{
    use TenantAwarePolicy;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('payments.view');
    }

    public function view(User $user, Payment $model): bool
    {
        return $user->hasPermissionTo('payments.view')
            && $this->belongsToSameTenant($user, $model);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('payments.create');
    }

    public function update(User $user, Payment $model): bool
    {
        return $user->hasPermissionTo('payments.update')
            && $this->belongsToSameTenant($user, $model);
    }

    public function delete(User $user, Payment $model): bool
    {
        return $user->hasPermissionTo('payments.delete')
            && $this->belongsToSameTenant($user, $model);
    }
}
