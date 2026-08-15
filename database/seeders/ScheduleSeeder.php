<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Schedule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $DokterPraktik = Dokter::where('status_praktik', 'Praktik')->first();

        Schedule::factory(20)->recycle(Dokter::all())->create();
    }
}
