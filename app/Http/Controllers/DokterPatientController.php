<?php

namespace App\Http\Controllers;

use App\Models\Registration;

class DokterPatientController extends Controller
{
    public function index()
    {
        $dotker = auth()->user()->dokter;
        $registration = $dotker->registration()
            ->with(['patient', 'medicalRecord'])
            ->whereDate('registration_date', today())
            ->where('status', '<>', 'belum_checkin')
            ->latest()
            ->get();

        return view('dokter.patient.index', [
            'title' => 'Pasien Hari Ini',
            'registrations' => $registration,
            'dotker' => $dotker
        ]);
    }

    public function periksa(Registration $registration)
    {
        $registration->update([
            'status' => 'diperiksa',
            'checkin_time' => now()
        ]);

        return redirect('pasien/' . $registration->uuid . '/rekammedis/create')
            ->with('success', 'Periksa dan isi rekam medis pasien');
    }
}
