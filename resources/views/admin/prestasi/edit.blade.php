@extends('layouts.admin')

@section('title', 'Edit Prestasi')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.prestasi.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card p-4" style="max-width:600px">
    <h6 style="color:#26215C" class="mb-4"><i class="bi bi-trophy"></i> Edit Prestasi</h6>
    <form action="{{ route('admin.prestasi.update', $prestasi) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label small text-muted">Nama Prestasi</label>
            <input type="text" name="nama_prestasi" class="form-control @error('nama_prestasi') is-invalid @enderror" value="{{ old('nama_prestasi', $prestasi->nama_prestasi) }}">
            @error('nama_prestasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label small text-muted">Nama Siswa</label>
            <input type="text" name="nama_siswa" class="form-control" value="{{ old('nama_siswa', $prestasi->nama_siswa) }}">
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small text-muted">Tingkat</label>
                <select name="tingkat" class="form-select">
                    @foreach(['Kecamatan','Kota','Provinsi','Nasional','Internasional'] as $t)
                        <option value="{{ $t }}" {{ $prestasi->tingkat == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">Tahun</label>
                <input type="text" name="tahun" class="form-control" value="{{ old('tahun', $prestasi->tahun) }}" maxlength="4">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label small text-muted">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $prestasi->keterangan) }}</textarea>
        </div>
        <div class="mb-4">
            @if($prestasi->foto)
                <img src="{{ Storage::url($prestasi->foto) }}" class="img-fluid rounded mb-2 d-block" style="max-height:150px" alt="foto">
            @endif
            <label class="form-label small text-muted">Ganti Foto (opsional)</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.prestasi.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
        </div>
    </form>
</div>
@endsection