<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class LoginController extends Controller
{
    // create
    public function create(): View
    {
        return view('auth.login.index', [
            'title' => 'Login'
        ]);
    }
}
