<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $patient = null;

        if ($request->filled('search')) {
            $patient = Patient::filter(request(['search']))
                ->limit(10)->get();
        }

        return view('regist.index', [
            'title' => 'Daftar Kunjungan',
            'subtitle' => 'Buat Kunjungan Baru',
            'patients' => $patient
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($name)
    {
        $patient = Patient::where('name', $name)->firstOrFail();
        $poli = Poli::get();
        $dokter = Dokter::with('poli')->get();

        return view('regist.create', [
            'title' => 'Daftar Kunjungan',
            'subtitle' => 'Buat Kunjungan Baru',
            'patient' => $patient,
            'polis' => $poli,
            'dokters' => $dokter,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'patient_id' => 'required',
            'registration_date' => 'required|date',
        ]);

        dd($validate);
    }

    /**
     * Display the specified resource.
     */
    public function show(Registration $registration)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Registration $registration)
    {
        // 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Registration $registration)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Registration $registration)
    {
        //
    }
}
