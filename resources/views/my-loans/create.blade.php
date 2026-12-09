@extends('layouts.app')

@section('title', 'Pinjam Buku')

@section('content')
    <h3 class="mb-3">Pinjam Buku</h3>
    <p>Pilih buku yang tersedia. Peminjaman akan tercatat pada akun anggota kamu.</p>
    <form action="{{ route('my.loans.store') }}" method="POST" class="card card-body">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="book_id">Buku</label>
            <select id="book_id" name="book_id" class="form-select @error('book_id') is-invalid @enderror" required>
                <option value="">-- Pilih Buku --</option>
                @foreach ($books as $book)
                    <option value="{{ $book->id }}" @selected(old('book_id', request('book_id')) == $book->id)>
                        {{ $book->title }} — {{ $book->author }} (stok {{ $book->stock }})
                    </option>
                @endforeach
            </select>
            @error('book_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <input type="hidden" name="loan_date" value="{{ old('loan_date', today()->toDateString()) }}">
        <input type="hidden" name="due_date" value="{{ old('due_date', today()->addDays(7)->toDateString()) }}">
        <div class="d-flex gap-2">
            <button class="btn btn-primary" @disabled($books->isEmpty())>Konfirmasi Pinjam</button>
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Kembali ke Katalog</a>
        </div>
        @if ($books->isEmpty())<div class="alert alert-info mt-3 mb-0">Belum ada buku yang tersedia.</div>@endif
    </form>
@endsection
