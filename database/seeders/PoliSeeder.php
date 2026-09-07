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
        Poli::create(
            [
                'poli_name' => 'Umum',
                'prefix' => 'A'
            ]
        );
        Poli::create([
            'poli_name' => 'Anak',
            'prefix' => 'N'
        ]);
        Poli::create(
            [
                'poli_name' => 'Gigi',
                'prefix' => 'G'
            ]
        );
    }
}
