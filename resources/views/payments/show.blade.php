@extends('layouts.app')

@section('title', 'Detail Pembayaran — BFC Academy')
@section('page-title', 'Detail Pembayaran')

@section('content')
<div class="card" style="max-width:720px;">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/bfc-logo.jpg') }}" alt="BFC Academy" style="width:52px;height:52px;border-radius:6px;object-fit:cover;border:1px solid #1a2332;">
                <div>
                    <h5 class="mb-0" style="font-weight:700;color:#1a2332;letter-spacing:0.5px;">BFC ACADEMY</h5>
                    <div class="text-muted small">Kuitansi Resmi Pembayaran • Est. 2010</div>
                </div>
            </div>
            <span class="badge {{ $payment->status === 'lunas' ? 'badge-lunas' : 'badge-belum' }}" style="font-size:.9rem;padding:7px 14px;">
                {{ $payment->status === 'lunas' ? 'LUNAS' : 'BELUM LUNAS' }}
            </span>
        </div>

        <table class="table table-borderless mb-0" style="font-size:.9rem;">
            <tr>
                <th style="width:180px;color:#6c757d;font-weight:500;">Pemain</th>
                <td>
                    @if($payment->player)
                        <a href="{{ route('players.show', $payment->player) }}" class="text-decoration-none">
                            <strong>{{ $payment->player->nama }}</strong>
                        </a>
                        <div class="text-muted small">Telp: {{ $payment->player->no_telepon }}</div>
                    @else
                        <span class="text-muted">Data Pemain Terhapus</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th style="color:#6c757d;font-weight:500;">Program</th>
                <td>
                    @if($payment->program)
                        <a href="{{ route('programs.show', $payment->program) }}" class="text-decoration-none">
                            {{ $payment->program->nama_program }}
                        </a>
                    @else
                        <span class="text-muted">Data Program Terhapus</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th style="color:#6c757d;font-weight:500;">Tanggal Pembayaran</th>
                <td>{{ \Carbon\Carbon::parse($payment->tanggal_bayar)->format('d F Y') }}</td>
            </tr>
            <tr>
                <th style="color:#6c757d;font-weight:500;">Jumlah Dibayar</th>
                <td><strong style="color:#2c5282;font-size:1.1rem;">Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <th style="color:#6c757d;font-weight:500;">Metode Pembayaran</th>
                <td><span class="text-capitalize">{{ $payment->metode_pembayaran }}</span></td>
            </tr>
            <tr>
                <th style="color:#6c757d;font-weight:500;">Keterangan</th>
                <td>{{ $payment->keterangan ?? '-' }}</td>
            </tr>
            <tr>
                <th style="color:#6c757d;font-weight:500;">Waktu Pencatatan</th>
                <td class="text-muted small">{{ $payment->created_at ? $payment->created_at->format('d/m/Y H:i') : '-' }}</td>
            </tr>
        </table>
    </div>
    <div class="card-footer bg-white d-flex gap-2 py-3">
        <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
        <form action="{{ route('payments.destroy', $payment) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
        </form>
    </div>
</div>
@endsection
