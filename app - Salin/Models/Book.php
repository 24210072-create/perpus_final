<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['category_id', 'title', 'author', 'published_year', 'stock', 'cover', 'ebook'];

    // satu buku milik satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // satu buku bisa dipinjam berkali-kali
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
