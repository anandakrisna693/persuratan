@extends('layouts.app')

@section('title', 'Baca Surat')

@section('content')
    <div class="content-card">
        <h4 class="mb-3">Surat untuk Anda</h4>

        <div class="mb-3">
            <strong>Perihal:</strong>
            <p>{{ $penerima->surat->perihal }}</p>
        </div>

        <div class="mb-3">
            <strong>Isi Surat:</strong>
            <p style="white-space: pre-line;">
                {{ $penerima->surat->isi_surat }}
            </p>
        </div>

        <div class="text-muted">
            Status: Sudah dibaca
        </div>
    </div>
@endsection
