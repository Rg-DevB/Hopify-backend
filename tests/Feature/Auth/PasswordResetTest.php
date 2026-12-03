<?php

declare(strict_types=1);

use App\Modules\Foundation\Models\Tenant;
use App\Modules\Foundation\Models\User;
use App\Modules\Foundation\Notifications\ResetPasswordNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

uses()->group('auth');

test('forgot password sends a reset notification and stays generic', function () {
    Notification::fake();
    $tenant = Tenant::factory()->create();

    $tenant->run(function () {
        $user = User::factory()->create(['email' => 'reset@clinic.local']);

        $this->postJson('/api/v1/auth/forgot-password', ['email' => 'reset@clinic.local'])
            ->assertStatus(200)
            ->assertJsonPath('message', 'If an account exists for this email, a password reset link has been sent.');

        Notification::assertSentTo($user, ResetPasswordNotification::class);

        // Unknown email: same generic answer, no notification.
        $this->postJson('/api/v1/auth/forgot-password', ['email' => 'nobody@clinic.local'])
            ->assertStatus(200);
        Notification::assertSentTimes(ResetPasswordNotification::class, 1);
    });
});

test('password can be reset with the emailed token and revokes api tokens', function () {
    $tenant = Tenant::factory()->create();

    $tenant->run(function () {
        $user = User::factory()->create([
            'email' => 'reset@clinic.local',
            'password' => 'old-password-1',
        ]);
        $apiToken = $user->createToken('api')->plainTextToken;

        $token = Password::createToken($user);

        $this->postJson('/api/v1/auth/reset-password', [
            'email' => 'reset@clinic.local',
            'token' => $token,
            'password' => 'new-password-2',
            'password_confirmation' => 'new-password-2',
        ])->assertStatus(200);

        expect(Hash::check('new-password-2', $user->fresh()->password))->toBeTrue()
            ->and(DB::table('personal_access_tokens')->count())->toBe(0);

        // Old API token no longer works.
        $this->app['auth']->forgetGuards();
        $this->withToken($apiToken)->getJson('/api/v1/auth/me')->assertStatus(401);
    });
});

test('reset rejects an invalid token', function () {
    $tenant = Tenant::factory()->create();

    $tenant->run(function () {
        User::factory()->create(['email' => 'reset@clinic.local']);

        $this->postJson('/api/v1/auth/reset-password', [
            'email' => 'reset@clinic.local',
            'token' => 'invalid-token',
            'password' => 'new-password-2',
            'password_confirmation' => 'new-password-2',
        ])->assertStatus(422);
    });
});
