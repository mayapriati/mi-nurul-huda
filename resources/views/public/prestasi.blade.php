@extends('layouts.public')

@section('title', 'Prestasi — MI Nurul Huda')

@section('content')
<div class="page-hero">
    <div class="container text-center">
        <h1 class="fw-bold">Prestasi</h1>
        <p class="mb-0">Pencapaian siswa dan guru MI Nurul Huda</p>
    </div>
</div>
<nav class="bg-white border-bottom py-2">
    <div class="container">
        <small class="text-muted">Beranda / <span style="color:#0F6E56">Prestasi</span></small>
    </div>
</nav>

<div class="container py-5">
    <div class="row g-3">
        @forelse($prestasi as $item)
        <div class="col-md-6">
            <div class="card p-3 d-flex flex-row align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:50%;background:#FAEEDA;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="bi bi-trophy-fill" style="color:#854F0B;font-size:20px"></i>
                </div>
                <div>
                    <h6 class="mb-1">{{ $item->nama_prestasi }}</h6>
                    <small class="text-muted">{{ $item->nama_siswa }} · {{ $item->tahun }}</small><br>
                    <span class="badge mt-1" style="background:#E1F5EE;color:#0F6E56">{{ $item->tingkat }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-trophy" style="font-size:48px;color:#9FE1CB"></i>
            <p class="text-muted mt-3">Belum ada data prestasi.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection