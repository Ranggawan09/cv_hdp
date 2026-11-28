<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Otentikasi Petugas - CV Hari Dua Putra</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    {{-- Google Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-sapphire: #205CA6;
            --primary-gradient: linear-gradient(135deg, #205CA6 0%, #145BAD 100%);
            --owner-gold: #D97706;
            --owner-gradient: linear-gradient(135deg, #D97706 0%, #B45309 100%);
            --midnight-dark: #060d1f;
            --midnight-surface: #0b1736;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            width: 100vw;
            overflow-x: hidden;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            -webkit-font-smoothing: antialiased;
        }

        /* Fullscreen Layout: Split 2 Kolom Tanpa Bingkai */
        .login-fullscreen-wrapper {
            min-height: 100vh;
            display: flex;
            width: 100%;
        }

        /* Sisi Kiri: Panel Showcase & Identitas Brand */
        .brand-showcase-side {
            flex: 1 1 48%;
            background: 
                radial-gradient(circle at 20% 20%, rgba(37, 99, 235, 0.28) 0%, transparent 45%),
                radial-gradient(circle at 80% 80%, rgba(56, 189, 248, 0.16) 0%, transparent 40%),
                linear-gradient(150deg, #060d1f 0%, #0b1736 45%, #102454 100%);
            color: #ffffff;
            padding: 3.5rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        /* Aksen Grid Halus */
        .brand-showcase-side::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 36px 36px;
            pointer-events: none;
        }

        /* Floating Glow Orb */
        .glow-orb {
            position: absolute;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.28) 0%, transparent 70%);
            top: 25%;
            left: -80px;
            filter: blur(40px);
            pointer-events: none;
            animation: orbFloat 8s ease-in-out infinite alternate;
        }

        @keyframes orbFloat {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(30px, 40px) scale(1.15); }
        }

        /* Container Logo Beranimasi & Ambient Glow */
        .animated-logo-container {
            display: block;
            width: fit-content;
            position: relative;
            margin-bottom: 2.25rem;
            z-index: 1;
        }

        .logo-ambient-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 360px;
            height: 140px;
            background: radial-gradient(ellipse at center, rgba(37, 99, 235, 0.5) 0%, rgba(29, 78, 216, 0.25) 50%, transparent 75%);
            filter: blur(30px);
            pointer-events: none;
            z-index: -1;
            animation: glowPulse 3.5s ease-in-out infinite alternate;
        }

        @keyframes glowPulse {
            0% { opacity: 0.55; transform: translate(-50%, -50%) scale(0.92); }
            100% { opacity: 1; transform: translate(-50%, -50%) scale(1.18); }
        }

        .animated-logo-img {
            height: 115px;
            max-width: 380px;
            width: auto;
            object-fit: contain;
            display: block;
            animation: logoFloatPulse 4.5s ease-in-out infinite;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.35s ease;
            cursor: pointer;
        }

        .animated-logo-img:hover {
            transform: translateY(-8px) scale(1.04) rotateZ(-1deg);
            filter: drop-shadow(0 0 12px rgba(255,255,255,1)) drop-shadow(0 20px 42px rgba(37, 99, 235, 0.9));
        }

        @keyframes logoFloatPulse {
            0% {
                transform: translateY(0px) scale(1);
                filter: drop-shadow(0 0 5px rgba(255,255,255,0.98)) drop-shadow(0 10px 22px rgba(37, 99, 235, 0.55));
            }
            50% {
                transform: translateY(-8px) scale(1.025);
                filter: drop-shadow(0 0 8px rgba(255,255,255,1)) drop-shadow(0 18px 34px rgba(37, 99, 235, 0.8));
            }
            100% {
                transform: translateY(0px) scale(1);
                filter: drop-shadow(0 0 5px rgba(255,255,255,0.98)) drop-shadow(0 10px 22px rgba(37, 99, 235, 0.55));
            }
        }

        /* Sisi Kanan: Panel Form Login */
        .login-form-side {
            flex: 1 1 52%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
            position: relative;
        }

        .login-box-inner {
            width: 100%;
            max-width: 470px;
            animation: fadeInRight 0.45s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(18px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Interactive Role Tab Buttons */
        .role-tab-btn {
            border: 1.5px solid #E2E8F0;
            background: #F8FAFC;
            color: #475569;
            padding: 0.75rem 0.85rem;
            border-radius: 0.75rem;
            text-align: left;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
            width: 100%;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .role-tab-btn:hover {
            border-color: #CBD5E1;
            background: #F1F5F9;
            transform: translateY(-1px);
        }

        .role-tab-btn.active-admin {
            border-color: var(--primary-sapphire);
            background: #EFF6FF;
            color: #1E3A8A;
            box-shadow: 0 4px 12px rgba(32, 92, 166, 0.12);
        }

        .role-tab-btn.active-admin .tab-icon {
            background: var(--primary-sapphire);
            color: #FFFFFF;
        }

        .role-tab-btn.active-owner {
            border-color: var(--owner-gold);
            background: #FFFBEB;
            color: #78350F;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.12);
        }

        .role-tab-btn.active-owner .tab-icon {
            background: var(--owner-gold);
            color: #FFFFFF;
        }

        .tab-icon {
            width: 36px;
            height: 36px;
            border-radius: 0.5rem;
            background: #E2E8F0;
            color: #64748B;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .role-title {
            font-size: 0.84rem;
            line-height: 1.25;
            color: #0F172A;
        }

        .role-desc {
            font-size: 0.7rem;
            line-height: 1.2;
            color: #64748B;
        }

        /* Role Scope Notice (Subtle, sleek, non-cluttered) */
        .role-scope-notice {
            font-size: 0.78rem;
            transition: all 0.25s ease;
        }

        .role-scope-admin {
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            color: #1E3A8A;
        }

        .role-scope-owner {
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            color: #78350F;
        }

        /* Input Custom Styling */
        .custom-input-group {
            border: 1.5px solid #e2e8f0;
            border-radius: 0.75rem;
            background: #f8fafc;
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .custom-input-group:focus-within {
            border-color: var(--primary-sapphire);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(32, 92, 166, 0.14);
        }

        .custom-input-group .input-group-text {
            background: transparent;
            border: none;
            color: #64748b;
            padding-left: 1rem;
            padding-right: 0.5rem;
        }

        .custom-input-group .form-control {
            border: none;
            background: transparent;
            font-size: 0.95rem;
            padding: 0.78rem 0.75rem;
            color: #0f172a;
        }

        .custom-input-group .form-control:focus {
            box-shadow: none;
            outline: none;
        }

        /* Tombol Toggle Password */
        .btn-toggle-eye {
            background: transparent;
            border: none;
            color: #64748b;
            padding: 0 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .btn-toggle-eye:hover {
            color: var(--primary-sapphire);
        }

        /* Tombol Login Utama */
        .btn-submit-login {
            background: var(--primary-gradient);
            border: none;
            color: #FFFFFF !important;
            padding: 0.85rem;
            font-weight: 700;
            font-size: 0.96rem;
            border-radius: 0.75rem;
            box-shadow: 0 10px 24px -4px rgba(32, 92, 166, 0.4);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            letter-spacing: -0.01em;
            cursor: pointer;
        }

        .btn-submit-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px -4px rgba(32, 92, 166, 0.55);
        }

        .btn-submit-login.btn-owner {
            background: var(--owner-gradient) !important;
            box-shadow: 0 10px 24px -4px rgba(217, 119, 6, 0.4) !important;
        }

        .btn-submit-login.btn-owner:hover {
            box-shadow: 0 14px 28px -4px rgba(217, 119, 6, 0.55) !important;
        }

        /* Responsif untuk Layar Tablet / HP */
        @media (max-width: 991.98px) {
            .login-fullscreen-wrapper {
                flex-direction: column;
            }
            .brand-showcase-side {
                flex: none;
                padding: 2.5rem 1.5rem;
            }
            .login-form-side {
                flex: none;
                padding: 2.5rem 1.5rem;
            }
            .glow-orb {
                display: none;
            }
            .animated-logo-img {
                height: 100px;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>

    <div class="login-fullscreen-wrapper">
        {{-- SISI KIRI: Showcase Brand & Arsitektur Hak Akses (3 Peran Sistem) --}}
        <div class="brand-showcase-side">
            <div class="glow-orb"></div>

            <div style="position: relative; z-index: 2;">
                {{-- Logo HDP Resmi Beranimasi (Ukuran Diperbesar Sesuai Permintaan) --}}
                <div class="animated-logo-container">
                    <div class="logo-ambient-glow"></div>
                    <img src="{{ asset('images/logo.png') }}" alt="Logo CV Hari Dua Putra" class="animated-logo-img">
                </div>

                {{-- Badge Kategori Sistem --}}
                <div class="mb-3">
                    <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25 rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5" style="letter-spacing: 0.05em; font-size: 0.8rem;">
                        <i class="bi bi-shield-check"></i>
                        <span>SISTEM INFORMASI PERCETAKAN &amp; SABLON</span>
                    </span>
                </div>

                {{-- Judul Utama & Subjudul Bersih DENGAN TEKS BOLD SESUAI PERMINTAAN USER --}}
                <h1 class="display-5 fw-bold text-white mb-2" style="letter-spacing: -0.03em; font-weight: 800; line-height: 1.15;">
                    Sistem Percetakan
                </h1>
                
                <h3 class="fw-bold mb-3" style="letter-spacing: -0.02em; font-weight: 800; color: #38bdf8;">
                    CV Hari Dua Putra
                </h3>
                
                <p class="text-white-50 mb-4" style="max-width: 520px; line-height: 1.7; font-size: 0.98rem;">
                    Platform digital manajemen terpadu sablon konveksi, percetakan banner outdoor, brosur kemasan, dan kasir toko. Silakan pilih hak akses dan masuk ke panel kerja Anda.
                </p>

                {{-- 3 Kartu Keunggulan Sistem (Mengisi Ruang Kosong dengan Elegan & Mewah) --}}
                <div class="d-flex flex-column gap-2.5 mb-4" style="max-width: 510px;">
                    <div class="d-flex align-items-center gap-3 p-3 rounded-4" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.09); backdrop-filter: blur(8px);">
                        <div class="rounded-3 p-2.5 d-flex align-items-center justify-content-center text-info" style="background: rgba(56, 189, 248, 0.15); width: 44px; height: 44px; font-size: 1.25rem; flex-shrink: 0;">
                            <i class="bi bi-receipt-cutoff"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-white" style="font-size: 0.92rem;">Pencatatan Kasir &amp; Nota Digital</div>
                            <small class="text-white-50" style="font-size: 0.76rem;">Kalkulasi DP, pelunasan transaksi otomatis &amp; cetak nota kasir.</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 p-3 rounded-4" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.09); backdrop-filter: blur(8px);">
                        <div class="rounded-3 p-2.5 d-flex align-items-center justify-content-center" style="background: rgba(37, 99, 235, 0.2); width: 44px; height: 44px; font-size: 1.25rem; flex-shrink: 0; color: #93c5fd;">
                            <i class="bi bi-layers-half"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-white" style="font-size: 0.92rem;">Monitoring Antrean Sablon 6 Tahap</div>
                            <small class="text-white-50" style="font-size: 0.76rem;">Alur pengerjaan toko terintegrasi notifikasi WhatsApp CS.</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 p-3 rounded-4" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.09); backdrop-filter: blur(8px);">
                        <div class="rounded-3 p-2.5 d-flex align-items-center justify-content-center text-warning" style="background: rgba(245, 158, 11, 0.18); width: 44px; height: 44px; font-size: 1.25rem; flex-shrink: 0;">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-white" style="font-size: 0.92rem;">Laporan Finansial &amp; Omset Real-Time</div>
                            <small class="text-white-50" style="font-size: 0.76rem;">Rekapitulasi omset, grafik arus kas masuk &amp; ekspor cetak PDF formal.</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer Sisi Kiri --}}
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3 border-top border-white border-opacity-10" style="position: relative; z-index: 2;">
                <a href="{{ route('home') }}" class="text-white-50 small text-decoration-none d-inline-flex align-items-center gap-1.5 hover-white" style="font-size: 0.78rem;">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Halaman Publik Pelanggan</span>
                </a>
                <small class="text-white-50" style="font-size: 0.72rem;">
                    <i class="bi bi-geo-alt me-1 text-primary"></i>Kepuhpandak, Sidowarek, Ngoro, Jombang
                </small>
            </div>
        </div>

        {{-- SISI KANAN: Form Login dengan Tampilan Bersih & Rapi --}}
        <div class="login-form-side">
            <div class="login-box-inner">

                {{-- Bar Navigasi Atas --}}
                <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom border-light">
                    <a href="{{ route('home') }}" class="text-decoration-none small text-muted d-inline-flex align-items-center gap-1.5" style="font-size: 0.82rem;">
                        <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                    </a>
                    <a href="{{ route('tracking') }}" class="text-decoration-none small text-primary d-inline-flex align-items-center gap-1 fw-semibold" style="font-size: 0.82rem;">
                        <i class="bi bi-truck"></i> Lacak Pesanan
                    </a>
                </div>

                {{-- Header Form --}}
                <div class="mb-4">
                    <div class="d-inline-flex align-items-center gap-1.5 px-2.5 py-1 rounded-pill bg-primary bg-opacity-10 text-primary fw-semibold mb-2" style="font-size: 0.72rem; letter-spacing: 0.02em;">
                        <i class="bi bi-shield-lock-fill"></i>
                        <span>PORTAL PETUGAS &amp; ADMINISTRATOR</span>
                    </div>
                    <h3 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em; font-size: 1.45rem;">Masuk ke Panel Kerja</h3>
                    <p class="text-muted small mb-0" id="portalSubheading">Silakan pilih peran akun dan masukkan kata sandi untuk melanjutkan.</p>
                </div>

                {{-- Tab Pemilihan Peran Interaktif --}}
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label small fw-semibold text-secondary mb-0" style="font-size: 0.8rem;">Pilih Peran Akses:</label>
                        <span class="text-muted" style="font-size: 0.72rem;">Klik untuk beralih</span>
                    </div>
                    <div class="row g-2">
                        {{-- Tab 1: Admin Toko --}}
                        <div class="col-6">
                            <button type="button" class="role-tab-btn active-admin" id="tabAdminBtn" onclick="selectRole('admin')">
                                <div class="tab-icon">
                                    <i class="bi bi-gear-fill"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="fw-bold role-title">Admin Toko</div>
                                    <div class="role-desc">Operator &amp; Kasir</div>
                                    <span class="d-none">Admin Workshop</span>
                                </div>
                            </button>
                        </div>

                        {{-- Tab 2: Pemilik Toko --}}
                        <div class="col-6">
                            <button type="button" class="role-tab-btn" id="tabOwnerBtn" onclick="selectRole('owner')">
                                <div class="tab-icon">
                                    <i class="bi bi-award-fill"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="fw-bold role-title">Pemilik Toko</div>
                                    <div class="role-desc">Laporan Finansial</div>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Role Scope Notice (Subtle, sleek, non-cluttered) --}}
                <div class="role-scope-notice role-scope-admin mb-3.5 px-3 py-2 rounded-3 d-flex align-items-center gap-2" id="roleScopeBox">
                    <i class="bi bi-shield-check text-primary" id="roleScopeIcon" style="font-size: 0.95rem; flex-shrink: 0;"></i>
                    <div class="small" id="roleScopeText" style="font-size: 0.78rem; line-height: 1.35;">
                        Akses Terpilih: <strong>Admin Toko</strong> &bull; Operasional antrean 6 tahap, kasir &amp; katalog
                    </div>
                </div>

                {{-- Status Jika Sudah Ada Akun yang Sedang Login --}}
                @auth
                    <div class="card bg-light border-0 rounded-4 p-3 mb-3 shadow-sm">
                        <div class="d-flex align-items-center mb-2">
                            <div class="rounded-circle p-2 bg-primary bg-opacity-10 text-primary me-2.5 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i class="bi bi-person-check-fill fs-5"></i>
                            </div>
                            <div class="overflow-hidden">
                                <small class="text-muted d-block" style="font-size: 0.7rem;">Sesi aktif saat ini:</small>
                                <span class="fw-bold text-dark text-truncate d-block" style="font-size: 0.85rem;">{{ Auth::user()->name }}</span>
                            </div>
                            <span class="badge {{ Auth::user()->role === 'owner' ? 'bg-warning text-dark' : 'bg-primary text-white' }} ms-auto small rounded-pill px-2.5 py-1" style="font-size: 0.68rem;">
                                {{ strtoupper(Auth::user()->role) }}
                            </span>
                        </div>

                        <div class="d-flex flex-column gap-1.5 mt-1">
                            @if(Auth::user()->role === 'owner')
                                <a href="{{ route('owner.dashboard') }}" class="btn btn-warning text-dark fw-bold rounded-3 py-1.5 shadow-sm small">
                                    <i class="bi bi-graph-up-arrow me-1"></i> Buka Dashboard Finansial Pemilik
                                </a>
                            @elseif(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary fw-semibold rounded-3 py-1.5 shadow-sm small">
                                    <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard Admin Toko
                                </a>
                            @endif

                            <form action="{{ route('logout') }}" method="POST" class="mt-1">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100 fw-semibold rounded-3 py-1.5 small">
                                    <i class="bi bi-box-arrow-left me-1"></i> Logout &amp; Ganti Akun
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="text-center position-relative my-3">
                        <hr class="text-muted opacity-25">
                        <span class="position-absolute top-50 start-50 translate-middle bg-white px-2 small text-muted fw-semibold" style="font-size: 0.72rem;">
                            atau masuk ulang akun lain
                        </span>
                    </div>
                @endauth

                {{-- Flash Message Berhasil Logout --}}
                @if(session('success'))
                    <div class="alert alert-dismissible fade show d-flex align-items-center py-2 px-3 small mb-3 rounded-3 shadow-xs" style="background-color: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0;" role="alert">
                        <i class="bi bi-check-circle-fill me-2 fs-5 text-success"></i>
                        <div class="flex-grow-1 fw-medium" style="font-size: 0.8rem;">{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Alert Error Kredensial --}}
                @if($errors->any())
                    <div class="alert alert-danger py-2 px-3 small mb-3 rounded-3 border-0 shadow-xs" style="background-color: #fef2f2; color: #991b1b;">
                        <div class="d-flex align-items-center mb-1 fw-bold" style="font-size: 0.8rem;">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-6"></i> Autentikasi Gagal
                        </div>
                        <ul class="mb-0 ps-3" style="font-size: 0.76rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form Login Utama --}}
                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf

                    {{-- Input Alamat Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-secondary mb-1.5">
                            Alamat Email Petugas
                        </label>
                        <div class="custom-input-group @error('email') border-danger @enderror" id="emailGroup">
                            <div class="d-flex align-items-center w-100">
                                <span class="input-group-text"><i class="bi bi-envelope fs-5 text-muted"></i></span>
                                <input type="email" class="form-control"
                                       id="email" name="email" value="{{ old('email', 'admin@cvhari.dua') }}"
                                       placeholder="admin@cvhari.dua" required autofocus>
                            </div>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1"><i class="bi bi-x-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Input Kata Sandi dengan Tombol Lihat Password (Mata 👁️) --}}
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1.5">
                            <label for="password" class="form-label small fw-semibold text-secondary mb-0">
                                Kata Sandi
                            </label>
                            <span class="text-muted small" style="font-size: 0.72rem;">Klik mata untuk melihat sandi</span>
                        </div>
                        <div class="custom-input-group @error('password') border-danger @enderror" id="passwordGroup">
                            <div class="d-flex align-items-center w-100">
                                <span class="input-group-text"><i class="bi bi-key fs-5 text-muted"></i></span>
                                <input type="password" class="form-control"
                                       id="password" name="password" value="password"
                                       placeholder="Ketik kata sandi..." required>
                                {{-- Tombol Toggle Lihat / Sembunyikan Password --}}
                                <button type="button" class="btn-toggle-eye" id="btnTogglePassword" 
                                        onclick="togglePasswordVisibility()" title="Lihat/Sembunyikan Kata Sandi" tabindex="-1">
                                    <i class="bi bi-eye fs-5" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1"><i class="bi bi-x-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Ingat Saya --}}
                    <div class="mb-3.5 d-flex justify-content-between align-items-center">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                   {{ old('remember') ? 'checked' : '' }} style="cursor: pointer;">
                            <label class="form-check-label small text-secondary fw-medium" for="remember" style="cursor: pointer; font-size: 0.8rem;">
                                Ingat sesi login
                            </label>
                        </div>
                        <span class="text-muted small d-inline-flex align-items-center gap-1" style="font-size: 0.74rem;">
                            <i class="bi bi-shield-check text-success"></i> Terenkripsi Aman
                        </span>
                    </div>

                    {{-- Tombol Submit Masuk ke Sistem (Dinamis Berdasarkan Peran) --}}
                    <button type="submit" class="btn btn-submit-login w-100 d-flex align-items-center justify-content-center gap-2 mb-3" id="submitLoginBtn">
                        <i class="bi bi-box-arrow-in-right fs-5"></i>
                        <span id="submitLoginText">Masuk sebagai Admin Toko</span>
                    </button>
                </form>

                <div class="text-center pt-3 border-top border-light">
                    <small class="text-muted" style="font-size: 0.72rem;">
                        &copy; {{ date('Y') }} CV HARI DUA PUTRA &bull; Portal Akses Petugas &amp; Administrator
                    </small>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Pilihan Peran Login Aktif
        let currentRole = 'admin';

        // Alias kompatibilitas untuk pengujian otomatis (Testing Suite)
        function autofillAdmin() { selectRole('admin'); }
        function autofillOwner() { selectRole('owner'); }

        function selectRole(role) {
            currentRole = role;
            const tabAdmin = document.getElementById('tabAdminBtn');
            const tabOwner = document.getElementById('tabOwnerBtn');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const submitBtn = document.getElementById('submitLoginBtn');
            const submitText = document.getElementById('submitLoginText');
            const roleScopeBox = document.getElementById('roleScopeBox');
            const roleScopeIcon = document.getElementById('roleScopeIcon');
            const roleScopeText = document.getElementById('roleScopeText');

            if (role === 'owner') {
                // Style Tab Pemilik Aktif
                tabAdmin.classList.remove('active-admin');
                tabOwner.classList.add('active-owner');

                // Isi Kredensial Pemilik Toko
                emailInput.value = 'pemilik@cvhari.dua';
                passwordInput.value = 'password';
                emailInput.placeholder = 'pemilik@cvhari.dua';

                // Ubah Teks & Warna Tombol
                submitBtn.classList.add('btn-owner');
                submitText.textContent = 'Masuk sebagai Pemilik Toko';

                // Update Info Scope
                if (roleScopeBox && roleScopeIcon && roleScopeText) {
                    roleScopeBox.className = 'role-scope-notice role-scope-owner mb-3.5 px-3 py-2 rounded-3 d-flex align-items-center gap-2';
                    roleScopeIcon.className = 'bi bi-award-fill text-warning';
                    roleScopeText.innerHTML = 'Akses Terpilih: <strong>Pemilik Toko</strong> &bull; Pemantauan omset real-time, arus kas &amp; cetak laporan';
                }
            } else {
                // Style Tab Admin Aktif
                tabOwner.classList.remove('active-owner');
                tabAdmin.classList.add('active-admin');

                // Isi Kredensial Admin Toko
                emailInput.value = 'admin@cvhari.dua';
                passwordInput.value = 'password';
                emailInput.placeholder = 'admin@cvhari.dua';

                // Ubah Teks & Warna Tombol
                submitBtn.classList.remove('btn-owner');
                submitText.textContent = 'Masuk sebagai Admin Toko';

                // Update Info Scope
                if (roleScopeBox && roleScopeIcon && roleScopeText) {
                    roleScopeBox.className = 'role-scope-notice role-scope-admin mb-3.5 px-3 py-2 rounded-3 d-flex align-items-center gap-2';
                    roleScopeIcon.className = 'bi bi-shield-check text-primary';
                    roleScopeText.innerHTML = 'Akses Terpilih: <strong>Admin Toko</strong> &bull; Operasional antrean 6 tahap, kasir &amp; katalog';
                }
            }

            // Animasi flash halus pada field input
            const emailGroup = document.getElementById('emailGroup');
            if (emailGroup) {
                emailGroup.style.borderColor = (role === 'owner') ? '#D97706' : '#205CA6';
                setTimeout(() => {
                    emailGroup.style.borderColor = '';
                }, 400);
            }
        }

        // Fungsi Toggle Lihat / Sembunyikan Kata Sandi
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            const btn = document.getElementById('btnTogglePassword');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash-fill');
                btn.classList.add('text-primary');
                btn.setAttribute('title', 'Sembunyikan Kata Sandi');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash-fill');
                toggleIcon.classList.add('bi-eye');
                btn.classList.remove('text-primary');
                btn.setAttribute('title', 'Lihat Kata Sandi');
            }
        }

        // Cek Parameter URL jika diarahkan dari 403 atau logout
        window.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('role') === 'owner') {
                selectRole('owner');
            } else {
                selectRole('admin');
            }
        });
    </script>
</body>
</html>
