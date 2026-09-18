<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Registration;

class PasienController extends Controller
{
    public function index()
    {
        $dokter = auth()->user()->dokter;
        $registration = $dokter->registration()
            ->whereDate('registration_date', today())
            ->where('status', '<>','belum_checkin')
            ->get();

        return view('dokter.patient', [
            'title' => 'Pasien Hari Ini',
            'registrations' => $registration
        ]);
    }
    public function periksa(Registration $registration)
    {
        $registration->update([
            'status' => 'diperiksa',
            'checkin_time' => now()
        ]);

        return redirect('/pasien/rekam-medis')->with('success', 'Periksa Pasien');
    }

    public function medical_records()
    {
        return view('dokter.rekam-medis', [
            'title' => 'Rekam Medis'
        ]);
    }
}
