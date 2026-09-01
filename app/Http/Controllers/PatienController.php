<?php

namespace App\Http\Controllers;

use App\Models\Patien;
use Illuminate\Http\Request;

class PatienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pendaftaran.index', [
            'title' => 'Informasi Pasien'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pendaftaran.create', [
            'title' => 'Pendaftaran Pasien Baru',
            'subtitle' => 'Manajemen Pasien'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|max:255',
                'nik' => 'required|min:16|max:16',
                'email' => 'nullable|email:dns|unique:patiens|max:255',
                'birth_date' => 'required',
                'gender' => 'required|max:2',
                'address' => 'required|max:255',
                'phone' => 'required|max:16',
                'blood_type' => 'required|max:16',
            ]
        );

        Patien::create($validated);

        return redirect('/pendaftaran')->with('success', 'Pasien baru telah ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patien $patiens)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patien $patiens)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patien $patiens)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patien $patiens)
    {
        //
    }
}
