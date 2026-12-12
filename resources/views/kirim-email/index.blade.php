@extends('layouts.app')

@section('title', 'Riwayat Surat')

@section('content')

    <style>
        .riwayat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .riwayat-header h4 {
            font-weight: 700;
            color: #243f68;
            margin-bottom: 5px;
        }

        .riwayat-header p {
            color: #8895a7;
            margin-bottom: 0;
            font-size: 13px;
        }

        .btn-kirim {
            background: #29466f;
            color: white;
            border-radius: 7px;
            padding: 10px 17px;
            font-size: 13px;
            text-decoration: none;
            transition: .2s;
        }

        .btn-kirim:hover {
            background: #1e3556;
            color: white;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .04);
        }

        .stat-card .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            margin-bottom: 15px;
        }

        .stat-card h3 {
            font-weight: 700;
            color: #263b59;
            margin-bottom: 4px;
        }

        .stat-card p {
            font-size: 13px;
            color: #8995a5;
            margin-bottom: 0;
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
            margin-bottom: 0;
            font-size: 13px;
            vertical-align: middle;
        }

        .table-riwayat thead th {
            background: #edf3fa;
            color: #29466f;
            font-weight: 600;
            padding: 14px 12px;
            white-space: nowrap;
            border-bottom: 1px solid #e1e8f0;
        }

        .table-riwayat tbody td {
            padding: 14px 12px;
            color: #65748a;
            border-bottom: 1px solid #edf0f4;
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

        .status-berhasil {
            background: #d1e7dd;
            color: #146c43;
        }

        .status-gagal {
            background: #e2e3e5;
            color: #41464b;
        }

        .status-baca {
            background: #d1e7dd;
            color: #146c43;
        }

        .status-belum {
            background: #fff3cd;
            color: #856404;
        }

        .nama-penerima {
            color: #52657e;
            font-weight: 500;
        }

        .jumlah-penerima {
            background: #edf3fa;
            color: #29466f;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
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

        @media (max-width: 768px) {
            .riwayat-header {
                align-items: flex-start;
            }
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

        .table-riwayat {
            width: 100%;
            table-layout: fixed;
            margin-bottom: 0;
            font-size: 13px;
            vertical-align: middle;
        }

        .table-riwayat th,
        .table-riwayat td {
            overflow-wrap: break-word;
        }
    </style>

    @php
        $semuaSurat = $surats->getCollection();

        $jumlahMenunggu = $semuaSurat->where('status', 'meminta_persetujuan')->count();

        $jumlahDisetujui =
            $semuaSurat->where('status', 'disetujui')->count() + $semuaSurat->where('status', 'berhasil')->count();

        $jumlahDitolak = $semuaSurat->where('status', 'ditolak')->count();

        $jumlahSurat = $surats->total();
    @endphp

    <div class="container-fluid">

        {{-- HEADER
        <div class="riwayat-header">
            <div>
                <h4><i class="bi bi-envelope-paper me-2"></i>Riwayat Surat</h4>
                <p>Kelola dan pantau status pengajuan serta pengiriman surat.</p>
            </div> --}}

        {{-- <a href="{{ route('kirim-email.create') }}" class="btn-kirim">
                <i class="bi bi-plus-lg me-1"></i> Kirim Surat
            </a> --}}
    </div>

    {{-- KARTU RINGKASAN --}}
    {{-- <div class="row g-3 mb-4">

        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon" style="background:#edf3fa;color:#29466f;">
                    <i class="bi bi-envelope"></i>
                </div>
                <h3>{{ $jumlahSurat }}</h3>
                <p>Total Surat</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fff3cd;color:#b58105;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <h3>{{ $jumlahMenunggu }}</h3>
                <p>Menunggu Persetujuan</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon" style="background:#d1e7dd;color:#198754;">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h3>{{ $jumlahDisetujui }}</h3>
                <p>Disetujui / Berhasil</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon" style="background:#f8d7da;color:#dc3545;">
                    <i class="bi bi-x-circle"></i>
                </div>
                <h3>{{ $jumlahDitolak }}</h3>
                <p>Ditolak</p>
            </div>
        </div>

    </div> --}}

    {{-- TABEL RIWAYAT --}}
    <div class="riwayat-card">

        <div class="riwayat-card-header">
            <h5><i class="bi bi-list-ul me-2"></i>Daftar Riwayat Surat</h5>
            <p>Daftar surat berdasarkan waktu pengajuan terbaru.</p>
        </div>

        <div class="table-responsive">

            <table class="table table-riwayat">

                <colgroup>
                    <col style="width: 5%">
                    <col style="width: 15%">
                    <col style="width: 12%">
                    <col style="width: 10%">
                    <col style="width: 12%">
                    <col style="width: 15%">
                    <col style="width: 13%">
                    <col style="width: 10%">
                    <col style="width: 8%">
                </colgroup>

                <thead>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Perihal</th>
                            <th>Pengirim</th>
                            <th>Jumlah Penerima</th>
                            <th>Tanggal</th>
                            <th>Status Persetujuan</th>
                            <th>Nama Penerima</th>
                            <th>Status Baca</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                <tbody>
                    @forelse ($surats as $index => $surat)

                        @php
                            $statusClass = match ($surat->status) {
                                'meminta_persetujuan' => 'status-menunggu',
                                'disetujui' => 'status-disetujui',
                                'ditolak' => 'status-ditolak',
                                'berhasil' => 'status-berhasil',
                                'gagal' => 'status-gagal',
                                default => 'status-gagal',
                            };

                            $statusLabel = match ($surat->status) {
                                'meminta_persetujuan' => 'Menunggu Persetujuan',
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                'berhasil' => 'Berhasil',
                                'gagal' => 'Gagal',
                                default => ucfirst($surat->status),
                            };
                        @endphp

                        <tr>
                            {{-- Nomor --}}
                            <td>{{ $surats->firstItem() + $index }}</td>

                            {{-- Perihal --}}
                            <td>
                                <span class="fw-semibold text-dark">
                                    {{ $surat->perihal }}
                                </span>
                            </td>

                            {{-- Pengirim --}}
                            <td>
                                {{ $surat->pengirim->name ?? '-' }}
                            </td>

                            {{-- Jumlah Penerima --}}
                            <td>
                                <span class="jumlah-penerima">
                                    {{ $surat->penerimas->count() }} orang
                                </span>
                            </td>

                            {{-- Tanggal --}}
                            <td>
                                {{ $surat->created_at->format('d/m/Y H:i') }}
                            </td>

                            {{-- Status Persetujuan --}}
                            <td>
                                <span class="badge-status {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            {{-- Nama Penerima --}}
                            <td>
                                @forelse ($surat->penerimas as $penerima)
                                    <div class="nama-penerima mb-1">
                                        <i class="bi bi-person me-1"></i>
                                        {{ $penerima->nama_penerima }}
                                    </div>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
                            </td>

                            {{-- Status Baca --}}
                            <td>
                                @forelse ($surat->penerimas as $penerima)
                                    <div class="mb-1">
                                        @if ($surat->status === 'disetujui' && $penerima->status === 'berhasil')
                                            @if ($penerima->status_baca === 'sudah_dibaca')
                                                <span class="badge bg-success">Sudah Dibaca</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Belum Dibaca</span>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
                            </td>

                            {{-- Aksi --}}
                            <td class="text-center">
                                <a href="{{ route('kirim-email.detail', $surat->id) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-riwayat">
                                    <i class="bi bi-envelope-open"></i>
                                    <h6 class="fw-bold">Belum Ada Riwayat Surat</h6>
                                    <p>Surat yang kamu kirim akan muncul di halaman ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
        @if ($surats->hasPages())
            <div class="pagination-links">
                <ul class="pagination mb-0">

                    {{-- Sebelumnya --}}
                    @if ($surats->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">&laquo;</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $surats->previousPageUrl() }}">&laquo;</a>
                        </li>
                    @endif

                    {{-- Nomor Halaman --}}
                    @foreach ($surats->getUrlRange(1, $surats->lastPage()) as $halaman => $url)
                        <li class="page-item {{ $surats->currentPage() == $halaman ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}">{{ $halaman }}</a>
                        </li>
                    @endforeach

                    {{-- Selanjutnya --}}
                    @if ($surats->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $surats->nextPageUrl() }}">&raquo;</a>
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
