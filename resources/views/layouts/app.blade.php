<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Sistem Percetakan CV Hari Dua Putra</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    {{-- Google Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #0b1329;
            --sidebar-hover: #14234b;
            --sidebar-active: #1d4ed8;
            --topbar-height: 60px;

            /* Global Palette: Royal Sapphire & Midnight Slate (Sesuai Logo HDP) */
            --bs-primary: #1d4ed8;
            --bs-primary-rgb: 29, 78, 216;
            --bs-primary-text-emphasis: #1e3a8a;
            --bs-primary-bg-subtle: #eff6ff;
            --bs-primary-border-subtle: #bfdbfe;
            --bs-link-color: #1d4ed8;
            --bs-link-hover-color: #1e40af;
        }

        body {
            min-height: 100vh;
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #1e293b;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            letter-spacing: -0.012em;
        }

        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
            color: #0f172a;
            font-weight: 700;
            letter-spacing: -0.025em;
        }

        /* Primary Component Overrides */
        .btn-primary {
            background-color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
            box-shadow: 0 4px 14px rgba(29, 78, 216, 0.28);
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: #1e40af !important;
            border-color: #1e40af !important;
        }
        .btn-outline-primary {
            color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
        }
        .btn-outline-primary:hover {
            background-color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
            color: #ffffff !important;
        }
        .text-primary {
            color: #1d4ed8 !important;
        }
        .bg-primary {
            background-color: rgba(29, 78, 216, var(--bs-bg-opacity, 1)) !important;
        }
        .bg-primary-subtle {
            background-color: #eff6ff !important;
            color: #1e40af !important;
        }
        .border-primary-subtle {
            border-color: #bfdbfe !important;
        }
        .border-primary {
            border-color: #1d4ed8 !important;
        }
        .badge.bg-primary:not([class*="bg-opacity-"]) {
            background-color: #1d4ed8 !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #1d4ed8 !important;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.18) !important;
        }
        .pagination .page-item.active .page-link {
            background-color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
        }
        .pagination .page-link {
            color: #1d4ed8;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            color: #cbd5e1;
            z-index: 1040;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-brand h5 {
            color: #fff;
            font-weight: 700;
            font-size: 1rem;
            margin: 0;
            line-height: 1.4;
        }

        .sidebar-brand small {
            color: #94a3b8;
            font-size: 0.75rem;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .sidebar-nav .nav-label {
            padding: 0.5rem 1.5rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #64748b;
            font-weight: 600;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            padding: 0.65rem 1.5rem;
            color: #94a3b8;
            font-size: 0.875rem;
            text-decoration: none;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-nav .nav-link:hover {
            background: var(--sidebar-hover);
            color: #e2e8f0;
        }

        .sidebar-nav .nav-link.active {
            background: rgba(29, 78, 216, 0.16);
            color: #fff;
            border-left-color: var(--sidebar-active);
        }

        .sidebar-nav .nav-link i {
            width: 20px;
            margin-right: 0.75rem;
            font-size: 1.1rem;
            text-align: center;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .topbar {
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .topbar .btn-toggle-sidebar {
            display: none;
            border: none;
            background: none;
            font-size: 1.25rem;
            color: #475569;
        }

        .content-wrapper {
            padding: 1.5rem;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar .btn-toggle-sidebar {
                display: inline-block;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand d-flex align-items-center gap-2">
            <div class="bg-white rounded-3 p-1 d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 38px; flex-shrink: 0;">
                <img src="{{ asset('images/logo.png') }}" alt="Logo HDP" style="max-height: 28px; max-width: 38px; object-fit: contain;">
            </div>
            <div class="overflow-hidden">
                <h5 class="mb-0 fs-6 text-truncate">Sistem Percetakan</h5>
                <small class="text-white-50 text-truncate d-block">CV Hari Dua Putra</small>
            </div>
        </div>
        <nav class="sidebar-nav">
            @if(Auth::user() && Auth::user()->role === 'owner')
                <div class="nav-label">Menu Eksekutif</div>
                <a href="{{ route('owner.dashboard') }}" class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}" style="font-weight: 600;">
                    <i class="bi bi-graph-up-arrow text-warning"></i> Dashboard Omset
                </a>

                <div class="nav-label mt-3">Laporan &amp; Keuangan</div>
                <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i> Rekap Laporan Transaksi
                </a>
                <a href="{{ route('admin.reports.index', ['print' => 1, 'preset' => 'bulan_ini']) }}" target="_blank" class="nav-link">
                    <i class="bi bi-printer"></i> Cetak Laporan Keuangan
                </a>
            @else
                <div class="nav-label">Menu Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard Toko
                </a>
                <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Kategori
                </a>
                <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Produk
                </a>
                <a href="{{ route('admin.costs.index') }}" class="nav-link {{ request()->routeIs('admin.costs.*') ? 'active' : '' }}">
                    <i class="bi bi-palette2"></i> Bahan &amp; Desain
                </a>
                <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Pelanggan
                </a>
                <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i> Pesanan
                </a>

                <div class="nav-label mt-3">Laporan &amp; Keuangan</div>
                <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i> Rekap Laporan Transaksi
                </a>
                <a href="{{ route('admin.reports.index', ['print' => 1, 'preset' => 'bulan_ini']) }}" target="_blank" class="nav-link">
                    <i class="bi bi-printer"></i> Cetak Laporan Keuangan
                </a>
            @endif

            <div class="nav-label mt-3">Lainnya</div>
            <a href="{{ url('/') }}" class="nav-link" target="_blank">
                <i class="bi bi-globe me-2"></i> Halaman Publik
            </a>
            <a href="#" class="nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-left"></i> Logout (Keluar)
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </nav>
    </aside>

    {{-- Sidebar Overlay (mobile) --}}
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    {{-- Main Content --}}
    <div class="main-content">
        {{-- Top Navbar --}}
        <div class="topbar">
            <div class="d-flex align-items-center">
                <button class="btn-toggle-sidebar me-3" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h6 class="mb-0 text-secondary fw-normal">@yield('title', 'Dashboard')</h6>
            </div>
            <div class="d-flex align-items-center">
                <div class="dropdown me-2">
                    <button class="btn btn-sm btn-light dropdown-toggle d-flex align-items-center gap-1.5" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle text-primary"></i>
                        <span>{{ Auth::user()->name ?? 'Pengguna' }}</span>
                        @if(Auth::user() && Auth::user()->role === 'owner')
                            <span class="badge bg-warning text-dark ms-1" style="font-size: 0.68rem;">Pemilik</span>
                        @elseif(Auth::user() && Auth::user()->role === 'admin')
                            <span class="badge bg-primary text-white ms-1" style="font-size: 0.68rem;">Admin</span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li class="dropdown-header small text-muted">
                            Hak Akses: 
                            <strong>
                                {{ Auth::user() && Auth::user()->role === 'owner' ? 'Pemilik Toko (Eksekutif)' : 'Administrator Toko' }}
                            </strong>
                        </li>
                        @if(Auth::user() && Auth::user()->role === 'owner')
                            <li>
                                <a class="dropdown-item" href="{{ route('owner.dashboard') }}">
                                    <i class="bi bi-graph-up-arrow me-2 text-warning"></i>Dashboard Omset (Pemilik)
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2 text-secondary"></i>Dashboard Toko (Admin)
                                </a>
                            </li>
                        @else
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard Toko (Admin)
                                </a>
                            </li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-left me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" title="Logout dari sistem">
                    <i class="bi bi-box-arrow-left me-1"></i>
                    <span class="d-none d-sm-inline">Logout</span>
                </button>
            </div>
        </div>

        {{-- Content --}}
        <div class="content-wrapper">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
    </script>
    @stack('scripts')
</body>
</html>
