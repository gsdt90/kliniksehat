<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class
        ]);

        // User::factory(10)->create();
        User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin Sehat',
            'email' => 'admin@kliniksehat.dev',
            'role_id' => 1,
            // 'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
        ]);
    }
}
