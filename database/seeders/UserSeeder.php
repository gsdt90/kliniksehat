<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        User::factory()->create([
            'name' => 'Admin Sehat',
            'nip' => '00100115',
            'username' => 'admin',
            'email' => 'admin@kliniksehat.dev',
            'role_id' => 1,
            'email_verified_at' => now(),
            'password' => Hash::make('superadmin'),
            'remember_token' => Str::random(10),
        ]);
        User::factory()->create([
            'name' => 'dr. Kinar Yumna A',
            'nip' => '00100120',
            'username' => 'dr.yumna',
            'email' => 'dr.kinar@kliniksehat.dev',
            'role_id' => 2,
            'email_verified_at' => now(),
            'password' => Hash::make('dokteryumna'),
            'remember_token' => Str::random(10),
        ]);

        $roleDokter = Role::where('name', 'Dokter')->first();
        $roleOthers = Role::where('name', '!=', 'Dokter')->get();
        // User dengan role lain
        User::factory(5)->recycle($roleOthers)->create();
        // User dengan role Dokter
        User::factory(5)->recycle($roleDokter)->create();

        /* User::factory(6)
            ->sequence(
                ['role_id' => 2],
            )
            ->create(); */
    }
}
