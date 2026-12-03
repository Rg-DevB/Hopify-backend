<?php

declare(strict_types=1);

namespace App\Modules\Billing\Policies;

use App\Modules\Billing\Models\Invoice;
use App\Modules\Foundation\Models\User;
use App\Shared\Traits\TenantAwarePolicy;

class InvoicePolicy
{
    use TenantAwarePolicy;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('invoices.view');
    }

    public function view(User $user, Invoice $model): bool
    {
        return $user->hasPermissionTo('invoices.view')
            && $this->belongsToSameTenant($user, $model);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('invoices.create');
    }

    public function update(User $user, Invoice $model): bool
    {
        return $user->hasPermissionTo('invoices.update')
            && $this->belongsToSameTenant($user, $model);
    }

    public function delete(User $user, Invoice $model): bool
    {
        return $user->hasPermissionTo('invoices.delete')
            && $this->belongsToSameTenant($user, $model);
    }
}
