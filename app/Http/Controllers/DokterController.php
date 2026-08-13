<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DokterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dokter', [
            'title' => 'Halaman Dokter',
            'dokters' => [
                ['nama_dokter' => [
                    'dr. Budi Santoso',
                    'drg. Maya Putri',
                    'dr. Rudi Hartono',
                    'dr. Siska Wardhani',
                    'dr. Taufik Aditya'
                ]],
                ['spesialis' => [
                    'Dokter Umum',
                    'Dokter Gigi',
                    'Dokter Anak',
                    'Dokter Kulit & Kelamin'
                ]]
            ]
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
