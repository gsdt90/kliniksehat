<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::with('registrations')
            ->filter(request(['search']))->latest()
            ->paginate(8)->withQueryString();
        return view('registration.patient.history', [
            'title' => "Riwayat Pendaftaran",
            'patients' => $patients,
            'totalAll' => Patient::count()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $blood = ['A', 'B', 'AB', 'O'];
        return view('registration.patient.create', [
            'title' => "Halaman Pendafaran",
            'subtitle' => "Daftarkan Pasien Baru",
            'bloods' => $blood
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|max:255',
            'nik' => 'required|digits:16|unique:patients',
            'birth_date' => 'required|date',
            'gender' => 'required|max:5',
            'blood_type' => 'required|max:10',
            'phone' => 'required|max:16|unique:patients',
            'email' => 'nullable|unique:users|email:dns',
            'address' => 'required|string'
        ]);

        $validate['created_by'] = auth()->id();
        Patient::create($validate);

        return redirect('/dashboard')
            ->with('success', 'Berhasil mendaftarkan pasien baru!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        return view('registration.patient.view', [
            'title' => "Data Pasien - " . $patient->name,
            'patient' => $patient
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patient $patient)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient)
    {
        //
    }

    public function search(Request $request)
    {
        return Patient::filter($request->query('q'))->limit(10)->get();
    }
}
