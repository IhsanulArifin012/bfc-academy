@extends('layouts.app')

@section('title', 'Detail Pemain — BFC Academy')
@section('page-title', 'Detail Pemain')

@section('content')
<div class="card" style="max-width:720px;">
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-4 text-center mb-3 mb-md-0">
                @if($player->foto)
                    <img src="{{ asset('storage/' . $player->foto) }}" alt="Foto {{ $player->nama }}" class="img-fluid border" style="max-height:220px;border-radius:6px;object-fit:cover;box-shadow:0 1px 3px rgba(0,0,0,0.08);" onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\'d-flex align-items-center justify-content-center bg-light border rounded\' style=\'height:160px;\'><i class=\'bi bi-person text-secondary\' style=\'font-size:3rem;\'></i></div>';">
                @else
                    <div class="d-flex align-items-center justify-content-center bg-light" style="height:160px;border-radius:6px;border:1px solid #e2e5ea;">
                        <i class="bi bi-person" style="font-size:3rem;color:#adb5bd;"></i>
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <table class="table table-borderless mb-0" style="font-size:.9rem;">
                    <tr><th style="width:160px;color:#6c757d;font-weight:500;">Nama</th><td><strong>{{ $player->nama }}</strong></td></tr>
                    <tr><th style="color:#6c757d;font-weight:500;">Tanggal Lahir</th><td>{{ \Carbon\Carbon::parse($player->tanggal_lahir)->format('d F Y') }}</td></tr>
                    <tr><th style="color:#6c757d;font-weight:500;">Jenis Kelamin</th><td>{{ $player->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                    <tr><th style="color:#6c757d;font-weight:500;">No. Telepon</th><td>{{ $player->no_telepon ?? '-' }}</td></tr>
                    <tr><th style="color:#6c757d;font-weight:500;">Alamat</th><td>{{ $player->alamat ?? '-' }}</td></tr>
                    <tr><th style="color:#6c757d;font-weight:500;">Tanggal Bergabung</th><td>{{ \Carbon\Carbon::parse($player->tanggal_bergabung)->format('d F Y') }}</td></tr>
                    <tr>
                        <th style="color:#6c757d;font-weight:500;">Status</th>
                        <td>
                            <span class="badge {{ $player->status === 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                                {{ ucfirst($player->status) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white d-flex gap-2 py-3">
        <a href="{{ route('players.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        <a href="{{ route('players.edit', $player) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
        <form action="{{ route('players.destroy', $player) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
        </form>
    </div>
</div>
@endsection
