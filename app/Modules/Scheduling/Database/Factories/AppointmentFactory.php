<?php

declare(strict_types=1);

namespace App\Modules\Scheduling\Database\Factories;

use App\Modules\Hr\Models\Employee;
use App\Modules\Patient\Models\Patient;
use App\Modules\Scheduling\Models\Appointment;
use App\Shared\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('now', '+2 weeks');

        return [
            'patient_uuid' => Patient::factory(),
            'doctor_uuid' => Employee::factory()->doctor(),
            'start_time' => $start,
            'end_time' => (clone $start)->modify('+30 minutes'),
            'status' => AppointmentStatus::Pending->value,
            'type' => $this->faker->randomElement(['consultation', 'follow_up', 'checkup']),
            'reason' => $this->faker->sentence(),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AppointmentStatus::Pending->value,
        ]);
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AppointmentStatus::Confirmed->value,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AppointmentStatus::Completed->value,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AppointmentStatus::Cancelled->value,
        ]);
    }
}
