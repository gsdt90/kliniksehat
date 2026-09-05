<?php

use App\Http\Controllers\DashboardDokterController;
use App\Http\Controllers\DashboardUserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RegistrationController;
use App\Models\Patient;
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

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.index', [
            'title' => 'Dashboard',
            'user' => User::get()
        ]);
    });
    Route::get('/pendaftaran/dashboard', function () {
        $patient = Patient::latest()->paginate(5);
        $newPatient = Patient::whereDate('created_at', today())->count();
        return view('pasien.index', [
            'title' => 'Halaman Pendaftaran',
            'patients' => $patient,
            'newPatients' => $newPatient,
        ]);
    });
    Route::resource('dashboard/user', DashboardUserController::class)
        ->except('show');
    Route::resource('dashboard/dokter', DashboardDokterController::class)
        ->except('show', 'destroy');
    Route::get('pendaftaran/pasien/daftar', [PatientController::class, 'create'])
        ->name('pendaftaran.pasien.create');
    Route::resource('pendaftaran/pasien', PatientController::class)
        ->except(['create']);

    Route::get('/pendaftaran/kunjungan/antrian', [RegistrationController::class, 'show']);
    Route::post('/pendaftaran/kunjungan/{name}', [RegistrationController::class, 'store'])
        ->name('pendaftaran.kunjungan.store');
    Route::get('/pendaftaran/kunjungan', [RegistrationController::class, 'index']);
    Route::get('/pendaftaran/kunjungan/{name}', [RegistrationController::class, 'create'])
        ->name('pendaftaran.kunjungan.create');
});
