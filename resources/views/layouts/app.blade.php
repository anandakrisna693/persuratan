<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - Sistem Persuratan</title>

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Laravel Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #243f6b;
            --primary-light: #345b91;
            --sidebar-width: 250px;
            --background: #f4f6fa;
        }

        body {
            font-family: 'Figtree', sans-serif;
            background: var(--background);
            color: #334155;
            margin: 0;
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--primary);
            padding: 25px 16px;
            color: white;
            z-index: 1050;
            overflow-y: auto;
            transition: all .3s ease;
        }

        .profile {
            text-align: center;
            padding: 12px 0 28px;
            border-bottom: 1px solid rgba(255, 255, 255, .15);
            margin-bottom: 25px;
        }

        .profile-icon {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #e4eaf5;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            margin: 0 auto 12px;
        }

        .profile h5 {
            font-size: 16px;
            font-weight: 600;
        }

        .profile small {
            color: #cbd5e1;
            font-size: 12px;
        }

        .sidebar-label {
            color: #aebed4;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            padding: 0 10px;
            margin-bottom: 10px;
        }

        .sidebar .nav-link {
            color: #dce5f3;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 6px;
            border-radius: 8px;
            font-size: 14px;
            transition: all .2s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: var(--primary-light);
            color: white;
        }

        .sidebar .nav-link.active {
            font-weight: 600;
            box-shadow: inset 3px 0 #ffffff;
        }

        .sidebar .nav-link i {
            font-size: 17px;
            width: 20px;
            text-align: center;
        }

        /* AREA UTAMA */
        .page-area {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* HEADER */
        .top-header {
            background: white;
            min-height: 76px;
            padding: 12px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e9edf3;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .page-heading {
            font-size: 22px;
            font-weight: 700;
            color: #243f6b;
            margin: 0;
        }

        .breadcrumb-text {
            font-size: 13px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .btn-sidebar {
            display: none;
            border: none;
            background: #eef3f9;
            color: var(--primary);
            width: 38px;
            height: 38px;
            border-radius: 8px;
        }

        /* KONTEN */
        .page-content {
            padding: 30px;
        }

        .content-card {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
        }

        .content-card h3 {
            color: #243f6b;
            font-size: 20px;
            font-weight: 700;
        }

        /* FOOTER */
        .page-footer {
            padding: 15px 30px;
            color: #94a3b8;
            font-size: 12px;
            border-top: 1px solid #e9edf3;
            background: white;
        }

        /* OVERLAY MOBILE */
        .sidebar-overlay {
            display: none;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .page-area {
                margin-left: 0;
            }

            .btn-sidebar {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .top-header {
                padding: 12px 15px;
            }

            .page-content {
                padding: 18px 15px;
            }

            .page-heading {
                font-size: 16px;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, .45);
                z-index: 1040;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    @include('layouts.sidebar')

    <!-- OVERLAY MOBILE -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- AREA UTAMA -->
    <div class="page-area">

        <!-- HEADER -->
        <header class="top-header">

            <div class="d-flex align-items-center gap-3">

                <button class="btn-sidebar" type="button" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-4"></i>
                </button>

                <div>
                    <h5 class="page-heading">
                        @yield('title', 'Dashboard')
                    </h5>

                    <div class="breadcrumb-text">
                        Sistem Informasi Persuratan Mahasiswa
                    </div>
                </div>

            </div>

            <!-- NAVIGATION -->
            @include('layouts.navigation')

        </header>

        <!-- KONTEN HALAMAN -->
        <main class="page-content">

            @yield('content')

        </main>


    </div>

    <!-- JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
    </script>

</body>

</html>
