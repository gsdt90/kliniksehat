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
        return view('dashboard.user.index', [
            'title' => 'Manajemen User',
            'subtitle' => 'Tambah User Baru',
            'users' => User::paginate(6),
            'roles' => $role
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
                'password' => 'required|min:5|max:255'
            ]
        );

        $validated['password'] = Hash::make($validated['password']);


        User::create($validated);

        $request->session()->flash('success', 'Berhasil Menambahkan User Baru!');

        return redirect('user');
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
        //
        $rules = ([
            'name' => 'required|max:255',
            'role_id' => 'required',
        ]);

        // $rules['username'] = 'required|unique:users, username,' . $user->id;
        // $rules['email'] = 'required|unique:users, email,' . $user->id;

        if ($request->username != $user->username) {
            $rules['username'] = 'required|unique:users';
        }

        if ($request->email != $user->email) {
            $rules['email'] = 'required|unique:users';
        }

        $validated = $request->validate($rules);

        User::where('id', $user->id)->update($validated);

        return redirect('/user')->with('success', 'Berhasil mengupdate user!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        User::destroy($user->id);

        return redirect('/user')->with('success', 'Akun Berhasil di Hapus!');
    }
}
