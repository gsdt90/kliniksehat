<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Poli;
use App\Models\Role;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DokterSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleDokter = Role::where('name', 'dokter')->first();
        $usersDokter = User::where('role_id', $roleDokter->id)->get();

        Dokter::factory($usersDokter->count())->recycle([
            $usersDokter,
            Poli::all(),
            Schedule::all()
        ])->create();
    }
}
