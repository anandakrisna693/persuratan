@extends('layouts.app')

@section('title', 'Monitoring Surat')

@section('content')

    <style>
        /* HEADER */
        .monitoring-title {
            color: #243f6b;
            font-size: 23px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .monitoring-description {
            color: #8492a6;
            font-size: 14px;
            margin-bottom: 0;
        }

        .monitoring-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        /* TABEL */
        .monitoring-table {
            margin-bottom: 0;
            font-size: 15px;
        }

        .monitoring-table thead th {
            background: #edf3fa;
            color: #243f6b;
            font-size: 15px;
            font-weight: 600;
            padding: 15px 12px;
            border-bottom: 2px solid #dce5f0;
            white-space: nowrap;
        }

        .monitoring-table tbody td {
            color: #64748b !important;
            font-size: 15px;
            font-weight: 400 !important;
            padding: 15px 12px;
            vertical-align: middle;
            border-color: #edf0f5;
        }

        .monitoring-table tbody tr:hover {
            background: #f7f9fc;
        }

        /* STATUS */
        .status-badge {
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .status-disetujui {
            background: #d1e7dd;
            color: #0f5132;
        }

        .status-ditolak {
            background: #f8d7da;
            color: #842029;
        }

        /* TOMBOL DETAIL */
        .btn-detail {
            background: #edf3fa;
            color: #243f6b;
            border: 1px solid #d8e3f0;
            border-radius: 6px;
            padding: 6px 11px;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-detail:hover {
            background: #243f6b;
            color: white;
        }
    </style>

    <div class="content-card">

        {{-- HEADER
        <div class="monitoring-header">

            <div>
                <h4 class="monitoring-title">
                    <i class="bi bi-clipboard-data me-2"></i>
                    Monitoring Surat
                </h4>

                <p class="monitoring-description">
                    Pantau seluruh pengajuan surat dalam sistem.
                </p>
            </div>

        </div> --}}

        {{-- TABEL --}}
        <div class="table-responsive">

            <table class="table table-hover align-middle monitoring-table">

                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th>Perihal</th>
                        <th>Pengirim</th>
                        <th>Jumlah Penerima</th>
                        <th>Tanggal</th>
                        <th>Status Persetujuan</th>
                        <th width="110" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($surats as $surat)
                        <tr>

                            <td>
                                {{ $surats->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $surat->perihal }}
                            </td>

                            <td>
                                {{ $surat->pengirim?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $surat->penerimas_count }} orang
                            </td>

                            <td>
                                {{ $surat->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                @if ($surat->status === 'meminta_persetujuan')
                                    <span class="status-badge status-menunggu">
                                        Menunggu Persetujuan
                                    </span>
                                @elseif ($surat->status === 'disetujui')
                                    <span class="status-badge status-disetujui">
                                        Disetujui
                                    </span>
                                @elseif ($surat->status === 'ditolak')
                                    <span class="status-badge status-ditolak">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ $surat->status }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">

                                <a href="{{ route('monitoring-surat.detail', $surat->id) }}" class="btn btn-detail"
                                    title="Lihat Detail">

                                    <i class="bi bi-eye"></i>
                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">

                                <i class="bi bi-inbox text-secondary" style="font-size: 40px;"></i>

                                <h6 class="mt-3 fw-semibold">
                                    Belum Ada Surat
                                </h6>

                                <p class="text-secondary small mb-0">
                                    Belum ada surat yang dapat ditampilkan.
                                </p>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if ($surats->hasPages())
            <div class="d-flex justify-content-end mt-4">
                {{ $surats->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

@endsection
