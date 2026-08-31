<?php

namespace App\Http\Controllers;

use App\Models\Patiens;
use Illuminate\Http\Request;

class PatiensController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pendaftaran.pasien.index', [
            'title' => 'Informasi Pasien'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Patiens $patiens)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patiens $patiens)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patiens $patiens)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patiens $patiens)
    {
        //
    }
}
