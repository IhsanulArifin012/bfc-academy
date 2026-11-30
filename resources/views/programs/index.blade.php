@extends('layouts.app')

@section('title', 'Program Latihan — BFC Academy')
@section('page-title', 'Program Latihan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <form action="{{ route('programs.index') }}" method="GET" class="d-flex gap-2" style="max-width:360px;">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari program / pelatih..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('programs.create') }}" class="btn btn-sm btn-accent"><i class="bi bi-plus-lg me-1"></i>Tambah Program</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-bordered mb-0">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Nama Program</th>
                    <th>Pelatih</th>
                    <th>Jadwal</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($programs as $i => $program)
                <tr>
                    <td>{{ $programs->firstItem() + $i }}</td>
                    <td>
                        <strong>{{ $program->nama_program }}</strong>
                        @if($program->deskripsi)
                            <div class="text-muted small text-truncate" style="max-width:240px;">{{ $program->deskripsi }}</div>
                        @endif
                    </td>
                    <td>{{ $program->coach ? $program->coach->nama : '<Belum Ditentukan>' }}</td>
                    <td>{{ $program->jadwal }}</td>
                    <td>Rp {{ number_format($program->biaya, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $program->status === 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                            {{ ucfirst($program->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('programs.show', $program) }}" class="btn btn-sm btn-outline-primary" title="Lihat"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('programs.edit', $program) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('programs.destroy', $program) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data program latihan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($programs->hasPages())
    <div class="card-footer bg-white d-flex justify-content-end py-2">
        {{ $programs->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
