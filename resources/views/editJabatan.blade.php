@extends('layouts.app')

@section('title', 'Edit Jabatan')

@section('content')
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Edit Jabatan</h4>

            <a href="{{ route('jabatan.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <form action="{{ route('jabatan.update', $jabatan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_jabatan" class="form-label">Nama Jabatan</label>

                <input type="text" name="nama_jabatan" id="nama_jabatan"
                    class="form-control @error('nama_jabatan') is-invalid @enderror"
                    value="{{ old('nama_jabatan', $jabatan->nama_jabatan) }}" placeholder="Masukkan nama jabatan">

                @error('nama_jabatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Perubahan
            </button>

            <a href="{{ route('jabatan.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </form>
    </div>
@endsection
