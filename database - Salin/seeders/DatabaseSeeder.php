<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // akun admin awal; kata sandi yang sudah ada tidak direset saat seeder diulang.
        $admin = User::firstOrCreate(
            ['email' => 'admin@perpus.test'],
            ['name' => 'Admin Perpus', 'password' => Hash::make('password')]
        );
        $admin->role = 'admin';
        $admin->save();

        // Data awal sengaja tidak membuat akun petugas, anggota, atau peminjaman.
        // Akun petugas dibuat melalui menu Kelola Pengguna oleh admin.
        $categories = [
            'Novel' => 'Novel dan fiksi karya penulis Indonesia.',
            'Sastra Indonesia' => 'Karya sastra Indonesia klasik dan modern.',
            'Sejarah' => 'Buku dan novel berlatar sejarah Indonesia.',
            'Religi' => 'Fiksi religi karya penulis Indonesia.',
        ];
        foreach ($categories as $name => $description) {
            $categoryIds[$name] = Category::firstOrCreate(['name' => $name], ['description' => $description])->id;
        }

        $books = [
            ['Novel', 'Laskar Pelangi', 'Andrea Hirata', 2005],
            ['Novel', 'Sang Pemimpi', 'Andrea Hirata', 2006],
            ['Sastra Indonesia', 'Bumi Manusia', 'Pramoedya Ananta Toer', 1980],
            ['Novel', 'Negeri 5 Menara', 'Ahmad Fuadi', 2009],
            ['Sastra Indonesia', 'Laut Bercerita', 'Leila S. Chudori', 2017],
            ['Novel', 'Perahu Kertas', 'Dewi Lestari', 2009],
            ['Sastra Indonesia', 'Cantik Itu Luka', 'Eka Kurniawan', 2002],
            ['Sastra Indonesia', 'Ronggeng Dukuh Paruk', 'Ahmad Tohari', 1982],
            ['Novel', 'Filosofi Kopi', 'Dewi Lestari', 2006],
            ['Religi', 'Ayat-Ayat Cinta', 'Habiburrahman El Shirazy', 2004],
            ['Sejarah', 'Madilog', 'Tan Malaka', 1943],
            ['Sastra Indonesia', 'Salah Asuhan', 'Abdoel Moeis', 1928],
        ];

        foreach ($books as [$category, $title, $author, $year]) {
            Book::firstOrCreate(
                ['title' => $title, 'author' => $author],
                ['category_id' => $categoryIds[$category], 'published_year' => $year, 'stock' => 3]
            );
        }
    }
}
