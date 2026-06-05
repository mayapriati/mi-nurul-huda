@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
<div class="mb-4">
    <h6 class="mb-0" style="color:#26215C">Semua Pesan ({{ $pesan->total() }})</h6>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Pengirim</th><th>Email</th><th>Subjek</th><th>Masuk</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($pesan as $i => $item)
                <tr class="{{ $item->status == 'baru' ? 'fw-semibold' : '' }}">
                    <td>{{ $pesan->firstItem() + $i }}</td>
                    <td>{{ $item->nama }}</td>
                    <td><small>{{ $item->email }}</small></td>
                    <td>{{ Str::limit($item->subjek, 35) }}</td>
                    <td><small>{{ $item->created_at->format('d M Y') }}</small></td>
                    <td>
                        @if($item->status == 'baru')
                            <span class="badge-baru">Baru</span>
                        @else
                            <small class="text-muted">Dibaca</small>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.pesan.show', $item) }}" class="btn btn-sm me-1" style="background:#EEEDFE;color:#534AB7"><i class="bi bi-eye"></i> Lihat</a>
                        <form action="{{ route('admin.pesan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm" style="background:#FCEBEB;color:#791F1F"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada pesan masuk</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $pesan->links() }}</div>
</div>
@endsection