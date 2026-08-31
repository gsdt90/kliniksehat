<?php

namespace Database\Factories;

use App\Models\Patiens;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patiens>
 */
class PatiensFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nik' => fake()->unique()->numerify('3#################'),
            'name' => fake()->name(),
            'birth_date' => fake()->dateTimeBetween('-80 years', '2 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['L', 'P']),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'blood_type' => fake()->randomElement(['A', 'B', 'O', 'AB', 'Tidak Tahu']),
        ];
    }
}
