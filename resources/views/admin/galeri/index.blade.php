@extends('layouts.admin')

@section('title', 'Kelola Galeri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h6 class="mb-0" style="color:#26215C">Semua Foto ({{ $galeri->total() }})</h6>
    <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Foto</a>
</div>

<div class="row g-3">
    @forelse($galeri as $item)
    <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100">
            <img src="{{ Storage::url($item->foto) }}" class="card-img-top" style="height:150px;object-fit:cover" alt="{{ $item->judul }}">
            <div class="card-body p-2">
                <p class="small fw-500 mb-1">{{ Str::limit($item->judul, 30) }}</p>
                @if($item->album)
                    <small class="text-muted">{{ $item->album }}</small>
                @endif
            </div>
            <div class="card-footer bg-transparent p-2 d-flex gap-1">
                <a href="{{ route('admin.galeri.edit', $item) }}" class="btn btn-sm flex-fill" style="background:#EEEDFE;color:#534AB7"><i class="bi bi-pencil"></i></a>
                <form action="{{ route('admin.galeri.destroy', $item) }}" method="POST" class="flex-fill" onsubmit="return confirm('Hapus foto ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm w-100" style="background:#FCEBEB;color:#791F1F"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <i class="bi bi-images" style="font-size:48px;color:#AFA9EC"></i>
        <p class="text-muted mt-3">Belum ada foto</p>
    </div>
    @endforelse
</div>
<div class="mt-3">{{ $galeri->links() }}</div>
@endsection