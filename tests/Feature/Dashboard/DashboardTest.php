<?php

declare(strict_types=1);

use App\Modules\Foundation\Models\Tenant;
use App\Modules\Foundation\Models\User;
use App\Modules\Hospitalization\Models\Bed;
use App\Modules\Scheduling\Models\Appointment;

uses()->group('dashboard');

beforeEach(function () {
    $this->tenant = Tenant::factory()->create();
    $this->tenant->run(function () {
        $this->user = User::factory()->create();
        $this->actingAs($this->user, 'sanctum');
    });
});

test('kpis reflect tenant data', function () {
    $this->tenant->run(function () {
        Bed::factory()->count(4)->create(['status' => 'available']);
        Bed::factory()->create(['status' => 'occupied']);
        Appointment::factory()->count(2)->create([
            'start_time' => now()->setTime(10, 0),
            'end_time' => now()->setTime(10, 30),
            'status' => 'confirmed',
        ]);

        $this->getJson('/api/v1/dashboard/kpis')
            ->assertStatus(200)
            ->assertJsonPath('data.bed_occupancy_rate', 20)
            ->assertJsonPath('data.appointments_today.total', 2)
            ->assertJsonPath('data.appointments_today.confirmed', 2);
    });
});

test('all dashboard endpoints respond', function () {
    $this->tenant->run(function () {
        foreach (['beds', 'appointments/today', 'alerts', 'clinical', 'pharmacy', 'finance', 'hr', 'charts', 'feed'] as $endpoint) {
            $this->getJson("/api/v1/dashboard/{$endpoint}")
                ->assertStatus(200)
                ->assertJsonStructure(['data']);
        }
    });
});

test('dashboard requires authentication', function () {
    $this->tenant->run(function () {
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/v1/dashboard/kpis')->assertStatus(401);
    });
});

test('audit logs endpoint responds for authenticated users', function () {
    $this->tenant->run(function () {
        $this->getJson('/api/v1/audit-logs')
            ->assertStatus(200)
            ->assertJsonStructure(['data']);
    });
});
