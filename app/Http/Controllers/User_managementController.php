<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class User_managementController extends Controller
{
    // List User
    public function index()
    {
        $user_management = User::all();
        return view('User_management.index', compact('user_management'));
    }

    // Form Tambah
    public function create()
    {
        return view('User_management.create');
    }

    // Simpan User Baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('user_management.index')
            ->with('action', 'tambah');
    }

    // Form Edit
    public function edit($id)
    {
        $user_management = User::findOrFail($id);
        return view('User_management.edit', compact('user_management'));
    }

    // Update User
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required',
        ]);

        // Update data dasar
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        // Kalau password diisi baru, update
        if ($request->password) {
            $request->validate(['password' => 'min:6']);
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('user_management.index')
            ->with('action', 'edit');
    }

    // Hapus User
    public function destroy($id)
    {
        User::destroy($id);

        return redirect()->route('user_management.index')
            ->with('action', 'hapus');
    }
}
