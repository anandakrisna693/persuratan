<aside class="sidebar">

    <!-- IDENTITAS SISTEM -->
    <div class="text-center mb-4">

        <div class="profile-icon">
            <i class="bi bi-mortarboard-fill"></i>
        </div>

        <h6 class="fw-bold mb-1">SISTEM PERSURATAN</h6>

        <small class="text-white-50">
            Informasi Administrasi Kampus
        </small>

    </div>

    <hr class="border-light opacity-25">

    <!-- PROFIL PENGGUNA -->
    <div class="profile">

        <h5 class="mb-1">
            {{ Auth::user()->name }}
        </h5>

        <small>
            {{ match (Auth::user()->role) {
                \App\Role::Admin => 'Administrator',
                \App\Role::Mahasiswa => 'Mahasiswa',
                \App\Role::Dosen => 'Dosen',
                default => 'Petugas Persuratan',
            } }}
        </small>

    </div>

    <!-- MENU UTAMA -->
    <p class="sidebar-label">
        MENU UTAMA
    </p>

    <nav class="nav flex-column">

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>

        </a>

    </nav>

    <!-- ADMINISTRASI -->
    @if (Auth::user()->role === \App\Role::Admin)
        <p class="sidebar-label mt-4">
            ADMINISTRASI
        </p>

        <nav class="nav flex-column">

            <!-- Mahasiswa -->
            <a href="{{ route('mahasiswa.index') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">

                <i class="bi bi-people-fill"></i>
                <span>Mahasiswa</span>

            </a>

            <!-- Jabatan -->
            <a href="{{ route('jabatan.index') }}"
                class="nav-link {{ request()->routeIs('jabatan.*') ? 'active' : '' }}">

                <i class="bi bi-person-badge-fill"></i>
                <span>Jabatan</span>

            </a>

            <!-- Pegawai -->
            <a href="{{ route('pegawai.index') }}"
                class="nav-link {{ request()->routeIs('pegawai.*') ? 'active' : '' }}">

                <i class="bi bi-person-lines-fill"></i>
                <span>Pegawai</span>

            </a>

            <!-- Manajemen Akun -->
            <a href="{{ route('manajemen-akun.index') }}"
                class="nav-link {{ request()->routeIs('manajemen-akun.*') ? 'active' : '' }}">

                <i class="bi bi-person-gear"></i>
                <span>Manajemen Akun</span>

            </a>

        </nav>
    @endif

    <!-- PERSURATAN -->
    @if (in_array(Auth::user()->role, [\App\Role::Admin, \App\Role::Pegawai, \App\Role::Mahasiswa, \App\Role::Dosen]))
        <p class="sidebar-label mt-4">
            PERSURATAN
        </p>

        <nav class="nav flex-column">

            <!-- Kirim Surat -->
            <a href="{{ route('kirim-email.create') }}"
                class="nav-link {{ request()->routeIs('kirim-email.create', 'kirim-email.store') ? 'active' : '' }}">

                <i class="bi bi-send-fill"></i>
                <span>Kirim Surat</span>

            </a>

            <!-- Riwayat Surat -->
            <a href="{{ route('kirim-email.index') }}"
                class="nav-link {{ request()->routeIs('kirim-email.index') ? 'active' : '' }}">

                <i class="bi bi-clock-history"></i>
                <span>Riwayat Surat</span>

            </a>

        </nav>
    @endif

    <!-- MENU KHUSUS PEGAWAI -->
    @if (Auth::user()->role === \App\Role::Pegawai)
        <p class="sidebar-label mt-4">
            MENU PEGAWAI
        </p>

        <nav class="nav flex-column">

            <!-- Persetujuan Surat -->
            <a href="{{ route('persetujuan-surat.index') }}"
                class="nav-link {{ request()->routeIs('persetujuan-surat.*') ? 'active' : '' }}">

                <i class="bi bi-envelope-check"></i>
                <span>Persetujuan Surat</span>

            </a>

        </nav>
    @endif

    <!-- FOOTER SIDEBAR -->
    <div class="mt-5 pt-3 border-top border-light border-opacity-25 text-center">

        <small class="text-white-50">
            Sistem Informasi Akademik
        </small>

        <div class="text-white-50 mt-1" style="font-size: 10px;">
            &copy; {{ date('Y') }} Persuratan
        </div>

    </div>

</aside>
