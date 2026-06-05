@extends('layouts.admin')

@section('title', 'Kelola Guru & Staf')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h6 class="mb-0" style="color:#26215C">Semua Guru & Staf ({{ $guru->total() }})</h6>
    <a href="{{ route('admin.guru-staf.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Jenis</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($guru as $i => $item)
                <tr>
                    <td>{{ $guru->firstItem() + $i }}</td>
                    <td>
                        @if($item->foto)
                            <img src="{{ Storage::url($item->foto) }}" class="rounded-circle" style="width:36px;height:36px;object-fit:cover" alt="{{ $item->nama }}">
                        @else
                            <div style="width:36px;height:36px;border-radius:50%;background:#E1F5EE;display:flex;align-items:center;justify-content:center">
                                <i class="bi bi-person-fill" style="color:#0F6E56"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jabatan }}</td>
                    <td><span class="badge" style="background:#E1F5EE;color:#0F6E56">{{ $item->jenis }}</span></td>
                    <td>
                        <a href="{{ route('admin.guru-staf.edit', $item) }}" class="btn btn-sm me-1" style="background:#EEEDFE;color:#534AB7"><i class="bi bi-pencil"></i> Edit</a>
                        <form action="{{ route('admin.guru-staf.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm" style="background:#FCEBEB;color:#791F1F"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data guru & staf</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $guru->links() }}</div>
</div>
@endsection