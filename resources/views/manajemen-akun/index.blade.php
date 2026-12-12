@extends('layouts.app')

@section('title', 'Manajemen Akun')

@section('content')

    <style>
        /* HEADER HALAMAN */
        .akun-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .akun-title {
            font-size: 23px;
            font-weight: 600;
            color: #243f6b;
            margin-bottom: 6px;
        }

        .akun-description {
            font-size: 14px;
            color: #8492a6;
            margin-bottom: 0;
        }

        /* TABEL */
        .akun-table {
            font-size: 15px;
            margin-bottom: 0;
        }

        .akun-table thead th {
            background: #edf3fa;
            color: #243f6b;
            font-size: 15px;
            font-weight: 600;
            padding: 15px 12px;
            border-bottom: 2px solid #dce5f0;
            white-space: nowrap;
        }

        .akun-table tbody td {
            color: #64748b;
            font-size: 15px;
            font-weight: 400;
            padding: 15px 12px;
            vertical-align: middle;
            border-color: #edf0f5;
        }

        .akun-table tbody tr:hover {
            background: #f7f9fc;
        }

        .akun-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* BADGE ROLE */
        .badge-role {
            background: #edf3fa;
            color: #345b91;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 5px;
            display: inline-block;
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
            transition: .2s ease;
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

        /* AKUN SENDIRI */
        .akun-sendiri {
            font-size: 12px;
            color: #8995a5;
            background: #f1f3f5;
            padding: 6px 9px;
            border-radius: 5px;
            white-space: nowrap;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .akun-header {
                align-items: flex-start;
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

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- HEADER
        <div class="akun-header">

            <div>
                <h4 class="akun-title">
                    <i class="bi bi-people-fill me-2"></i>
                    Manajemen Akun
                </h4>

                <p class="akun-description">
                    Kelola akun dan hak akses pengguna.
                </p>
            </div>

        </div> --}}

        {{-- TABEL AKUN --}}
        <div class="table-responsive">

            <table class="table table-hover align-middle akun-table">

                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-center" width="120">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($akuns as $akun)
                        @php
                            $labelRole = match ($akun->role) {
                                \App\Role::Admin => 'Admin',
                                \App\Role::Mahasiswa => 'Mahasiswa',
                                \App\Role::Pegawai => 'Pegawai',
                                \App\Role::Dosen => 'Dosen',
                                default => 'Tidak diketahui',
                            };
                        @endphp

                        <tr>

                            <td>
                                {{ $akuns->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $akun->name }}
                            </td>

                            <td>
                                {{ $akun->email }}
                            </td>

                            <td>
                                <span class="badge-role">
                                    {{ $labelRole }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">

                                @if ($akun->id !== Auth::id())
                                    <a href="{{ route('manajemen-akun.edit', $akun->id) }}" class="btn btn-aksi aksi-edit"
                                        title="Edit Data">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>
                                @else
                                    <span class="akun-sendiri">Akun Anda</span>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-5">

                                <i class="bi bi-people text-secondary" style="font-size: 40px;"></i>

                                <h6 class="mt-3 fw-semibold">
                                    Belum Ada Akun Pengguna
                                </h6>

                                <p class="text-secondary small mb-0">
                                    Belum ada akun pengguna yang terdaftar.
                                </p>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="mt-3">
            {{ $akuns->links('pagination::bootstrap-5') }}
        </div>

    </div>

@endsection
