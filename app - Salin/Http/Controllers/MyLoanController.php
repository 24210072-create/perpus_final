<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// halaman "Pinjaman Saya" untuk role anggota
class MyLoanController extends Controller
{
    public function index(Request $request)
    {
        $member = $request->user()->member;

        // akun anggota yang belum terhubung ke data anggota
        if (!$member) {
            return view('my-loans.index', ['member' => null]);
        }

        // hanya pinjaman milik anggota yang sedang login
        $dasar = Loan::where('member_id', $member->id);

        $sedangDipinjam = (clone $dasar)->whereNull('returned_date')->count();
        $terlambat = (clone $dasar)->whereNull('returned_date')->whereDate('due_date', '<', today())->count();
        $totalDenda = (clone $dasar)->sum('fine');

        $loans = Loan::with('book')->where('member_id', $member->id)->latest()->paginate(10);

        return view('my-loans.index', compact('member', 'sedangDipinjam', 'terlambat', 'totalDenda', 'loans'));
    }

    public function create()
    {
        abort_unless(auth()->user()->member, 403, 'Akun belum terhubung dengan data anggota.');
        $books = Book::where('stock', '>', 0)->orderBy('title')->get();
        return view('my-loans.create', compact('books'));
    }

    public function store(Request $request)
    {
        $member = $request->user()->member;
        abort_unless($member, 403, 'Akun belum terhubung dengan data anggota.');
        $data = $request->validate([
            'book_id' => 'required|exists:books,id',
            'loan_date' => 'required|date|before_or_equal:today',
            'due_date' => 'required|date|after_or_equal:loan_date',
        ]);
        $activeCopy = Loan::where('member_id', $member->id)->where('book_id', $data['book_id'])->whereNull('returned_date')->exists();
        if ($activeCopy) return back()->withInput()->with('error', 'Kamu masih meminjam buku ini. Kembalikan dahulu sebelum meminjam lagi.');

        $ok = DB::transaction(function () use ($member, $data) {
            $book = Book::lockForUpdate()->findOrFail($data['book_id']);
            if ($book->stock < 1) return false;
            Loan::create($data + ['member_id' => $member->id]);
            $book->decrement('stock');
            return true;
        });
        if (!$ok) return back()->withInput()->with('error', 'Stok buku habis.');
        return redirect()->route('my.loans')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function returnBook(Request $request, Loan $loan)
    {
        abort_unless($request->user()->member && $loan->member_id === $request->user()->member->id, 403);
        return app(LoanController::class)->returnBook($loan);
    }
}
