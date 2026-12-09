<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = ['member_id', 'book_id', 'loan_date', 'due_date', 'returned_date', 'fine'];

    // kolom ini otomatis dibaca sebagai tanggal (bisa di-format)
    protected $casts = [
        'loan_date' => 'date',
        'due_date' => 'date',
        'returned_date' => 'date',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // status dihitung otomatis: $loan->status
    public function getStatusAttribute()
    {
        if ($this->returned_date) {
            return 'Dikembalikan';
        }
        if (today()->gt($this->due_date)) {
            return 'Terlambat';
        }
        return 'Dipinjam';
    }
}
