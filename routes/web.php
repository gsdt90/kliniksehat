<?php

use App\Http\Controllers\DashboardUserController;
use App\Http\Controllers\DashboardDokterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PatiensController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/auth/login');
});

Route::get('auth/login', [LoginController::class, 'index'])->middleware('guest');

Route::post('auth/login', [LoginController::class, 'authenticate'])->name('login');
Route::post('auth/logout', [LoginController::class, 'logout']);


Route::get('/dashboard', function () {
    return view('dashboard.index', [
        'title' => 'Dashboard',
        'user' => User::get()
    ]);
})->middleware('auth');

Route::resource('dashboard/user', DashboardUserController::class)->except('show')->middleware('auth');

Route::resource('dashboard/dokter', DashboardDokterController::class)->except('show', 'destroy')->middleware('auth');

Route::get('/pendaftaran/dashboard', function () {
    return view('pendaftaran.index', [
        'title' => 'Halaman Pendaftaran',
    ]);
})->middleware('auth');

Route::resource('pendaftaran', PatiensController::class)->middleware('auth');
