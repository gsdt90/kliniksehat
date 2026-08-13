<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Role;
use App\Models\User;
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
            DokterSeeder::class
        ]);

        Dokter::factory(10)->recycle(
            [
                // Role::all(),
                Role::whereIn('id', [2, 3])->get(),
                User::all(),
            ]
        )->create();
    }
}
