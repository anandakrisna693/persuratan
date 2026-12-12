@extends('layouts.app')

@section('title', 'Jabatan')

@section('content')

    <style>
        /* HEADER */
        .jabatan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .jabatan-title {
            color: #243f6b;
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .jabatan-description {
            color: #8492a6;
            font-size: 14px;
            margin-bottom: 0;
        }

        /* TOMBOL */
        .btn-akademik {
            border-radius: 7px;
            padding: 10px 15px;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-add {
            background: #243f6b;
            border-color: #243f6b;
            color: white;
        }

        .btn-add:hover {
            background: #345b91;
            border-color: #345b91;
            color: white;
        }

        /* TABEL */
        .jabatan-table {
            margin-bottom: 0;
            font-size: 14px;
        }

        /* HEADER TABEL */
        .jabatan-table thead th {
            background-color: #edf3fa !important;
            color: #243f6b !important;
            font-size: 15px;
            font-weight: 600;
            padding: 15px;
            border-bottom: 2px solid #dce5f0;
            white-space: nowrap;
        }

        .jabatan-table tbody td {
            padding: 15px;
            color: #64748b !important;
            font-size: 15px;
            font-weight: 400 !important;
        }

        /* Hilangkan bold pada isi tabel */
        .jabatan-table tbody td strong,
        .jabatan-table tbody td b,
        .jabatan-table tbody td .fw-semibold,
        .jabatan-table tbody td .fw-bold,
        .jabatan-table tbody td.nama-jabatan {
            font-weight: 400 !important;
        }

        .jabatan-table tbody tr:hover {
            background: #f7f9fc;
        }

        .jabatan-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* NOMOR */
        .nomor-jabatan {
            color: #8492a6;
            font-weight: 600;
        }

        /* NAMA JABATAN */
        .nama-jabatan {
            color: #334155;
            font-weight: 600;
        }

        /* AKSI */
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
        <div class="jabatan-header">

            <div>
                <h4 class="jabatan-title">
                    <i class="bi bi-person-badge-fill me-2"></i>
                    Data Jabatan
                </h4>

                <p class="jabatan-description">
                    Informasi dan pengelolaan jabatan pegawai.
                </p>
            </div>

            <a href="{{ route('jabatan.create') }}" class="btn btn-akademik btn-add">

                <i class="bi bi-plus-lg me-1"></i>
                Tambah Jabatan

            </a>

        </div>

        {{-- TABEL --}}
        <div class="table-responsive">

            <table class="table table-hover align-middle jabatan-table">

                <thead>
                    <tr>
                        <th width="80">No.</th>
                        <th>Nama Jabatan</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($jabatan as $data)
                        <tr>

                            <td class="nomor-jabatan">
                                {{ $loop->iteration }}
                            </td>

                            <td class="nama-jabatan">
                                {{ $data->nama_jabatan }}
                            </td>

                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-2">

                                    {{-- EDIT --}}
                                    <a href="{{ route('jabatan.edit', $data->id) }}" class="btn btn-aksi aksi-edit"
                                        title="Edit Jabatan">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    {{-- HAPUS --}}
                                    <form action="{{ route('jabatan.destroy', $data->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus data jabatan ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-aksi aksi-hapus" title="Hapus Jabatan">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="text-center py-5">

                                <i class="bi bi-person-badge text-secondary" style="font-size: 40px;"></i>

                                <h6 class="mt-3 fw-semibold">
                                    Belum Ada Data Jabatan
                                </h6>

                                <p class="text-secondary small mb-0">
                                    Silakan tambahkan data jabatan terlebih dahulu.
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
