@extends('layouts.public')

@section('title', 'Galeri — MI Nurul Huda')

@section('content')
<div class="page-hero">
    <div class="container text-center">
        <h1 class="fw-bold">Galeri Foto</h1>
        <p class="mb-0">Dokumentasi kegiatan MI Nurul Huda</p>
    </div>
</div>
<nav class="bg-white border-bottom py-2">
    <div class="container">
        <small class="text-muted">Beranda / <span style="color:#0F6E56">Galeri Foto</span></small>
    </div>
</nav>

<div class="container py-5">
    <div class="row g-3">
        @forelse($galeri as $item)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100">
                <img src="{{ Storage::url($item->foto) }}" class="card-img-top" style="height:160px;object-fit:cover" alt="{{ $item->judul }}">
                <div class="card-body p-2">
                    <p class="small fw-500 mb-0">{{ $item->judul }}</p>
                    @if($item->album)
                        <small class="text-muted">{{ $item->album }}</small>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-images" style="font-size:48px;color:#9FE1CB"></i>
            <p class="text-muted mt-3">Belum ada foto.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection