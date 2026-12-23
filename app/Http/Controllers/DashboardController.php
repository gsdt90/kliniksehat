<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\Registration;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(Patient $patient)
    {
        $newPatient = Patient::whereDate('created_at', today())->count();
        $registration = Registration::where('registration_date', today())->latest()->paginate(5);
        $polis = Poli::filter(request(['poli']))->withCount(['registration as total_today' =>
        fn($query) => $query->whereDate('registration_date', today())])
            ->orderByDesc('total_today')->get();
        $maxTotal = $polis->max('total_today') ?: 1;
        $dokter = Dokter::whereHas(
            'schedule',
            fn($query) => $query->where('day_of_week', today()->dayName)
        )->count();

        return view('registration.index', [
            'title' => 'Dashboard',
            'user' => User::get(),
            'patients' => $patient->latest()->paginate(5),
            'registrations' => $registration,
            'newPatients' => $newPatient,
            'dokters' => $dokter,
            'polis' => $polis,
            'maxTotal' => $maxTotal
        ]);
    }

    public function registration(Patient $patient)
    {
        $newPatient = $patient->whereDate('created_at', today())->count();
        $registration = Registration::where('registration_date', today())->latest()->paginate(5);

        return view('registration.index', [
            'title' => 'Halaman Pendaftaran',
            'patients' => $patient->latest()->paginate(5),
            'registrations' => $registration,
            'newPatients' => $newPatient,
        ]);
    }
}
