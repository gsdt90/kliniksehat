<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Poli;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardDokterController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $poli = Poli::get();
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        return view('dashboard.dokter.index', [
            'title' => 'Manajemen Dokter',
            'dokters' => Dokter::latest()->get(),
            'today' => Carbon::now()->translatedFormat('l'),
            'polis' => $poli,
            'days' => $days
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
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
            'days' => $days,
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
            'str_number' => ['required', 'max:255'],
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

        $dokter->schedule()->createMany($validated['schedules']);

        // is valid...
        return redirect('/dokter')->with('success', 'Berhasil menambahkan dokter!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dokter $dokter)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dokter $dokter)
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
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
            'days' => $days,
            'schedules' => $schedules
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dokter $dokter)
    {
        $validated = $request->validate([
            'name' => 'required|max:255,' . $dokter->user_id,
            'email' => 'required|unique:users,email,' . $dokter->user_id,
            'poli_id' => ['required', 'max:15'],
            'str_number' => ['required', 'max:15'],
            'schedules' => ['required', 'array'],
            'schedules.*.day_of_week' => ['required'],
            'schedules.*.start_time' => ['required'],
            'schedules.*.end_time' => ['required']
        ]);

        $dokter->user()->where('id', $dokter->user_id)->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $dokter->where('id', $dokter->id)->update(
            [

                'poli_id' => $validated['poli_id'],
                'str_number' => $validated['str_number']
            ]
        );

        $dokter->schedule()->delete($validated['schedules']);
        $dokter->schedule()->createMany($validated['schedules']);

        return redirect('/dokter')->with('success', 'Berhasil memperbarui data Dokter!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dokter $dokter)
    {
        //
    }
}
