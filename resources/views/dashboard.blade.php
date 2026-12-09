@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h3 class="mb-4">{{ auth()->user()->isPetugas() ? 'Pemantauan Peminjaman' : 'Dashboard Admin' }}</h3>

    <div class="row g-3 mb-4">
        @if (auth()->user()->isAdmin())
        <div class="col-6 col-md-3">
            <div class="card text-bg-primary">
                <div class="card-body">
                    <div>Total Buku</div>
                    <h2>{{ $totalBooks }}</h2>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-bg-success">
                <div class="card-body">
                    <div>Total Anggota</div>
                    <h2>{{ $totalMembers }}</h2>
                </div>
            </div>
        </div>
        @endif
        <div class="col-6 col-md-3">
            <div class="card text-bg-warning">
                <div class="card-body">
                    <div>Sedang Dipinjam</div>
                    <h2>{{ $activeLoans }}</h2>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-bg-danger">
                <div class="card-body">
                    <div>Terlambat</div>
                    <h2>{{ $lateLoans }}</h2>
                </div>
            </div>
        </div>
    </div>

    <h5>Peminjaman Terbaru</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Batas Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latestLoans as $loan)
                    <tr>
                        <td>{{ $loan->member->name }}</td>
                        <td>{{ $loan->book->title }}</td>
                        <td>{{ $loan->due_date->format('d/m/Y') }}</td>
                        <td>{{ $loan->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
