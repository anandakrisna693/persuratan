@extends('layouts.app')

@section('title', 'Tambah Jabatan')

@section('content')
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Tambah Jabatan</h4>

            <a href="{{ route('jabatan.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <form action="{{ route('jabatan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nama_jabatan" class="form-label">
                    Nama Jabatan
                </label>

                <input type="text" name="nama_jabatan" id="nama_jabatan"
                    class="form-control @error('nama_jabatan') is-invalid @enderror" value="{{ old('nama_jabatan') }}"
                    placeholder="Masukkan nama jabatan" required>

                @error('nama_jabatan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('jabatan.index') }}" class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </div>
        </form>

    </div>
@endsection
