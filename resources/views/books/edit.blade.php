@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
    <h3>Edit Buku</h3>

    <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('books._form')
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
