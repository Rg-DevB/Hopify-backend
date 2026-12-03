<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Foundation\Models\Permission;
use App\Modules\Foundation\Models\Role;

/**
 * Seeds a freshly created tenant database.
 *
 * Permission tables live in the tenant database, so every new
 * tenant needs its own roles and permissions. This seeder is
 * wired into the TenantCreated pipeline (Jobs\SeedDatabase)
 * through config/tenancy.php `seeder_parameters`.
 */
class TenantSeeder extends Seeder
{
    /**
     * Roles referenced by the module policies.
     */
    private const ROLES = [
        'admin',
        'doctor',
        'nurse',
        'secretary',
        'receptionist',
        'pharmacist',
        'technician',
    ];

    public function run(): void
    {
        foreach (self::ROLES as $role) {
            Role::findOrCreate($role, 'web');
        }

        $this->call([
            ModulePermissionSeeder::class,
            ClinicalPermissionSeeder::class,
        ]);

        // Admin gets every permission, clinical included.
        Role::findByName('admin', 'web')
            ->givePermissionTo(Permission::all());

        Role::findByName('doctor', 'web')->givePermissionTo([
            'patients.view', 'patients.create', 'patients.update',
            'appointments.view', 'appointments.create', 'appointments.update', 'appointments.cancel',
            'schedules.view', 'schedules.create', 'schedules.update',
            'hospitalizations.view', 'hospitalizations.create', 'hospitalizations.update',
            'doctor_rounds.view', 'doctor_rounds.create', 'doctor_rounds.update',
        ]);

        Role::findByName('nurse', 'web')->givePermissionTo([
            'patients.view', 'patients.update',
            'appointments.view',
            'hospitalizations.view', 'hospitalizations.update',
            'nursing_notes.view', 'nursing_notes.create', 'nursing_notes.update',
            'doctor_rounds.view',
        ]);

        foreach (['secretary', 'receptionist'] as $frontDeskRole) {
            Role::findByName($frontDeskRole, 'web')->givePermissionTo([
                'patients.view', 'patients.create', 'patients.update',
                'appointments.view', 'appointments.create', 'appointments.update', 'appointments.cancel',
                'schedules.view',
            ]);
        }
    }
}
