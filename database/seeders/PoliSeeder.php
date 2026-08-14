<?php

namespace Database\Seeders;

use App\Models\Poli;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PoliSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Poli::create(['poli_name' => 'Umum']);
        Poli::create(['poli_name' => 'Anak']);
        Poli::create(['poli_name' => 'Gigi']);
    }
}
