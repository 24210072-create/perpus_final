@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>Daftar Anggota</h3>
        <a href="{{ route('members.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
    </div>

    <form action="{{ route('members.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Cari nama atau NIM">
        </div>
        <div class="col-md-6">
            <button class="btn btn-secondary">Cari</button>
            <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>No. HP</th>
                    <th>Jumlah Pinjam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td>{{ $members->firstItem() + $loop->index }}</td>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->nim }}</td>
                        <td>{{ $member->phone }}</td>
                        <td>{{ $member->loans_count }}</td>
                        <td>
                            <a href="{{ route('members.show', $member) }}" class="btn btn-sm btn-info">Riwayat</a>
                            <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-warning">Edit</a>
                            @if (auth()->user()->isAdmin())
                                <form action="{{ route('members.destroy', $member) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus anggota ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada anggota.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $members->links() }}
@endsection
