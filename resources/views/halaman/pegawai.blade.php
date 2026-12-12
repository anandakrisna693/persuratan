@extends('layouts.app')

@section('title', 'Pegawai')

@section('content')

    <style>
        /* HEADER */
        .pegawai-title {
            color: #243f6b;
            font-size: 23px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .pegawai-description {
            color: #8492a6;
            font-size: 14px;
            margin-bottom: 0;
        }

        .pegawai-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        /* TOMBOL TAMBAH */
        .btn-akademik {
            background: #243f6b;
            border: 1px solid #243f6b;
            color: white;
            border-radius: 7px;
            padding: 10px 15px;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-akademik:hover {
            background: #345b91;
            border-color: #345b91;
            color: white;
        }

        /* TABEL */
        .pegawai-table {
            margin-bottom: 0;
            font-size: 15px;
        }

        .pegawai-table thead th {
            background: #edf3fa;
            color: #243f6b;
            font-size: 15px;
            font-weight: 600;
            padding: 15px 12px;
            border-bottom: 2px solid #dce5f0;
            white-space: nowrap;
        }

        .pegawai-table tbody td {
            color: #64748b !important;
            font-size: 15px;
            font-weight: 400 !important;
            padding: 15px 12px;
            vertical-align: middle;
            border-color: #edf0f5;
        }

        .pegawai-table tbody td strong,
        .pegawai-table tbody td b,
        .pegawai-table tbody td .fw-semibold,
        .pegawai-table tbody td .fw-bold {
            font-weight: 400 !important;
        }

        .pegawai-table tbody tr:hover {
            background: #f7f9fc;
        }

        /* TOMBOL AKSI */
        .btn-aksi {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            padding: 0;
        }

        .aksi-edit {
            background: #edf3fa;
            color: #243f6b;
            border: 1px solid #d8e3f0;
        }

        .aksi-edit:hover {
            background: #243f6b;
            color: white;
        }

        .aksi-hapus {
            background: #fff0f0;
            color: #dc3545;
            border: 1px solid #f5d4d7;
        }

        .aksi-hapus:hover {
            background: #dc3545;
            color: white;
        }
    </style>

    <div class="content-card">

        {{-- HEADER --}}
        <div class="pegawai-header">

            <div>
                <h4 class="pegawai-title">
                    <i class="bi bi-person-lines-fill me-2"></i>
                    Tabel Data Pegawai
                </h4>

                <p class="pegawai-description">
                    Informasi dan pengelolaan data pegawai.
                </p>
            </div>

            <a href="{{ route('pegawai.create') }}" class="btn btn-akademik">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Pegawai
            </a>

        </div>

        {{-- TABEL PEGAWAI --}}
        <div class="table-responsive">

            <table class="table table-hover align-middle pegawai-table">

                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th>Nama Pegawai</th>
                        <th>Email</th>
                        <th>NIP</th>
                        <th>Jabatan</th>
                        <th>Jenis Kelamin</th>
                        <th>No. Telepon</th>
                        <th width="110" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pegawai as $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $data->nama }}</td>

                            <td>{{ $data->email }}</td>

                            <td>{{ $data->nip }}</td>

                            <td>{{ $data->nama_jabatan }}</td>

                            <td>
                                {{ $data->j_kel == 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </td>

                            <td>{{ $data->no_telp }}</td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    {{-- EDIT --}}
                                    <a href="{{ route('pegawai.edit', $data->id) }}" class="btn btn-aksi aksi-edit"
                                        title="Edit Pegawai">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    {{-- HAPUS --}}
                                    <form action="{{ route('pegawai.destroy', $data->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus data pegawai ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-aksi aksi-hapus" title="Hapus Pegawai">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">

                                <i class="bi bi-people text-secondary" style="font-size: 40px;"></i>

                                <h6 class="mt-3 fw-semibold">
                                    Belum Ada Data Pegawai
                                </h6>

                                <p class="text-secondary small mb-0">
                                    Silakan tambahkan data pegawai terlebih dahulu.
                                </p>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- SWEETALERT --}}
    @if (session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            Swal.fire({
                icon: 'success',
                title: 'Data Berhasil Disimpan!',
                text: @json(session('success')),
                confirmButtonText: 'Oke',
                timer: 3000,
                timerProgressBar: true
            });
        </script>
    @endif

@endsection
