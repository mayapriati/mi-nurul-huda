@extends('layouts.admin')

@section('title', 'Tambah Prestasi')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.prestasi.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card p-4" style="max-width:600px">
    <h6 style="color:#26215C" class="mb-4"><i class="bi bi-trophy"></i> Tambah Prestasi</h6>
    <form action="{{ route('admin.prestasi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label small text-muted">Nama Prestasi</label>
            <input type="text" name="nama_prestasi" class="form-control @error('nama_prestasi') is-invalid @enderror" value="{{ old('nama_prestasi') }}" placeholder="Juara 1 Lomba Matematika...">
            @error('nama_prestasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label small text-muted">Nama Siswa</label>
            <input type="text" name="nama_siswa" class="form-control @error('nama_siswa') is-invalid @enderror" value="{{ old('nama_siswa') }}" placeholder="Nama siswa...">
            @error('nama_siswa')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small text-muted">Tingkat</label>
                <select name="tingkat" class="form-select @error('tingkat') is-invalid @enderror">
                    <option value="">Pilih tingkat</option>
                    @foreach(['Kecamatan','Kota','Provinsi','Nasional','Internasional'] as $t)
                        <option value="{{ $t }}" {{ old('tingkat') == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
                @error('tingkat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">Tahun</label>
                <input type="text" name="tahun" class="form-control @error('tahun') is-invalid @enderror" value="{{ old('tahun', date('Y')) }}" placeholder="2025" maxlength="4">
                @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label small text-muted">Keterangan (opsional)</label>
            <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan...">{{ old('keterangan') }}</textarea>
        </div>
        <div class="mb-4">
            <label class="form-label small text-muted">Foto (opsional)</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.prestasi.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </form>
</div>
@endsection