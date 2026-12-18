<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Registration;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(MedicalRecord $medicalRecord, Registration $registration)
    {
        $record = $medicalRecord->where('id', $registration->id)->firstOrFail();
        $user = auth()->user();

        if ($user->role->name === 'Dokter') {
            abort_unless($record->dokter_id === $user->dokter->id, 403);
        }

        return view('dokter.medicalrecord.view', [
            'title' => 'Rekam Medis - ' . $record->record_number,
            'record' => $record,
            'registration' => $registration
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Registration $registration)
    {
        return view('dokter.medicalrecord.create', [
            'title' => 'Isi Rekam Medis',
            'registration' => $registration
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Registration $registration)
    {
        $validate = $request->validate([
            'diagnose' => 'required|string|max:255',
            'prescription' => 'required|string|max:255',
            'note' => 'nullable|string|max:255'
        ]);

        $validate['patient_id'] = $registration->patient->id;
        $validate['dokter_id'] = auth()->user()->dokter->id;
        $validate['registration_id'] = $registration->id;
        $validate['record_number'] = 'RM-' . now()->format('ymd') . '-' . str_pad($registration->id, 4, '0', STR_PAD_LEFT);

        MedicalRecord::create($validate);

        $registration->update(['status' => 'selesai periksa']);

        return redirect('/pasien/antrean/hari-ini')
            ->with('success', 'Rekam medis sudah disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(MedicalRecord $medicalRecord)
    {
        $user = auth()->user();

        if ($user->role->name === 'Dokter') {
            abort_unless($medicalRecord->dokter->poli_id === $user->dokter->poli_id, 403);
        }

        return view('dokter.medicalrecord.view', [
            'title' => 'Rekam Medis - ' . $medicalRecord->record_number,
            'record' => $medicalRecord,
        ]);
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
