<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    // denda per hari keterlambatan (rupiah)
    const DENDA_PER_HARI = 1000;

    public function index()
    {
        $loans = Loan::with(['member', 'book'])->latest()->paginate(10);
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $members = Member::orderBy('name')->get();
        // hanya buku yang stoknya masih ada
        $books = Book::where('stock', '>', 0)->orderBy('title')->get();

        return view('loans.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'loan_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:loan_date',
        ]);

        // anggota tidak boleh meminjam buku yang sama dua kali sebelum mengembalikan
        $masihPinjam = Loan::where('member_id', $data['member_id'])
            ->where('book_id', $data['book_id'])
            ->whereNull('returned_date')
            ->exists();

        if ($masihPinjam) {
            return back()->withInput()->with('error', 'Anggota ini masih meminjam buku yang sama dan belum mengembalikannya.');
        }

        // transaction: cek stok + simpan peminjaman + kurangi stok harus berhasil bersamaan.
        // lockForUpdate mencegah dua orang meminjam stok terakhir di waktu yang sama.
        $berhasil = DB::transaction(function () use ($data) {
            $book = Book::lockForUpdate()->findOrFail($data['book_id']);

            if ($book->stock < 1) {
                return false;
            }

            Loan::create($data);
            $book->decrement('stock');

            return true;
        });

        if (!$berhasil) {
            return back()->withInput()->with('error', 'Stok buku habis, tidak bisa dipinjam.');
        }

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function returnBook(Loan $loan)
    {
        // hasil: null = sudah pernah dikembalikan, angka = denda (0 jika tepat waktu)
        $denda = DB::transaction(function () use ($loan) {
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($loan->returned_date) {
                return null;
            }

            $today = today();
            $fine = 0;

            // lewat batas -> denda = jumlah hari terlambat x denda per hari
            if ($today->gt($loan->due_date)) {
                $hari = (int) abs($today->diffInDays($loan->due_date));
                $fine = $hari * self::DENDA_PER_HARI;
            }

            $loan->update(['returned_date' => $today, 'fine' => $fine]);
            $loan->book->increment('stock'); // stok bertambah lagi

            return $fine;
        });

        if ($denda === null) {
            return back()->with('error', 'Buku ini sudah dikembalikan.');
        }

        $pesan = 'Buku berhasil dikembalikan.';
        if ($denda > 0) {
            $pesan .= ' Denda: Rp ' . number_format($denda, 0, ',', '.');
        }

        return back()->with('success', $pesan);
    }

    // laporan peminjaman dalam bentuk PDF (bisa difilter tanggal pinjam)
    public function report(Request $request)
    {
        $rules = [
            'from' => 'nullable|date',
            'to' => 'nullable|date',
        ];
        // "sampai" tidak boleh lebih kecil dari "dari" (dicek hanya kalau "dari" diisi)
        if ($request->filled('from')) {
            $rules['to'] = 'nullable|date|after_or_equal:from';
        }
        $request->validate($rules);

        $query = Loan::with(['member', 'book'])->orderBy('loan_date');

        if ($request->filled('from')) {
            $query->whereDate('loan_date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('loan_date', '<=', $request->to);
        }

        $loans = $query->get();
        $from = $request->from;
        $to = $request->to;

        $pdf = Pdf::loadView('loans.report', compact('loans', 'from', 'to'))
            ->setPaper('a4', 'landscape');

        // stream = tampil di browser (bisa diunduh dari viewer PDF)
        return $pdf->stream('laporan-peminjaman.pdf');
    }
}
