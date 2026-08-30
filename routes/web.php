<?php

use App\Http\Controllers\DashboardUserController;
use App\Http\Controllers\DashboardDokterController;
use App\Http\Controllers\LoginController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/auth/login');
});

Route::get('/dashboard', function () {
    return view('dashboard.index', [
        'title' => 'Dashboard',
        'user' => User::get()
    ]);
});

Route::get('auth/login', [LoginController::class, 'create']);

Route::resource('user', DashboardUserController::class);

Route::resource('dokter', DashboardDokterController::class)->except('show', 'destroy');
