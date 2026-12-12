@extends('layouts.app')

@section('title', 'Persetujuan Surat')

@section('content')

    <style>
        .persetujuan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .persetujuan-header h4 {
            color: #29466f;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .persetujuan-header p {
            color: #8995a5;
            font-size: 13px;
            margin-bottom: 0;
        }

        .summary-card {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .04);
        }

        .summary-icon {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .summary-card h3 {
            color: #29466f;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .summary-card p {
            color: #8995a5;
            font-size: 13px;
            margin-bottom: 0;
        }

        .persetujuan-card {
            background: white;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .04);
        }

        .persetujuan-card-header {
            padding: 20px;
            border-bottom: 1px solid #edf0f4;
        }

        .persetujuan-card-header h5 {
            color: #29466f;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .persetujuan-card-header p {
            color: #8995a5;
            font-size: 12px;
            margin-bottom: 0;
        }

        .table-persetujuan {
            font-size: 13px;
            vertical-align: middle;
            margin-bottom: 0;
        }

        .table-persetujuan thead th {
            background: #edf3fa;
            color: #29466f;
            font-weight: 600;
            padding: 15px 13px;
            white-space: nowrap;
            border-bottom: 1px solid #e1e8f0;
        }

        .table-persetujuan tbody td {
            padding: 15px 13px;
            color: #65748a;
            border-bottom: 1px solid #edf0f4;
        }

        .table-persetujuan tbody tr:hover {
            background: #f8faff;
        }

        .badge-menunggu {
            display: inline-block;
            background: #fff3cd;
            color: #856404;
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .pengirim-info {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .pengirim-icon {
            width: 34px;
            height: 34px;
            min-width: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edf3fa;
            color: #29466f;
            border-radius: 50%;
        }

        .jumlah-penerima {
            display: inline-block;
            background: #edf3fa;
            color: #29466f;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }

        .btn-periksa {
            background: #29466f;
            color: white;
            border-radius: 7px;
            padding: 7px 12px;
            font-size: 12px;
            text-decoration: none;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-periksa:hover {
            background: #1e3556;
            color: white;
        }

        .empty-persetujuan {
            padding: 55px 15px;
            text-align: center;
            color: #8995a5;
        }

        .empty-persetujuan i {
            display: block;
            font-size: 43px;
            margin-bottom: 12px;
            color: #aab8ca;
        }

        @media (max-width: 768px) {
            .persetujuan-header {
                align-items: flex-start;
            }
        }
    </style>

    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="persetujuan-header">

            <div>
                <h4>
                    <i class="bi bi-clipboard-check me-2"></i>
                    Persetujuan Surat
                </h4>

                <p>
                    Periksa dan berikan keputusan terhadap surat yang diajukan.
                </p>
            </div>

        </div>

        {{-- RINGKASAN
        <div class="row g-3 mb-4">

            <div class="col-md-4 col-sm-6">
                <div class="summary-card">

                    <div class="summary-icon" style="background:#fff3cd;color:#b58105;">
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <h3>{{ $surats->total() }}</h3>
                    <p>Menunggu Persetujuan</p>

                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="summary-card">

                    <div class="summary-icon" style="background:#edf3fa;color:#29466f;">
                        <i class="bi bi-envelope-paper"></i>
                    </div>

                    <h3>{{ $surats->count() }}</h3>
                    <p>Surat pada Halaman Ini</p>

                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="summary-card">

                    <div class="summary-icon" style="background:#d1e7dd;color:#198754;">
                        <i class="bi bi-people"></i>
                    </div>

                    <h3>{{ $surats->sum(fn($surat) => $surat->penerimas->count()) }}</h3>
                    <p>Total Penerima pada Halaman Ini</p>

                </div>
            </div>

        </div> --}}

        {{-- TABEL PERSETUJUAN --}}
        <div class="persetujuan-card">

            <div class="persetujuan-card-header">

                <h5>
                    <i class="bi bi-list-ul me-2"></i>
                    Daftar Surat Menunggu Persetujuan
                </h5>

                <p>
                    Periksa detail surat sebelum menyetujui atau menolaknya.
                </p>

            </div>

            <div class="table-responsive">

                <table class="table table-persetujuan">

                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Pengirim</th>
                            <th>Perihal</th>
                            <th class="text-center">Penerima</th>
                            <th>Tanggal Pengajuan</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($surats as $index => $surat)
                            <tr>

                                {{-- NOMOR --}}
                                <td class="text-center">
                                    {{ $surats->firstItem() + $index }}
                                </td>

                                {{-- PENGIRIM --}}
                                <td>
                                    <div class="pengirim-info">

                                        <div class="pengirim-icon">
                                            <i class="bi bi-person"></i>
                                        </div>

                                        <span class="fw-semibold text-dark">
                                            {{ $surat->pengirim->name ?? '-' }}
                                        </span>

                                    </div>
                                </td>

                                {{-- PERIHAL --}}
                                <td>
                                    <span class="fw-semibold text-dark">
                                        {{ $surat->perihal }}
                                    </span>
                                </td>

                                {{-- PENERIMA --}}
                                <td class="text-center">
                                    <span class="jumlah-penerima">
                                        <i class="bi bi-people me-1"></i>
                                        {{ $surat->penerimas->count() }} orang
                                    </span>
                                </td>

                                {{-- TANGGAL --}}
                                <td>
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $surat->created_at->format('d-m-Y H:i') }}
                                </td>

                                {{-- STATUS --}}
                                <td class="text-center">
                                    <span class="badge-menunggu">
                                        <i class="bi bi-clock me-1"></i>
                                        Menunggu Persetujuan
                                    </span>
                                </td>

                                {{-- AKSI --}}
                                <td class="text-center">

                                    <a href="{{ route('persetujuan-surat.show', $surat->id) }}" class="btn-periksa">

                                        <i class="bi bi-eye me-1"></i>
                                        Periksa

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7">

                                    <div class="empty-persetujuan">

                                        <i class="bi bi-inbox"></i>

                                        <h6 class="fw-bold text-dark">
                                            Tidak Ada Surat Menunggu Persetujuan
                                        </h6>

                                        <p class="mb-0">
                                            Semua pengajuan surat sudah diperiksa.
                                        </p>

                                    </div>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if ($surats->hasPages())
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 border-top">

                    <small class="text-muted">
                        Menampilkan {{ $surats->firstItem() }}
                        sampai {{ $surats->lastItem() }}
                        dari {{ $surats->total() }} surat
                    </small>

                    <div>
                        {{ $surats->links('pagination::bootstrap-5') }}
                    </div>

                </div>
            @endif

        </div>

    </div>

@endsection
