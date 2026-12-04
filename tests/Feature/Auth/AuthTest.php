<?php

declare(strict_types=1);

use App\Modules\Foundation\Models\Tenant;
use App\Modules\Foundation\Models\User;

uses()->group('auth');

test('a clinic can register and receives a token and admin user', function () {
    $response = $this->postJson('/api/v1/auth/register', [
        'clinic_name' => 'Clinique Test',
        'slug' => 'clinique-test',
        'name' => 'Admin Test',
        'email' => 'admin@clinique-test.local',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure(['token', 'token_type', 'user' => ['uuid', 'email', 'roles'], 'tenant' => ['id', 'slug', 'domain']])
        ->assertJsonPath('tenant.slug', 'clinique-test')
        ->assertJsonPath('tenant.domain', 'clinique-test.localhost')
        ->assertJsonPath('user.roles', ['admin']);
});

test('registration works with the database cache store (production config)', function () {
    // Regression: tenant databases must contain the cache/jobs tables,
    // otherwise the permission cache flush during seeding fails with
    // "relation cache does not exist" when CACHE_STORE=database.
    config(['cache.default' => 'database']);

    $response = $this->postJson('/api/v1/auth/register', [
        'clinic_name' => 'Clinique Cache',
        'slug' => 'clinique-cache',
        'name' => 'Admin Cache',
        'email' => 'admin@clinique-cache.local',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(201)->assertJsonStructure(['token']);
});

test('registration rejects a duplicate slug', function () {
    Tenant::factory()->create(['slug' => 'taken-slug']);

    $this->postJson('/api/v1/auth/register', [
        'clinic_name' => 'Autre Clinique',
        'slug' => 'taken-slug',
        'name' => 'Admin',
        'email' => 'a@b.local',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertStatus(422)->assertJsonValidationErrors(['slug']);
});

test('a tenant user can log in and receives a token', function () {
    $tenant = Tenant::factory()->create();

    $tenant->run(function () {
        User::factory()->create([
            'email' => 'doc@clinic.local',
            'password' => 'password123',
        ]);
    });

    $tenant->run(function () {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'doc@clinic.local',
            'password' => 'password123',
        ])->assertStatus(200)
            ->assertJsonStructure(['token', 'user' => ['uuid', 'email'], 'tenant' => ['id', 'slug']])
            ->assertJsonPath('user.email', 'doc@clinic.local');
    });
});

test('login rejects wrong credentials', function () {
    $tenant = Tenant::factory()->create();

    $tenant->run(function () {
        User::factory()->create([
            'email' => 'doc@clinic.local',
            'password' => 'password123',
        ]);
    });

    $tenant->run(function () {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'doc@clinic.local',
            'password' => 'wrong-password',
        ])->assertStatus(422)->assertJsonValidationErrors(['email']);
    });
});

test('me returns the authenticated user and logout revokes the token', function () {
    $tenant = Tenant::factory()->create();

    $token = $tenant->run(function () {
        $user = User::factory()->create(['email' => 'me@clinic.local']);
        $user->assignRole('doctor');

        return $user->createToken('api')->plainTextToken;
    });

    $tenant->run(function () use ($token) {
        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertStatus(200)
            ->assertJsonPath('user.email', 'me@clinic.local')
            ->assertJsonPath('user.roles', ['doctor']);

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertStatus(200);

        // Token is revoked: me must now be rejected. Forget the
        // cached guard user first: within one test the app (and
        // its guard) is shared across requests.
        $this->app['auth']->forgetGuards();

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertStatus(401);
    });
});
