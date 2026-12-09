{{-- isi form anggota, dipakai bersama oleh halaman tambah & edit --}}
<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="name" value="{{ old('name', $member?->name) }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label class="form-label">NIM</label>
    <input type="text" name="nim" value="{{ old('nim', $member?->nim) }}"
           class="form-control @error('nim') is-invalid @enderror">
    @error('nim')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label class="form-label">No. HP</label>
    <input type="text" name="phone" value="{{ old('phone', $member?->phone) }}"
           class="form-control @error('phone') is-invalid @enderror">
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
