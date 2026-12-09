<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MyLoanController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

// ===== Halaman untuk TAMU (yang belum login) =====
// middleware 'guest' = kalau sudah login, otomatis dialihkan ke dashboard
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // throttle:5,1 = maksimal 5 kali coba per menit (anti tebak password)
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // lupa & reset password
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])
        ->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

// ===== Halaman yang WAJIB login =====
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ---------- SEMUA ROLE: katalog buku + lihat/unduh PDF ----------
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::middleware(CheckRole::class . ':admin,petugas')->group(function () {
        Route::get('/books/{book}/ebook', [BookController::class, 'ebook'])->name('books.ebook');
        Route::get('/books/{book}/ebook/download', [BookController::class, 'ebookDownload'])->name('books.ebook.download');
    });

    // ---------- ANGGOTA: pinjam, lihat riwayat, dan kembalikan pinjaman sendiri ----------
    Route::get('/my-loans', [MyLoanController::class, 'index'])
        ->middleware(CheckRole::class . ':anggota')->name('my.loans');
    Route::get('/my-loans/create', [MyLoanController::class, 'create'])
        ->middleware(CheckRole::class . ':anggota')->name('my.loans.create');
    Route::post('/my-loans', [MyLoanController::class, 'store'])
        ->middleware(CheckRole::class . ':anggota')->name('my.loans.store');
    Route::patch('/my-loans/{loan}/return', [MyLoanController::class, 'returnBook'])
        ->middleware(CheckRole::class . ':anggota')->name('my.loans.return');

    // ---------- STAF (admin + petugas) ----------
    Route::middleware(CheckRole::class . ':admin,petugas')->group(function () {
        // peminjaman & pengembalian
        Route::resource('loans', LoanController::class)->only(['index', 'create', 'store']);
        Route::patch('/loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
    });

    // ---------- HANYA ADMIN ----------
    Route::middleware(CheckRole::class . ':admin')->group(function () {
        Route::resource('members', MemberController::class)->except(['destroy']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('books', BookController::class)->except(['index', 'show']);
        Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
        Route::get('/loans/report', [LoanController::class, 'report'])->name('loans.report');

        // kelola pengguna & role
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users/petugas', [UserController::class, 'storePetugas'])->name('users.petugas.store');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
    });
});
