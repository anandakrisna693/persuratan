@extends('layouts.app')

@section('title', 'Mahasiswa')

@section('content')
    <div class="content-card">
        <form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Data belum berhasil disimpan:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-3">
                {{-- <h4>Tambah Mahasiswa</h4> --}}
            </div>

            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input class="form-control form-control-sm" type="text" id="nim" name="nim"
                    value="{{ old('nim') }}">
                @error('nim')
                    <span class="text-danger">NIM tidak boleh kosong</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="users_id" class="form-label">Nama</label>

                <select name="users_id" id="users_id" class="form-select @error('users_id') is-invalid @enderror">

                    <option value="">-- Pilih Mahasiswa --</option>

                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('users_id') == $user->id)>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach

                </select>

                @error('users_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input class="form-control form-control-sm" type="text" id="alamat" name="alamat"
                    value="{{ old('alamat') }}">
                @error('alamat')
                    <span class="text-danger">Alamat tidak boleh kosong</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                <input class="form-control form-control-sm" type="date" id="tgl_lahir" name="tgl_lahir"
                    value="{{ old('tgl_lahir') }}">
                @error('tgl_lahir')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                <input class="form-control form-control-sm" type="text" id="tempat_lahir" name="tempat_lahir"
                    value="{{ old('tempat_lahir') }}">
                @error('tempat_lahir')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="j_kel" class="form-label">Jenis Kelamin</label>
                <select class="form-select form-select-sm" id="j_kel" name="j_kel">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="L" {{ old('j_kel') == 'L' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="P" {{ old('j_kel') == 'P' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
                @error('j_kel')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="no_telp" class="form-label">Nomor Telepon</label>
                <input class="form-control form-control-sm" type="text" id="no_telp" name="no_telp"
                    value="{{ old('no_telp') }}">
                @error('no_telp')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                    class="@error('foto') is-invalid @enderror">
            </div>

            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-secondary" href="{{ route('mahasiswa.index') }}">Batal</a>
        </form>
    </div>
@endsection
