@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
    <div class="content-card">

        <div class="mb-4">
            <h4>Edit Data Mahasiswa</h4>
            <p class="text-secondary">
                Silakan ubah data mahasiswa di bawah ini.
            </p>
        </div>

        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Mahasiswa</label>
                <input type="text" class="form-control" value="{{ $user->name }}" readonly>
            </div>


            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control" value="{{ old('nim', $mahasiswa->nim) }}"
                    required>
                @error('nim')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                @error('alamat')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" class="form-control"
                    value="{{ old('tgl_lahir', $mahasiswa->tgl_lahir) }}" required>
                @error('tgl_lahir')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control"
                    value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir) }}" required>
                @error('tempat_lahir')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="j_kel" class="form-select" required>
                    <option value="">Pilih Jenis Kelamin</option>

                    <option value="L" {{ old('j_kel', $mahasiswa->j_kel) == 'L' ? 'selected' : '' }}>
                        Laki-laki
                    </option>

                    <option value="P" {{ old('j_kel', $mahasiswa->j_kel) == 'P' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
                @error('j_kel')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="no_telp" class="form-control" value="{{ old('no_telp', $mahasiswa->no_telp) }}"
                    required>
                @error('no_telp')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Mahasiswa</label>

                @if ($mahasiswa->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $mahasiswa->foto) }}" alt="Foto Mahasiswa" width="120"
                            height="120" style="object-fit: cover; border-radius: 8px;">
                    </div>
                @else
                    <p class="text-muted">Belum ada foto mahasiswa.</p>
                @endif

                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                    class="form-control">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti foto.
                </small>

                @error('foto')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">
                Batal
            </a>


        </form>
    </div>
@endsection
