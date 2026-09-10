<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function index(): View
    {
        return view('auth.login.index', [
            'title' => 'Login'
        ]);
    }

    /**
     * Handle an authentication attempt.
     */

    public function authenticate(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        $login = $request->input('login');
        $password = $request->input('password');
        $loginField = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email' : (is_numeric($login)
                ? 'nip' : 'username');

        $credentials = [
            $loginField => $login,
            'password' => $password
        ];


        if (Auth::attempt($credentials, $request->remember)) {
            $user = Auth::user();
            $request->session()->regenerate();
            if ($user->role->name === 'Administrator') {
                return redirect()->intended('dashboard')
                    ->with('success', 'Selamat Datang Kembali ' . $user->name);
            } elseif ($user->role->name === 'Staff Admin') {
                return redirect()->intended('dashboard/pendaftaran')
                    ->with('success', 'Selamat Datang Kembali ' . $user->name);
            } elseif ($user->role->name === 'Dokter') {
                return redirect()->intended('dashboard/dokter')
                    ->with('success', 'Selamat Datang Kembali ' . $user->name);
            }
        }

        return back()
            ->with('error', 'Login Gagal! Akun tidak ditemukan!');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('auth/login')
            ->with('success', 'Terima Kasih, Anda logout!');
    }
}
