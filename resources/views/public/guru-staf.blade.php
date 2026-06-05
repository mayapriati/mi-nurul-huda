@extends('layouts.public')

@section('title', 'Guru & Staf — MI Nurul Huda')

@section('content')
<div class="page-hero">
    <div class="container text-center">
        <h1 class="fw-bold">Guru & Staf</h1>
        <p class="mb-0">Tenaga pendidik dan kependidikan MI Nurul Huda</p>
    </div>
</div>
<nav class="bg-white border-bottom py-2">
    <div class="container">
        <small class="text-muted">Beranda / <span style="color:#0F6E56">Guru & Staf</span></small>
    </div>
</nav>

<div class="container py-5">
    <div class="row g-4">
        @forelse($guru as $item)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card p-3 text-center h-100">
                @if($item->foto)
                    <img src="{{ Storage::url($item->foto) }}" class="rounded-circle mx-auto mb-3" style="width:80px;height:80px;object-fit:cover" alt="{{ $item->nama }}">
                @else
                    <div style="width:80px;height:80px;border-radius:50%;background:#E1F5EE;display:flex;align-items:center;justify-content:center;margin:0 auto 12px">
                        <i class="bi bi-person-fill" style="font-size:36px;color:#0F6E56"></i>
                    </div>
                @endif
                <h6 class="mb-1">{{ $item->nama }}</h6>
                <small class="text-muted">{{ $item->jabatan }}</small><br>
                <span class="badge mt-1" style="background:#E1F5EE;color:#0F6E56">{{ $item->jenis }}</span>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-people" style="font-size:48px;color:#9FE1CB"></i>
            <p class="text-muted mt-3">Belum ada data guru & staf.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection