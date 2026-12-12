@extends('layouts.app')

@section('title', 'Edit Role Akun')

@section('content')

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Edit Role Akun</h4>
                <p class="text-muted mb-0">Ubah hak akses pengguna.</p>
            </div>

            <a href="{{ route('manajemen-akun.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('manajemen-akun.update', $akun->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Pengguna</label>
                <input type="text" class="form-control" value="{{ $akun->name }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" value="{{ $akun->email }}" readonly>
            </div>

            <div class="mb-4">
                <label class="form-label">Role Pengguna</label>

                <select name="role" class="form-select" required>
                    <option value="admin" {{ old('role', $akun->role->value) === 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="mahasiswa" {{ old('role', $akun->role->value) === 'mahasiswa' ? 'selected' : '' }}>
                        Mahasiswa
                    </option>

                    <option value="pegawai" {{ old('role', $akun->role->value) === 'pegawai' ? 'selected' : '' }}>
                        Pegawai
                    </option>

                    <option value="dosen" {{ old('role', $akun->role->value) === 'dosen' ? 'selected' : '' }}>
                        Dosen
                    </option>
                </select>

                <small class="text-muted">
                    Pilih role sesuai hak akses pengguna.
                </small>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Perubahan
            </button>

            <a href="{{ route('manajemen-akun.index') }}" class="btn btn-secondary">
                Batal
            </a>

        </form>

    </div>

@endsection
