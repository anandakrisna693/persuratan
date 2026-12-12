@extends('layouts.app')

@section('title', 'Detail Monitoring Surat')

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
            font-weight: 700;
            color: #29466f;
            margin-bottom: 5px;
        }

        .detail-header p {
            color: #6c757d;
            margin-bottom: 0;
        }

        .detail-card {
            background: #fff;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .detail-card h6 {
            color: #29466f;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .detail-label {
            color: #6c757d;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .detail-value {
            color: #333;
            font-weight: 500;
            margin-bottom: 18px;
            overflow-wrap: anywhere;
        }

        .isi-surat {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 18px;
            line-height: 1.7;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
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

        .lampiran-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .lampiran-item:last-child {
            border-bottom: none;
        }

        .btn-kembali {
            background: #29466f;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 8px 14px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-kembali:hover {
            background: #1d3557;
            color: #fff;
        }
    </style>

    {{-- HEADER --}}
    <div class="detail-header">
        {{-- <div>
            <h4>Detail Monitoring Surat</h4>
            <p>Informasi lengkap surat yang diajukan dalam sistem.</p>
        </div> --}}

        <a href="{{ route('monitoring-surat.index') }}" class="btn-kembali">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- INFORMASI SURAT --}}
    <div class="detail-card">
        <h6>Informasi Surat</h6>

        <div class="row">
            <div class="col-md-6">
                <div class="detail-label">Perihal</div>
                <div class="detail-value">{{ $surat->perihal }}</div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Tanggal Pengajuan</div>
                <div class="detail-value">
                    {{ $surat->created_at->format('d/m/Y H:i') }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Pengirim</div>
                <div class="detail-value">
                    {{ $surat->pengirim?->name ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Email Pengirim</div>
                <div class="detail-value">
                    {{ $surat->pengirim?->email ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Status Persetujuan</div>
                <div class="detail-value">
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
                </div>
            </div>
        </div>
    </div>

    {{-- ISI SURAT --}}
    <div class="detail-card">
        <h6>Isi Surat</h6>

        <div class="isi-surat">{{ $surat->isi_surat }}</div>
    </div>

    {{-- DAFTAR PENERIMA --}}
    <div class="detail-card">
        <h6>Daftar Penerima</h6>

        @forelse ($surat->penerimas as $penerima)
            <div class="lampiran-item">
                <div>
                    <div class="fw-semibold">
                        {{ $penerima->nama_penerima }}
                    </div>

                    <small class="text-muted">
                        {{ $penerima->email_penerima }}
                    </small>
                </div>

                <span class="badge bg-secondary">
                    {{ ucfirst(str_replace('_', ' ', $penerima->status)) }}
                </span>
            </div>
        @empty
            <p class="text-muted mb-0">Belum ada penerima.</p>
        @endforelse
    </div>

    {{-- ALASAN PENOLAKAN --}}
    @if ($surat->status === 'ditolak' && $surat->alasan_penolakan)
        <div class="detail-card">
            <h6>Alasan Penolakan</h6>

            <div class="isi-surat">
                {{ $surat->alasan_penolakan }}
            </div>
        </div>
    @endif

    {{-- LAMPIRAN --}}
    <div class="detail-card">
        <h6>Lampiran Surat</h6>

        @forelse ($lampirans as $lampiran)
            <div class="lampiran-item">
                <div>
                    <i class="bi bi-paperclip text-primary"></i>
                    <span class="fw-semibold">
                        {{ $lampiran->nama_file }}
                    </span>

                    <small class="text-muted d-block">
                        {{ number_format($lampiran->ukuran / 1024, 2) }} KB
                    </small>
                </div>

                <a href="{{ asset('storage/' . $lampiran->path_file) }}" target="_blank" rel="noopener noreferrer"
                    class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-download"></i>
                    Lihat Lampiran
                </a>
            </div>
        @empty
            <p class="text-muted mb-0">
                Tidak ada lampiran pada surat ini.
            </p>
        @endforelse
    </div>

@endsection
