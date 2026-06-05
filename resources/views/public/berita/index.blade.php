@extends('layouts.public')

@section('title', 'Berita & Kegiatan — MI Nurul Huda')

@section('content')
<div class="page-hero">
    <div class="container text-center">
        <h1 class="fw-bold">Berita & Kegiatan</h1>
        <p class="mb-0">Informasi terkini dari MI Nurul Huda</p>
    </div>
</div>
<nav class="bg-white border-bottom py-2">
    <div class="container">
        <small class="text-muted">Beranda / <span style="color:#0F6E56">Berita & Kegiatan</span></small>
    </div>
</nav>

<div class="container py-5">
    <div class="row g-4">
        @forelse($berita as $item)
        <div class="col-md-4">
            <div class="card h-100">
                @if($item->gambar)
                    <img src="{{ Storage::url($item->gambar) }}" class="card-img-top" style="height:180px;object-fit:cover" alt="{{ $item->judul }}">
                @else
                    <div style="height:180px;background:#E1F5EE;display:flex;align-items:center;justify-content:center">
                        <i class="bi bi-image" style="font-size:40px;color:#9FE1CB"></i>
                    </div>
                @endif
                <div class="card-body">
                    <span class="badge mb-2" style="background:#0F6E56">{{ $item->kategori }}</span>
                    <h6 class="card-title">{{ $item->judul }}</h6>
                    {{ $item->published_at ? \Carbon\Carbon::parse($item->published_at)->format('d M Y') : '-' }}
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('berita.show', $item->slug) }}" class="btn btn-hijau btn-sm">Baca selengkapnya</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-newspaper" style="font-size:48px;color:#9FE1CB"></i>
            <p class="text-muted mt-3">Belum ada berita.</p>
        </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $berita->links() }}</div>
</div>
@endsection