<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\Registration;
use Carbon\Carbon;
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
            'patient_id' => 'required|max:5|unique:registrations',
            'poli_id' => 'required|max:5',
            'dokter_id' => 'required|max:5',
            'registration_date' => 'required|date',
            'registration_time' => 'required',
            'complaint' => 'required|string',
            'checkin_time' => 'nullable'
        ]);

        $today = Carbon::today();
        $lastQueue = Registration::whereDate('registration_date', $today)->max('queue_number');
        // kalau belum ada antrian hari ini
        $nextQueue = $lastQueue ? (int)$lastQueue + 1 : 1;
        // format queue number
        $queueNumber = 'A-' . str_pad($nextQueue, 3, '0', STR_PAD_LEFT);
        $validate['queue_number'] = $queueNumber;
        $validate['status'] = 'belum_checkin';
        $validate['created_by'] = auth()->id();

        dd($queueNumber);
        Registration::create($validate);

        return redirect('pendaftaran/dashboard')
            ->with('success', 'Kunjungan pasien telah terdaftar.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Registration $registration)
    {
        $registrations = $registration->latest()->get();
        return view('regist.antrian', [
            'title' => 'Antrian Hari Ini',
            'registrations' => $registrations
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
