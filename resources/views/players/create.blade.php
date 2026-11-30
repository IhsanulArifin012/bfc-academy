@extends('layouts.app')

@section('title', 'Tambah Pemain — BFC Academy')
@section('page-title', 'Tambah Pemain')

@section('content')
<div class="card" style="max-width:720px;">
    <div class="card-body p-4">
        <form action="{{ route('players.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Ahmad Fauzi">
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                    @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select class="form-select @error('jenis_kelamin') is-invalid @enderror" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">— Pilih —</option>
                        <option value="L" {{ old('jenis_kelamin', 'L') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="no_telepon" class="form-label">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('no_telepon') is-invalid @enderror" id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}" required placeholder="08xxxxxxxxxx">
                    @error('no_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', 'nonaktif') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat Domisili <span class="text-danger">*</span></label>
                <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3" required placeholder="Alamat lengkap tempat tinggal">{{ old('alamat') }}</textarea>
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto Pemain</label>
                
                {{-- Live Preview Box --}}
                <div id="preview-container" class="mb-2 d-none">
                    <div class="d-flex align-items-center gap-3 p-2 bg-light border rounded">
                        <img id="preview-image" src="" alt="Preview Foto" style="width:70px;height:70px;object-fit:cover;border-radius:4px;border:1px solid #ced4da;">
                        <div>
                            <div id="file-name" class="fw-semibold small text-truncate" style="max-width:320px;"></div>
                            <div id="file-size" class="text-muted small"></div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle small mt-1">Foto Siap Diupload</span>
                        </div>
                    </div>
                </div>

                <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" accept="image/*" onchange="previewSelectedImage(this)">
                <div class="form-text">Pilih foto format JPG, JPEG, atau PNG (Maks 2MB). Foto akan langsung terdeteksi.</div>
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="tanggal_bergabung" class="form-label">Tanggal Bergabung <span class="text-danger">*</span></label>
                <input type="date" class="form-control @error('tanggal_bergabung') is-invalid @enderror" id="tanggal_bergabung" name="tanggal_bergabung" value="{{ old('tanggal_bergabung', date('Y-m-d')) }}" required>
                @error('tanggal_bergabung') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-accent">Simpan Pemain</button>
                <a href="{{ route('players.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewSelectedImage(input) {
        var container = document.getElementById('preview-container');
        var preview = document.getElementById('preview-image');
        var nameSpan = document.getElementById('file-name');
        var sizeSpan = document.getElementById('file-size');

        if (input.files && input.files[0]) {
            var file = input.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                nameSpan.textContent = file.name;
                sizeSpan.textContent = (file.size / 1024).toFixed(1) + ' KB';
                container.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            container.classList.add('d-none');
        }
    }
</script>
@endpush
