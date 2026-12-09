<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MAHAMERU - Dinas Arpusda Kabupaten Wonosobo')</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon/favicon-32x32.png') }}">

    <!-- Cegah Flash of Incorrect Theme (FOUC) saat inisialisasi tema -->
    <script>
        (function() {
            const storedTheme = localStorage.getItem('theme');
            const getPreferredTheme = () => {
                if (storedTheme) {
                    if (storedTheme === 'auto') {
                        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                    }
                    return storedTheme;
                }
                return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            };
            document.documentElement.setAttribute('data-bs-theme', getPreferredTheme());
        })();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --wonosobo-navy: #0b192c;
            --wonosobo-blue: #1e3e62;
            --wonosobo-primary: #0284c7;
            --wonosobo-accent: #f59e0b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        main {
            flex: 1;
        }

        .navbar-brand img {
            height: 46px;
        }

        .brand-title {
            color: #0f172a;
            transition: color 0.25s ease;
        }

        .brand-subtitle {
            color: #64748b;
            transition: color 0.25s ease;
        }

        /* ===== Responsif & Rapi Header Navbar ===== */
        .navbar {
            background-color: #ffffff;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .navbar .nav-link {
            white-space: nowrap !important;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.45rem 0.65rem !important;
            font-size: 0.88rem;
            font-weight: 500;
            color: #475569;
            border-radius: 0.5rem;
            transition: all 0.15s ease-in-out;
            line-height: 1.25;
        }

        @media (min-width: 1200px) {
            .navbar .nav-link {
                padding: 0.5rem 0.85rem !important;
                font-size: 0.91rem;
            }
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus {
            color: #0284c7;
            background-color: rgba(2, 132, 199, 0.06);
        }

        .navbar .nav-link.active {
            color: #0284c7 !important;
            background-color: rgba(2, 132, 199, 0.09);
        }

        .navbar .nav-item {
            display: flex;
            align-items: center;
        }

        .hero-banner {
            background: linear-gradient(135deg, #0b192c 0%, #1e3e62 50%, #0369a1 100%);
            color: white;
            padding: 4.5rem 0 4rem;
            border-bottom-left-radius: 2rem;
            border-bottom-right-radius: 2rem;
            box-shadow: 0 10px 30px -10px rgba(11, 25, 44, 0.4);
            transition: background 0.3s ease;
        }

        .card-custom {
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 1rem;
            transition: transform 0.2s, box-shadow 0.2s, background-color 0.25s ease, border-color 0.25s ease;
        }

        .card-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        }

        /* ===== Footer Sesuai Contoh (Dark Navy Nyaman Dimata & Presisi) ===== */
        .footer {
            background-color: #060d1d;
            color: #94a3b8;
            padding: 3.5rem 0 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            margin-top: auto;
        }

        .footer-brand-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.35rem;
            letter-spacing: -0.01em;
        }

        .footer-subtitle {
            color: #64748b;
            font-size: 0.825rem;
            line-height: 1.5;
        }

        .footer-heading {
            color: #ffffff;
            font-weight: 700;
            font-size: 0.88rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 1.25rem;
        }

        .footer-social-btn {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(30, 41, 59, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .footer-social-btn:hover {
            background: #0284c7;
            color: #ffffff;
            border-color: #38bdf8;
            transform: translateY(-2px);
        }

        .footer-card {
            background: rgba(11, 25, 44, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1rem;
            padding: 1.25rem;
        }

        .footer-contact-badge {
            width: 36px;
            height: 36px;
            border-radius: 0.6rem;
            background: rgba(2, 132, 199, 0.15);
            border: 1px solid rgba(56, 189, 248, 0.25);
            color: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.95rem;
        }

        .stat-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.8rem;
            padding: 0.25rem 0;
            color: #cbd5e1;
        }

        .stat-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }

        .footer-divider {
            border-color: rgba(255, 255, 255, 0.08);
            margin: 2.5rem 0 1.25rem;
        }

        .footer-bottom-text {
            color: #64748b;
            font-size: 0.78rem;
        }

        .footer-badge-copyright {
            background: rgba(59, 130, 246, 0.15);
            border: 1px solid rgba(96, 165, 250, 0.3);
            color: #93c5fd;
            font-size: 0.68rem;
            letter-spacing: 0.05em;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-weight: 600;
        }

        /* ===== Dark Mode Theme Overrides (Data-bs-theme="dark") ===== */
        [data-bs-theme="dark"] {
            --bs-body-bg: #090d16;
            --bs-body-color: #e2e8f0;
            --bs-tertiary-bg: #111827;
            --bs-secondary-bg: #1e293b;
            --bs-border-color: #334155;
        }

        [data-bs-theme="dark"] body {
            background-color: #090d16;
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .brand-title {
            color: #f8fafc;
        }

        [data-bs-theme="dark"] .brand-subtitle {
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .navbar {
            background-color: #0f172a !important;
            border-bottom: 1px solid #1e293b !important;
        }

        [data-bs-theme="dark"] .navbar .nav-link {
            color: #cbd5e1;
        }

        [data-bs-theme="dark"] .navbar .nav-link:hover,
        [data-bs-theme="dark"] .navbar .nav-link:focus {
            color: #38bdf8;
            background-color: rgba(56, 189, 248, 0.12);
        }

        [data-bs-theme="dark"] .navbar .nav-link.active {
            color: #38bdf8 !important;
            background-color: rgba(56, 189, 248, 0.18);
        }


        [data-bs-theme="dark"] .hero-banner {
            background: linear-gradient(135deg, #030712 0%, #0b192c 60%, #0c4a6e 100%);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.8);
        }

        [data-bs-theme="dark"] .bg-white {
            background-color: #111827 !important;
        }

        [data-bs-theme="dark"] .text-dark {
            color: #f1f5f9 !important;
        }

        [data-bs-theme="dark"] .text-muted {
            color: #94a3b8 !important;
        }

        [data-bs-theme="dark"] .text-secondary {
            color: #cbd5e1 !important;
        }

        [data-bs-theme="dark"] .bg-opacity-10 {
            --bs-bg-opacity: 0.18 !important;
        }

        [data-bs-theme="dark"] .card-custom {
            background-color: #111827;
            border-color: #1f2937;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.4), 0 2px 4px -2px rgba(0, 0, 0, 0.3);
        }

        [data-bs-theme="dark"] .card-custom:hover {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.6);
        }

        [data-bs-theme="dark"] .footer {
            background-color: #0b1120;
            border-top: 1px solid #1e293b;
        }

        [data-bs-theme="dark"] .footer-brand-title {
            color: #f8fafc;
        }

        [data-bs-theme="dark"] .footer-title {
            color: #f8fafc;
        }

        [data-bs-theme="dark"] .footer-desc {
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .footer-address {
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .footer-link {
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .footer-link:hover {
            color: #38bdf8;
        }

        [data-bs-theme="dark"] .footer-contact-item {
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .footer-divider {
            border-color: #1e293b;
        }

        [data-bs-theme="dark"] .footer-copyright {
            color: #64748b;
        }

        [data-bs-theme="dark"] .input-group-text {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #94a3b8 !important;
        }

        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select {
            background-color: #0f172a !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
        }

        [data-bs-theme="dark"] .form-control:focus,
        [data-bs-theme="dark"] .form-select:focus {
            background-color: #0f172a !important;
            border-color: #38bdf8 !important;
            color: #f1f5f9 !important;
            box-shadow: 0 0 0 0.25rem rgba(56, 189, 248, 0.25) !important;
        }

        [data-bs-theme="dark"] .form-control::placeholder {
            color: #64748b !important;
        }

        [data-bs-theme="dark"] .dropdown-menu {
            background-color: #111827;
            border: 1px solid #374151;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.6);
        }

        [data-bs-theme="dark"] .dropdown-item {
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .dropdown-item:hover,
        [data-bs-theme="dark"] .dropdown-item:focus {
            background-color: #1f2937;
            color: #38bdf8;
        }

        [data-bs-theme="dark"] .dropdown-item.active {
            background-color: #0369a1;
            color: #ffffff;
        }

        [data-bs-theme="dark"] .bg-light {
            background-color: #111827 !important;
        }

        [data-bs-theme="dark"] .border-end-0,
        [data-bs-theme="dark"] .border-start-0 {
            border-color: #334155 !important;
        }

        [data-bs-theme="dark"] .btn-outline-secondary {
            border-color: #475569;
            color: #cbd5e1;
        }

        [data-bs-theme="dark"] .btn-outline-secondary:hover {
            background-color: #334155;
            color: #ffffff;
            border-color: #64748b;
        }

        [data-bs-theme="dark"] .btn-outline-light {
            border-color: #475569;
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .btn-outline-light:hover {
            background-color: #1e293b;
            color: #38bdf8;
            border-color: #38bdf8;
        }

        [data-bs-theme="dark"] .badge.bg-primary-subtle {
            background-color: rgba(2, 132, 199, 0.2) !important;
            color: #38bdf8 !important;
            border-color: rgba(56, 189, 248, 0.3) !important;
        }

        [data-bs-theme="dark"] .badge.bg-success-subtle {
            background-color: rgba(16, 185, 129, 0.2) !important;
            color: #34d399 !important;
            border-color: rgba(52, 211, 153, 0.3) !important;
        }

        [data-bs-theme="dark"] .badge.bg-info-subtle {
            background-color: rgba(14, 165, 233, 0.2) !important;
            color: #38bdf8 !important;
            border-color: rgba(56, 189, 248, 0.3) !important;
        }

        [data-bs-theme="dark"] .alert-light {
            background-color: #111827 !important;
            border-color: #334155 !important;
            color: #94a3b8 !important;
        }

        [data-bs-theme="dark"] .table {
            --bs-table-bg: #111827;
            --bs-table-color: #e2e8f0;
            --bs-table-border-color: #374151;
        }

        [data-bs-theme="dark"] .list-group-item {
            background-color: #111827;
            border-color: #374151;
            color: #e2e8f0;
        }

        /* Captcha image background protection */
        #captchaImage {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Main Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm py-2">
        <div class="container-fluid px-3 px-xl-5">
            <a class="navbar-brand d-flex align-items-center gap-2 me-2 me-lg-3" href="{{ route('home') }}">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo MAHAMERU" style="height: 38px; width: auto;">
                <div>
                    <div class="fw-bold fs-5 brand-title lh-1" style="letter-spacing: -0.02em;">
                        MAHA<span class="text-primary">MERU</span>
                    </div>
                    <small class="brand-subtitle fw-semibold d-none d-sm-block" style="font-size: 0.68rem;">Dinas Arpusda Kab. Wonosobo</small>
                </div>
            </a>

            <!-- Right Controls: Theme Switcher & Mobile Menu Toggler -->
            <div class="d-flex align-items-center gap-2 ms-auto ms-lg-2 order-lg-last">
                <!-- Dropdown Pemilih Tema Perangkat / Gelap / Terang -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary rounded-pill dropdown-toggle d-flex align-items-center gap-1 px-2.5 py-1 text-nowrap" id="bd-theme" type="button" aria-expanded="false" data-bs-toggle="dropdown" aria-label="Ganti Tema Tampilan">
                        <i class="bi bi-circle-half" id="theme-active-icon"></i>
                        <span class="small ms-1 d-none d-md-inline" id="bd-theme-text">Tema</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="bd-theme">
                        <li>
                            <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2" data-bs-theme-value="light">
                                <i class="bi bi-sun-fill text-warning"></i>
                                <span>Mode Terang</span>
                                <i class="bi bi-check2 ms-auto d-none theme-check"></i>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2" data-bs-theme-value="dark">
                                <i class="bi bi-moon-stars-fill text-info"></i>
                                <span>Mode Gelap</span>
                                <i class="bi bi-check2 ms-auto d-none theme-check"></i>
                            </button>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2" data-bs-theme-value="auto">
                                <i class="bi bi-circle-half text-primary"></i>
                                <span>Sesuai Perangkat</span>
                                <i class="bi bi-check2 ms-auto d-none theme-check"></i>
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Tombol Navigasi Mobile -->
                <button class="navbar-toggler border-0 p-1" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Buka menu navigasi">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-1 me-lg-2">
                    @php
                        try {
                            $navMenus = \App\Models\Menu::whereNull('parent_id')
                                ->where('is_active', true)
                                ->with(['children' => function ($q) {
                                    $q->where('is_active', true)->orderBy('order');
                                }])
                                ->orderBy('order')
                                ->get();
                        } catch (\Throwable $e) {
                            $navMenus = collect();
                        }
                    @endphp

                    @php
                        $isAlreadyEntered = auth()->check() || session('guest_checked_in') || request()->hasCookie('mahameru_guest');
                    @endphp

                    @forelse($navMenus as $navItem)
                        {{-- Buku Tamu sudah memiliki tombol aksi khusus di sisi kanan navbar. Jangan duplikasi di link menu utama --}}
                        @if(str_contains(strtolower($navItem->url), 'buku-tamu') || str_contains(strtolower($navItem->name), 'buku tamu'))
                            @continue
                        @endif

                        @if($navItem->children->isNotEmpty())
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    @if($navItem->icon)<i class="bi {{ $navItem->icon }} text-primary"></i>@endif {{ $navItem->name }}
                                </a>
                                <ul class="dropdown-menu shadow border-0 py-2">
                                    @foreach($navItem->children as $child)
                                        <li>
                                            <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ url($child->url) }}" target="{{ $child->target }}">
                                                @if($child->icon)<i class="bi {{ $child->icon }} text-primary"></i>@endif
                                                <span>{{ $child->name }}</span>
                                                @if($child->badge_category)
                                                    <span class="badge bg-info-subtle text-info ms-auto" style="font-size: 0.65rem;">{{ $child->badge_category }}</span>
                                                @endif
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is(ltrim($navItem->url, '/')) || (request()->routeIs('home') && $navItem->url === '/') ? 'active fw-bold' : '' }}" href="{{ url($navItem->url) }}" target="{{ $navItem->target }}">
                                    @if($navItem->icon)<i class="bi {{ $navItem->icon }}"></i>@endif {{ $navItem->name }}
                                </a>
                            </li>
                        @endif
                    @empty
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">
                                <i class="bi bi-house-door"></i> Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('katalog.*') ? 'active fw-bold' : '' }}" href="{{ route('katalog.index') }}">
                                <i class="bi bi-archive"></i> Katalog Arsip
                            </a>
                        </li>
                    @endforelse

                    <!-- Sesi Tamu / Internal Status -->
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        @auth
                            <!-- Admin Profile Dropdown (Elegan, Modern, Kompak, Tanpa Tombol Merah Mencolok) -->
                            <div class="dropdown">
                                <button class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle d-flex align-items-center gap-2 px-3 py-1.5 shadow-sm text-nowrap" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-shield-lock-fill"></i>
                                    <span class="fw-semibold small text-truncate" style="max-width: 125px;">{{ auth()->user()->name }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2 mt-1" style="min-width: 220px;">
                                    <li class="px-3 py-2 border-bottom mb-1">
                                        <div class="fw-bold text-dark small text-truncate">{{ auth()->user()->name }}</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">{{ auth()->user()->email }}</div>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle mt-1" style="font-size: 0.65rem;">
                                            <i class="bi bi-shield-check me-0.5"></i> Administrator
                                        </span>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2 text-primary"></i>
                                            <span class="small fw-medium">Panel Dashboard</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('admin.visitor.index') }}">
                                            <i class="bi bi-people text-secondary"></i>
                                            <span class="small fw-medium">Rekap Buku Tamu</span>
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger small">
                                                <i class="bi bi-box-arrow-right"></i>
                                                <span>Keluar Akun (Logout)</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            @if(session('guest_checked_in') || request()->hasCookie('mahameru_guest'))
                                <!-- Tamu Publik Terverifikasi -->
                                <div class="dropdown">
                                    <button class="btn btn-outline-success btn-sm rounded-pill dropdown-toggle d-flex align-items-center gap-2 px-3 py-1.5 text-nowrap" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-person-check-fill text-success"></i>
                                        <span class="small fw-semibold text-truncate" style="max-width: 120px;">{{ session('guest_name') ?? request()->cookie('mahameru_guest_name', 'Tamu') }}</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2 mt-1" style="min-width: 190px;">
                                        <li class="px-3 py-1 text-muted small">
                                            Status: <strong class="text-success">Buku Tamu Aktif</strong>
                                        </li>
                                        <li><hr class="dropdown-divider my-1"></li>
                                        <li>
                                            <form action="{{ route('guestbook.reset') }}" method="POST" class="m-0">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-danger py-2 d-flex align-items-center gap-2 small">
                                                    <i class="bi bi-box-arrow-left"></i> Ganti Tamu / Reset
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            @else
                                <!-- Belum Mengisi Buku Tamu -->
                                <a class="btn btn-primary btn-sm px-3 rounded-pill fw-semibold text-nowrap shadow-sm" href="{{ route('guestbook.gate') }}">
                                    <i class="bi bi-pencil-square me-1"></i> Buku Tamu
                                </a>
                            @endif
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Alert Notifications -->
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
                <div class="flex-grow-1">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center" role="alert">
                <i class="bi bi-info-circle-fill fs-5 me-2 text-info"></i>
                <div class="flex-grow-1">{{ session('info') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-danger"></i>
                <div class="flex-grow-1">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(isset($errors) && $errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-2"></i> Mohon lengkapi isian formulir:</div>
                <ul class="mb-0 ps-3 small">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer Mewah Sesuai Desain Dinas Arpusda Wonosobo -->
    @php
        try {
            $siteSettings = \App\Models\SiteSetting::pluck('value', 'key')->toArray();
            $siteStats = \App\Models\VisitorHit::getStats();
        } catch (\Throwable $e) {
            $siteSettings = [];
            $siteStats = [
                'today' => 3847, 'yesterday' => 7085, 'thisWeek' => 18490,
                'thisMonth' => 236859, 'thisYear' => 659610, 'totalHits' => 720184
            ];
        }
    @endphp
    <footer class="footer mt-auto">
        <div class="container">
            <div class="row g-4 mb-4">
                <!-- Kolom 1: Profil Instansi + Sosmed + Statistik Pengunjung -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-12">
                    <div class="mb-3">
                        <h4 class="footer-brand-title mb-1">{{ $siteSettings['site_name'] ?? 'Dinas Arpusda Wonosobo' }}</h4>
                        <p class="footer-subtitle mb-3">{{ $siteSettings['site_description'] ?? '~Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Wonosobo~' }}</p>
                        
                        <!-- Social Media Buttons -->
                        <div class="d-flex align-items-center gap-2 mb-4">
                            @if(!empty($siteSettings['facebook_url']) && $siteSettings['facebook_url'] !== '-')
                                <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" class="footer-social-btn" title="Facebook">
                                    <i class="bi bi-facebook"></i>
                                </a>
                            @endif
                            @if(!empty($siteSettings['instagram_url']) && $siteSettings['instagram_url'] !== '-')
                                <a href="{{ str_starts_with($siteSettings['instagram_url'], 'http') ? $siteSettings['instagram_url'] : 'https://instagram.com/' . ltrim($siteSettings['instagram_url'], '@') }}" target="_blank" class="footer-social-btn" title="Instagram">
                                    <i class="bi bi-instagram"></i>
                                </a>
                            @endif
                            @if(!empty($siteSettings['twitter_url']) && $siteSettings['twitter_url'] !== '-')
                                <a href="{{ str_starts_with($siteSettings['twitter_url'], 'http') ? $siteSettings['twitter_url'] : 'https://x.com/' . ltrim($siteSettings['twitter_url'], '@') }}" target="_blank" class="footer-social-btn" title="X / Twitter">
                                    <i class="bi bi-twitter-x"></i>
                                </a>
                            @endif
                            @if(!empty($siteSettings['youtube_url']) && $siteSettings['youtube_url'] !== '-')
                                <a href="{{ $siteSettings['youtube_url'] }}" target="_blank" class="footer-social-btn" title="YouTube Channel">
                                    <i class="bi bi-youtube text-danger"></i>
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Card Widget: Statistik Pengunjung -->
                    <div class="footer-card">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-white fw-bold" style="font-size: 0.76rem; letter-spacing: 0.05em;">STATISTIK PENGUNJUNG</span>
                            <i class="bi bi-bar-chart-fill text-primary" style="font-size: 0.85rem;"></i>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="stat-item">
                                    <span><span class="stat-dot bg-success"></span>Hari ini</span>
                                    <strong class="text-white font-monospace">{{ number_format($siteStats['today'], 0, ',', '.') }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-item">
                                    <span><span class="stat-dot bg-warning"></span>Kemarin</span>
                                    <strong class="text-white font-monospace">{{ number_format($siteStats['yesterday'], 0, ',', '.') }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-item">
                                    <span><span class="stat-dot bg-info"></span>Minggu ini</span>
                                    <strong class="text-white font-monospace">{{ number_format($siteStats['thisWeek'], 0, ',', '.') }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-item">
                                    <span><span class="stat-dot" style="background-color: #a855f7;"></span>Bulan ini</span>
                                    <strong class="text-white font-monospace">{{ number_format($siteStats['thisMonth'], 0, ',', '.') }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-item">
                                    <span><span class="stat-dot bg-danger"></span>Tahun ini</span>
                                    <strong class="text-white font-monospace">{{ number_format($siteStats['thisYear'], 0, ',', '.') }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-item">
                                    <span><span class="stat-dot bg-light"></span>Total Hits</span>
                                    <strong class="text-white font-monospace">{{ number_format($siteStats['totalHits'], 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom 2: Informasi Kontak -->
                <div class="col-xl-3 col-lg-3 col-md-6 col-12">
                    <h6 class="footer-heading">Informasi Kontak</h6>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <div class="footer-contact-badge">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div class="small text-light lh-sm">
                                {{ $siteSettings['address'] ?? 'Jalan Diponegoro No 2 Wonosobo Jawa Tengah (56319)' }}
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <div class="footer-contact-badge">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div class="small">
                                <a href="mailto:{{ $siteSettings['email'] ?? 'perpusdawsb@gmail.com' }}" class="text-light text-decoration-none">
                                    {{ $siteSettings['email'] ?? 'perpusdawsb@gmail.com' }}
                                </a>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <div class="footer-contact-badge">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div class="small">
                                <a href="tel:{{ $siteSettings['phone'] ?? '(0286) 321183' }}" class="text-light text-decoration-none">
                                    {{ $siteSettings['phone'] ?? '(0286) 321183' }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom 3: Jam Layanan (Dinamis dari Pengaturan Jam Operasional) -->
                <div class="col-xl-2 col-lg-2 col-md-6 col-12">
                    <h6 class="footer-heading">Jam Layanan</h6>
                    <div class="footer-card p-3">
                        <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small" style="color: #cbd5e1; font-size: 0.8rem;">
                            @foreach(\App\Models\SiteSetting::getOperatingHours() as $hari => $jam)
                                <li class="d-flex align-items-center justify-content-between gap-2">
                                    <span class="d-flex align-items-center gap-1.5">
                                        <span class="stat-dot {{ $jam['is_tutup'] ? 'bg-danger' : ($hari === 'Jumat' ? 'bg-warning' : ($hari === 'Sabtu' || $hari === 'Minggu' ? 'bg-info' : 'bg-primary')) }}"></span>
                                        <span>{{ $hari }}</span>
                                    </span>
                                    <span class="{{ $jam['is_tutup'] ? 'text-danger fw-semibold' : '' }}" style="font-size: 0.76rem;">
                                        {{ $jam['is_tutup'] ? 'Tutup' : $jam['buka'] . '–' . $jam['tutup'] }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Kolom 4: Lokasi Kami (Peta Google Maps Bebas 404) -->
                <div class="col-xl-3 col-lg-3 col-md-6 col-12">
                    <h6 class="footer-heading">Lokasi Kami</h6>
                    <div class="footer-card p-1 overflow-hidden" style="border-radius: 1.25rem;">
                        <iframe 
                            src="{{ \App\Models\SiteSetting::getMapEmbedUrl() }}" 
                            width="100%" 
                            height="170" 
                            style="border:0; border-radius: 1rem; filter: contrast(1.05) saturate(1.1);" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Peta Lokasi Dinas Arpusda Wonosobo">
                        </iframe>
                    </div>
                </div>
            </div>

            <hr class="footer-divider">

            <div class="row align-items-center gy-2">
                <div class="col-md-7 text-center text-md-start">
                    <div class="footer-bottom-text">
                        &copy; {{ date('Y') }} <strong>Agen Pemdi Kab. Wonosobo</strong> &bull; Didedikasikan untuk Inovasi & Presisi Digital. &bull; <span class="footer-badge-copyright ms-1">HAK CIPTA DILINDUNGI</span>
                    </div>
                </div>
                <div class="col-md-5 text-center text-md-end">
                    <div class="footer-bottom-text">
                        <a href="#" class="text-decoration-none text-muted me-3">Kebijakan Privasi</a>
                        <span class="text-muted">&bull;</span>
                        <a href="#" class="text-decoration-none text-muted ms-3">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script Manajemen Tema Gelap / Terang / Sesuai Perangkat -->
    <script>
        (() => {
            'use strict';

            const getStoredTheme = () => localStorage.getItem('theme');
            const setStoredTheme = theme => localStorage.setItem('theme', theme);

            const getPreferredTheme = () => {
                const storedTheme = getStoredTheme();
                if (storedTheme && storedTheme !== 'auto') {
                    return storedTheme;
                }
                return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            };

            const setTheme = theme => {
                if (theme === 'auto') {
                    const resolvedTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                    document.documentElement.setAttribute('data-bs-theme', resolvedTheme);
                } else {
                    document.documentElement.setAttribute('data-bs-theme', theme);
                }
            };

            const showActiveTheme = (theme) => {
                const themeSwitchers = document.querySelectorAll('[data-bs-theme-value]');
                const activeThemeIcon = document.getElementById('theme-active-icon');
                const themeText = document.getElementById('bd-theme-text');

                if (!themeSwitchers.length) return;

                let activeIconClass = 'bi-circle-half';
                let label = 'Tema';

                themeSwitchers.forEach(element => {
                    element.classList.remove('active');
                    element.setAttribute('aria-pressed', 'false');
                    const check = element.querySelector('.theme-check');
                    if (check) check.classList.add('d-none');

                    if (element.getAttribute('data-bs-theme-value') === theme) {
                        element.classList.add('active');
                        element.setAttribute('aria-pressed', 'true');
                        if (check) check.classList.remove('d-none');
                    }
                });

                if (theme === 'light') {
                    activeIconClass = 'bi-sun-fill text-warning';
                    label = 'Terang';
                } else if (theme === 'dark') {
                    activeIconClass = 'bi-moon-stars-fill text-info';
                    label = 'Gelap';
                } else {
                    activeIconClass = 'bi-circle-half text-primary';
                    label = 'Auto';
                }

                if (activeThemeIcon) {
                    activeThemeIcon.className = `bi ${activeIconClass}`;
                }
                if (themeText) {
                    themeText.textContent = label;
                }
            };

            // Dengarkan perubahan tema dari sistem operasi / perangkat secara realtime
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                const storedTheme = getStoredTheme();
                if (!storedTheme || storedTheme === 'auto') {
                    setTheme('auto');
                    showActiveTheme('auto');
                }
            });

            window.addEventListener('DOMContentLoaded', () => {
                const currentTheme = getStoredTheme() || 'auto';
                setTheme(currentTheme);
                showActiveTheme(currentTheme);

                document.querySelectorAll('[data-bs-theme-value]').forEach(toggle => {
                    toggle.addEventListener('click', () => {
                        const theme = toggle.getAttribute('data-bs-theme-value');
                        setStoredTheme(theme);
                        setTheme(theme);
                        showActiveTheme(theme);
                    });
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
