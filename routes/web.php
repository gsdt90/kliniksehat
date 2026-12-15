<?php

use App\Http\Controllers\DashboardDokterController;
use App\Http\Controllers\DashboardUserController;
// use App\Http\Controllers\DokterPatientController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegistrationController;
use App\Models\Patient;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/auth/login');
});
Route::get('/auth/login', [LoginController::class, 'index'])
    ->middleware('guest');
Route::post('/auth/login', [LoginController::class, 'authenticate'])
    ->name('login');
Route::post('/auth/logout', [LoginController::class, 'logout']);

Route::middleware(['auth', 'role:Administrator'])->group(function () {
    Route::resource('manajemen/user', DashboardUserController::class)
        ->except('show');
    Route::resource('manajemen/dokter', DashboardDokterController::class)
        ->except('show', 'destroy');
});
// Halaman Staf Admin
Route::middleware((['auth', 'role:Staff Admin']))->group(function () {
    Route::get('/dashboard', function () {
        $patient = Patient::latest()->paginate(5);
        $newPatient = Patient::whereDate('created_at', today())->count();
        $registration = Registration::where('registration_date', today())->latest()->paginate(5);

        return view('dashboard.index', [
            'title' => 'Dashboard',
            'user' => User::get(),
            'patients' => $patient,
            'registrations' => $registration,
            'newPatients' => $newPatient,
        ]);
    });
    Route::get('/dashboard/pendaftaran', function () {
        $patient = Patient::latest()->paginate(5);
        $newPatient = Patient::whereDate('created_at', today())->count();
        $registration = Registration::where('registration_date', today())->latest()->paginate(5);

        return view('registration.index', [
            'title' => 'Halaman Pendaftaran',
            'patients' => $patient,
            'registrations' => $registration,
            'newPatients' => $newPatient,
        ]);
    });
    Route::get('pendaftaran/pasien/daftar', [PatientController::class, 'create'])
        ->name('pendaftaran.pasien.create');
    Route::resource('pendaftaran/pasien', PatientController::class)
        ->except(['create']);
    // Route::resource('pendaftaran/kunjungan', RegistrationController::class);

    Route::get('/pendaftaran/appointment', [RegistrationController::class, 'index']);
    Route::get('/pendaftaran/appointment/antrian', [RegistrationController::class, 'show']);
    Route::put('/pendaftaran/appointment/{registration:id}/checkin', [RegistrationController::class, 'checkin'])
        ->name('pendaftaran.appointment.checkin');
    Route::get('/pendaftaran/appointment/{registration}', [RegistrationController::class, 'create'])
        ->name('pendaftaran.appointment.create');
    Route::post('/pendaftaran/appointment/{registration}', [RegistrationController::class, 'store'])
        ->name('pendaftaran.appointment.store');
});
// Halaman Dokter
Route::middleware((['auth', 'role:Dokter']))->group(function () {
    Route::get('dokter/dashboard', function () {
        return view('dokter.index', [
            'title' => 'Halaman Dokter',
            'user' => User::get()
        ]);
    });

    Route::get('pasien/hari-ini', function () {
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
    });
    Route::put('pasien/{registration:id}/periksa', function (Registration $registration) {
        $registration->update([
            'status' => 'diperiksa',
            'checkin_time' => now()
        ]);

        return redirect('/pasien/rekammedis/' . $registration->patient->name . '/create')
            ->with('success', 'Periksa Pasien');
    });

    Route::get('/pasien/rekammedis/{patient}/create', function (string $name) {
        $registration = Registration::whereHas('patient', fn($query)
        =>  $query->where('name', $name))->firstOrFail();

        return view('dokter.patient.rekam-medis', [
            'title' => 'Isi Rekam Medis',
            'registration' => $registration
        ]);
    });
    Route::get('/pasien/rekammedis', function () {
        return view('dokter.patient.MedicalRecord', [
            'title' => 'Riwayat Rekam Medis',
        ]);
    });


    // Route::get('/pasien', [DokterPatientController::class, 'index']);
});
