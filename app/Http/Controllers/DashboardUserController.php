<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role = Role::all();
        $user = User::filter(request(['search', 'role']))->latest()
            ->paginate(6)->withQueryString();
        $total = fn($role) => User::whereHas(
            'role',
            fn($query) => $query->where('name', $role)
        )->count();

        return view('dashboard.user.index', [
            'title' => 'Manajemen User',
            'subtitle' => 'Tambah User Baru',
            'roles' => $role,
            'users' => $user,
            'totalAll' => User::count(),
            'totalAdmin' => $total('Administrator'),
            'totalStaff' => $total('Staff Admin'),
            'totalDokter' => $total('Dokter')
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $role = Role::get();
        return view('dashboard.user.create', [
            'title' => 'Manajemen User',
            'subtitle' => 'Tambah User Baru',
            'roles' => $role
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
                'username' => 'required|unique:users|max:255',
                'email' => 'required|unique:users|email:dns|max:255',
                'role_id' => 'required',
                'password' => 'required|confirmed|min:5|max:50'
            ]
        );

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        $request->session()->flash('success', 'Berhasil menabahkan user baru!');

        return redirect('manajemen/user');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
        $role = Role::get();
        return view('dashboard.user.edit', [
            'title' => 'Manajemen User',
            'subtitle' => 'Edit User',
            'roles' => $role,
            'user' => $user
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, user $user)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'role_id' => 'required',
            // Jika username tidak diganti maka akan tetap lolos, 
            // tapi jika username sama maka akan divalidasi
            'username' => 'required|unique:users,username,' . $user->id,
            'email' => 'required|unique:users,email,' . $user->id,
        ]);

        $user->where('id', $user->id)->update($validated);

        return redirect('/manajemen/user')->with('success', 'Berhasil memperbarui data User!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->destroy($user->id);

        return redirect('/manajemen/user')->with('success', 'Akun Berhasil di Hapus!');
    }
}
