@extends('layouts.admin')

@section('title', 'Kelola Prestasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h6 class="mb-0" style="color:#26215C">Semua Prestasi ({{ $prestasi->total() }})</h6>
    <a href="{{ route('admin.prestasi.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Prestasi</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Nama Prestasi</th><th>Nama Siswa</th><th>Tingkat</th><th>Tahun</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($prestasi as $i => $item)
                <tr>
                    <td>{{ $prestasi->firstItem() + $i }}</td>
                    <td>{{ Str::limit($item->nama_prestasi, 40) }}</td>
                    <td>{{ $item->nama_siswa }}</td>
                    <td><span class="badge" style="background:#E1F5EE;color:#0F6E56">{{ $item->tingkat }}</span></td>
                    <td>{{ $item->tahun }}</td>
                    <td>
                        <a href="{{ route('admin.prestasi.edit', $item) }}" class="btn btn-sm me-1" style="background:#EEEDFE;color:#534AB7"><i class="bi bi-pencil"></i> Edit</a>
                        <form action="{{ route('admin.prestasi.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus prestasi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm" style="background:#FCEBEB;color:#791F1F"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data prestasi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $prestasi->links() }}</div>
</div>
@endsection