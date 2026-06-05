@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.pesan.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card p-4" style="max-width:600px">
    <h6 style="color:#26215C" class="mb-4"><i class="bi bi-envelope-open"></i> Detail Pesan</h6>
    <table class="table table-sm table-borderless mb-4">
        <tr><td class="text-muted" style="width:100px">Dari</td><td>: <strong>{{ $pesan->nama }}</strong></td></tr>
        <tr><td class="text-muted">Email</td><td>: {{ $pesan->email }}</td></tr>
        <tr><td class="text-muted">Subjek</td><td>: {{ $pesan->subjek }}</td></tr>
        <tr><td class="text-muted">Tanggal</td><td>: {{ $pesan->created_at->format('d M Y, H:i') }} WIB</td></tr>
    </table>
    <div class="p-3 rounded" style="background:#f8f9fa;border:0.5px solid #e0e0e0">
        <p class="mb-0">{{ $pesan->pesan }}</p>
    </div>
    <div class="mt-4 d-flex gap-2">
        <a href="mailto:{{ $pesan->email }}" class="btn btn-primary"><i class="bi bi-reply"></i> Balas via Email</a>
        <form action="{{ route('admin.pesan.destroy', $pesan) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
        </form>
    </div>
</div>
@endsection