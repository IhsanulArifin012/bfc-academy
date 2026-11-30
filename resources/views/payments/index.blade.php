@extends('layouts.app')

@section('title', 'Data Pembayaran — BFC Academy')
@section('page-title', 'Data Pembayaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <form action="{{ route('payments.index') }}" method="GET" class="d-flex gap-2" style="max-width:360px;">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari pemain / program..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('payments.create') }}" class="btn btn-sm btn-accent"><i class="bi bi-plus-lg me-1"></i>Catat Pembayaran</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-bordered mb-0">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Nama Pemain</th>
                    <th>Program</th>
                    <th>Tanggal Bayar</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $i => $payment)
                <tr>
                    <td>{{ $payments->firstItem() + $i }}</td>
                    <td>
                        @if($payment->player)
                            <a href="{{ route('players.show', $payment->player) }}" class="text-decoration-none">
                                <strong>{{ $payment->player->nama }}</strong>
                            </a>
                        @else
                            <span class="text-muted"><Terhapus></span>
                        @endif
                    </td>
                    <td>{{ $payment->program ? $payment->program->nama_program : '<Terhapus>' }}</td>
                    <td>{{ \Carbon\Carbon::parse($payment->tanggal_bayar)->format('d/m/Y') }}</td>
                    <td>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</td>
                    <td><span class="text-capitalize">{{ $payment->metode_pembayaran }}</span></td>
                    <td>
                        <span class="badge {{ $payment->status === 'lunas' ? 'badge-lunas' : 'badge-belum' }}">
                            {{ $payment->status === 'lunas' ? 'Lunas' : 'Belum Lunas' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-primary" title="Lihat"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('payments.destroy', $payment) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">Belum ada catatan transaksi pembayaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
    <div class="card-footer bg-white d-flex justify-content-end py-2">
        {{ $payments->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
