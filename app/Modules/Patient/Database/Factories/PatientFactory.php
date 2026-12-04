<?php

declare(strict_types=1);

namespace App\Modules\Patient\Database\Factories;

use App\Modules\Patient\Models\Patient;
use App\Shared\Enums\BloodType;
use App\Shared\Enums\Gender;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        return [
            'mrn' => 'PAT-' . date('Ym') . '-' . strtoupper(Str::random(4)),
            'fname' => $this->faker->firstName(),
            'lname' => $this->faker->lastName(),
            'dob' => $this->faker->dateTimeBetween('-80 years', '-1 years')->format('Y-m-d'),
            'gender' => $this->faker->randomElement(array_column(Gender::cases(), 'value')),
            'blood_type' => $this->faker->randomElement(array_column(BloodType::cases(), 'value')),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'city' => $this->faker->city(),
            'nationality' => $this->faker->country(),
            'is_deceased' => false,
        ];
    }

    public function deceased(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_deceased' => true,
            'deceased_at' => now(),
        ]);
    }
}
