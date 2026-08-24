<?php

namespace Database\Factories;

use App\Models\Dokter;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dokter>
 */
class DokterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'poli_id' => Poli::factory(),
            'str_number' => fake()->numerify('STR-#####-#####'),
            // 'status_praktik' => fake()->randomElement(['Praktik', 'Cuti']),
        ];
    }
}
