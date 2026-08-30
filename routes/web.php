<?php

use App\Http\Controllers\DashboardUserController;
use App\Http\Controllers\DashboardDokterController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard.index', [
        'title' => 'Dashboard',
        'user' => User::get()
    ]);
});

Route::get('auth/login', function () {
    return view('auth.login.index', [
        'title' => 'Login'
    ]);
});

Route::resource('user', DashboardUserController::class);

Route::resource('dokter', DashboardDokterController::class)->except('show', 'destroy');
