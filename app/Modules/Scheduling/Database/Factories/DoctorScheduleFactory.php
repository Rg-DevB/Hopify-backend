<?php

declare(strict_types=1);

namespace App\Modules\Scheduling\Database\Factories;

use App\Modules\Hr\Models\Employee;
use App\Modules\Scheduling\Models\DoctorSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DoctorSchedule>
 */
class DoctorScheduleFactory extends Factory
{
    protected $model = DoctorSchedule::class;

    public function definition(): array
    {
        return [
            'doctor_uuid' => Employee::factory()->doctor(),
            'day_of_week' => (string) $this->faker->numberBetween(0, 6),
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
            'is_active' => true,
        ];
    }
}
