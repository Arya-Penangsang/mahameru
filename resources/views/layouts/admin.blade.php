<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | MAHAMERU Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon/favicon-32x32.png') }}">

    <!-- Cegah Flash of Incorrect Theme (FOUC) -->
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
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s;
        }
        .sidebar .nav-link {
            color: #64748b;
            font-weight: 500;
            padding: 0.65rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s ease;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #2563eb;
            background-color: #eff6ff;
            font-weight: 600;
        }
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 999;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        .card-custom {
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            background-color: #ffffff;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        .admin-footer {
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 0.85rem 1.5rem;
            color: #64748b;
            font-size: 0.825rem;
            transition: background-color 0.25s ease, border-color 0.25s ease, color 0.25s ease;
        }

        /* ===== Dark Mode Admin Overrides ===== */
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
        [data-bs-theme="dark"] .sidebar {
            background-color: #0f172a;
            border-right-color: #1e293b;
        }
        [data-bs-theme="dark"] .sidebar .nav-link {
            color: #94a3b8;
        }
        [data-bs-theme="dark"] .sidebar .nav-link:hover,
        [data-bs-theme="dark"] .sidebar .nav-link.active {
            color: #38bdf8;
            background-color: #1e293b;
        }
        [data-bs-theme="dark"] .topbar {
            background-color: #0f172a;
            border-bottom-color: #1e293b;
        }
        [data-bs-theme="dark"] .card-custom {
            background-color: #111827;
            border-color: #1f2937;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.4);
        }
        [data-bs-theme="dark"] .admin-footer {
            background-color: #0f172a;
            border-top-color: #1e293b;
            color: #64748b;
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
            border-color: #38bdf8 !important;
            box-shadow: 0 0 0 0.25rem rgba(56, 189, 248, 0.25) !important;
        }
        [data-bs-theme="dark"] .table {
            --bs-table-bg: #111827;
            --bs-table-color: #e2e8f0;
            --bs-table-border-color: #1f2937;
        }
        [data-bs-theme="dark"] .dropdown-menu {
            background-color: #111827;
            border-color: #374151;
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
        [data-bs-theme="dark"] .btn-light {
            background-color: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .btn-light:hover {
            background-color: #334155;
            color: #ffffff;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                margin-left: -260px;
            }
            .sidebar.show {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar p-3 d-flex flex-column" id="sidebar">
        <div class="d-flex align-items-center gap-2 px-2 py-2 mb-3">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" style="height: 38px;">
            <div>
                <span class="fw-bold fs-5 text-primary lh-1 d-block">MAHAMERU</span>
                <small class="text-muted" style="font-size: 0.68rem;">Dinas Arpusda Wonosobo</small>
            </div>
        </div>

        <div class="text-uppercase text-muted fw-bold px-2 mb-2" style="font-size: 0.68rem; letter-spacing: 0.05em;">Menu Utama</div>
        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-grid-fill"></i> Dashboard
                </a>
            </li>

            <!-- CMS Portal Section -->
            <div class="text-uppercase text-muted fw-bold px-2 mt-3 mb-2" style="font-size: 0.68rem; letter-spacing: 0.05em;">Portal CMS</div>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}" href="{{ route('admin.menus.index') }}">
                    <i class="bi bi-menu-button-wide-fill"></i> Menu Depan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}" href="{{ route('admin.posts.index') }}">
                    <i class="bi bi-newspaper"></i> Berita & Artikel
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}" href="{{ route('admin.banners.index') }}">
                    <i class="bi bi-images"></i> Banner Beranda
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                    <i class="bi bi-gear-fill"></i> Pengaturan Website
                </a>
            </li>

            <!-- Kearsipan Section -->
            <div class="text-uppercase text-muted fw-bold px-2 mt-3 mb-2" style="font-size: 0.68rem; letter-spacing: 0.05em;">Layanan Kearsipan</div>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.arsip.index') || request()->routeIs('admin.arsip.create') || request()->routeIs('admin.arsip.show') || request()->routeIs('admin.arsip.edit') ? 'active' : '' }}" href="{{ route('admin.arsip.index') }}">
                    <i class="bi bi-archive-fill"></i> Manajemen Arsip
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.arsip.health') ? 'active' : '' }} d-flex align-items-center justify-content-between" href="{{ route('admin.arsip.health') }}">
                    <span><i class="bi bi-clipboard2-check-fill me-1.5"></i> Kelengkapan Berkas</span>
                    <span class="badge bg-danger ms-auto rounded-pill" style="font-size: 0.65rem;">Audit</span>
                </a>
            </li>

            @if(auth()->user()->hasAnyRole(['klasifikasi', 'admin']))
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.klasifikasi.*') ? 'active' : '' }}" href="{{ route('admin.klasifikasi.index') }}">
                    <i class="bi bi-folder-fill"></i> Kode Klasifikasi
                </a>
            </li>
            @endif

            @if(auth()->user()->hasAnyRole(['aduan', 'admin']))
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.aduan.*') ? 'active' : '' }}" href="{{ route('admin.aduan.index') }}">
                    <i class="bi bi-chat-left-text-fill"></i> Pengaduan Masuk
                </a>
            </li>
            @endif

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.visitor.*') ? 'active' : '' }}" href="{{ route('admin.visitor.index') }}">
                    <i class="bi bi-people-fill"></i> Buku Tamu Digital
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.report.*') ? 'active' : '' }}" href="{{ route('admin.report.index') }}">
                    <i class="bi bi-bar-chart-fill"></i> Laporan Eksekutif
                </a>
            </li>

            @if(auth()->user()->hasRole('admin'))
            <div class="text-uppercase text-muted fw-bold px-2 mt-3 mb-2" style="font-size: 0.68rem; letter-spacing: 0.05em;">Sistem</div>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <i class="bi bi-shield-lock-fill"></i> Manajemen Pengelola
                </a>
            </li>
            @endif
        </ul>

        <hr class="text-secondary my-2">
        <div class="px-2 py-1">
            <a href="{{ route('home') }}" target="_blank" class="text-decoration-none small text-muted d-flex align-items-center gap-2">
                <i class="bi bi-box-arrow-up-right"></i> Buka Portal Warga
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Topbar -->
        <header class="topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <button class="btn btn-sm btn-light d-lg-none" id="toggleSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="d-flex align-items-center gap-2">
                    <h5 class="mb-0 fw-bold">@yield('page_title', 'Dashboard')</h5>
                    <span class="text-muted d-none d-md-inline">|</span>
                    <a href="{{ route('home') }}" target="_blank" class="text-decoration-none small text-muted d-none d-md-flex align-items-center gap-1 hover-primary">
                        <i class="bi bi-globe"></i> Lihat Website
                    </a>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <!-- Dropdown Pemilih Tema Perangkat / Gelap / Terang -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border rounded-pill dropdown-toggle d-flex align-items-center gap-1 px-2 px-sm-3 py-1 shadow-sm" id="bd-theme" type="button" aria-expanded="false" data-bs-toggle="dropdown" aria-label="Ganti Tema">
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

                <div class="dropdown">
                    <button class="btn btn-sm btn-light border rounded-pill dropdown-toggle d-flex align-items-center gap-2 px-3 py-1 shadow-sm" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5 text-primary"></i>
                        <span class="fw-semibold small d-none d-sm-inline">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold small">{{ auth()->user()->name }}</div>
                            <small class="text-muted">{{ auth()->user()->email }}</small>
                            <div class="mt-1">
                                @foreach(auth()->user()->roles as $r)
                                    <span class="badge bg-primary-subtle text-primary border" style="font-size: 0.65rem;">{{ $r->label }}</span>
                                @endforeach
                            </div>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Body Content -->
        <div class="p-3 p-md-4 flex-grow-1">
            <!-- Alert Notifications -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(isset($errors) && $errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-2"></i> Terdapat kesalahan input:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

        <!-- Footer Admin Responsif -->
        <footer class="admin-footer text-center">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <span>&copy; {{ date('Y') }} <strong>MAHAMERU</strong> - Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Wonosobo.</span>
                <span class="badge bg-secondary-subtle text-secondary border">Admin Panel v2.0</span>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('show');
            });
        }

        // Script Manajemen Tema Gelap / Terang / Sesuai Perangkat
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
