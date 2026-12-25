<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardDokterController;
use App\Http\Controllers\DashboardUserController;
use App\Http\Controllers\DokterPatientController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\UserController;
use App\Models\MedicalRecord;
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
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/pendaftaran', [DashboardController::class, 'registration']);

    Route::prefix('pendaftaran')->group(function () {
        Route::get('pasien/daftar', [PatientController::class, 'create'])
            ->name('pasien.create');
        Route::resource('pasien', PatientController::class)
            ->except('create', 'destroy')
            ->parameters(['pasien' => 'patient']);


        Route::get('appointment', [RegistrationController::class, 'index'])
            ->name('appointment.index');
        Route::get('appointment/{patient}', [RegistrationController::class, 'create'])
            ->name('appointment.create');
        Route::post('appointment/{patient}', [RegistrationController::class, 'store'])
            ->name('appointment.store');
        Route::get('antrian', [RegistrationController::class, 'show'])
            ->name('appointment.show');
        Route::put('appointment/{registration}/checkin', [RegistrationController::class, 'checkin'])
            ->name('appointment.checkin');
    });
});

// Halaman Dokter
Route::middleware((['auth', 'role:Dokter']))->group(function () {
    Route::get('dokter/dashboard', function () {
        $user = auth()->user()->dokter;
        $patient = $user->registration()
            ->whereDate('registration_date', today())
            ->where('status', '<>', 'belum_checkin')
            ->latest()->get();

        return view('dokter.index', [
            'title' => 'Halaman Dokter',
            'user' => $user,
            'patients' => $patient
        ]);
    });

    Route::get('pasien/antrean/hari-ini', [DokterPatientController::class, 'index']);
    Route::put('pasien/{registration}/periksa', [DokterPatientController::class, 'periksa']);

    Route::get('pasien/rekammedis', function () {
        return view('dokter.medicalrecord.index', [
            'title' => 'Riwayat Rekam Medis',
            'medicalrecords' => MedicalRecord::latest()->paginate(10)->withQUeryString()
        ]);
    });

    Route::resource('pasien.rekammedis', MedicalRecordController::class)
        ->parameters(['pasien' => 'registration', 'rekammedis' => 'medicalRecord'])->shallow();
});

Route::resource('profile', UserController::class)
    ->parameters(['profile' => 'user'])->middleware('auth');
