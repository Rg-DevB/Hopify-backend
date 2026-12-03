<?php

declare(strict_types=1);

namespace App\Modules\Hr\Policies;

use App\Modules\Foundation\Models\User;
use App\Modules\Hr\Models\LeaveRequest;
use App\Shared\Traits\TenantAwarePolicy;

class LeaveRequestPolicy
{
    use TenantAwarePolicy;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('leave_requests.view');
    }

    public function view(User $user, LeaveRequest $model): bool
    {
        return $user->hasPermissionTo('leave_requests.view')
            && $this->belongsToSameTenant($user, $model);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('leave_requests.create');
    }

    public function update(User $user, LeaveRequest $model): bool
    {
        return $user->hasPermissionTo('leave_requests.update')
            && $this->belongsToSameTenant($user, $model);
    }

    public function delete(User $user, LeaveRequest $model): bool
    {
        return $user->hasPermissionTo('leave_requests.delete')
            && $this->belongsToSameTenant($user, $model);
    }

    public function approve(User $user, LeaveRequest $leaveRequest): bool
    {
        return $user->hasPermissionTo('leave_requests.approve')
            && $this->belongsToSameTenant($user, $leaveRequest);
    }
}
