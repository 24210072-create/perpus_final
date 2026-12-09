@extends('layouts.app')

@section('title', 'Peminjaman')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>Data Peminjaman</h3>
        <a href="{{ route('loans.create') }}" class="btn btn-primary">+ Pinjam Buku</a>
    </div>

    @if (auth()->user()->isAdmin())
    {{-- cetak laporan PDF, hanya admin (tanggal boleh dikosongkan = semua data) --}}
    <form action="{{ route('loans.report') }}" method="GET" class="row g-2 mb-3">
        <div class="col-md-3">
            <label class="form-label">Dari tanggal pinjam</label>
            <input type="date" name="from" value="{{ old('from') }}"
                   class="form-control @error('from') is-invalid @enderror">
            @error('from')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Sampai tanggal</label>
            <input type="date" name="to" value="{{ old('to') }}"
                   class="form-control @error('to') is-invalid @enderror">
            @error('to')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-outline-danger">Cetak Laporan PDF</button>
        </div>
    </form>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Tgl Kembali</th>
                    <th>Denda</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    @php
                        $warna = ['Dipinjam' => 'primary', 'Terlambat' => 'danger', 'Dikembalikan' => 'success'][$loan->status];
                    @endphp
                    <tr>
                        <td>{{ $loans->firstItem() + $loop->index }}</td>
                        <td>{{ $loan->member->name }}</td>
                        <td>{{ $loan->book->title }}</td>
                        <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                        <td>{{ $loan->due_date->format('d/m/Y') }}</td>
                        <td>{{ $loan->returned_date ? $loan->returned_date->format('d/m/Y') : '-' }}</td>
                        <td>Rp {{ number_format($loan->fine, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $warna }}">{{ $loan->status }}</span></td>
                        <td>
                            @if (!$loan->returned_date)
                                <form action="{{ route('loans.return', $loan) }}" method="POST"
                                      onsubmit="return confirm('Tandai buku ini sudah dikembalikan?')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-success">Kembalikan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Belum ada peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $loans->links() }}
@endsection
