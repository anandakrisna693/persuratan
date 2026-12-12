@extends('layouts.app')

@section('title', 'Detail Persetujuan Surat')

@section('content')

    <style>
        .persetujuan-header {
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

        .detail-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
            overflow: hidden;
            margin-bottom: 22px;
        }

        .detail-card .card-header {
            padding: 16px 20px;
            font-weight: 700;
        }

        .detail-card .card-body {
            padding: 22px;
        }

        .info-box {
            background: #f7f9fc;
            border: 1px solid #edf0f4;
            border-radius: 9px;
            padding: 14px;
            height: 100%;
        }

        .info-label {
            color: #8995a5;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .info-value {
            color: #293d59;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .section-title {
            color: #29466f;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 14px;
        }

        .penerima-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: #f8faff;
            border: 1px solid #edf0f4;
            border-radius: 9px;
            margin-bottom: 9px;
        }

        .penerima-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 50%;
            background: #e8eff9;
            color: #29466f;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .isi-surat {
            background: #f8faff;
            border: 1px solid #e8edf3;
            border-radius: 9px;
            padding: 18px;
            color: #43536a;
            font-size: 14px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
            min-height: 110px;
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

        .keputusan-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
            overflow: hidden;
        }

        .keputusan-card .card-header {
            padding: 16px 20px;
            background: white;
            border-bottom: 1px solid #edf0f4;
        }

        .keputusan-card .card-body {
            padding: 22px;
        }

        .btn-keputusan {
            min-width: 145px;
        }

        @media (max-width: 576px) {

            .detail-card .card-body,
            .keputusan-card .card-body {
                padding: 16px;
            }
        }
    </style>

    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="persetujuan-header">

            <a href="{{ route('persetujuan-surat.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <h4>
                <i class="bi bi-envelope-paper me-2"></i>
                Detail Persetujuan Surat
            </h4>

            <p>
                Periksa informasi dan isi surat sebelum memberikan keputusan.
            </p>

        </div>

        {{-- INFORMASI SURAT --}}
        <div class="card detail-card">

            <div class="card-header bg-primary text-white">
                <i class="bi bi-info-circle me-2"></i>
                Informasi Surat
            </div>

            <div class="card-body">

                {{-- INFORMASI UTAMA --}}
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

                    <div class="col-12">
                        <div class="info-box">
                            <div class="info-label">Perihal Surat</div>
                            <div class="info-value">
                                {{ $surat->perihal }}
                            </div>
                        </div>
                    </div>

                </div>

                <hr class="my-4">

                {{-- DAFTAR PENERIMA --}}
                <h6 class="section-title">
                    <i class="bi bi-people me-2"></i>
                    Daftar Penerima
                    <span class="badge bg-primary ms-1">
                        {{ $surat->penerimas->count() }}
                    </span>
                </h6>

                @forelse ($surat->penerimas as $penerima)
                    <div class="penerima-item">

                        <div class="penerima-icon">
                            <i class="bi bi-person"></i>
                        </div>

                        <div>
                            <div class="fw-semibold text-dark" style="font-size: 13px;">
                                {{ $penerima->nama_penerima }}
                            </div>

                            <small class="text-muted">
                                {{ $penerima->email_penerima }}
                            </small>
                        </div>

                    </div>

                @empty

                    <p class="text-muted small mb-0">
                        Belum ada penerima surat.
                    </p>
                @endforelse

                <hr class="my-4">

                {{-- ISI SURAT --}}
                <h6 class="section-title">
                    <i class="bi bi-file-text me-2"></i>
                    Isi Surat
                </h6>

                <div class="isi-surat">{{ $surat->isi_surat }}</div>

                <hr class="my-4">

                {{-- LAMPIRAN --}}
                <h6 class="section-title">
                    <i class="bi bi-paperclip me-2"></i>
                    Lampiran
                </h6>

                @forelse ($lampirans as $lampiran)
                    <div class="lampiran-item">

                        <div class="d-flex align-items-center gap-2">

                            <i class="bi bi-file-earmark-text text-primary fs-4"></i>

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

                    <p class="text-muted small mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Tidak ada lampiran.
                    </p>
                @endforelse

            </div>
        </div>

        {{-- KEPUTUSAN PEGAWAI --}}
        <div class="card keputusan-card mb-4">

            <div class="card-header">
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-clipboard-check me-2"></i>
                    Keputusan Persetujuan
                </h6>
            </div>

            <div class="card-body">

                <p class="text-muted small mb-3">
                    Silakan pilih tindakan setelah memeriksa seluruh informasi surat.
                </p>

                <div class="d-flex flex-wrap gap-2">

                    {{-- TOMBOL SETUJUI --}}
                    <form action="{{ route('persetujuan-surat.setujui', $surat->id) }}" method="POST">
                        @csrf

                        <button type="submit" class="btn btn-success btn-keputusan"
                            onclick="return confirm('Apakah kamu yakin ingin menyetujui surat ini?')">

                            <i class="bi bi-check-circle me-1"></i>
                            Setujui Surat

                        </button>
                    </form>

                    {{-- TOMBOL TOLAK --}}
                    <button type="button" class="btn btn-danger btn-keputusan" data-bs-toggle="collapse"
                        data-bs-target="#formPenolakan"
                        aria-expanded="{{ $errors->has('alasan_penolakan') ? 'true' : 'false' }}">

                        <i class="bi bi-x-circle me-1"></i>
                        Tolak Surat

                    </button>

                </div>

                {{-- FORM ALASAN PENOLAKAN --}}
                <div class="collapse mt-3 {{ $errors->has('alasan_penolakan') ? 'show' : '' }}" id="formPenolakan">

                    <div class="border rounded-3 p-3 bg-light">

                        <form action="{{ route('persetujuan-surat.tolak', $surat->id) }}" method="POST">
                            @csrf

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Alasan Penolakan
                                </label>

                                <textarea name="alasan_penolakan" class="form-control" rows="4" maxlength="1000"
                                    placeholder="Tuliskan alasan penolakan surat..." required>{{ old('alasan_penolakan') }}</textarea>

                                @error('alasan_penolakan')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Apakah kamu yakin ingin menolak surat ini?')">

                                <i class="bi bi-send me-1"></i>
                                Kirim Penolakan

                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
