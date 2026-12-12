<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lupa Password - Manajemen Persuratan PSDKU Pamekasan</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #eef3f9;
            font-family: Arial, sans-serif;
        }

        .forgot-wrapper {
            max-width: 1000px;
            width: 100%;
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 15px 45px rgba(24, 55, 95, 0.12);
        }

        .forgot-banner {
            background: linear-gradient(145deg, #0d6efd, #173b75);
            color: #fff;
            min-height: 540px;
            padding: 48px;
        }

        .brand-icon {
            width: 82px;
            height: 82px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
        }

        .forgot-form {
            padding: 48px;
        }

        .form-control {
            padding: 12px 14px;
            border-radius: 10px;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.12);
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            min-width: 46px;
            justify-content: center;
            background: #f8fafc;
        }

        .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }

        .btn-submit {
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 22px;
            color: rgba(255, 255, 255, 0.9);
        }

        .feature-item i {
            font-size: 20px;
        }

        @media (max-width: 767.98px) {
            .forgot-banner {
                min-height: auto;
                padding: 30px 24px;
            }

            .forgot-form {
                padding: 32px 24px;
            }

            .forgot-wrapper {
                max-width: 480px;
            }
        }
    </style>
</head>

<body>
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">

        <div class="forgot-wrapper">
            <div class="row g-0">

                {{-- Bagian kiri: Identitas sistem --}}
                <div class="col-md-5">
                    <div class="forgot-banner d-flex flex-column justify-content-center h-100">

                        <div class="brand-icon mb-4">
                            <i class="bi bi-envelope-paper-fill"></i>
                        </div>

                        <h2 class="fw-bold mb-3">
                            Manajemen Persuratan
                        </h2>

                        <p class="text-white-50 mb-4">
                            Sistem informasi untuk membantu pengelolaan
                            administrasi persuratan di PSDKU Pamekasan
                            secara lebih mudah, terstruktur, dan efisien.
                        </p>

                        <div class="feature-item">
                            <i class="bi bi-envelope-paper"></i>
                            <span>Pengelolaan surat masuk dan keluar</span>
                        </div>

                        <div class="feature-item">
                            <i class="bi bi-diagram-3"></i>
                            <span>Proses disposisi surat</span>
                        </div>

                        <div class="feature-item">
                            <i class="bi bi-archive"></i>
                            <span>Penyimpanan arsip digital</span>
                        </div>

                        <div class="mt-5 small text-white-50">
                            PSDKU Pamekasan
                        </div>

                    </div>
                </div>

                {{-- Bagian kanan: Form lupa password --}}
                <div class="col-md-7">
                    <div class="forgot-form">

                        <div class="mb-4">
                            <span class="badge text-bg-primary mb-3">
                                PSDKU PAMEKASAN
                            </span>

                            <h3 class="fw-bold text-dark mb-2">
                                Lupa Password?
                            </h3>

                            <p class="text-secondary">
                                Jangan khawatir. Masukkan alamat email yang
                                terdaftar dan kami akan mengirimkan tautan
                                untuk mengatur ulang password Anda.
                            </p>
                        </div>

                        {{-- Status sesi Laravel --}}
                        <x-auth-session-status class="mb-3" :status="session('status')" />

                        {{-- Pesan error --}}
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

                            {{-- Email --}}
                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold">
                                    Alamat Email
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope text-secondary"></i>
                                    </span>

                                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                                        class="form-control" placeholder="Masukkan email terdaftar" required autofocus
                                        autocomplete="username">
                                </div>

                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            {{-- Tombol kirim tautan reset --}}
                            <button type="submit" class="btn btn-primary btn-submit w-100">
                                <i class="bi bi-send me-2"></i>
                                Kirim Tautan Reset Password
                            </button>

                            {{-- Kembali ke login --}}
                            <div class="text-center mt-4">
                                <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">
                                    <i class="bi bi-arrow-left me-1"></i>
                                    Kembali ke halaman login
                                </a>
                            </div>
                        </form>

                        <hr class="my-4">

                        {{-- Footer --}}
                        <div class="text-center">
                            <small class="text-secondary">
                                &copy; {{ date('Y') }} PSDKU Pamekasan
                            </small>

                            <div class="small text-secondary mt-1">
                                Manajemen Persuratan
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

    {{-- Bootstrap JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
