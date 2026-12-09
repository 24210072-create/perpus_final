<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Perpustakaan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <div class="navbar-nav me-auto">
                    {{-- menu berbeda-beda sesuai role --}}
                    @if (auth()->user()->isAnggota())
                        <a class="nav-link" href="{{ route('books.index') }}">Katalog Buku</a>
                        <a class="nav-link" href="{{ route('my.loans') }}">Pinjaman Saya</a>
                    @else
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                        <a class="nav-link" href="{{ route('books.index') }}">Buku</a>
                        @if (auth()->user()->isAdmin())
                            <a class="nav-link" href="{{ route('categories.index') }}">Kategori</a>
                        <a class="nav-link" href="{{ route('members.index') }}">Anggota</a>
                        @endif
                        <a class="nav-link" href="{{ route('loans.index') }}">Peminjaman</a>
                        @if (auth()->user()->isAdmin())
                            <a class="nav-link" href="{{ route('users.index') }}">Pengguna</a>
                        @endif
                    @endif
                </div>
                <form action="{{ route('logout') }}" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    <span class="text-white">{{ auth()->user()->name }}</span>
                    <span class="badge bg-secondary">{{ auth()->user()->role }}</span>
                    <button class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
