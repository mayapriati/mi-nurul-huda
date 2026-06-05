@extends('layouts.admin')

@section('title', 'Tambah Berita')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.berita.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card p-4 mb-4">
                <h6 style="color:#26215C" class="mb-3"><i class="bi bi-file-text"></i> Informasi Berita</h6>
                <div class="mb-3">
                    <label class="form-label small text-muted">Judul Berita</label>
                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" placeholder="Masukkan judul berita...">
                    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted">Konten Berita</label>
                    <textarea name="konten" class="form-control @error('konten') is-invalid @enderror" rows="10" placeholder="Tulis konten berita di sini...">{{ old('konten') }}</textarea>
                    @error('konten')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 mb-4">
                <h6 style="color:#26215C" class="mb-3"><i class="bi bi-gear"></i> Pengaturan</h6>
                <div class="mb-3">
                    <label class="form-label small text-muted">Kategori</label>
                    <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                        <option value="">Pilih kategori</option>
                        <option value="Kegiatan" {{ old('kategori') == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                        <option value="Pengumuman" {{ old('kategori') == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                        <option value="Prestasi" {{ old('kategori') == 'Prestasi' ? 'selected' : '' }}>Prestasi</option>
                    </select>
                    @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select">
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="tayang" {{ old('status') == 'tayang' ? 'selected' : '' }}>Tayang</option>
                    </select>
                </div>
            </div>
            <div class="card p-4">
                <h6 style="color:#26215C" class="mb-3"><i class="bi bi-image"></i> Gambar Sampul</h6>
                <div class="border border-dashed rounded p-3 text-center" style="border-color:#AFA9EC !important;background:#EEEDFE">
                    <i class="bi bi-cloud-upload" style="font-size:24px;color:#534AB7"></i>
                    <p class="small mb-2" style="color:#534AB7">Klik untuk upload foto</p>
                    <input type="file" name="gambar" class="form-control form-control-sm @error('gambar') is-invalid @enderror" accept="image/*">
                    @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2 justify-content-end mt-3">
        <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Berita</button>
    </div>
</form>
@endsection