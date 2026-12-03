<?php

declare(strict_types=1);

namespace App\Modules\Foundation\Actions;

use App\Modules\Foundation\Models\Tenant;
use App\Modules\Foundation\Models\User;
use App\Modules\Foundation\Resources\UserResource;

/**
 * Registers a new clinic: creates the tenant (which triggers
 * database creation, migrations and role/permission seeding
 * through the TenantCreated pipeline), attaches its domain,
 * then creates the first admin user inside the tenant and
 * issues an API token.
 */
class RegisterClinicAction
{
    /**
     * @return array{tenant: Tenant, user: array, token: string}
     */
    public function execute(array $data): array
    {
        $tenant = Tenant::create([
            'name' => $data['clinic_name'],
            'slug' => $data['slug'],
            'plan' => 'free',
            'is_active' => true,
        ]);

        $domain = $data['slug'] . '.' . config('tenancy.domain_suffix', 'localhost');
        $tenant->domains()->create(['domain' => $domain]);

        $result = $tenant->run(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'], // hashed by model cast
            ]);

            $user->assignRole('admin');

            return [
                // Resolve the resource inside the tenant context:
                // roles/permissions live in the tenant database and
                // cannot be loaded once tenancy has ended.
                'user' => (new UserResource($user))->resolve(),
                'token' => $user->createToken('api')->plainTextToken,
            ];
        });

        return [
            'tenant' => $tenant,
            'user' => $result['user'],
            'token' => $result['token'],
        ];
    }
}
