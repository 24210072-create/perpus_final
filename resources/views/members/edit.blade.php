@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
    <h3>Edit Anggota</h3>

    <form action="{{ route('members.update', $member) }}" method="POST">
        @csrf
        @method('PUT')
        @include('members._form')
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
