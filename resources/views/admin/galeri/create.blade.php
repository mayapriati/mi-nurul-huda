@extends('layouts.admin')

@section('title', 'Tambah Foto')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.galeri.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card p-4" style="max-width:600px">
    <h6 style="color:#26215C" class="mb-4"><i class="bi bi-image"></i> Tambah Foto Galeri</h6>
    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label small text-muted">Judul Foto</label>
            <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" placeholder="Judul foto...">
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label small text-muted">Album</label>
            <input type="text" name="album" class="form-control" value="{{ old('album') }}" placeholder="Nama album (opsional)...">
        </div>
        <div class="mb-3">
            <label class="form-label small text-muted">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan foto (opsional)...">{{ old('keterangan') }}</textarea>
        </div>
        <div class="mb-4">
            <label class="form-label small text-muted">Upload Foto</label>
            <div class="border rounded p-3 text-center" style="border-color:#AFA9EC !important;background:#EEEDFE;border-style:dashed !important">
                <i class="bi bi-cloud-upload" style="font-size:28px;color:#534AB7"></i>
                <p class="small mb-2" style="color:#534AB7">Pilih foto untuk diupload</p>
                <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Foto</button>
        </div>
    </form>
</div>
@endsection