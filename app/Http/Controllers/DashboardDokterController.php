<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Poli;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardDokterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected array $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public function index()
    {

        $days = $this->days;
        $today = $this->days[now()->dayOfWeek];
        $poli = Poli::get();
        $dokters = Dokter::get();
        $dokters->each(function ($dokter) use ($today) {
            $dokter->todaySchedule = $dokter->schedule
                ->where('day_of_week', $today)->first();
        });

        $dokters->each(function ($dokter) use ($days) {
            $scheduleByDay = [];
            foreach ($days as $day) {
                $scheduleByDay[$day] = $dokter->schedule->firstWhere('day_of_week', $day);
            }
            $dokter->scheduleByDay = $scheduleByDay;
        });

        return view('dashboard.dokter.index', [
            'title' => 'Manajemen Dokter',
            'today' => $today,
            'polis' => $poli,
            'dokters' => $dokters,
            'days' => $days,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // User dengan role dokter yang belum ada di table dokter
        $dokters = User::whereHas('role', fn($query)
        => $query->where('name', 'Dokter'))
            ->whereDoesntHave('dokter')
            ->get();
        $poli = Poli::get();

        return view('dashboard.dokter.create', [
            'title' => 'Manajemen Dokter',
            'subtitle' => 'Tambah Dokter Baru',
            'dokters' => $dokters,
            'days' => $this->days,
            'polis' => $poli
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'user_id' => ['required', 'unique:dokters', 'max:15'],
            'poli_id' => ['required', 'max:15'],
            'str_number' => ['required', 'unique:dokters', 'max:255'],
            'schedules' => ['required', 'array'],
            'schedules.*.day_of_week' => ['required'],
            'schedules.*.start_time' => ['required'],
            'schedules.*.end_time' => ['required'],

        ]);

        $dokter = Dokter::create([
            'user_id' => $validated['user_id'],
            'poli_id' => $validated['poli_id'],
            'str_number' => $validated['str_number'],
        ]);

        $dokter->schedule()
            ->createMany($validated['schedules']);

        return redirect('/manajemen/dokter')
            ->with('success', 'Berhasil menambahkan dokter!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dokter $dokter)
    {
        $poli = Poli::get();

        // Queri schedule berdasarkan id dokter yang dipilih
        $schedules = Schedule::whereHas('dokter', fn($query)
        => $query->where('dokter_id', $dokter->id))
            ->get();

        return view('dashboard.dokter.edit', [
            'title' => 'Manajemen Dokter',
            'subtitle' => 'Ubah Data Dokter',
            'dokter' => $dokter,
            'polis' => $poli,
            'days' => $this->days,
            'schedules' => $schedules
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dokter $dokter)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|unique:users,email,' . $dokter->user_id,
            'poli_id' => ['required', 'max:15'],
            'str_number' => [
                'required',
                'max:15',
                Rule::unique('dokters', 'str_number')->ignore($dokter->id)
            ],
            // 'str_number' => 'required|max:15|unique:dokters,str_number,' . $dokter->id,
            'schedules' => ['required', 'array'],
            'schedules.*.day_of_week' => ['required'],
            'schedules.*.start_time' => ['required'],
            'schedules.*.end_time' => ['required']
        ]);

        $dokter->user()
            ->where('id', $dokter->user_id)->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

        $dokter->where('id', $dokter->id)->update(
            [

                'poli_id' => $validated['poli_id'],
                'str_number' => $validated['str_number']
            ]
        );

        $dokter->schedule()
            ->delete($validated['schedules']);
        $dokter->schedule()
            ->createMany($validated['schedules']);

        return redirect('/manajemen/dokter')
            ->with('success', 'Berhasil memperbarui data Dokter!');
    }
}
