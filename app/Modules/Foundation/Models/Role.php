<?php

declare(strict_types=1);

namespace App\Modules\Foundation\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Permission\Models\Role as SpatieRole;

/**
 * Tenant role with a UUID primary key.
 *
 * The permission tables (tenant migration) use uuid primary keys,
 * matching every other model in the project, so the stock Spatie
 * model (auto-increment id) cannot be used as-is.
 */
class Role extends SpatieRole
{
    use HasUuids;

    protected $primaryKey = 'uuid';

    public $incrementing = false;

    protected $keyType = 'string';
}
