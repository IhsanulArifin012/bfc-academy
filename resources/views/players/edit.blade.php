@extends('layouts.app')

@section('title', 'Edit Pemain — BFC Academy')
@section('page-title', 'Edit Pemain')

@section('content')
<div class="card" style="max-width:720px;">
    <div class="card-body p-4">
        <form action="{{ route('players.update', $player) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $player->nama) }}" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $player->tanggal_lahir ? \Carbon\Carbon::parse($player->tanggal_lahir)->format('Y-m-d') : '') }}" required>
                    @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select class="form-select @error('jenis_kelamin') is-invalid @enderror" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">— Pilih —</option>
                        <option value="L" {{ old('jenis_kelamin', $player->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $player->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="no_telepon" class="form-label">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('no_telepon') is-invalid @enderror" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $player->no_telepon) }}" required>
                    @error('no_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="aktif" {{ old('status', $player->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $player->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat Domisili <span class="text-danger">*</span></label>
                <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3" required>{{ old('alamat', $player->alamat) }}</textarea>
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto Pemain</label>

                {{-- Current / Live Preview Box --}}
                <div class="mb-3">
                    <div class="d-flex align-items-center gap-3 p-2 bg-light border rounded" style="max-width:400px;">
                        @if($player->foto)
                            <img id="preview-image" src="{{ asset('storage/' . $player->foto) }}" alt="Foto {{ $player->nama }}" style="width:70px;height:70px;object-fit:cover;border-radius:4px;border:1px solid #ced4da;">
                            <div>
                                <div id="preview-badge" class="badge bg-secondary mb-1">Foto Saat Ini</div>
                                <div id="preview-info" class="text-muted small">Pilih file baru di bawah untuk mengganti foto.</div>
                            </div>
                        @else
                            <div id="no-photo-placeholder" class="d-flex align-items-center justify-content-center bg-white border rounded" style="width:70px;height:70px;">
                                <i class="bi bi-person text-secondary" style="font-size:2rem;"></i>
                            </div>
                            <img id="preview-image" src="" alt="Preview Foto" class="d-none" style="width:70px;height:70px;object-fit:cover;border-radius:4px;border:1px solid #ced4da;">
                            <div>
                                <div id="preview-badge" class="badge bg-secondary mb-1">Belum Ada Foto</div>
                                <div id="preview-info" class="text-muted small">Pilih file foto untuk menambahkan foto profil.</div>
                            </div>
                        @endif
                    </div>
                </div>

                <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" accept="image/*" onchange="previewSelectedImage(this)">
                <div class="form-text">Biarkan kosong jika tidak ingin mengganti foto. Maks 2MB.</div>
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="tanggal_bergabung" class="form-label">Tanggal Bergabung <span class="text-danger">*</span></label>
                <input type="date" class="form-control @error('tanggal_bergabung') is-invalid @enderror" id="tanggal_bergabung" name="tanggal_bergabung" value="{{ old('tanggal_bergabung', $player->tanggal_bergabung ? \Carbon\Carbon::parse($player->tanggal_bergabung)->format('Y-m-d') : '') }}" required>
                @error('tanggal_bergabung') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-accent">Simpan Perubahan</button>
                <a href="{{ route('players.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewSelectedImage(input) {
        var preview = document.getElementById('preview-image');
        var placeholder = document.getElementById('no-photo-placeholder');
        var badge = document.getElementById('preview-badge');
        var info = document.getElementById('preview-info');

        if (input.files && input.files[0]) {
            var file = input.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                if (placeholder) {
                    placeholder.classList.add('d-none');
                }
                badge.className = 'badge bg-success mb-1';
                badge.textContent = 'Foto Baru Terdeteksi';
                info.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
