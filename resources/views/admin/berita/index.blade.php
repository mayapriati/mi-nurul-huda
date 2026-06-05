@extends('layouts.admin')

@section('title', 'Kelola Berita')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h6 class="mb-0" style="color:#26215C">Semua Berita ({{ $berita->total() }})</h6>
    <a href="{{ route('admin.berita.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Berita</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($berita as $i => $item)
                <tr>
                    <td>{{ $berita->firstItem() + $i }}</td>
                    <td>{{ Str::limit($item->judul, 45) }}</td>
                    <td><span class="badge" style="background:#E1F5EE;color:#0F6E56">{{ $item->kategori }}</span></td>
                    <td>
                        @if($item->status == 'tayang')
                            <span class="badge bg-success">Tayang</span>
                        @else
                            <span class="badge bg-secondary">Draft</span>
                        @endif
                    </td>
                    <td><small>{{ $item->created_at->format('d M Y') }}</small></td>
                    <td>
                        <a href="{{ route('admin.berita.edit', $item) }}" class="btn btn-sm me-1" style="background:#EEEDFE;color:#534AB7"><i class="bi bi-pencil"></i> Edit</a>
                        <form action="{{ route('admin.berita.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus berita ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm" style="background:#FCEBEB;color:#791F1F"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada berita</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $berita->links() }}</div>
</div>
@endsection