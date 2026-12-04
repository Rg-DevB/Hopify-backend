<?php

declare(strict_types=1);

use App\Modules\Clinical\Models\Consultation;
use App\Modules\Foundation\Models\Tenant;
use App\Modules\Foundation\Models\User;
use App\Modules\Hr\Models\Employee;
use App\Modules\Patient\Models\Patient;

uses()->group('clinical');

beforeEach(function () {
    $this->tenant = Tenant::factory()->create();
    $this->tenant->run(function () {
        $this->doctor = Employee::factory()->create(['role_type' => 'doctor', 'is_active' => true]);
        $this->user = User::factory()->create(['employee_uuid' => $this->doctor->uuid]);
        $this->user->givePermissionTo(['clinical.consultations.update', 'clinical.consultations.finalize']);
        $this->actingAs($this->user, 'sanctum');
    });
});

test('consultation can be updated', function () {
    $this->tenant->run(function () {
        $consultation = Consultation::create([
            'patient_uuid' => Patient::factory()->create()->uuid,
            'doctor_uuid' => $this->doctor->uuid,
            'consultation_date' => now()->toDateString(),
        ]);

        $this->putJson("/api/v1/consultations/{$consultation->uuid}", [
            'chief_complaint' => 'Persistent cough',
            'assessment' => 'Bronchitis',
            'plan' => 'Rest and antibiotics',
        ])
            ->assertStatus(200)
            ->assertJsonPath('data.chief_complaint', 'Persistent cough')
            ->assertJsonPath('data.assessment', 'Bronchitis')
            ->assertJsonPath('data.plan', 'Rest and antibiotics');

        $this->assertDatabaseHas('consultations', [
            'uuid' => $consultation->uuid,
            'assessment' => 'Bronchitis',
        ]);
    });
});

test('updating a missing consultation returns 404', function () {
    $this->tenant->run(function () {
        $this->putJson('/api/v1/consultations/00000000-0000-4000-8000-000000000000', [
            'assessment' => 'Nothing',
        ])->assertStatus(404);
    });
});
