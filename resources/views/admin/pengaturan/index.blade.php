@extends('layouts.admin')

@section('title', 'Pengaturan Website')

@section('content')
<form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card p-4 mb-4">
                <h6 style="color:#26215C" class="mb-4"><i class="bi bi-building"></i> Identitas Sekolah</h6>
                <div class="mb-3">
                    <label class="form-label small text-muted">Nama Sekolah</label>
                    <input type="text" name="nama_sekolah" class="form-control @error('nama_sekolah') is-invalid @enderror" value="{{ old('nama_sekolah', $pengaturan->nama_sekolah ?? '') }}" placeholder="MI Nurul Huda">
                    @error('nama_sekolah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted">Sambutan Kepala Sekolah</label>
                    <textarea name="sambutan" class="form-control" rows="4" placeholder="Assalamu'alaikum...">{{ old('sambutan', $pengaturan->sambutan ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted">Alamat Sekolah</label>
                    <textarea name="alamat" class="form-control" rows="2" placeholder="Jl. Nurul Huda No.1...">{{ old('alamat', $pengaturan->alamat ?? '') }}</textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small text-muted">Nomor Telepon</label>
                        <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $pengaturan->telepon ?? '') }}" placeholder="(0271) 123456">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted">Email Sekolah</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $pengaturan->email ?? '') }}" placeholder="info@minurulhuda.sch.id">
                    </div>
                </div>
            </div>
            <div class="card p-4 mb-4">
                <h6 style="color:#26215C" class="mb-4"><i class="bi bi-map"></i> Google Maps Embed</h6>
                <div class="mb-3">
                    <label class="form-label small text-muted">Kode Embed Maps (src dari iframe Google Maps)</label>
                    <textarea name="maps_embed" class="form-control" rows="3" placeholder="https://www.google.com/maps/embed?...">{{ old('maps_embed', $pengaturan->maps_embed ?? '') }}</textarea>
                    <small class="text-muted">Buka Google Maps → Share → Embed a map → salin URL dari src="..."</small>
                </div>
            </div>
            <div class="card p-4">
                <h6 style="color:#26215C" class="mb-4"><i class="bi bi-share"></i> Media Sosial</h6>
                <div class="mb-3">
                    <label class="form-label small text-muted">URL Facebook</label>
                    <input type="url" name="fb_url" class="form-control" value="{{ old('fb_url', $pengaturan->fb_url ?? '') }}" placeholder="https://facebook.com/...">
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted">URL Instagram</label>
                    <input type="url" name="ig_url" class="form-control" value="{{ old('ig_url', $pengaturan->ig_url ?? '') }}" placeholder="https://instagram.com/...">
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4">
                <h6 style="color:#26215C" class="mb-4"><i class="bi bi-image"></i> Logo Sekolah</h6>
                @if(isset($pengaturan) && $pengaturan->logo)
                    <img src="{{ Storage::url($pengaturan->logo) }}" class="img-fluid rounded mb-3" style="max-height:100px" alt="Logo">
                @else
                    <div class="text-center p-3 rounded mb-3" style="background:#E1F5EE">
                        <i class="bi bi-mortarboard-fill" style="font-size:40px;color:#0F6E56"></i>
                    </div>
                @endif
                <div class="border rounded p-3 text-center" style="border-color:#AFA9EC !important;background:#EEEDFE;border-style:dashed !important">
                    <i class="bi bi-cloud-upload" style="font-size:24px;color:#534AB7"></i>
                    <p class="small mb-2" style="color:#534AB7">Upload logo sekolah</p>
                    <input type="file" name="logo" class="form-control form-control-sm" accept="image/*">
                </div>
                <small class="text-muted mt-2 d-block">Format PNG transparan, maks. 2MB</small>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-end mt-4">
        <button type="submit" class="btn btn-primary px-5"><i class="bi bi-save"></i> Simpan Pengaturan</button>
    </div>
</form>
@endsection