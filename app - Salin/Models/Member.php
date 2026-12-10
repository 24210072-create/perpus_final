<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = ['name', 'nim', 'phone'];

    // satu anggota bisa punya banyak peminjaman
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // akun login milik anggota ini (boleh kosong: anggota yang dicatat petugas)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
