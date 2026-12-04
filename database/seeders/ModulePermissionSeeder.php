<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Foundation\Models\Permission;
use App\Modules\Foundation\Models\Role;

/**
 * Permissions used by the module policies (Patient, Scheduling,
 * Hospitalization, Hr, Foundation, Pharmacy, Billing).
 *
 * Clinical permissions live in ClinicalPermissionSeeder.
 * Run inside a tenant context, e.g.:
 *   $tenant->run(fn () => (new ModulePermissionSeeder)->run());
 */
class ModulePermissionSeeder extends Seeder
{
    public static function permissions(): array
    {
        return [
            'patients.view', 'patients.create', 'patients.update', 'patients.delete',
            'appointments.view', 'appointments.create', 'appointments.update', 'appointments.delete', 'appointments.cancel',
            'schedules.view', 'schedules.create', 'schedules.update', 'schedules.delete',
            'rooms.view', 'rooms.create', 'rooms.update', 'rooms.delete',
            'beds.view', 'beds.create', 'beds.update', 'beds.delete',
            'hospitalizations.view', 'hospitalizations.create', 'hospitalizations.update', 'hospitalizations.delete',
            'nursing_notes.view', 'nursing_notes.create', 'nursing_notes.update', 'nursing_notes.delete',
            'doctor_rounds.view', 'doctor_rounds.create', 'doctor_rounds.update', 'doctor_rounds.delete',
            'employees.view', 'employees.create', 'employees.update', 'employees.delete',
            'shifts.view', 'shifts.create', 'shifts.update', 'shifts.delete',
            'leave_requests.view', 'leave_requests.create', 'leave_requests.update', 'leave_requests.delete', 'leave_requests.approve',
            'departments.view', 'departments.create', 'departments.update', 'departments.delete',
            'pharmacy.view', 'pharmacy.create', 'pharmacy.update', 'pharmacy.delete',
            'invoices.view', 'invoices.create', 'invoices.update', 'invoices.delete',
            'tariffs.view', 'tariffs.create', 'tariffs.update', 'tariffs.delete',
            'payments.view', 'payments.create', 'payments.update', 'payments.delete',
            'insurance_claims.view', 'insurance_claims.create', 'insurance_claims.update', 'insurance_claims.delete',
        ];
    }

    public function run(): void
    {
        foreach (self::permissions() as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $admin = Role::query()
            ->where('name', 'admin')
            ->where('guard_name', 'web')
            ->first();

        if ($admin) {
            $admin->givePermissionTo(self::permissions());
        }
    }
}
