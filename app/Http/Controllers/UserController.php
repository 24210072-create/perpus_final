<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // daftar pengguna (hanya admin)
    public function index()
    {
        $users = User::orderBy('name')->paginate(10);
        return view('users.index', compact('users'));
    }

    // Pembuatan akun petugas tersedia melalui route admin saja.
    public function storePetugas(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create($data);
        $user->role = 'petugas';
        $user->save();

        return redirect()->route('users.index')->with('success', 'Akun petugas berhasil dibuat.');
    }

    // ubah role pengguna
    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => 'required|in:admin,petugas,anggota',
        ]);

        // admin tidak boleh mengubah role dirinya sendiri (supaya tidak terkunci)
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Kamu tidak bisa mengubah role akunmu sendiri.');
        }

        $user->role = $data['role'];
        $user->save();

        return back()->with('success', 'Role ' . $user->name . ' diubah menjadi ' . $data['role'] . '.');
    }
}
