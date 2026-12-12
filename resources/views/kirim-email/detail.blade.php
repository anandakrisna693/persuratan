@extends('layouts.app')

@section('title', 'Detail Riwayat Surat')

@section('content')

    <style>
        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .detail-header h4 {
            color: #29466f;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .detail-header p {
            color: #8995a5;
            font-size: 13px;
            margin-bottom: 0;
        }

        .detail-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .04);
            overflow: hidden;
            margin-bottom: 22px;
        }

        .detail-card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #edf0f4;
        }

        .detail-card-header h6 {
            color: #29466f;
            font-weight: 700;
            margin-bottom: 0;
        }

        .detail-card-body {
            padding: 22px;
        }

        .info-box {
            height: 100%;
            padding: 15px;
            background: #f7f9fc;
            border: 1px solid #edf0f4;
            border-radius: 9px;
        }

        .info-label {
            color: #8995a5;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .info-value {
            color: #293d59;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .section-title {
            color: #29466f;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .table-detail {
            font-size: 13px;
            vertical-align: middle;
            margin-bottom: 0;
        }

        .table-detail thead th {
            background: #edf3fa;
            color: #29466f;
            font-weight: 600;
            padding: 13px 12px;
            white-space: nowrap;
            border-bottom: 1px solid #e1e8f0;
        }

        .table-detail tbody td {
            padding: 13px 12px;
            color: #65748a;
            border-color: #edf0f4;
        }

        .table-detail tbody tr:hover {
            background: #f8faff;
        }

        .badge-detail {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .badge-disetujui,
        .badge-berhasil,
        .badge-dibaca {
            background: #d1e7dd;
            color: #146c43;
        }

        .badge-ditolak,
        .badge-gagal {
            background: #f8d7da;
            color: #842029;
        }

        .badge-belum {
            background: #fff3cd;
            color: #856404;
        }

        .isi-surat {
            background: #f7f9fc;
            border: 1px solid #e8edf3;
            border-radius: 9px;
            padding: 20px;
            color: #43536a;
            font-size: 14px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
            min-height: 110px;
        }

        .alasan-penolakan {
            background: #fff5f5;
            border: 1px solid #f5c6cb;
            border-left: 4px solid #dc3545;
            border-radius: 9px;
            padding: 18px;
            color: #842029;
            font-size: 14px;
            line-height: 1.7;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .lampiran-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 13px 15px;
            border: 1px solid #edf0f4;
            border-radius: 9px;
            margin-bottom: 9px;
        }

        .lampiran-item:last-child {
            margin-bottom: 0;
        }

        .lampiran-icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edf3fa;
            color: #29466f;
            border-radius: 9px;
            font-size: 20px;
        }

        @media (max-width: 576px) {
            .detail-card-body {
                padding: 16px;
            }

            .detail-header {
                align-items: flex-start;
            }
        }
    </style>

    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="detail-header">

            <div>
                <h4>
                    <i class="bi bi-envelope-paper me-2"></i>
                    Halaman Detail
                </h4>

                <p>
                    Informasi lengkap pengajuan dan pengiriman surat.
                </p>
            </div>

            <a href="{{ route('kirim-email.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

        </div>

        {{-- INFORMASI SURAT --}}
        <div class="card detail-card">

            <div class="detail-card-header">
                <h6>
                    <i class="bi bi-info-circle me-2"></i>
                    Informasi Surat
                </h6>
            </div>

            <div class="detail-card-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="info-box">
                            <div class="info-label">Pengirim</div>

                            <div class="info-value">
                                <i class="bi bi-person me-1"></i>
                                {{ $surat->pengirim->name ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <div class="info-label">Tanggal Pengajuan</div>

                            <div class="info-value">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $surat->created_at->format('d-m-Y H:i') }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <div class="info-label">Perihal Surat</div>

                            <div class="info-value">
                                {{ $surat->perihal }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <div class="info-label">Status Persetujuan</div>

                            <div class="mt-1">
                                @if ($surat->status === 'meminta_persetujuan')
                                    <span class="badge-detail badge-menunggu">
                                        Menunggu Persetujuan
                                    </span>
                                @elseif ($surat->status === 'disetujui')
                                    <span class="badge-detail badge-disetujui">
                                        Disetujui
                                    </span>
                                @elseif ($surat->status === 'ditolak')
                                    <span class="badge-detail badge-ditolak">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst(str_replace('_', ' ', $surat->status)) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- DAFTAR PENERIMA --}}
        <div class="card detail-card">

            <div class="detail-card-header">
                <h6>
                    <i class="bi bi-people me-2"></i>
                    Daftar Penerima
                    <span class="badge bg-primary ms-1">
                        {{ $surat->penerimas->count() }}
                    </span>
                </h6>
            </div>

            <div class="table-responsive">

                <table class="table table-detail">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Penerima</th>
                            <th>Email</th>
                            <th>Status Pengiriman</th>
                            <th>Status Baca</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($surat->penerimas as $index => $penerima)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td class="fw-semibold text-dark">
                                    <i class="bi bi-person me-1"></i>
                                    {{ $penerima->nama_penerima }}
                                </td>

                                <td>
                                    {{ $penerima->email_penerima }}
                                </td>

                                <td>
                                    @if ($penerima->status === 'berhasil')
                                        <span class="badge-detail badge-berhasil">
                                            Berhasil
                                        </span>
                                    @elseif ($penerima->status === 'gagal')
                                        <span class="badge-detail badge-gagal">
                                            Gagal
                                        </span>
                                    @elseif ($penerima->status === 'ditolak')
                                        <span class="badge-detail badge-ditolak">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="badge-detail badge-menunggu">
                                            {{ ucfirst(str_replace('_', ' ', $penerima->status)) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($surat->status === 'disetujui' && $penerima->status === 'berhasil')
                                        @if ($penerima->status_baca === 'sudah_dibaca')
                                            <span class="badge-detail badge-dibaca">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Sudah Dibaca
                                            </span>
                                        @else
                                            <span class="badge-detail badge-belum">
                                                <i class="bi bi-clock me-1"></i>
                                                Belum Dibaca
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada penerima surat.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

        {{-- ISI SURAT --}}
        <div class="card detail-card">

            <div class="detail-card-header">
                <h6>
                    <i class="bi bi-file-text me-2"></i>
                    Isi Surat
                </h6>
            </div>

            <div class="detail-card-body">

                <div class="isi-surat">{{ $surat->isi_surat }}</div>

            </div>
        </div>

        {{-- ALASAN PENOLAKAN --}}
        @if ($surat->status === 'ditolak')
            <div class="card detail-card">

                <div class="detail-card-header">
                    <h6 class="text-danger">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        Alasan Penolakan
                    </h6>
                </div>

                <div class="detail-card-body">

                    <div class="alasan-penolakan">
                        {{ $surat->alasan_penolakan ?? 'Tidak ada alasan penolakan.' }}
                    </div>

                </div>
            </div>
        @endif

        {{-- LAMPIRAN --}}
        <div class="card detail-card">

            <div class="detail-card-header">
                <h6>
                    <i class="bi bi-paperclip me-2"></i>
                    Lampiran Surat
                    <span class="badge bg-primary ms-1">
                        {{ $lampirans->count() }}
                    </span>
                </h6>
            </div>

            <div class="detail-card-body">

                @forelse ($lampirans as $lampiran)
                    <div class="lampiran-item">

                        <div class="d-flex align-items-center gap-3">

                            <div class="lampiran-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>

                            <div>
                                <div class="fw-semibold text-dark" style="font-size: 13px;">
                                    {{ $lampiran->nama_file }}
                                </div>

                                <small class="text-muted">
                                    {{ number_format($lampiran->ukuran / 1024, 1) }} KB
                                </small>
                            </div>

                        </div>

                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($lampiran->path_file) }}"
                            target="_blank" class="btn btn-sm btn-outline-primary">

                            <i class="bi bi-eye me-1"></i>
                            Lihat Lampiran

                        </a>

                    </div>

                @empty

                    <div class="text-center py-3 text-muted">
                        <i class="bi bi-folder2-open fs-3 d-block mb-2"></i>
                        Belum ada lampiran surat.
                    </div>
                @endforelse

            </div>
        </div>

    </div>

@endsection
