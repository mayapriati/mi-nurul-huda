@extends('layouts.public')

@section('title', 'Kontak — MI Nurul Huda')

@section('content')
<div class="page-hero">
    <div class="container text-center">
        <h1 class="fw-bold">Hubungi Kami</h1>
        <p class="mb-0">Kami siap membantu pertanyaan Anda</p>
    </div>
</div>
<nav class="bg-white border-bottom py-2">
    <div class="container">
        <small class="text-muted">Beranda / <span style="color:#0F6E56">Kontak</span></small>
    </div>
</nav>

<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
    @endif
    <div class="row g-4">
        <div class="col-md-5">
            <div class="card p-4 h-100">
                <h5 class="section-title mb-4"><i class="bi bi-geo-alt"></i> Informasi Kontak</h5>
                <div class="d-flex gap-3 mb-3">
                    <i class="bi bi-geo-alt-fill" style="color:#0F6E56;font-size:18px;margin-top:2px"></i>
                    <p class="mb-0 text-muted">{{ $pengaturan->alamat ?? 'Jl. Nurul Huda No.1, Laweyan, Surakarta' }}</p>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <i class="bi bi-telephone-fill" style="color:#0F6E56;font-size:18px"></i>
                    <p class="mb-0 text-muted">{{ $pengaturan->telepon ?? '(0271) 123456' }}</p>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <i class="bi bi-envelope-fill" style="color:#0F6E56;font-size:18px"></i>
                    <p class="mb-0 text-muted">{{ $pengaturan->email ?? 'info@minurulhuda.sch.id' }}</p>
                </div>
                <div class="d-flex gap-3">
                    <i class="bi bi-clock-fill" style="color:#0F6E56;font-size:18px"></i>
                    <p class="mb-0 text-muted">Senin – Sabtu, 07.00 – 14.00 WIB</p>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card p-4">
                <h5 class="section-title mb-4"><i class="bi bi-send"></i> Kirim Pesan</h5>
                <form action="{{ route('kontak.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small text-muted">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="Nama Anda" value="{{ old('nama') }}">
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Alamat Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="email@contoh.com" value="{{ old('email') }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Subjek</label>
                        <input type="text" name="subjek" class="form-control @error('subjek') is-invalid @enderror" placeholder="Subjek pesan" value="{{ old('subjek') }}">
                        @error('subjek')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Pesan</label>
                        <textarea name="pesan" class="form-control @error('pesan') is-invalid @enderror" rows="4" placeholder="Tulis pesan Anda...">{{ old('pesan') }}</textarea>
                        @error('pesan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-hijau w-100"><i class="bi bi-send"></i> Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection