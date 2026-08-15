<?php

use App\Http\Controllers\DokterController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'title' => 'Dashboard',
        'user' => User::all()
    ]);
});

Route::get('/dokter', [DokterController::class, 'index']);

Route::get('/user', [UserController::class, 'index']);
