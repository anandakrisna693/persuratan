@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <style>
        /* WELCOME BANNER */
        .welcome-banner {
            background: linear-gradient(120deg, #243f6b, #345b91);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .welcome-banner h3 {
            font-size: 25px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .welcome-banner p {
            color: #e1eaf6;
            font-size: 15px;
            margin-bottom: 0;
        }

        .welcome-icon {
            font-size: 75px;
            opacity: .18;
        }

        /* JUDUL BAGIAN */
        .dashboard-heading {
            color: #243f6b;
            font-size: 19px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        /* STATISTIK */
        .stat-card {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 11px;
            padding: 20px;
            height: 100%;
            transition: .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(36, 63, 107, .08);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 15px;
        }

        .stat-number {
            color: #243f6b;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .stat-label {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 0;
        }

        .icon-blue {
            background: #edf3fa;
            color: #243f6b;
        }

        .icon-green {
            background: #e8f5ee;
            color: #198754;
        }

        .icon-orange {
            background: #fff3e5;
            color: #d9822b;
        }

        .icon-purple {
            background: #f0eaff;
            color: #7451b5;
        }

        /* MENU AKSES CEPAT */
        .quick-menu {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 17px;
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 10px;
            color: #243f6b;
            text-decoration: none;
            transition: .2s ease;
            height: 100%;
        }

        .quick-menu:hover {
            background: #f4f7fb;
            border-color: #d8e3f0;
            color: #243f6b;
            transform: translateY(-2px);
        }

        .quick-icon {
            width: 43px;
            height: 43px;
            background: #edf3fa;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            flex-shrink: 0;
        }

        .quick-menu h6 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .quick-menu small {
            font-size: 12px;
            color: #8492a6;
        }

        /* INFORMASI */
        .system-info {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 10px;
            padding: 20px;
        }

        .system-info p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .system-info p:last-child {
            margin-bottom: 0;
        }
    </style>

    {{-- WELCOME BANNER --}}
    <div class="welcome-banner">

        <div class="row align-items-center">

            <div class="col-md-9">

                <h3>
                    Selamat Datang, {{ $user->name }}!
                </h3>

                <p>
                    Selamat datang di Sistem Persuratan Mahasiswa.
                    Kelola informasi dan administrasi persuratan
                    melalui satu sistem terpadu.
                </p>

            </div>

            <div class="col-md-3 text-end d-none d-md-block">

                <i class="bi bi-mortarboard-fill welcome-icon"></i>

            </div>

        </div>

    </div>

    {{-- STATISTIK ADMIN --}}
    @if ($user->role === \App\Role::Admin)
        <h5 class="dashboard-heading">
            <i class="bi bi-bar-chart-fill me-2"></i>
            Ringkasan Data
        </h5>

        <div class="row g-3 mb-4">

            {{-- MAHASISWA --}}
            <div class="col-md-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-icon icon-blue">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <h3 class="stat-number">
                        {{ number_format($totalMahasiswa) }}
                    </h3>

                    <p class="stat-label">
                        Total Mahasiswa
                    </p>

                </div>

            </div>

            {{-- PEGAWAI --}}
            <div class="col-md-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-icon icon-green">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>

                    <h3 class="stat-number">
                        {{ number_format($totalPegawai) }}
                    </h3>

                    <p class="stat-label">
                        Total Pegawai
                    </p>

                </div>

            </div>

            {{-- JABATAN --}}
            <div class="col-md-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-icon icon-orange">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>

                    <h3 class="stat-number">
                        {{ number_format($totalJabatan) }}
                    </h3>

                    <p class="stat-label">
                        Total Jabatan
                    </p>

                </div>

            </div>

            {{-- SURAT --}}
            <div class="col-md-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-icon icon-purple">
                        <i class="bi bi-envelope-paper-fill"></i>
                    </div>

                    <h3 class="stat-number">
                        {{ number_format($totalSurat) }}
                    </h3>

                    <p class="stat-label">
                        Total Surat Tercatat
                    </p>

                </div>

            </div>

        </div>
    @endif

    {{-- MENU AKSES CEPAT --}}
    <h5 class="dashboard-heading">
        <i class="bi bi-grid-fill me-2"></i>
        Menu Akses Cepat
    </h5>

    <div class="row g-3 mb-4">

        {{-- MENU ADMIN --}}
        @if ($user->role === \App\Role::Admin)
            <div class="col-md-6 col-lg-4">

                <a href="{{ route('mahasiswa.index') }}" class="quick-menu">

                    <div class="quick-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <div>
                        <h6>Data Mahasiswa</h6>
                        <small>Kelola data mahasiswa</small>
                    </div>

                </a>

            </div>

            <div class="col-md-6 col-lg-4">

                <a href="{{ route('pegawai.index') }}" class="quick-menu">

                    <div class="quick-icon">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>

                    <div>
                        <h6>Data Pegawai</h6>
                        <small>Kelola data pegawai</small>
                    </div>

                </a>

            </div>

            <div class="col-md-6 col-lg-4">

                <a href="{{ route('jabatan.index') }}" class="quick-menu">

                    <div class="quick-icon">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>

                    <div>
                        <h6>Data Jabatan</h6>
                        <small>Kelola data jabatan</small>
                    </div>

                </a>

            </div>
        @endif

        {{-- MENU KIRIM SURAT --}}
        <div class="col-md-6 col-lg-4">

            <a href="{{ route('kirim-email.create') }}" class="quick-menu">

                <div class="quick-icon">
                    <i class="bi bi-envelope-plus-fill"></i>
                </div>

                <div>
                    <h6>Kirim Surat</h6>
                    <small>Buat dan kirim surat baru</small>
                </div>

            </a>

        </div>

        {{-- RIWAYAT SURAT --}}
        <div class="col-md-6 col-lg-4">

            <a href="{{ route('kirim-email.index') }}" class="quick-menu">

                <div class="quick-icon">
                    <i class="bi bi-clock-history"></i>
                </div>

                <div>
                    <h6>Riwayat Surat</h6>
                    <small>Lihat riwayat pengiriman surat</small>
                </div>

            </a>

        </div>

    </div>

    {{-- INFORMASI SISTEM --}}
    <div class="system-info">

        <h5 class="dashboard-heading mb-3">
            <i class="bi bi-info-circle-fill me-2"></i>
            Informasi Sistem
        </h5>

        <p>
            <i class="bi bi-mortarboard-fill me-2"></i>
            Sistem Informasi Persuratan Mahasiswa
        </p>

        <p>
            <i class="bi bi-shield-check me-2"></i>
            Administrasi dan pengelolaan persuratan terpadu.
        </p>

    </div>

@endsection
