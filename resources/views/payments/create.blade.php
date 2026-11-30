@extends('layouts.app')

@section('title', 'Catat Pembayaran — BFC Academy')
@section('page-title', 'Catat Pembayaran')

@section('content')
<div class="card" style="max-width:720px;">
    <div class="card-body p-4">
        <form action="{{ route('payments.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="player_id" class="form-label">Pemain <span class="text-danger">*</span></label>
                <select class="form-select @error('player_id') is-invalid @enderror" id="player_id" name="player_id" required>
                    <option value="">— Pilih Pemain —</option>
                    @foreach($players as $player)
                        <option value="{{ $player->id }}" {{ old('player_id') == $player->id ? 'selected' : '' }}>
                            {{ $player->nama }} ({{ $player->no_telepon }})
                        </option>
                    @endforeach
                </select>
                @error('player_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="program_id" class="form-label">Program Latihan <span class="text-danger">*</span></label>
                <select class="form-select @error('program_id') is-invalid @enderror" id="program_id" name="program_id" required>
                    <option value="">— Pilih Program —</option>
                    @foreach($programs as $program)
                        <option value="{{ $program->id }}" data-biaya="{{ (int)$program->biaya }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>
                            {{ $program->nama_program }} — Rp {{ number_format($program->biaya, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                @error('program_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="jumlah" class="form-label">Jumlah Pembayaran (Rp) <span class="text-danger">*</span></label>
                    <input type="number" step="1000" min="0" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" required placeholder="Contoh: 250000">
                    @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="tanggal_bayar" class="form-label">Tanggal Bayar <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_bayar') is-invalid @enderror" id="tanggal_bayar" name="tanggal_bayar" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" required>
                    @error('tanggal_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="metode_pembayaran" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                    <select class="form-select @error('metode_pembayaran') is-invalid @enderror" id="metode_pembayaran" name="metode_pembayaran" required>
                        <option value="tunai" {{ old('metode_pembayaran') === 'tunai' ? 'selected' : '' }}>Tunai / Cash</option>
                        <option value="transfer" {{ old('metode_pembayaran') === 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                    </select>
                    @error('metode_pembayaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label">Status Pembayaran <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="lunas" {{ old('status', 'lunas') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="belum_lunas" {{ old('status') === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="keterangan" class="form-label">Keterangan / Catatan</label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="2" placeholder="Contoh: Iuran bulan November 2026">{{ old('keterangan') }}</textarea>
                @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-accent">Simpan Pembayaran</button>
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('program_id').addEventListener('change', function() {
        var selectedOption = this.options[this.selectedIndex];
        var biaya = selectedOption.getAttribute('data-biaya');
        var jumlahInput = document.getElementById('jumlah');
        if (biaya && (!jumlahInput.value || jumlahInput.value == '0')) {
            jumlahInput.value = biaya;
        }
    });
</script>
@endpush
