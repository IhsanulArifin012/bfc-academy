@extends('layouts.app')

@section('title', 'Data Pemain — BFC Academy')
@section('page-title', 'Data Pemain')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <form action="{{ route('players.index') }}" method="GET" class="d-flex gap-2" style="max-width:360px;">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari pemain..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('players.create') }}" class="btn btn-sm btn-accent"><i class="bi bi-plus-lg me-1"></i>Tambah Pemain</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-bordered mb-0">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Pemain</th>
                    <th>Tanggal Lahir</th>
                    <th>No. Telepon</th>
                    <th>Status</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($players as $i => $player)
                <tr>
                    <td>{{ $players->firstItem() + $i }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($player->foto)
                                <img src="{{ asset('storage/' . $player->foto) }}" alt="Foto" style="width:34px;height:34px;border-radius:4px;object-fit:cover;border:1px solid #ced4da;" onerror="this.onerror=null;this.style.display='none';">
                            @else
                                <div class="bg-light border rounded d-flex align-items-center justify-content-center text-secondary small" style="width:34px;height:34px;">
                                    <i class="bi bi-person"></i>
                                </div>
                            @endif
                            <strong>{{ $player->nama }}</strong>
                        </div>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($player->tanggal_lahir)->format('d/m/Y') }}</td>
                    <td>{{ $player->no_telepon }}</td>
                    <td>
                        <span class="badge {{ $player->status === 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                            {{ ucfirst($player->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('players.show', $player) }}" class="btn btn-sm btn-outline-primary" title="Lihat"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('players.edit', $player) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('players.destroy', $player) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada data pemain.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($players->hasPages())
    <div class="card-footer bg-white d-flex justify-content-end py-2">
        {{ $players->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
