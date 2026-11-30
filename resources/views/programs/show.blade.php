@extends('layouts.app')

@section('title', 'Detail Program — BFC Academy')
@section('page-title', 'Detail Program')

@section('content')
<div class="card mb-4" style="max-width:800px;">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h4 class="mb-1" style="font-weight:700;color:#1a2332;">{{ $program->nama_program }}</h4>
                <span class="badge {{ $program->status === 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                    {{ ucfirst($program->status) }}
                </span>
            </div>
            <div class="text-end">
                <div class="text-muted small">Biaya</div>
                <h5 class="mb-0" style="color:#2c5282;font-weight:700;">Rp {{ number_format($program->biaya, 0, ',', '.') }}</h5>
            </div>
        </div>

        <table class="table table-borderless mb-3" style="font-size:.9rem;">
            <tr>
                <th style="width:180px;color:#6c757d;font-weight:500;">Pelatih</th>
                <td>
                    @if($program->coach)
                        <a href="{{ route('coaches.show', $program->coach) }}" class="text-decoration-none">
                            <strong>{{ $program->coach->nama }}</strong>
                        </a>
                        @if($program->coach->spesialisasi)
                            <span class="text-muted small">({{ $program->coach->spesialisasi }})</span>
                        @endif
                    @else
                        <span class="text-muted">Belum Ditentukan</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th style="color:#6c757d;font-weight:500;">Jadwal Latihan</th>
                <td>{{ $program->jadwal }}</td>
            </tr>
            <tr>
                <th style="color:#6c757d;font-weight:500;">Deskripsi</th>
                <td>{{ $program->deskripsi ?? '-' }}</td>
            </tr>
        </table>

        <hr class="my-4" style="border-color:#e2e5ea;">

        <h6 style="font-weight:600;color:#1a2332;margin-bottom:12px;">Daftar Peserta / Riwayat Pembayaran Program:</h6>
        <div class="table-responsive">
            <table class="table table-sm table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:40px;">No</th>
                        <th>Nama Pemain</th>
                        <th>Tanggal Bayar</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($program->payments as $k => $payment)
                    <tr>
                        <td>{{ $k + 1 }}</td>
                        <td>
                            @if($payment->player)
                                <a href="{{ route('players.show', $payment->player) }}" class="text-decoration-none">
                                    {{ $payment->player->nama }}
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($payment->tanggal_bayar)->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</td>
                        <td><span class="text-capitalize">{{ $payment->metode_pembayaran }}</span></td>
                        <td>
                            <span class="badge {{ $payment->status === 'lunas' ? 'badge-lunas' : 'badge-belum' }}">
                                {{ $payment->status === 'lunas' ? 'Lunas' : 'Belum Lunas' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Belum ada peserta / pembayaran untuk program ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white d-flex gap-2 py-3">
        <a href="{{ route('programs.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        <a href="{{ route('programs.edit', $program) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
        <form action="{{ route('programs.destroy', $program) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
        </form>
    </div>
</div>
@endsection
