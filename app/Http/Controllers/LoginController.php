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
        $credentials = $request->validate([
            'email' => 'required|email:dns',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials, $request->remember)) {

            $request->session()->regenerate();
            return redirect()->intended('dashboard')
                ->with('success', 'Selamat Datang Kembali ' . Auth::user()->name);
        }

        return back()
            ->with('error', 'Login Gagal! Email atau Password tidak ditemukan!');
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
