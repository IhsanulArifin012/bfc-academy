@extends('layouts.app')

@section('title', 'Tambah Program Latihan — BFC Academy')
@section('page-title', 'Tambah Program Latihan')

@section('content')
<div class="card" style="max-width:720px;">
    <div class="card-body p-4">
        <form action="{{ route('programs.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nama_program" class="form-label">Nama Program <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama_program') is-invalid @enderror" id="nama_program" name="nama_program" value="{{ old('nama_program') }}" required placeholder="Contoh: Kelas U-12 Reguler">
                @error('nama_program') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi Program</label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3" placeholder="Penjelasan singkat fokus latihan dan target usia">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="jadwal" class="form-label">Jadwal Latihan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('jadwal') is-invalid @enderror" id="jadwal" name="jadwal" value="{{ old('jadwal') }}" required placeholder="Contoh: Setiap Sabtu & Minggu, 16:00 - 18:00">
                    @error('jadwal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="biaya" class="form-label">Biaya Pendaftaran / Bulanan (Rp) <span class="text-danger">*</span></label>
                    <input type="number" step="1000" min="0" class="form-control @error('biaya') is-invalid @enderror" id="biaya" name="biaya" value="{{ old('biaya', 0) }}" required placeholder="Contoh: 250000">
                    @error('biaya') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="coach_id" class="form-label">Pelatih Penanggung Jawab</label>
                    <select class="form-select @error('coach_id') is-invalid @enderror" id="coach_id" name="coach_id">
                        <option value="">— Belum Ditentukan —</option>
                        @foreach($coaches as $coach)
                            <option value="{{ $coach->id }}" {{ old('coach_id') == $coach->id ? 'selected' : '' }}>
                                {{ $coach->nama }} {{ $coach->spesialisasi ? '(' . $coach->spesialisasi . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('coach_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-accent">Simpan Program</button>
                <a href="{{ route('programs.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
