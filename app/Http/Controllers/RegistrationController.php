<?php

namespace App\Http\Controllers;

use App\Models\Patient;
// use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index()
    {
        $patients = Patient::filter(request(['search']))->limit(10)->get(['id', 'name', 'nik']);
        return view('regist.index', [
            'title' => 'Daftar Kunjungan',
            'subtitle' => 'Buat Kunjungan Baru',
            'patients' => $patients
        ]);
    }
    public function create()
    {
        $patients = Patient::filter(request(['search']))->limit(10)->first(['id', 'name', 'nik']);
        return view('regist.create', [
            'title' => 'Daftar Kunjungan',
            'subtitle' => 'Buat Kunjungan Baru',
            'patients' => $patients
        ]);
    }
}
