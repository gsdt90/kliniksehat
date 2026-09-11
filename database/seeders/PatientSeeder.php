<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $admins = User::whereHas('role', fn($query)
        => $query->where('name', 'Administrator'))->get();

        foreach ($admins as $admin) {
            Patient::factory(10)->recycle([])->create(['created_by' => $admin]);
        }
    }
}
