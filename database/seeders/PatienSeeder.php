<?php

namespace Database\Seeders;

use App\Models\Patien;
use Illuminate\Database\Seeder;

class PatienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Patien::factory(50)->create();
    }
}
