@extends('layouts.public')

@section('title', $berita->judul)

@section('content')
<div class="page-hero">
    <div class="container text-center">
        <span class="badge mb-2" style="background:#1D9E75">{{ $berita->kategori }}</span>
        <h1 class="fw-bold fs-3">{{ $berita->judul }}</h1>
        <small><i class="bi bi-calendar3"></i> {{ $berita->published_at?->format('d M Y') }}</small>
    </div>
</div>
<nav class="bg-white border-bottom py-2">
    <div class="container">
        <small class="text-muted">Beranda / <a href="{{ route('berita.index') }}" style="color:#0F6E56">Berita</a> / <span style="color:#0F6E56">{{ Str::limit($berita->judul, 40) }}</span></small>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            @if($berita->gambar)
                <img src="{{ Storage::url($berita->gambar) }}" class="img-fluid rounded mb-4 w-100" style="max-height:400px;object-fit:cover" alt="{{ $berita->judul }}">
            @endif
            <div class="card p-4">
                {!! nl2br(e($berita->konten)) !!}
            </div>
            <div class="mt-4">
                <a href="{{ route('berita.index') }}" class="btn btn-hijau"><i class="bi bi-arrow-left"></i> Kembali ke daftar berita</a>
            </div>
        </div>
    </div>
</div>
@endsection