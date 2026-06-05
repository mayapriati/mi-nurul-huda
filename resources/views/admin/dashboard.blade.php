@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center">
            <div class="fs-2 fw-bold" style="color:#534AB7">{{ $totalBerita }}</div>
            <div class="text-muted small"><i class="bi bi-newspaper"></i> Total Berita</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center">
            <div class="fs-2 fw-bold" style="color:#534AB7">{{ $totalGaleri }}</div>
            <div class="text-muted small"><i class="bi bi-images"></i> Total Galeri</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center">
            <div class="fs-2 fw-bold" style="color:#534AB7">{{ $totalPrestasi }}</div>
            <div class="text-muted small"><i class="bi bi-trophy"></i> Total Prestasi</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center">
            <div class="fs-2 fw-bold" style="color:#E24B4A">{{ $pesanBaru }}</div>
            <div class="text-muted small"><i class="bi bi-envelope"></i> Pesan Baru</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0" style="color:#26215C"><i class="bi bi-newspaper"></i> Berita Terbaru</h6>
                <a href="{{ route('admin.berita.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah</a>
            </div>
            <table class="table table-sm table-hover">
                <thead class="table-light">
                    <tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($beritaTerbaru as $item)
                    <tr>
                        <td>{{ Str::limit($item->judul, 35) }}</td>
                        <td><span class="badge" style="background:#E1F5EE;color:#0F6E56">{{ $item->kategori }}</span></td>
                        <td>
                            @if($item->status == 'tayang')
                                <span class="badge bg-success">Tayang</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.berita.edit', $item) }}" class="btn btn-sm" style="background:#EEEDFE;color:#534AB7"><i class="bi bi-pencil"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada berita</td></tr>
                    @endforelse
                </tbody>
            </table>
            <a href="{{ route('admin.berita.index') }}" class="btn btn-sm btn-outline-secondary mt-2">Lihat semua berita</a>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card p-4">
            <h6 class="mb-3" style="color:#26215C"><i class="bi bi-envelope"></i> Pesan Terbaru</h6>
            @forelse($pesanTerbaru as $item)
            <div class="d-flex justify-content-between align-items-start py-2 border-bottom">
                <div>
                    <p class="mb-0 small fw-500">{{ $item->nama }}</p>
                    <small class="text-muted">{{ Str::limit($item->subjek, 30) }}</small>
                </div>
                @if($item->status == 'baru')
                    <span class="badge-baru">Baru</span>
                @endif
            </div>
            @empty
            <p class="text-muted small">Belum ada pesan</p>
            @endforelse
            <a href="{{ route('admin.pesan.index') }}" class="btn btn-sm btn-outline-secondary mt-3">Lihat semua pesan</a>
        </div>
    </div>
</div>
@endsection