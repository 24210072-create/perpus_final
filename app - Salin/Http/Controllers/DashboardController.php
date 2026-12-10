<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;

class DashboardController extends Controller
{
    public function index()
    {
        // anggota peminjam punya halaman sendiri
        if (auth()->user()->isAnggota()) {
            return redirect()->route('my.loans');
        }

        // peminjaman yang belum dikembalikan
        $activeLoans = Loan::whereNull('returned_date')->count();

        // belum dikembalikan DAN sudah lewat batas
        $lateLoans = Loan::whereNull('returned_date')
            ->whereDate('due_date', '<', today())
            ->count();

        $latestLoans = Loan::with(['member', 'book'])->latest()->take(5)->get();

        if (auth()->user()->isPetugas()) {
            return view('dashboard', compact('activeLoans', 'lateLoans', 'latestLoans'));
        }

        $totalBooks = Book::count();
        $totalMembers = Member::count();

        return view('dashboard', compact('totalBooks', 'totalMembers', 'activeLoans', 'lateLoans', 'latestLoans'));
    }
}
