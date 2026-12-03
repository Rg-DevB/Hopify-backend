<?php

declare(strict_types=1);

namespace App\Modules\Hr\Database\Factories;

use App\Modules\Foundation\Models\Department;
use App\Modules\Hr\Models\Employee;
use App\Shared\Enums\EmployeeRoleType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        return [
            'department_uuid' => Department::factory(),
            'employee_number' => 'EMP-' . $this->faker->unique()->numberBetween(1000, 99999),
            'fname' => $this->faker->firstName(),
            'lname' => $this->faker->lastName(),
            'role_type' => $this->faker->randomElement(array_column(EmployeeRoleType::cases(), 'value')),
            'specialization' => $this->faker->optional()->word(),
            'license_number' => $this->faker->optional()->numerify('LIC-#####'),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'dob' => $this->faker->dateTimeBetween('-60 years', '-22 years')->format('Y-m-d'),
            'hire_date' => $this->faker->dateTimeBetween('-10 years', 'now')->format('Y-m-d'),
            'is_active' => true,
        ];
    }

    public function doctor(): static
    {
        return $this->state(fn (array $attributes) => [
            'role_type' => EmployeeRoleType::Doctor->value,
        ]);
    }

    public function nurse(): static
    {
        return $this->state(fn (array $attributes) => [
            'role_type' => EmployeeRoleType::Nurse->value,
        ]);
    }
}
