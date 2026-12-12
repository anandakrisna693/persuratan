@extends('layouts.app')

@section('title', 'Mahasiswa')

@section('content')

    <style>
        /* HEADER HALAMAN */
        .mahasiswa-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .mahasiswa-title {
            font-size: 23px;
            font-weight: 600;
            color: #243f6b;
            margin-bottom: 6px;
        }

        .mahasiswa-description {
            font-size: 14px;
            color: #8492a6;
            margin-bottom: 0;
        }

        /* TOMBOL */
        .btn-akademik {
            font-size: 14px;
            padding: 10px 15px;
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
        .mahasiswa-table {
            font-size: 14px;
        }

        .mahasiswa-table thead th {
            background: #edf3fa;
            color: #243f6b;
            font-weight: 700;
            padding: 14px 12px;
            border-bottom: 2px solid #dce5f0;
            white-space: nowrap;
        }

        .mahasiswa-table tbody td {
            padding: 13px 12px;
            color: #475569;
            vertical-align: middle;
            border-color: #edf0f5;
        }

        .mahasiswa-table tbody tr:hover {
            background: #f7f9fc;
        }

        .mahasiswa-table tbody tr:last-child td {
            border-bottom: none;
        }


        /* .content-card .table {
                                    font-size: 15px;
                                }

                                .content-card .table thead th {
                                    font-size: 15px;
                                    font-weight: 600;
                                    padding: 15px 12px;
                                }

                                .content-card .table tbody td {
                                    font-size: 15px;
                                    padding: 15px 12px;
                                } */

        /* Menyamakan warna seluruh teks tabel */
        .table tbody td {
            color: #64748b !important;
        }

        /* Header tabel */
        .table thead th {
            color: #243f6b !important;
            font-weight: 600;
        }

        /* Seluruh isi tabel */
        .table tbody td {
            color: #64748b !important;
            font-weight: 400 !important;
            font-size: 15px;
        }

        /* Hilangkan ketebalan bold dari elemen di dalam tabel */
        .table tbody td strong,
        .table tbody td b,
        .table tbody td .fw-semibold,
        .table tbody td .fw-bold {
            font-weight: 400 !important;
        }

        /* FOTO */
        .foto-mahasiswa {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: transform .2s ease;
        }

        .foto-mahasiswa:hover {
            transform: scale(1.08);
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

        /* BADGE */
        .badge-jk {
            background: #edf3fa;
            color: #345b91;
            font-weight: 600;
            padding: 6px 9px;
            border-radius: 5px;
        }

        /* MODAL FOTO */
        #gambarPreview {
            max-height: 500px;
            max-width: 100%;
            object-fit: contain;
        }

        @media (max-width: 768px) {
            .mahasiswa-header {
                align-items: flex-start;
            }

            .mahasiswa-actions {
                width: 100%;
                display: flex;
                flex-wrap: wrap;
            }

            .mahasiswa-actions .btn {
                flex: 1;
            }
        }
    </style>

    <div class="content-card">

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="mahasiswa-header">

            <div>
                <h4 class="mahasiswa-title">
                    <i class="bi bi-people-fill me-2"></i>
                    Tabel Data Mahasiswa
                </h4>

                <p class="mahasiswa-description">
                    Informasi dan pengelolaan data mahasiswa.
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap mahasiswa-actions">

                <a href="{{ route('mahasiswa.create') }}" class="btn btn-akademik btn-add">

                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Mahasiswa

                </a>

                <a href="{{ route('mahasiswa.export') }}" class="btn btn-akademik btn-success">

                    <i class="bi bi-file-earmark-excel me-1"></i>
                    Export Excel

                </a>

                <a href="{{ route('mahasiswa.pdf') }}" class="btn btn-akademik btn-danger">

                    <i class="bi bi-file-earmark-pdf me-1"></i>
                    Export PDF

                </a>

            </div>

        </div>

        {{-- TABEL MAHASISWA --}}
        <div class="table-responsive">

            <table class="table table-hover align-middle mahasiswa-table">

                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Alamat</th>
                        <th>Tanggal Lahir</th>
                        <th>Tempat Lahir</th>
                        <th>Jenis Kelamin</th>
                        <th>Nomor Telepon</th>
                        <th class="text-center">Foto</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($mhs as $data)
                        <tr>

                            <td class="text-secondary">
                                {{ $loop->iteration }}
                            </td>

                            <td class="fw-semibold text-dark">
                                {{ $data->nim }}
                            </td>

                            <td class="fw-semibold text-dark">
                                {{ $data->nama }}
                            </td>

                            <td>
                                {{ $data->alamat }}
                            </td>

                            <td>
                                {{ $data->tgl_lahir }}
                            </td>

                            <td>
                                {{ $data->tempat_lahir }}
                            </td>

                            <td>
                                @if ($data->j_kel == 'L')
                                    <span class="badge-jk">
                                        Laki-laki
                                    </span>
                                @elseif ($data->j_kel == 'P')
                                    <span class="badge-jk">
                                        Perempuan
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $data->no_telp }}
                            </td>

                            {{-- FOTO --}}
                            <td class="text-center">

                                @if ($data->foto)
                                    <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto {{ $data->nama }}"
                                        class="foto-mahasiswa" data-bs-toggle="modal" data-bs-target="#fotoModal"
                                        data-foto="{{ asset('storage/' . $data->foto) }}" data-nama="{{ $data->nama }}">
                                @else
                                    <span class="text-muted small">
                                        <i class="bi bi-image me-1"></i>
                                        Tidak ada
                                    </span>
                                @endif

                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('mahasiswa.edit', $data->id) }}" class="btn btn-aksi aksi-edit"
                                        title="Edit Data">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    <form action="{{ route('mahasiswa.destroy', $data->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus data mahasiswa ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-aksi aksi-hapus" title="Hapus Data">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="text-center py-5">

                                <i class="bi bi-people text-secondary" style="font-size: 40px;"></i>

                                <h6 class="mt-3 fw-semibold">
                                    Belum Ada Data Mahasiswa
                                </h6>

                                <p class="text-secondary small mb-0">
                                    Silakan tambahkan data mahasiswa terlebih dahulu.
                                </p>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- MODAL PREVIEW FOTO --}}
    <div class="modal fade" id="fotoModal" tabindex="-1" aria-labelledby="fotoModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-lg">

            <div class="modal-content border-0 shadow">

                <div class="modal-header">

                    <h5 class="modal-title fw-semibold text-dark" id="fotoModalLabel">

                        Foto Mahasiswa

                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body d-flex justify-content-center align-items-center">

                    <img id="gambarPreview" src="" alt="Preview Foto Mahasiswa" class="img-fluid rounded">

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                        Tutup

                    </button>

                </div>

            </div>

        </div>

    </div>

    {{-- SCRIPT PREVIEW FOTO --}}
    <script>
        const fotoModal = document.getElementById('fotoModal');

        fotoModal.addEventListener('show.bs.modal', function(event) {

            const button = event.relatedTarget;

            const foto = button.getAttribute('data-foto');
            const nama = button.getAttribute('data-nama');

            document.getElementById('gambarPreview').src = foto;

            document.getElementById('fotoModalLabel').textContent =
                'Foto ' + nama;

        });
    </script>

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
