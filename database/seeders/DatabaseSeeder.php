<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(5)->create();

        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            PoliSeeder::class,
            DokterSeeder::class,
            ScheduleSeeder::class,
            // PatientSeeder::class
        ]);
    }
}
