@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
    <h3>Tambah Anggota</h3>

    <form action="{{ route('members.store') }}" method="POST">
        @csrf
        @include('members._form', ['member' => null])
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
