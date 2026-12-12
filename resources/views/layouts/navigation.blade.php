<div class="d-flex align-items-center gap-3">

    <!-- Informasi Halaman -->
    <div class="d-none d-md-block text-end">
        <small class="text-muted d-block">Selamat datang,</small>
        <span class="fw-semibold text-dark">
            {{ Auth::user()->name }}
        </span>
    </div>

    <!-- Dropdown Pengguna -->
    <div class="dropdown">

        <button class="btn btn-light border dropdown-toggle d-flex align-items-center gap-2" type="button"
            data-bs-toggle="dropdown" aria-expanded="false">

            <i class="bi bi-person-circle fs-5 text-primary"></i>

            <span class="d-none d-sm-inline">
                Akun Saya
            </span>

        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">

            <!-- Informasi Akun -->
            <li class="px-3 py-2">
                <div class="fw-semibold text-dark">
                    {{ Auth::user()->name }}
                </div>

                <small class="text-muted">
                    {{ Auth::user()->email }}
                </small>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <!-- Profil -->
            <li>
                <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">

                    <i class="bi bi-person-gear me-2"></i>
                    Pengaturan Profil

                </a>
            </li>

            <!-- Logout -->
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="dropdown-item py-2 text-danger">

                        <i class="bi bi-box-arrow-right me-2"></i>
                        Keluar

                    </button>
                </form>
            </li>

        </ul>

    </div>

</div>
