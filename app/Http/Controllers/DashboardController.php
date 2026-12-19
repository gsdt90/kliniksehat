<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Poli;
use App\Models\Registration;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(Patient $patient)
    {
        $targetPoli = 3;
        $newPatient = Patient::whereDate('created_at', today())->count();
        $registration = Registration::where('registration_date', today())->latest()->paginate(5);
        $polis = Poli::filter(request(['poli']))->latest()->get()
            ->each(function ($poli) use ($targetPoli) {
                $poli->persen_hari_ini = $targetPoli > 0
                    ? min(100, (float) number_format(($poli->total_hari_ini / $targetPoli) * 100, 1, '.', ''))
                    : 0;
            });
        $total = fn($poli) => Registration::whereDate('registration_date', today())
            ->whereHas(
                'poli',
                fn($query) => $query->where('poli_name', $poli)
            )->count();

        return view('dashboard.index', [
            'title' => 'Dashboard',
            'user' => User::get(),
            'patients' => $patient->latest()->paginate(5),
            'registrations' => $registration,
            'newPatients' => $newPatient,
            'polis' => $polis,
            'total' => $total,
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
