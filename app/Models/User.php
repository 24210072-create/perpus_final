<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // 'role' sengaja TIDAK dimasukkan ke fillable, supaya tidak bisa diisi
    // sembarangan lewat form (mencegah orang mengubah dirinya jadi admin).
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // data anggota peminjam yang terhubung ke akun ini (hanya untuk role anggota)
    public function member()
    {
        return $this->hasOne(Member::class);
    }

    // pengecekan role: if (auth()->user()->isAdmin()) { ... }
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    public function isAnggota(): bool
    {
        return $this->role === 'anggota';
    }

    // staf perpustakaan = admin atau petugas
    public function isStaff(): bool
    {
        return $this->isAdmin() || $this->isPetugas();
    }
}
