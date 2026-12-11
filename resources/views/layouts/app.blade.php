<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laundryuk') }}</title>

    <!-- Bootstrap 5 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts: Montserrat & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Poppins:wght@400;500;600&display=swap"
        rel="stylesheet">

    <!-- Font Awesome Kit -->
    <script src="https://kit.fontawesome.com/807d51979a.js" crossorigin="anonymous"></script>

    <style>
        /* 1. Pengaturan Font Global */
        body {
            font-family: "Poppins", sans-serif;
            background-color: #f8f9fa;
            color: #111111;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .navbar-brand,
        .header-banner h1,
        .header-banner h2,
        .header-banner h3 {
            font-family: "Montserrat", sans-serif;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        /* 2. Top Navbar & Sidebar Layout */
        .navbar {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e5e5e5;
            box-shadow: none !important;
            z-index: 1030;
        }

        .navbar-brand,
        .nav-link {
            color: #111111 !important;
        }

        .admin-sidebar {
            width: 260px;
            min-height: calc(100vh - 57px);
            background-color: #ffffff;
            border-right: 1px solid #e5e5e5;
            flex-shrink: 0;
        }

        .sidebar-heading {
            font-family: "Montserrat", sans-serif;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #777777;
            padding: 0 1rem;
            margin-bottom: 0.5rem;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            margin: 2px 12px;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 500;
            color: #333333 !important;
            transition: all 0.15s ease;
        }

        .sidebar-nav .nav-link:hover {
            background-color: #f2f2f2;
            color: #111111 !important;
        }

        .sidebar-nav .nav-link.active {
            background-color: #111111 !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        .sidebar-nav .nav-link.active i {
            color: #ffffff !important;
        }

        /* 3. Skema Warna Hitam Putih */
        .bg-primary,
        .bg-info,
        .header-banner {
            background-color: #111111 !important;
            color: #ffffff !important;
            border: 1px solid #111111;
        }

        .text-primary,
        .text-success,
        .text-info {
            color: #111111 !important;
        }

        .card {
            background-color: #ffffff;
            border: 1px solid #dcdcdc;
            border-radius: 10px;
            box-shadow: none !important;
        }

        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e5e5;
        }

        .form-label,
        label {
            font-weight: 600;
            color: #111111;
        }

        .form-control,
        .form-select {
            font-family: "Poppins", sans-serif;
            background-color: #ffffff;
            color: #111111;
            border: 1px solid #cccccc;
            border-radius: 6px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #111111;
            box-shadow: 0 0 0 0.2rem rgba(17, 17, 17, 0.15);
        }

        /* Tombol Utama & Simpan (Hitam Solid) */
        .btn-success,
        .btn-primary,
        .btn-dark {
            font-family: "Poppins", sans-serif;
            font-weight: 500;
            background-color: #111111 !important;
            border-color: #111111 !important;
            color: #ffffff !important;
            border-radius: 6px;
            padding: 8px 18px;
            transition: background-color 0.2s ease;
        }

        .btn-success:hover,
        .btn-primary:hover,
        .btn-dark:hover {
            background-color: #333333 !important;
            border-color: #333333 !important;
        }

        /* Tombol Sekunder / Edit / Hapus (Monokrom) */
        .btn-warning,
        .btn-outline-dark {
            font-family: "Poppins", sans-serif;
            background-color: #ffffff !important;
            border: 1px solid #111111 !important;
            color: #111111 !important;
            border-radius: 6px;
        }

        .btn-warning:hover,
        .btn-outline-dark:hover {
            background-color: #f2f2f2 !important;
        }

        .btn-danger {
            font-family: "Poppins", sans-serif;
            background-color: #2b2b2b !important;
            border-color: #2b2b2b !important;
            color: #ffffff !important;
            border-radius: 6px;
        }

        /* Tabel */
        .table thead th {
            font-family: "Montserrat", sans-serif;
            font-weight: 600;
            background-color: #f5f5f5;
            color: #111111;
            border-bottom: 2px solid #111111;
        }

        .table tbody td {
            color: #222222;
            border-color: #e5e5e5;
        }
    </style>
</head>

<body>
    @php
        $user = Auth::user();
        $hasSidebar = Auth::check() && in_array($user->role, ['owner', 'staff']);
        $hasActiveOutlet = $user && (
            ($user->role === 'staff' && !empty($user->outlet_id)) ||
            ($user->role === 'owner' && !empty(session('active_outlet_id')) && \App\Models\Outlet::where('id', session('active_outlet_id'))->where('user_id', $user->id)->exists())
        );
    @endphp

    <div id="app">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-md navbar-light bg-white sticky-top">
            <div class="container-fluid px-3 px-md-4">
                <div class="d-flex align-items-center gap-2">
                    @if ($hasSidebar)
                        <!-- Tombol Toggle Sidebar di HP / Layar Kecil -->
                        <button class="btn btn-outline-dark btn-sm d-md-none" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                            <i class="bi bi-list fs-5"></i>
                        </button>
                    @endif

                    <a class="navbar-brand mb-0" href="{{ url('/') }}">
                        {{ config('app.name', 'Laundryuk') }}
                    </a>
                </div>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto">
                        @guest
                        @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                        @endif

                        @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                        </li>
                        @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle fw-medium" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        @if ($hasSidebar)
            <div class="d-flex">
                <!-- Sidebar Desktop -->
                <aside class="admin-sidebar d-none d-md-block py-4">
                    @if ($user->role === 'owner')
                        <div class="sidebar-heading">Menu Utama</div>
                        <ul class="nav flex-column sidebar-nav mb-4">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}"
                                    href="{{ route('owner.dashboard') }}">
                                    <i class="bi bi-grid-1x2-fill"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                        </ul>
                    @endif

                    <div class="sidebar-heading">Modul Operasional</div>
                    <ul class="nav flex-column sidebar-nav">
                        @if (($user->role === 'owner' || $user->modul === 'modul_a') && Route::has('layanan-tarif.index'))
                            <li class="nav-item">
                                @if ($hasActiveOutlet)
                                    <a class="nav-link {{ request()->routeIs('layanan-tarif.*') ? 'active' : '' }}"
                                        href="{{ route('layanan-tarif.index') }}">
                                        <i class="bi bi-tags-fill"></i>
                                        <span>Layanan & Tarif</span>
                                    </a>
                                @else
                                    <a class="nav-link" href="{{ route('owner.dashboard') }}"
                                        onclick="alert('Silakan tambah atau pilih cabang aktif terlebih dahulu.');">
                                        <i class="bi bi-tags-fill"></i>
                                        <span>Layanan & Tarif</span>
                                    </a>
                                @endif
                            </li>
                        @endif

                        @if (($user->role === 'owner' || $user->modul === 'modul_b') && Route::has('mesin-peralatan.index'))
                            <li class="nav-item">
                                @if ($hasActiveOutlet)
                                    <a class="nav-link {{ request()->routeIs('mesin-peralatan.*') ? 'active' : '' }}"
                                        href="{{ route('mesin-peralatan.index') }}">
                                        <i class="bi bi-cpu-fill"></i>
                                        <span>Mesin & Peralatan</span>
                                    </a>
                                @else
                                    <a class="nav-link" href="{{ route('owner.dashboard') }}"
                                        onclick="alert('Silakan tambah atau pilih cabang aktif terlebih dahulu.');">
                                        <i class="bi bi-cpu-fill"></i>
                                        <span>Mesin & Peralatan</span>
                                    </a>
                                @endif
                            </li>
                        @endif

                        @if (($user->role === 'owner' || $user->modul === 'modul_c') && Route::has('data-pelanggan.index'))
                            <li class="nav-item">
                                @if ($hasActiveOutlet)
                                    <a class="nav-link {{ request()->routeIs('data-pelanggan.*') ? 'active' : '' }}"
                                        href="{{ route('data-pelanggan.index') }}">
                                        <i class="bi bi-people-fill"></i>
                                        <span>Data Pelanggan</span>
                                    </a>
                                @else
                                    <a class="nav-link" href="{{ route('owner.dashboard') }}"
                                        onclick="alert('Silakan tambah atau pilih cabang aktif terlebih dahulu.');">
                                        <i class="bi bi-people-fill"></i>
                                        <span>Data Pelanggan</span>
                                    </a>
                                @endif
                            </li>
                        @endif
                    </ul>
                </aside>

                <!-- Sidebar Mobile (Offcanvas) -->
                <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar"
                    aria-labelledby="mobileSidebarLabel" style="width: 260px;">
                    <div class="offcanvas-header border-bottom">
                        <h6 class="offcanvas-title fw-bold" id="mobileSidebarLabel">Navigasi Modul</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body px-0 py-3">
                        @if ($user->role === 'owner')
                            <div class="sidebar-heading">Menu Utama</div>
                            <ul class="nav flex-column sidebar-nav mb-4">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}"
                                        href="{{ route('owner.dashboard') }}">
                                        <i class="bi bi-grid-1x2-fill"></i>
                                        <span>Dashboard</span>
                                    </a>
                                </li>
                            </ul>
                        @endif

                        <div class="sidebar-heading">Modul Operasional</div>
                        <ul class="nav flex-column sidebar-nav">
                            @if (($user->role === 'owner' || $user->modul === 'modul_a') && Route::has('layanan-tarif.index'))
                                <li class="nav-item">
                                    @if ($hasActiveOutlet)
                                        <a class="nav-link {{ request()->routeIs('layanan-tarif.*') ? 'active' : '' }}"
                                            href="{{ route('layanan-tarif.index') }}">
                                            <i class="bi bi-tags-fill"></i>
                                            <span>Layanan & Tarif</span>
                                        </a>
                                    @else
                                        <a class="nav-link" href="{{ route('owner.dashboard') }}"
                                            onclick="alert('Silakan tambah atau pilih cabang aktif terlebih dahulu.');">
                                            <i class="bi bi-tags-fill"></i>
                                            <span>Layanan & Tarif</span>
                                        </a>
                                    @endif
                                </li>
                            @endif

                            @if (($user->role === 'owner' || $user->modul === 'modul_b') && Route::has('mesin-peralatan.index'))
                                <li class="nav-item">
                                    @if ($hasActiveOutlet)
                                        <a class="nav-link {{ request()->routeIs('mesin-peralatan.*') ? 'active' : '' }}"
                                            href="{{ route('mesin-peralatan.index') }}">
                                            <i class="bi bi-cpu-fill"></i>
                                            <span>Mesin & Peralatan</span>
                                        </a>
                                    @else
                                        <a class="nav-link" href="{{ route('owner.dashboard') }}"
                                            onclick="alert('Silakan tambah atau pilih cabang aktif terlebih dahulu.');">
                                            <i class="bi bi-cpu-fill"></i>
                                            <span>Mesin & Peralatan</span>
                                        </a>
                                    @endif
                                </li>
                            @endif

                            @if (($user->role === 'owner' || $user->modul === 'modul_c') && Route::has('data-pelanggan.index'))
                                <li class="nav-item">
                                    @if ($hasActiveOutlet)
                                        <a class="nav-link {{ request()->routeIs('data-pelanggan.*') ? 'active' : '' }}"
                                            href="{{ route('data-pelanggan.index') }}">
                                            <i class="bi bi-people-fill"></i>
                                            <span>Data Pelanggan</span>
                                        </a>
                                    @else
                                        <a class="nav-link" href="{{ route('owner.dashboard') }}"
                                            onclick="alert('Silakan tambah atau pilih cabang aktif terlebih dahulu.');">
                                            <i class="bi bi-people-fill"></i>
                                            <span>Data Pelanggan</span>
                                        </a>
                                    @endif
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>

                <!-- Konten Utama Owner / Staff -->
                <main class="flex-grow-1 py-4 px-3 px-md-4" style="min-width: 0;">
                    @yield('content')
                </main>
            </div>
        @else
            <!-- Konten Non-Sidebar (Login / Register / Founder / Customer) -->
            <main class="py-4">
                @yield('content')
            </main>
        @endif
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>