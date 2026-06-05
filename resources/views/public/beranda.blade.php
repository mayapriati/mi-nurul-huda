@extends('layouts.public')

@section('title', 'Beranda — MI Nurul Huda')

@section('content')
<div class="hero">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">Selamat Datang di MI Nurul Huda</h1>
        <p class="mb-4">Madrasah Ibtidaiyah unggulan yang membentuk generasi berakhlak mulia, cerdas, dan berkarakter islami.</p>
        <a href="{{ route('profil') }}" class="btn btn-hijau btn-lg px-4">Lihat Profil Sekolah</a>
    </div>
</div>

<div class="container py-5">
    <div class="row g-3 mb-5 text-center">
        <div class="col-6 col-md-3">
            <div class="card p-3">
                <div class="fs-2 fw-bold" style="color:#0F6E56">320+</div>
                <div class="text-muted small">Siswa Aktif</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3">
                <div class="fs-2 fw-bold" style="color:#0F6E56">18</div>
                <div class="text-muted small">Guru & Staf</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3">
                <div class="fs-2 fw-bold" style="color:#0F6E56">42+</div>
                <div class="text-muted small">Prestasi</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3">
                <div class="fs-2 fw-bold" style="color:#0F6E56">1987</div>
                <div class="text-muted small">Tahun Berdiri</div>
            </div>
        </div>
    </div>

    @if($pengaturan)
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card p-4 h-100">
                <h5 class="section-title mb-3"><i class="bi bi-quote"></i> Sambutan Kepala Sekolah</h5>
                <p class="text-muted">{{ $pengaturan->sambutan ?? 'Selamat datang di website resmi MI Nurul Huda.' }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-4 h-100">
                <h5 class="section-title mb-3"><i class="bi bi-eye"></i> Visi Sekolah</h5>
                <p class="text-muted">Terwujudnya madrasah yang unggul dalam prestasi, berakhlak mulia, dan berwawasan islami.</p>
            </div>
        </div>
    </div>
    @endif

    <h4 class="section-title mb-4">Berita & Kegiatan Terbaru</h4>
    <div class="row g-4 mb-3">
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
        <div class="col-12">
            <p class="text-muted">Belum ada berita.</p>
        </div>
        @endforelse
    </div>
    <div class="text-end">
        <a href="{{ route('berita.index') }}" class="btn btn-outline-success">Lihat semua berita <i class="bi bi-arrow-right"></i></a>
    </div>
</div>
@endsection