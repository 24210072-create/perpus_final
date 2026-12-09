@extends('layouts.app')

@section('title', 'Pinjaman Saya')

@section('content')
    <div class="d-flex justify-content-between mb-3"><h3>Pinjaman Saya</h3>@if ($member)<a class="btn btn-primary" href="{{ route('my.loans.create') }}">+ Pinjam Buku</a>@endif</div>

    @if (!$member)
        <div class="alert alert-warning">
            Akun kamu belum terhubung dengan data anggota. Silakan hubungi petugas perpustakaan.
        </div>
    @else
        <p>
            <strong>{{ $member->name }}</strong> (NIM {{ $member->nim }})
        </p>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card text-bg-primary">
                    <div class="card-body">
                        <div>Sedang Dipinjam</div>
                        <h2>{{ $sedangDipinjam }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-bg-danger">
                    <div class="card-body">
                        <div>Terlambat</div>
                        <h2>{{ $terlambat }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-bg-warning">
                    <div class="card-body">
                        <div>Total Denda Tercatat</div>
                        <h2>Rp {{ number_format($totalDenda, 0, ',', '.') }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Tgl Kembali</th>
                        <th>Denda</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        @php
                            $warna = ['Dipinjam' => 'primary', 'Terlambat' => 'danger', 'Dikembalikan' => 'success'][$loan->status];
                        @endphp
                        <tr>
                            <td>{{ $loan->book->title }}</td>
                            <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                            <td>{{ $loan->due_date->format('d/m/Y') }}</td>
                            <td>{{ $loan->returned_date ? $loan->returned_date->format('d/m/Y') : '-' }}</td>
                            <td>Rp {{ number_format($loan->fine, 0, ',', '.') }}</td>
                            <td><span class="badge bg-{{ $warna }}">{{ $loan->status }}</span>
                                @if (!$loan->returned_date)
                                    <form class="mt-2" action="{{ route('my.loans.return', $loan) }}" method="POST" onsubmit="return confirm('Kembalikan buku ini?')">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-success">Kembalikan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Kamu belum pernah meminjam buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $loans->links() }}
    @endif
@endsection
