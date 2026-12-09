@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
    <h3 class="mb-3">Kelola Pengguna</h3>
    <p class="text-muted">
        <strong>Admin</strong>: mengelola semua data.
        <strong>Petugas</strong>: mencatat dan memantau peminjaman serta pengembalian.
        <strong>Anggota</strong>: meminjam dan mengembalikan buku.
        Pendaftaran mandiri membuat akun anggota; akun petugas dibuat admin dari formulir di bawah.
    </p>

    <div class="card mb-4">
        <div class="card-header">Tambah Akun Petugas</div>
        <div class="card-body">
            <form action="{{ route('users.petugas.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label for="name" class="form-label">Nama</label>
                    <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="password" class="form-label">Kata sandi awal</label>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="8" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="password_confirmation" class="form-label">Ulangi kata sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" minlength="8" required>
                </div>
                <div class="col-12"><button class="btn btn-primary">Buat Akun Petugas</button></div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Terdaftar</th>
                    <th>Role</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $users->firstItem() + $loop->index }}</td>
                        <td>
                            {{ $user->name }}
                            @if ($user->id === auth()->id())
                                <span class="badge bg-info">kamu</span>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if ($user->id === auth()->id())
                                <span class="badge bg-primary">{{ $user->role }}</span>
                            @else
                                <form action="{{ route('users.role', $user) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="form-select form-select-sm" style="max-width: 140px;">
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>admin</option>
                                        <option value="petugas" {{ $user->role === 'petugas' ? 'selected' : '' }}>petugas</option>
                                        <option value="anggota" {{ $user->role === 'anggota' ? 'selected' : '' }}>anggota</option>
                                    </select>
                                    <button class="btn btn-sm btn-primary">Simpan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
@endsection
