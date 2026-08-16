<?php

namespace Database\Factories;

use App\Models\Dokter;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Schedule>
 */
class ScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'dokter_id' => Dokter::factory(),
            // 'day_of_week' => fake()->dayOfWeek(),
            'day_of_week' => fake()->randomElement(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']),
            'start_time' => fake()->dateTimeBetween('08:00:00', '21:30:00')->format('H:i'),
            'end_time' => fake()->dateTimeBetween('08:00:00', '21:30:00')->format('H:i')
        ];
    }
}
