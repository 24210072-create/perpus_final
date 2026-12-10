<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // cek email + password ke tabel users. Parameter ke-2 = "ingat saya"
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->withInput($request->only('email'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // pendaftaran = menjadi ANGGOTA peminjam (role bawaan di database = anggota)
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'nim' => 'required|max:20|unique:members,nim',
            'phone' => 'nullable|max:20',
            'password' => 'required|min:8|confirmed', // confirmed = harus sama dengan password_confirmation
        ], [
            'nim.unique' => 'NIM ini sudah terdaftar. Silakan hubungi petugas perpustakaan.',
        ]);

        // akun login + data anggota dibuat bersamaan (gagal satu = batal semua)
        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']), // password disimpan dalam bentuk hash
            ]);

            // data anggota otomatis terhubung ke akun (kolom user_id terisi sendiri)
            $user->member()->create([
                'name' => $data['name'],
                'nim' => $data['nim'],
                'phone' => $data['phone'] ?? null,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil. Selamat datang!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
