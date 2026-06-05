@extends('layouts.admin')

@section('title', 'Edit Foto')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.galeri.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card p-4" style="max-width:600px">
    <h6 style="color:#26215C" class="mb-4"><i class="bi bi-image"></i> Edit Foto Galeri</h6>
    <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label small text-muted">Judul Foto</label>
            <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $galeri->judul) }}">
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label small text-muted">Album</label>
            <input type="text" name="album" class="form-control" value="{{ old('album', $galeri->album) }}">
        </div>
        <div class="mb-3">
            <label class="form-label small text-muted">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $galeri->keterangan) }}</textarea>
        </div>
        <div class="mb-4">
            <label class="form-label small text-muted">Foto Saat Ini</label>
            <img src="{{ Storage::url($galeri->foto) }}" class="img-fluid rounded mb-2 d-block" style="max-height:200px" alt="{{ $galeri->judul }}">
            <label class="form-label small text-muted">Ganti Foto (opsional)</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
        </div>
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Foto</button>
        </div>
    </form>
</div>
@endsection