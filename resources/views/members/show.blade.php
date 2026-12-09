@extends('layouts.app')

@section('title', 'Riwayat Anggota')

@section('content')
    <h3>Riwayat Peminjaman</h3>
    <p>
        <strong>{{ $member->name }}</strong> (NIM {{ $member->nim }})
    </p>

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
                    <tr>
                        <td>{{ $loan->book->title }}</td>
                        <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                        <td>{{ $loan->due_date->format('d/m/Y') }}</td>
                        <td>{{ $loan->returned_date ? $loan->returned_date->format('d/m/Y') : '-' }}</td>
                        <td>Rp {{ number_format($loan->fine, 0, ',', '.') }}</td>
                        <td>{{ $loan->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum pernah meminjam.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('members.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
