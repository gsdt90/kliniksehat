<?php

namespace Database\Seeders;

use App\Models\Patiens;
use Illuminate\Database\Seeder;

class PatiensSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Patiens::factory(50)->create();
    }
}
