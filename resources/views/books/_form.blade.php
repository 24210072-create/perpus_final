{{-- isi form buku, dipakai bersama oleh halaman tambah & edit --}}
<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
        <option value="">-- Pilih Kategori --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id', $book?->category_id) == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="title" value="{{ old('title', $book?->title) }}"
           class="form-control @error('title') is-invalid @enderror">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label class="form-label">Penulis</label>
    <input type="text" name="author" value="{{ old('author', $book?->author) }}"
           class="form-control @error('author') is-invalid @enderror">
    @error('author')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label class="form-label">Tahun Terbit (4 angka)</label>
    <input type="text" name="published_year" value="{{ old('published_year', $book?->published_year) }}"
           class="form-control @error('published_year') is-invalid @enderror">
    @error('published_year')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label class="form-label">Stok</label>
    <input type="text" name="stock" value="{{ old('stock', $book?->stock ?? 0) }}"
           class="form-control @error('stock') is-invalid @enderror">
    @error('stock')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label class="form-label">Foto Sampul (JPG/PNG/WEBP, maks 2 MB, boleh dikosongkan)</label>
    @if ($book?->cover)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $book->cover) }}" height="80" alt="sampul">
        </div>
    @endif
    <input type="file" name="cover" accept="image/*" class="form-control @error('cover') is-invalid @enderror">
    @error('cover')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label class="form-label">File E-Book PDF (maks 5 MB, boleh dikosongkan)</label>
    @if ($book?->ebook)
        <div class="mb-2">
            <a href="{{ route('books.ebook', $book) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat PDF</a>
            <label class="ms-2">
                <input type="checkbox" name="remove_ebook" value="1"> Hapus PDF saat disimpan
            </label>
        </div>
    @endif
    <input type="file" name="ebook" accept="application/pdf" class="form-control @error('ebook') is-invalid @enderror">
    @error('ebook')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
