@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>Daftar Buku</h3>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('books.create') }}" class="btn btn-primary">+ Tambah Buku</a>
        @endif
    </div>

    {{-- form pencarian & filter kategori --}}
    <form action="{{ route('books.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Cari judul atau penulis">
        </div>
        <div class="col-md-4">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-secondary">Cari</button>
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Sampul</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>PDF</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $books->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" height="60" alt="sampul">
                            @elseif (auth()->user()->isAnggota() && $book->stock > 0)
                                <a href="{{ route('my.loans.create', ['book_id' => $book->id]) }}" class="btn btn-sm btn-primary">Pinjam</a>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category->name }}</td>
                        <td>{{ $book->published_year }}</td>
                        <td>{{ $book->stock }}</td>
                        <td>
                            @if (auth()->user()->isStaff() && $book->ebook)
                                <a href="{{ route('books.ebook', $book) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a>
                                <a href="{{ route('books.ebook.download', $book) }}" class="btn btn-sm btn-outline-secondary">Unduh</a>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Belum ada data buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $books->links() }}
@endsection
