<?php

declare(strict_types=1);

namespace App\Modules\Foundation\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

/**
 * Application tenant model.
 *
 * Extends the Stancl tenant model to add factory support
 * (used by the test suite) and declares the real columns of
 * the tenants table so they are not treated as virtual
 * (JSON "data") attributes by Stancl.
 */
class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains, HasFactory;

    public static function getCustomColumns(): array
    {
        return [
            'id',
            'name',
            'slug',
            'plan',
            'is_active',
            'trial_ends_at',
            'subscription_renews_at',
        ];
    }
}
