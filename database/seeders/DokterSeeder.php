<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Poli;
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

        // User dengan role dokter yang belum punya baris di table dokter
        $usersDokters = User::whereHas('role', fn($query)
        => $query->where('name', 'Dokter'))
            ->whereDoesntHave('Dokter')
            ->get();

        /* // Pengkondisian jika user belum dokter
        if ($usersDokter->isEmpty()) {
            // Tidak ada yang di-seed
            return;
        }

        Dokter::factory($usersDokter->count())->recycle([
            $usersDokter,
            Poli::all(),
            Schedule::all()
        ])->create(); */

        // Cara foreach supaya kemungkinan ada baris "sisa" di tabel dokters dari run sebelumnya yang bentrok
        foreach ($usersDokters as $user) {
            Dokter::factory()->recycle([
                Poli::all(),
                Schedule::all()
            ])->create([
                'user_id' => $user->id,
            ]);
        }
    }
}
