@extends('layouts.guest')

@section('title', 'Lupa Password')
@section('heading', 'Lupa Password')

@section('content')
    <p class="text-muted">Masukkan email akunmu. Kami akan mengirim link untuk membuat password baru.</p>

    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="text" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button class="btn btn-primary w-100">Kirim Link Reset</button>
    </form>

    <div class="text-center mt-3">
        <a href="{{ route('login') }}">Kembali ke login</a>
    </div>
@endsection
