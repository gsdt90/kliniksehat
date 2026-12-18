<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => fake()->uuid(),
            'nik' => fake()->unique()->numerify('31##########00##'),
            'name' => fake()->name(),
            'birth_date' => fake()->dateTimeBetween('-80 years', '2 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['L', 'P']),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'blood_type' => fake()->randomElement(['A', 'B', 'O', 'AB', 'Tidak Tahu']),
            'created_by' => User::class
        ];
    }
}
