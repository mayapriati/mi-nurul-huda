@extends('layouts.admin')

@section('title', 'Tambah Guru & Staf')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.guru-staf.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card p-4" style="max-width:600px">
    <h6 style="color:#26215C" class="mb-4"><i class="bi bi-person-plus"></i> Tambah Guru & Staf</h6>
    <form action="{{ route('admin.guru-staf.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label small text-muted">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Nama lengkap...">
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label small text-muted">NIP (opsional)</label>
            <input type="text" name="nip" class="form-control" value="{{ old('nip') }}" placeholder="Nomor Induk Pegawai...">
        </div>
        <div class="mb-3">
            <label class="form-label small text-muted">Jabatan</label>
            <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror" value="{{ old('jabatan') }}" placeholder="Guru Kelas I...">
            @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small text-muted">Pendidikan Terakhir</label>
                <input type="text" name="pendidikan" class="form-control" value="{{ old('pendidikan') }}" placeholder="S1 PGMI...">
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">Jenis</label>
                <select name="jenis" class="form-select @error('jenis') is-invalid @enderror">
                    <option value="">Pilih jenis</option>
                    @foreach(['Kepala Sekolah','Guru','Staf'] as $j)
                        <option value="{{ $j }}" {{ old('jenis') == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
                @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label small text-muted">Foto (opsional)</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.guru-staf.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </form>
</div>
@endsection