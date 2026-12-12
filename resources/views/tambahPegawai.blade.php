@extends('layouts.app')

@section('title', 'Tambah Pegawai')

@section('content')
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Tambah Pegawai</h4>

            <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <form action="{{ route('pegawai.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="users_id" class="form-label">Nama Pegawai</label>
                <select name="users_id" id="users_id" class="form-select @error('users_id') is-invalid @enderror">
                    <option value="">-- Pilih Nama Pegawai --</option>

                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('users_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>

                @error('users_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="jabatan_id" class="form-label">Jabatan</label>
                <select name="jabatan_id" id="jabatan_id" class="form-select @error('jabatan_id') is-invalid @enderror">
                    <option value="">-- Pilih Jabatan --</option>

                    @foreach ($jabatan as $data)
                        <option value="{{ $data->id }}" {{ old('jabatan_id') == $data->id ? 'selected' : '' }}>
                            {{ $data->nama_jabatan }}
                        </option>
                    @endforeach
                </select>

                @error('jabatan_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nip" class="form-label">NIP</label>
                <input type="text" name="nip" id="nip" class="form-control @error('nip') is-invalid @enderror"
                    value="{{ old('nip') }}" placeholder="Masukkan NIP">

                @error('nip')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="j_kel" class="form-label">Jenis Kelamin</label>
                <select name="j_kel" id="j_kel" class="form-select @error('j_kel') is-invalid @enderror">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" {{ old('j_kel') == 'L' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="P" {{ old('j_kel') == 'P' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>

                @error('j_kel')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="no_telp" class="form-label">Nomor Telepon</label>
                <input type="text" name="no_telp" id="no_telp"
                    class="form-control @error('no_telp') is-invalid @enderror" value="{{ old('no_telp') }}"
                    placeholder="Masukkan nomor telepon">

                @error('no_telp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea name="alamat" id="alamat" rows="4" class="form-control @error('alamat') is-invalid @enderror"
                    placeholder="Masukkan alamat">{{ old('alamat') }}</textarea>

                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
            </button>

            <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </form>
    </div>
@endsection
