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

        return view('registration.appointment.index', [
            'title' => 'Daftar Kunjungan Baru',
            'subtitle' => 'Cari Pasien Terdaftar',
            'patients' => $patient,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(string $name)
    {
        $patient = Patient::where('name', $name)
            ->firstOrFail();
        $poli = Poli::get();

        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $today = $days[now()->dayOfWeek];
        $dokter = Dokter::get()->each(function ($dokter) use ($today) {
            $dokter->todaySchedule = $dokter->schedule
                ->where('day_of_week', $today)->first();
        });
        $registration = Registration::whereHas('patient', function ($query) use ($patient) {
            $query->where('name', $patient->name);
        })->get();


        return view('registration.appointment.daftar', [
            'title' => 'Daftar Kunjungan',
            'subtitle' => 'Buat Kunjungan Baru',
            'patient' => $patient,
            'polis' => $poli,
            'registrations' => $registration,
            'dokters' => $dokter,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $today = Carbon::today();
        // Jika pasien sudah daftar kunjungan
        $sudahTerdaftar = Registration::where('patient_id', $request->patient_id)
            ->where('poli_id', $request->poli_id)
            ->whereDate('registration_date', $today)->exists();

        if ($sudahTerdaftar) {
            return back()
                ->with('error', 'Pasien sudah terdaftar hari ini.');
        }

        $validate = $request->validate([
            'patient_id' => 'required|max:5',
            'poli_id' => 'required|max:5',
            'dokter_id' => 'required|max:5',
            'registration_date' => 'required|date',
            'registration_time' => 'required',
            'complaint' => 'required|string',
        ]);

        // Nomor antrian
        $lastQueue = Registration::where('poli_id', $validate['poli_id'])
            ->whereDate('registration_date', $today)
            ->lockForUpdate()
            ->max('queue_number');
        // kalau belum ada antrian hari ini
        $nextQueue = $lastQueue ? (int) $lastQueue + 1 : 1;

        $validate['queue_number'] = $nextQueue;
        $validate['status'] = 'belum_checkin';
        $validate['created_by'] = auth()->id();

        Registration::create($validate);

        return redirect('pendaftaran/appointment/antrian')
            ->with('success', 'Kunjungan pasien telah terdaftar.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Registration $registration)
    {
        $registrations = $registration->where('registration_date', today())
            ->latest()->get();

        return view('registration.appointment.antrian', [
            'title' => 'Antrian Hari Ini',
            'registrations' => $registrations
        ]);
    }

    public function checkin(Registration $registration)
    {
        $registration->update([
            'status' => 'menunggu',
            'checkin_time' => now()
        ]);

        return back()->with('success', 'Check-in berhasil');
    }
}
