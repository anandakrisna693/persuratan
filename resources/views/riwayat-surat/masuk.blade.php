@extends('layouts.app')

@section('title', 'Surat Masuk')

@section('content')

    <style>
        .riwayat-menu {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
            border-bottom: 1px solid #e5eaf0;
        }

        .riwayat-menu a {
            padding: 10px 16px;
            color: #77869a;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 3px solid transparent;
        }

        .riwayat-menu a.active {
            color: #29466f;
            border-bottom-color: #29466f;
        }

        .riwayat-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .04);
            overflow: hidden;
        }

        .riwayat-card-header {
            padding: 20px;
            border-bottom: 1px solid #edf0f4;
        }

        .riwayat-card-header h5 {
            font-size: 16px;
            font-weight: 700;
            color: #29466f;
            margin-bottom: 5px;
        }

        .riwayat-card-header p {
            font-size: 12px;
            color: #8995a5;
            margin-bottom: 0;
        }

        .table-riwayat {
            width: 100%;
            table-layout: fixed;
            margin-bottom: 0;
            font-size: 13px;
            vertical-align: middle;
        }

        .table-riwayat th {
            background: #edf3fa;
            color: #29466f;
            font-weight: 600;
            padding: 14px 12px;
            white-space: nowrap;
            border-bottom: 1px solid #e1e8f0;
        }

        .table-riwayat td {
            padding: 14px 12px;
            color: #65748a;
            border-bottom: 1px solid #edf0f4;
            overflow-wrap: break-word;
        }

        .table-riwayat tbody tr:hover {
            background: #f8faff;
        }

        .badge-status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .status-disetujui {
            background: #d1e7dd;
            color: #146c43;
        }

        .status-ditolak {
            background: #f8d7da;
            color: #842029;
        }

        .status-lainnya {
            background: #e2e3e5;
            color: #41464b;
        }

        .nama-pengirim {
            color: #52657e;
            font-weight: 500;
        }

        .empty-riwayat {
            padding: 55px 15px;
            text-align: center;
            color: #8995a5;
        }

        .empty-riwayat i {
            font-size: 40px;
            margin-bottom: 12px;
            display: block;
        }

        .pagination-links {
            display: flex;
            justify-content: flex-end;
            padding: 15px 20px;
            border-top: 1px solid #edf0f4;
        }

        .pagination-links .pagination {
            margin-bottom: 0;
            gap: 5px;
        }

        .pagination-links .page-link {
            border: 1px solid #e1e8f0;
            color: #29466f;
            border-radius: 6px !important;
            font-size: 12px;
            padding: 7px 11px;
            box-shadow: none;
        }

        .pagination-links .page-item.active .page-link {
            background: #29466f;
            border-color: #29466f;
            color: white;
        }

        @media (max-width: 768px) {
            .riwayat-menu {
                overflow-x: auto;
            }
        }
    </style>

    <div class="container-fluid">

        {{-- NAVIGASI RIWAYAT --}}
        <div class="riwayat-menu">

            <a href="{{ route('riwayat-surat.terkirim') }}">
                <i class="bi bi-send me-1"></i> Surat Terkirim
            </a>

            <a href="{{ route('riwayat-surat.masuk') }}" class="active">
                <i class="bi bi-inbox me-1"></i> Surat Masuk
            </a>

        </div>

        {{-- TABEL SURAT MASUK --}}
        <div class="riwayat-card">

            <div class="riwayat-card-header">
                <h5>
                    <i class="bi bi-inbox me-2"></i>Daftar Surat Masuk
                </h5>

                <p>Menampilkan surat yang dikirim kepada akun kamu.</p>
            </div>

            <div class="table-responsive">

                <table class="table table-riwayat">

                    <colgroup>
                        <col style="width: 5%">
                        <col style="width: 25%">
                        <col style="width: 25%">
                        <col style="width: 20%">
                        <col style="width: 15%">
                        <col style="width: 10%">
                    </colgroup>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Perihal</th>
                            <th>Nama Pengirim</th>
                            <th>Tanggal</th>
                            <th>Status Persetujuan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($suratPenerimas as $index => $suratPenerima)
                            @php
                                $surat = $suratPenerima->surat;

                                $statusClass = match ($surat?->status) {
                                    'meminta_persetujuan' => 'status-menunggu',
                                    'disetujui' => 'status-disetujui',
                                    'ditolak' => 'status-ditolak',
                                    default => 'status-lainnya',
                                };

                                $statusLabel = match ($surat?->status) {
                                    'meminta_persetujuan' => 'Menunggu Persetujuan',
                                    'disetujui' => 'Disetujui',
                                    'ditolak' => 'Ditolak',
                                    default => 'Tidak diketahui',
                                };
                            @endphp

                            <tr>
                                <td>{{ $suratPenerimas->firstItem() + $index }}</td>

                                <td>
                                    <span class="fw-semibold text-dark">
                                        {{ $surat?->perihal ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="nama-pengirim">
                                        <i class="bi bi-person me-1"></i>
                                        {{ $surat?->pengirim?->name ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $surat?->created_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge-status {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if ($surat)
                                        <a href="{{ route('riwayat-surat.detail-masuk', $surat->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">
                                    <div class="empty-riwayat">
                                        <i class="bi bi-envelope-open"></i>
                                        <h6 class="fw-bold">Belum Ada Surat Masuk</h6>
                                        <p>Surat yang dikirim kepada kamu akan muncul di halaman ini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

            {{-- PAGINATION --}}
            @if ($suratPenerimas->hasPages())
                <div class="pagination-links">
                    <ul class="pagination">

                        @if ($suratPenerimas->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">&laquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $suratPenerimas->previousPageUrl() }}">
                                    &laquo;
                                </a>
                            </li>
                        @endif

                        @foreach ($suratPenerimas->getUrlRange(1, $suratPenerimas->lastPage()) as $halaman => $url)
                            <li class="page-item {{ $suratPenerimas->currentPage() == $halaman ? 'active' : '' }}">
                                <a class="page-link" href="{{ $url }}">
                                    {{ $halaman }}
                                </a>
                            </li>
                        @endforeach

                        @if ($suratPenerimas->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $suratPenerimas->nextPageUrl() }}">
                                    &raquo;
                                </a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">&raquo;</span>
                            </li>
                        @endif

                    </ul>
                </div>
            @endif

        </div>

    </div>

@endsection
