
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Persuratan PSDKU Pamekasan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .navbar {
            background-color: #0d6efd;
        }

        .navbar-brand,
        .nav-link {
            color: white !important;
        }

        .nav-link:hover {
            color: #dbeafe !important;
        }

        .hero {
            min-height: 600px;
            background: linear-gradient(
                rgba(13, 110, 253, 0.85),
                rgba(13, 110, 253, 0.75)
            ),
            url("{{ asset('images/polinema.jpeg') }}");

            background-size: cover;
            background-position: center;

            display: flex;
            align-items: center;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: bold;
        }

        .hero p {
            font-size: 18px;
        }

        .feature-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background-color: #e7f1ff;
            color: #0d6efd;
            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 30px;
            margin: 0 auto 20px;
        }

        .section-title {
            font-weight: bold;
            color: #212529;
        }

        .about-section {
            background-color: white;
        }

        .workflow-number {
            width: 50px;
            height: 50px;
            background-color: #0d6efd;
            color: white;
            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: bold;
            font-size: 20px;
        }

        footer {
            background-color: #0b5ed7;
            color: white;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">

            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-envelope-paper"></i>
                Persuratan PSDKU
            </a>

            <button
                class="navbar-toggler bg-light"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="#beranda">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">
                            Tentang
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#fitur">
                            Fitur
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#alur">
                            Alur Persuratan
                        </a>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <a href="{{ url('/login') }}"
                           class="btn btn-light text-primary px-4">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Login
                        </a>
                    </li>
                    @if (Route::has('register'))
                    <li class="nav-item ms-lg-3">
                        <a  href="{{ route('register') }}"
                                class="btn btn-light text-primary px-4">
                                 <i class="bi bi-person-plus"></i>
                                Register
                        </a>
                    </li>
                    @endif

                </ul>

            </div>
        </div>
    </nav>


    <!-- HERO -->
    <section class="hero text-white" id="beranda">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-8">

                    <span class="badge bg-light text-primary mb-3 px-3 py-2">
                        PSDKU Pamekasan
                    </span>

                    <h1>
                        Sistem Manajemen Persuratan
                    </h1>

                    <p class="lead mt-3">
                        Platform digital untuk membantu pengelolaan
                        surat masuk, surat keluar, disposisi, dan
                        arsip persuratan di PSDKU Pamekasan.
                    </p>

                    <div class="mt-4">

                        <a href="{{ url('/login') }}"
                           class="btn btn-light btn-lg text-primary me-2">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Masuk Sistem
                        </a>

                        <a href="#tentang"
                           class="btn btn-outline-light btn-lg">
                            Pelajari Lebih Lanjut
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- TENTANG -->
    <section class="about-section py-5" id="tentang">

        <div class="container py-4">

            <div class="row align-items-center">

                <div class="col-lg-6 mb-4 mb-lg-0">

                    <h2 class="section-title mb-3">
                        Tentang Sistem
                    </h2>

                    <p class="text-muted">
                        Sistem Manajemen Persuratan PSDKU Pamekasan
                        merupakan aplikasi berbasis web yang dirancang
                        untuk membantu proses pengelolaan administrasi
                        persuratan secara lebih terstruktur dan
                        terdokumentasi.
                    </p>

                    <p class="text-muted">
                        Dengan sistem ini, proses pencatatan surat,
                        pengelolaan surat masuk dan keluar, disposisi,
                        serta penyimpanan arsip dapat dilakukan secara
                        digital sehingga memudahkan pengelolaan
                        administrasi persuratan.
                    </p>

                </div>

                <div class="col-lg-6">

                    <div class="p-4 bg-light rounded-4">

                        <div class="d-flex mb-4">

                            <div class="feature-icon flex-shrink-0 me-3 mb-0">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>

                            <div>
                                <h5 class="fw-bold">
                                    Pengelolaan Surat
                                </h5>

                                <p class="text-muted mb-0">
                                    Mengelola surat masuk dan surat keluar
                                    secara terstruktur.
                                </p>
                            </div>

                        </div>


                        <div class="d-flex mb-4">

                            <div class="feature-icon flex-shrink-0 me-3 mb-0">
                                <i class="bi bi-archive"></i>
                            </div>

                            <div>
                                <h5 class="fw-bold">
                                    Arsip Digital
                                </h5>

                                <p class="text-muted mb-0">
                                    Menyimpan dokumen persuratan dalam
                                    bentuk digital.
                                </p>
                            </div>

                        </div>


                        <div class="d-flex">

                            <div class="feature-icon flex-shrink-0 me-3 mb-0">
                                <i class="bi bi-clock-history"></i>
                            </div>

                            <div>
                                <h5 class="fw-bold">
                                    Riwayat Persuratan
                                </h5>

                                <p class="text-muted mb-0">
                                    Memudahkan pencarian dan melihat
                                    riwayat surat.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- FITUR -->
    <section class="py-5" id="fitur">

        <div class="container py-4">

            <div class="text-center mb-5">

                <h2 class="section-title">
                    Fitur Utama
                </h2>

                <p class="text-muted">
                    Beberapa fitur yang tersedia dalam sistem
                    manajemen persuratan.
                </p>

            </div>


            <div class="row g-4">

                <!-- Surat Masuk -->
                <div class="col-md-6 col-lg-3">

                    <div class="card feature-card shadow-sm p-4 text-center">

                        <div class="feature-icon">
                            <i class="bi bi-envelope-arrow-down"></i>
                        </div>

                        <h5 class="fw-bold">
                            Surat Masuk
                        </h5>

                        <p class="text-muted">
                            Mencatat dan mengelola surat yang diterima
                            oleh PSDKU Pamekasan.
                        </p>

                    </div>

                </div>


                <!-- Surat Keluar -->
                <div class="col-md-6 col-lg-3">

                    <div class="card feature-card shadow-sm p-4 text-center">

                        <div class="feature-icon">
                            <i class="bi bi-envelope-arrow-up"></i>
                        </div>

                        <h5 class="fw-bold">
                            Surat Keluar
                        </h5>

                        <p class="text-muted">
                            Mengelola pencatatan dan dokumentasi
                            surat yang diterbitkan.
                        </p>

                    </div>

                </div>


                <!-- Disposisi -->
                <div class="col-md-6 col-lg-3">

                    <div class="card feature-card shadow-sm p-4 text-center">

                        <div class="feature-icon">
                            <i class="bi bi-diagram-3"></i>
                        </div>

                        <h5 class="fw-bold">
                            Disposisi
                        </h5>

                        <p class="text-muted">
                            Membantu proses penerusan dan tindak lanjut
                            surat kepada pihak terkait.
                        </p>

                    </div>

                </div>


                <!-- Arsip -->
                <div class="col-md-6 col-lg-3">

                    <div class="card feature-card shadow-sm p-4 text-center">

                        <div class="feature-icon">
                            <i class="bi bi-folder2-open"></i>
                        </div>

                        <h5 class="fw-bold">
                            Arsip Digital
                        </h5>

                        <p class="text-muted">
                            Menyimpan dan mencari dokumen surat
                            dengan lebih mudah.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ALUR PERSURATAN -->
    <section class="py-5 bg-white" id="alur">

        <div class="container py-4">

            <div class="text-center mb-5">

                <h2 class="section-title">
                    Alur Persuratan
                </h2>

                <p class="text-muted">
                    Gambaran umum proses pengelolaan surat.
                </p>

            </div>


            <div class="row g-4 text-center">

                <div class="col-md-3">

                    <div class="workflow-number mx-auto mb-3">
                        1
                    </div>

                    <h5 class="fw-bold">
                        Surat Diterima
                    </h5>

                    <p class="text-muted">
                        Surat masuk diterima dan dicatat
                        ke dalam sistem.
                    </p>

                </div>


                <div class="col-md-3">

                    <div class="workflow-number mx-auto mb-3">
                        2
                    </div>

                    <h5 class="fw-bold">
                        Verifikasi
                    </h5>

                    <p class="text-muted">
                        Data dan dokumen surat diperiksa
                        sebelum diproses.
                    </p>

                </div>


                <div class="col-md-3">

                    <div class="workflow-number mx-auto mb-3">
                        3
                    </div>

                    <h5 class="fw-bold">
                        Disposisi
                    </h5>

                    <p class="text-muted">
                        Surat diteruskan kepada pihak
                        yang berkepentingan.
                    </p>

                </div>


                <div class="col-md-3">

                    <div class="workflow-number mx-auto mb-3">
                        4
                    </div>

                    <h5 class="fw-bold">
                        Arsip
                    </h5>

                    <p class="text-muted">
                        Surat yang telah diproses disimpan
                        sebagai arsip digital.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- CTA -->
    <section class="py-5 bg-primary text-white">

        <div class="container text-center py-4">

            <h2 class="fw-bold">
                Kelola Persuratan dengan Lebih Mudah
            </h2>

            <p class="lead">
                Gunakan sistem manajemen persuratan PSDKU Pamekasan
                untuk mendukung pengelolaan administrasi secara digital.
            </p>

            <a href="{{ url('/login') }}"
               class="btn btn-light btn-lg text-primary px-4">
                <i class="bi bi-box-arrow-in-right"></i>
                Login ke Sistem
            </a>
            

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="py-4">

        <div class="container text-center">

            <h5 class="fw-bold">
                Manajemen Persuratan PSDKU Pamekasan
            </h5>

            <p class="mb-1">
                Politeknik Negeri Malang PSDKU Pamekasan
            </p>

            <small>
                &copy; {{ date('Y') }} PSDKU Pamekasan. All Rights Reserved.
            </small>

        </div>

    </footer>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
