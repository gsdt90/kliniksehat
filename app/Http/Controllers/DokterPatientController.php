<?php

namespace App\Http\Controllers;

use App\Models\Registration;

class DokterPatientController extends Controller
{
    public function index()
    {
        $dotker = auth()->user()->dokter;
        $registration = $dotker->registration()
            ->whereDate('registration_date', today())
            ->where('status', '<>', 'belum_checkin')
            ->get();
        return view('dokter.patient.index', [
            'title' => 'Pasien Hari Ini',
            'registrations' => $registration,
            'dotker' => $dotker
        ]);
    }

    public function view()
    {
        return view('dokter.patient.MedicalRecord', [
            'title' => 'Riwayat Rekam Medis',
        ]);
    }

    public function periksa(Registration $registration)
    {
        $registration->update([
            'status' => 'diperiksa',
            'checkin_time' => now()
        ]);

        return redirect('/pasien/rekammedis/' . $registration->patient->name)
            ->with('success', 'Periksa Pasien');
    }


    public function medical_records(string $name)
    {
        $registration = Registration::whereHas('patient', fn($query)
        =>  $query->where('name', $name))->firstOrFail();

        return view('dokter.patient.rekam-medis', [
            'title' => 'Isi Rekam Medis',
            'registration' => $registration
        ]);
    }
}
