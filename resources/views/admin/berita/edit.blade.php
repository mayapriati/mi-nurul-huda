@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.berita.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card p-4 mb-4">
                <h6 style="color:#26215C" class="mb-3"><i class="bi bi-file-text"></i> Informasi Berita</h6>
                <div class="mb-3">
                    <label class="form-label small text-muted">Judul Berita</label>
                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $berita->judul) }}">
                    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted">Konten Berita</label>
                    <textarea name="konten" class="form-control @error('konten') is-invalid @enderror" rows="10">{{ old('konten', $berita->konten) }}</textarea>
                    @error('konten')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 mb-4">
                <h6 style="color:#26215C" class="mb-3"><i class="bi bi-gear"></i> Pengaturan</h6>
                <div class="mb-3">
                    <label class="form-label small text-muted">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="Kegiatan" {{ $berita->kategori == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                        <option value="Pengumuman" {{ $berita->kategori == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                        <option value="Prestasi" {{ $berita->kategori == 'Prestasi' ? 'selected' : '' }}>Prestasi</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select">
                        <option value="draft" {{ $berita->status == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="tayang" {{ $berita->status == 'tayang' ? 'selected' : '' }}>Tayang</option>
                    </select>
                </div>
            </div>
            <div class="card p-4">
                <h6 style="color:#26215C" class="mb-3"><i class="bi bi-image"></i> Gambar Sampul</h6>
                @if($berita->gambar)
                    <img src="{{ Storage::url($berita->gambar) }}" class="img-fluid rounded mb-2" alt="Gambar berita">
                @endif
                <input type="file" name="gambar" class="form-control form-control-sm" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2 justify-content-end mt-3">
        <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Berita</button>
    </div>
</form>
@endsection