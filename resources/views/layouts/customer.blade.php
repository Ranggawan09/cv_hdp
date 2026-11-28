<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Percetakan & Sablon') - CV HARI DUA PUTRA</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    {{-- Google Fonts: Poppins & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3.3 & Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #0B1329;
            --sidebar-hover: #14234B;
            --sidebar-active: #205CA6;
            --primary-blue: #205CA6;
            --secondary-blue: #145BAD;
            --accent-sky: #38BDF8;
            --bg-color: #F8FAFC;
            --card-color: #FFFFFF;
            --text-color: #1E293B;
            --text-muted-color: #64748B;
            --border-color: #E2E8F0;
            --primary-gradient: linear-gradient(135deg, #205CA6 0%, #145BAD 100%);
            --hero-gradient: linear-gradient(135deg, #0B1329 0%, #14234B 50%, #205CA6 100%);
            --accent-soft: rgba(32, 92, 166, 0.08);
            --shadow-subtle: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
            --shadow-card: 0 4px 16px -2px rgba(15, 23, 42, 0.06), 0 2px 6px -1px rgba(15, 23, 42, 0.03);
            --shadow-hover: 0 16px 32px -4px rgba(32, 92, 166, 0.18), 0 6px 12px -2px rgba(15, 23, 42, 0.06);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            min-height: 100vh;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        h1, h2, h3, h4, h5, h6 {
            color: var(--text-color);
            font-weight: 700;
            letter-spacing: -0.025em;
        }

        p, span, li, label, input, button, select, textarea {
            font-family: 'Poppins', 'Inter', sans-serif;
        }

        /* -------------------------------------------------------------
           1. MAIN CONTENT WRAPPER & TOPBAR (Lega Penuh & Bersih)
           ------------------------------------------------------------- */
        .customer-main-content {
            margin-left: 0 !important;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        /* -------------------------------------------------------------
           3. SUB-NAVBAR HORIZONTAL DI ATAS (Menu Utama Pelanggan - Tetap di Atas)
           ------------------------------------------------------------- */
        .customer-subnav {
            background: #FFFFFF;
            border-bottom: 1px solid var(--border-color);
            position: relative;
            z-index: 1020;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
            padding: 0.35rem 0;
        }

        .btn-category-subnav {
            background: var(--primary-gradient);
            color: #FFFFFF !important;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.42rem 0.85rem;
            border-radius: var(--radius-md);
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            white-space: nowrap;
            flex-shrink: 0;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(32, 92, 166, 0.18);
            text-decoration: none;
            cursor: pointer;
        }

        .btn-category-subnav:hover {
            background: linear-gradient(135deg, #145BAD 0%, #0F4588 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(32, 92, 166, 0.28);
            color: #FFFFFF !important;
        }

        .customer-subnav .dropdown {
            position: relative;
        }

        .customer-subnav .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            margin-top: 8px !important;
            z-index: 1060;
        }

        .subnav-link {
            color: #475569;
            text-decoration: none;
            font-size: 0.83rem;
            font-weight: 500;
            padding: 0.42rem 0.72rem;
            border-radius: var(--radius-md);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .subnav-link i {
            font-size: 0.95rem;
            color: #64748B;
            transition: color 0.2s ease;
        }

        .subnav-link:hover {
            color: var(--primary-blue);
            background: var(--accent-soft);
        }

        .subnav-link:hover i {
            color: var(--primary-blue);
        }

        .subnav-link.active {
            color: var(--primary-blue);
            font-weight: 600;
            background: var(--accent-soft);
        }

        .subnav-link.active i {
            color: var(--primary-blue);
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Topbar Header (Tetap di Atas Halaman) */
        .customer-topbar {
            background: #FFFFFF;
            border-bottom: 1px solid var(--border-color);
            position: relative;
            z-index: 1030;
            padding: 0.75rem 0;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }

        /* Search Bar */
        .search-form-wrap {
            max-width: 580px;
            width: 100%;
        }

        .search-input-group {
            display: flex;
            align-items: stretch;
            border: 1.5px solid var(--border-color);
            border-radius: 999px;
            overflow: hidden;
            background: #F8FAFC;
            transition: all 0.25s ease;
        }

        .search-input-group:focus-within {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(32, 92, 166, 0.12);
            background: #FFFFFF;
        }

        .search-input-group input {
            border: none;
            background: transparent;
            padding: 0.55rem 1.25rem;
            font-size: 0.88rem;
            color: var(--text-color);
            outline: none;
            width: 100%;
        }

        .search-input-group button {
            background: var(--primary-gradient);
            color: #FFFFFF;
            border: none;
            padding: 0.55rem 1.4rem;
            font-weight: 600;
            font-size: 0.86rem;
            display: flex;
            align-items: center;
            gap: 0.45rem;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .search-input-group button:hover {
            background: linear-gradient(135deg, #145BAD 0%, #0F4588 100%);
        }

        /* Cart & User Action Buttons */
        .btn-cart-nav {
            position: relative;
            background: #FFFFFF;
            border: 1.5px solid var(--border-color);
            color: var(--text-color);
            border-radius: 999px;
            padding: 0.52rem 1.1rem;
            font-size: 0.88rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-cart-nav:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            background: var(--accent-soft);
            box-shadow: var(--shadow-subtle);
            transform: translateY(-1px);
        }

        .cart-badge-count {
            background: #EF4444;
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.18rem 0.48rem;
            border-radius: 999px;
            line-height: 1;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.4);
        }

        .btn-primary-custom {
            background: var(--primary-gradient);
            color: #FFFFFF !important;
            border: none;
            font-weight: 600;
            border-radius: var(--radius-md);
            padding: 0.65rem 1.35rem;
            font-size: 0.88rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(32, 92, 166, 0.28);
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #145BAD 0%, #0F4588 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(32, 92, 166, 0.38);
            color: #FFFFFF !important;
        }

        .btn-outline-custom {
            background: #FFFFFF;
            color: var(--primary-blue) !important;
            border: 1.5px solid var(--primary-blue);
            font-weight: 600;
            border-radius: var(--radius-md);
            padding: 0.6rem 1.25rem;
            font-size: 0.88rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.25s ease;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-outline-custom:hover {
            background: var(--accent-soft);
            color: var(--secondary-blue) !important;
            border-color: var(--secondary-blue);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(32, 92, 166, 0.12);
        }

        /* Modern Cards */
        .card-ecommerce {
            background: var(--card-color);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            transition: all 0.32s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
            position: relative;
        }

        .card-ecommerce:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
            border-color: #CBD5E1;
        }

        .card-ecommerce .product-img-wrap {
            position: relative;
            background: #F1F5F9;
            width: 100%;
            padding-top: 75%;
            overflow: hidden;
        }

        .card-ecommerce .product-img-wrap img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .card-ecommerce:hover .product-img-wrap img {
            transform: scale(1.08);
        }

        /* Badges */
        .badge-category {
            background: var(--accent-soft);
            color: var(--primary-blue);
            font-weight: 600;
            font-size: 0.72rem;
            padding: 0.3rem 0.65rem;
            border-radius: 999px;
            border: 1px solid rgba(32, 92, 166, 0.15);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: inline-block;
        }

        .price-tag {
            color: var(--primary-blue);
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: -0.02em;
        }

        .price-strike {
            text-decoration: line-through;
            color: #94A3B8;
            font-size: 0.8rem;
            font-weight: 500;
            margin-right: 0.3rem;
        }

        .badge-discount {
            background: #FEE2E2;
            color: #DC2626;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 0.15rem 0.4rem;
            border-radius: 4px;
        }

        /* Floating WhatsApp Button (Clean & Compact) */
        .floating-wa-wrapper {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1035;
        }

        .floating-whatsapp {
            width: 58px;
            height: 58px;
            border-radius: 999px;
            background: #25D366;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.85rem;
            box-shadow: 0 8px 24px rgba(37, 211, 102, 0.45);
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }

        .floating-whatsapp:hover {
            transform: scale(1.1) rotate(5deg);
            color: #FFFFFF;
            box-shadow: 0 12px 28px rgba(37, 211, 102, 0.6);
        }

        .floating-whatsapp::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 999px;
            background: #25D366;
            opacity: 0.6;
            z-index: -1;
            animation: pulse-ring 2s infinite cubic-bezier(0.455, 0.03, 0.515, 0.955);
        }

        @keyframes pulse-ring {
            0% { transform: scale(0.95); opacity: 0.8; }
            70% { transform: scale(1.4); opacity: 0; }
            100% { transform: scale(1.4); opacity: 0; }
        }

        /* Back to top button */
        .btn-back-to-top {
            position: fixed;
            bottom: 96px;
            right: 26px;
            width: 44px;
            height: 44px;
            border-radius: 999px;
            background: #FFFFFF;
            border: 1.5px solid var(--border-color);
            color: var(--text-color);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
            z-index: 1030;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .btn-back-to-top.show {
            opacity: 1;
            visibility: visible;
        }

        .btn-back-to-top:hover {
            background: var(--primary-blue);
            color: #FFFFFF;
            transform: translateY(-3px);
        }

        /* Footer */
        .ecommerce-footer {
            background: #0B1329;
            color: #94A3B8;
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 0.88rem;
        }

        .ecommerce-footer h6 {
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 1.2rem;
            letter-spacing: -0.01em;
        }

        .ecommerce-footer a:not(.btn) {
            color: #94A3B8;
            text-decoration: none;
            transition: color 0.2s ease, padding-left 0.2s ease;
            display: inline-block;
            margin-bottom: 0.6rem;
            font-size: 0.85rem;
        }

        .ecommerce-footer a:not(.btn):hover {
            color: #FFFFFF;
            padding-left: 3px;
        }

        .ecommerce-footer .btn-wa-footer {
            background: #25D366 !important;
            color: #FFFFFF !important;
            border: 1px solid #20BA5C !important;
            font-size: 0.78rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(37, 211, 102, 0.2);
        }

        .ecommerce-footer .btn-wa-footer:hover {
            background: #20BA5C !important;
            color: #FFFFFF !important;
            border-color: #1DA851 !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(37, 211, 102, 0.35);
        }

        .ecommerce-footer .btn-track-footer {
            background: rgba(255, 255, 255, 0.08) !important;
            color: #FFFFFF !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            font-size: 0.78rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.2s ease;
        }

        .ecommerce-footer .btn-track-footer:hover {
            background: rgba(255, 255, 255, 0.18) !important;
            color: #FFFFFF !important;
            border-color: rgba(255, 255, 255, 0.35) !important;
            transform: translateY(-1px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 1.5rem 0;
            font-size: 0.8rem;
        }

        /* Breadcrumb */
        .ecommerce-breadcrumb {
            padding: 0.25rem 0 0.75rem 0;
            font-size: 0.85rem;
            color: var(--text-muted-color);
        }

        .ecommerce-breadcrumb a {
            color: var(--text-muted-color);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .ecommerce-breadcrumb a:hover {
            color: var(--primary-blue);
        }

        .ecommerce-breadcrumb .active {
            color: var(--text-color);
            font-weight: 600;
        }

        /* Custom Form Controls */
        .form-control {
            border: 1.5px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 0.68rem 1rem;
            font-size: 0.9rem;
            color: var(--text-color);
            background-color: #FFFFFF;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-select {
            border: 1.5px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 0.68rem 2.6rem 0.68rem 1rem !important;
            font-size: 0.9rem;
            color: var(--text-color);
            background-color: #FFFFFF;
            background-position: right 1rem center !important;
            background-repeat: no-repeat !important;
            background-size: 16px 12px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(32, 92, 166, 0.15);
            outline: none;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.86rem;
            color: var(--text-color);
            margin-bottom: 0.4rem;
        }

        /* =============================================================
           4. PROFESSIONAL SCROLL & ENTRANCE ANIMATIONS (Fast & Responsive)
           ============================================================= */
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.45s cubic-bezier(0.16, 1, 0.3, 1), transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-scale {
            opacity: 0;
            transform: scale(0.97) translateY(14px);
            transition: opacity 0.45s cubic-bezier(0.16, 1, 0.3, 1), transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        .reveal-scale.active {
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        /* Stagger Delays */
        .delay-100 { transition-delay: 0.05s; }
        .delay-200 { transition-delay: 0.10s; }
        .delay-300 { transition-delay: 0.15s; }
        .delay-400 { transition-delay: 0.20s; }
        .delay-500 { transition-delay: 0.25s; }

        /* Floating Micro-Animation (Cepat & Halus) */
        @keyframes floatSubtle {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        .floating-product-mockup {
            animation: floatSubtle 2.5s ease-in-out infinite;
        }

        /* Smooth Carousel Fade Transition (Clean & Stable) */
        .carousel-fade .carousel-item {
            opacity: 0;
            transition: opacity 0.4s ease-in-out !important;
        }
        .carousel-fade .carousel-item.active {
            opacity: 1;
        }

        /* Hero Mockup Ambient Glow & Floating */
        .hero-mockup-container {
            position: relative;
            max-width: 500px;
            margin: 0 auto;
        }

        .hero-mockup-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80%;
            height: 75%;
            background: radial-gradient(circle, rgba(32, 92, 166, 0.2) 0%, rgba(20, 91, 173, 0.06) 50%, transparent 70%);
            filter: blur(36px);
            z-index: 0;
            pointer-events: none;
        }

        .floating-product-mockup {
            position: relative;
            z-index: 1;
            animation: floatSmooth 4.5s ease-in-out infinite;
            will-change: transform;
        }

        @keyframes floatSmooth {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        .hero-product-card {
            border-radius: var(--radius-xl);
            overflow: hidden;
            background: #FFFFFF;
            border: 1px solid rgba(226, 232, 240, 0.9) !important;
            box-shadow: 0 20px 40px -15px rgba(11, 19, 41, 0.12), 0 0 0 1px rgba(32, 92, 166, 0.06);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
        }

        .hero-product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 28px 55px -15px rgba(32, 92, 166, 0.2), 0 0 0 1px rgba(32, 92, 166, 0.15);
        }

        /* Hero Card Chip Badges */
        .hero-chip-badge {
            background: rgba(11, 19, 41, 0.78);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #FFFFFF;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .hero-live-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #22C55E;
            box-shadow: 0 0 8px #22C55E;
            display: inline-block;
            animation: pulseDot 2s infinite;
        }

        @keyframes pulseDot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.85); }
        }

        .hero-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            white-space: nowrap;
            font-weight: 500;
            font-size: 0.82rem;
            color: #475569;
        }

        /* Hero Carousel Natural Clean Layout (No Overlap, Natural Flow) */
        #heroPromoCarousel {
            position: relative;
        }

        #heroPromoCarousel .carousel-inner {
            position: relative;
            width: 100%;
        }

        #heroPromoCarousel .carousel-item {
            position: relative;
            width: 100%;
        }

        .hero-slide-row {
            min-height: 420px;
            align-items: center;
        }

        .hero-text-col {
            height: auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .hero-pill-badge {
            margin-bottom: 0.85rem;
        }

        .hero-title-wrap {
            margin-bottom: 0.85rem;
            height: auto !important;
        }

        .hero-desc-wrap {
            margin-bottom: 1.25rem;
            height: auto !important;
        }

        .hero-cta-group {
            margin-bottom: 1.25rem;
        }

        .hero-badges-wrap {
            padding-top: 1rem;
            height: auto !important;
        }

        .hero-main-title {
            font-size: clamp(1.75rem, 2.7vw, 2.35rem);
            line-height: 1.25;
            color: #0F172A;
            letter-spacing: -0.02em;
        }

        /* Smooth Pill & Button Transitions */
        .btn-primary-custom, .btn-outline-custom, .card-ecommerce {
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        /* Product Detail Design Option Cards */
        .design-option-card {
            cursor: pointer;
            background: #FFFFFF;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            border: 2px solid var(--border-color) !important;
            border-radius: var(--radius-md);
            user-select: none;
        }

        .design-option-card:hover {
            border-color: #94A3B8 !important;
            background: #F8FAFC;
            transform: translateY(-2px);
        }

        .design-option-card.active {
            border-color: var(--primary-blue) !important;
            background: #EFF6FF;
            box-shadow: 0 4px 14px rgba(32, 92, 166, 0.15);
        }

        .design-option-card.active-request {
            border-color: #16A34A !important;
            background: #F0FDF4;
            box-shadow: 0 4px 14px rgba(22, 163, 74, 0.15);
        }
    </style>

    @stack('styles')
</head>
<body>

    {{-- =============================================================
         MAIN CONTENT AREA (Topbar & Navigasi Horizontal Bersih di Atas)
         ============================================================= --}}
    <div class="customer-main-content">

        {{-- Staff Preview Mode Banner (Hanya muncul jika Administrator / Pemilik Toko sedang login dan membuka toko publik) --}}
        @auth
            <div class="py-1.5 px-3 px-lg-4 text-white d-flex flex-wrap align-items-center justify-content-between gap-2" style="background: #0B1329; border-bottom: 1px solid rgba(255,255,255,0.12); font-size: 0.78rem;">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ auth()->user()->role === 'owner' ? 'bg-warning text-dark' : 'bg-primary text-white' }} px-2 py-0.5 fw-bold" style="font-size: 0.72rem; letter-spacing: 0.03em;">
                        {{ auth()->user()->role === 'owner' ? '👑 MODE PRATINJAU PEMILIK TOKO' : '👔 MODE PRATINJAU ADMIN TOKO' }}
                    </span>
                    <span class="text-white-50 d-none d-md-inline">
                        Anda sedang membuka katalog toko publik sebagai <strong>{{ auth()->user()->name }}</strong>. Pelanggan umum mengakses halaman ini tanpa perlu login.
                    </span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ auth()->user()->role === 'owner' ? route('owner.dashboard') : route('admin.dashboard') }}" class="btn btn-xs {{ auth()->user()->role === 'owner' ? 'btn-warning text-dark' : 'btn-primary text-white' }} py-0.5 px-2.5 fw-bold rounded-pill" style="font-size: 0.74rem;">
                        <i class="bi bi-speedometer2 me-1"></i> Kembali ke Dashboard {{ auth()->user()->role === 'owner' ? 'Pemilik' : 'Admin' }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline mb-0">
                        @csrf
                        <button type="submit" class="btn btn-xs btn-outline-light py-0.5 px-2 rounded-pill" style="font-size: 0.74rem;">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        @endauth

        {{-- Topbar Header (Sticky) --}}
        <header class="customer-topbar">
            <div class="container-fluid px-3 px-lg-4 d-flex align-items-center justify-content-between gap-3">
                
                {{-- Left: Brand Logo --}}
                <div class="d-flex align-items-center flex-shrink-0">
                    <a href="{{ route('home') }}" class="d-flex align-items-center gap-2.5 text-decoration-none" title="CV Hari Dua Putra">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo CV Hari Dua Putra" style="height: 38px; width: auto; object-fit: contain;">
                        <span class="fw-bold text-dark d-none d-sm-inline" style="font-size: 1rem; white-space: nowrap; letter-spacing: -0.01em;">CV Hari Dua Putra</span>
                    </a>
                </div>

                {{-- Center: Kolom Pencarian Luas & Modern --}}
                <div class="flex-grow-1 mx-2 search-form-wrap">
                    <form action="{{ route('catalog') }}" method="GET">
                        <div class="search-input-group">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kaos, banner, brosur, stiker..." aria-label="Search">
                            <button type="submit">
                                <i class="bi bi-search"></i>
                                <span class="d-none d-sm-inline">Cari</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Right: Keranjang Belanja, Lacak Pesanan & Akses Peran --}}
                <div class="d-flex align-items-center gap-2 gap-sm-2.5 flex-shrink-0">
                    @php
                        $cartItems = session('cart', []);
                        $cartCount = count($cartItems);
                    @endphp
                    
                    {{-- Cart Button --}}
                    <a href="{{ route('cart.index') }}" class="btn-cart-nav" title="Keranjang Belanja">
                        <i class="bi bi-cart3 fs-5"></i>
                        <span class="d-none d-sm-inline">Keranjang</span>
                        <span class="cart-badge-count" id="cart-counter">{{ $cartCount }}</span>
                    </a>

                    {{-- Customer / Staff State Separation (GAP Tegas Setiap User) --}}
                    @auth
                        {{-- Jika Admin / Pemilik Toko sedang melihat Toko Publik --}}
                        <div class="dropdown">
                            <button class="btn {{ auth()->user()->role === 'owner' ? 'btn-warning text-dark' : 'btn-primary text-white' }} py-1.5 px-3 rounded-pill fw-semibold small dropdown-toggle d-flex align-items-center gap-1.5 shadow-xs" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.82rem;">
                                <i class="bi {{ auth()->user()->role === 'owner' ? 'bi-award-fill' : 'bi-gear-fill' }}"></i>
                                <span class="d-none d-sm-inline">{{ auth()->user()->role === 'owner' ? 'Panel Pemilik' : 'Panel Admin' }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" style="border-radius: var(--radius-md); min-width: 230px;">
                                <li class="px-3 py-2 border-bottom bg-light">
                                    <div class="fw-bold text-dark text-truncate">{{ auth()->user()->name }}</div>
                                    <small class="text-muted d-block text-truncate">{{ auth()->user()->email }}</small>
                                    <div>
                                        <span class="badge {{ auth()->user()->role === 'owner' ? 'bg-warning text-dark' : 'bg-primary text-white' }} mt-1" style="font-size: 0.68rem;">
                                            {{ auth()->user()->role === 'owner' ? '👑 PEMILIK TOKO' : '👔 ADMINISTRATOR TOKO' }}
                                        </span>
                                    </div>
                                </li>
                                @if(auth()->user()->role === 'owner')
                                    <li>
                                        <a class="dropdown-item py-2 d-flex align-items-center gap-2 text-primary fw-semibold" href="{{ route('owner.dashboard') }}">
                                            <i class="bi bi-graph-up-arrow text-warning"></i> Dashboard Finansial &amp; Omset
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2 d-flex align-items-center gap-2 text-secondary" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2"></i> Dashboard Toko
                                        </a>
                                    </li>
                                @elseif(auth()->user()->role === 'admin')
                                    <li>
                                        <a class="dropdown-item py-2 d-flex align-items-center gap-2 text-primary fw-semibold" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2"></i> Dashboard Admin Toko
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('tracking') }}">
                                        <i class="bi bi-truck text-muted"></i> Halaman Lacak Pesanan
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger d-flex align-items-center gap-2">
                                            <i class="bi bi-box-arrow-right"></i> Keluar (Logout)
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        {{-- Pengunjung Publik / Pelanggan (Tidak perlu login untuk belanja) --}}
                        <a href="{{ route('tracking') }}" class="btn btn-outline-custom py-2 px-3 d-inline-flex align-items-center gap-1.5" title="Lacak Pesanan Pelanggan" style="font-size: 0.85rem;">
                            <i class="bi bi-truck fs-6"></i>
                            <span class="d-none d-sm-inline">Lacak Pesanan</span>
                        </a>

                        {{-- Portal Petugas / Pimpinan (Akses Khusus Internal Toko) --}}
                        <a href="{{ route('login') }}" class="btn btn-light border py-2 px-2.5 rounded-3 text-secondary d-flex align-items-center gap-1.5" title="Portal Akses Petugas & Pimpinan (Admin & Pemilik Toko)" style="font-size: 0.82rem; background: #FFFFFF;">
                            <i class="bi bi-shield-lock text-primary"></i>
                            <span class="d-none d-xl-inline text-muted" style="font-size: 0.78rem;">Portal Petugas</span>
                        </a>
                    @endauth
                </div>

            </div>
        </header>

        {{-- =============================================================
             SUB-NAVBAR HORIZONTAL DI ATAS (Menu & Kategori Produk)
             Sesuai Permintaan User: Pindah dari samping ke atas (Gambar 1 -> Gambar 2)
             ============================================================= --}}
        <nav class="customer-subnav">
            <div class="container-fluid px-3 px-lg-4 d-flex align-items-center justify-content-between">
                {{-- Dropdown Kategori Produk (Di luar overflow agar menu bisa terbuka bebas tanpa terpotong) --}}
                <div class="dropdown me-2 flex-shrink-0">
                    <button class="btn-category-subnav dropdown-toggle" type="button" id="dropdownKategoriBtn" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                        <i class="bi bi-grid-fill"></i>
                        <span>Kategori Produk</span>
                    </button>
                    <ul class="dropdown-menu shadow-lg border-0 py-2" aria-labelledby="dropdownKategoriBtn" style="border-radius: var(--radius-md); min-width: 250px;">
                        <li><h6 class="dropdown-header text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 0.08em;">Pilih Kategori Cetak</h6></li>
                        <li><a class="dropdown-item py-2 d-flex align-items-center gap-2.5" href="{{ route('catalog', ['category' => 1]) }}"><i class="bi bi-layers text-primary"></i> Sablon Kaos &amp; Apparel</a></li>
                        <li><a class="dropdown-item py-2 d-flex align-items-center gap-2.5" href="{{ route('catalog', ['category' => 2]) }}"><i class="bi bi-aspect-ratio text-primary"></i> Banner &amp; Spanduk</a></li>
                        <li><a class="dropdown-item py-2 d-flex align-items-center gap-2.5" href="{{ route('catalog', ['category' => 3]) }}"><i class="bi bi-file-earmark-richtext text-primary"></i> Brosur &amp; Flyer</a></li>
                        <li><a class="dropdown-item py-2 d-flex align-items-center gap-2.5" href="{{ route('catalog', ['category' => 4]) }}"><i class="bi bi-stickies text-primary"></i> Stiker &amp; Label Kemasan</a></li>
                        <li><a class="dropdown-item py-2 d-flex align-items-center gap-2.5" href="{{ route('catalog', ['category' => 5]) }}"><i class="bi bi-journal-bookmark text-primary"></i> Buku, Kalender &amp; Jilid</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2 text-primary fw-semibold d-flex align-items-center gap-2" href="{{ route('catalog') }}"><i class="bi bi-arrow-right-circle"></i> Lihat Semua Produk &rarr;</a></li>
                    </ul>
                </div>

                {{-- Pemisah Visual Halus --}}
                <div class="vr my-1 me-2 opacity-25 d-none d-sm-block flex-shrink-0" style="height: 20px;"></div>

                {{-- Kontainer Link Menu Utama (Rapi, Terstruktur & Scrollable di layar sempit) --}}
                <div class="d-flex align-items-center gap-1 overflow-x-auto py-1 no-scrollbar flex-grow-1" style="white-space: nowrap;">
                    <a href="{{ route('home') }}" class="subnav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="bi bi-house-door"></i>
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('catalog') }}" class="subnav-link {{ request()->routeIs('catalog*') && !request('category') ? 'active' : '' }}">
                        <i class="bi bi-collection"></i>
                        <span>Katalog Lengkap</span>
                    </a>
                    <a href="{{ route('home') }}#simulasi" class="subnav-link">
                        <i class="bi bi-calculator"></i>
                        <span>Estimasi Harga</span>
                    </a>
                    <a href="{{ route('home') }}#keunggulan" class="subnav-link">
                        <i class="bi bi-star"></i>
                        <span>Keunggulan</span>
                    </a>
                    <a href="{{ route('home') }}#cara-order" class="subnav-link">
                        <i class="bi bi-diagram-3"></i>
                        <span>Cara Pemesanan</span>
                    </a>
                    <a href="{{ route('tracking') }}" class="subnav-link {{ request()->routeIs('tracking*') ? 'active' : '' }}">
                        <i class="bi bi-truck"></i>
                        <span>Lacak Pesanan</span>
                    </a>
                    <a href="{{ route('contact') }}" class="subnav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                        <i class="bi bi-chat-dots"></i>
                        <span>Kontak Toko</span>
                    </a>
                </div>

                {{-- CS WhatsApp Khusus Layar Sangat Lebar (Tidak Mengganggu Menu Utama) --}}
                <div class="d-none d-xxl-flex align-items-center gap-2 flex-shrink-0 ms-auto ps-3">
                    <a href="https://wa.me/6288269026186?text=Halo%20Admin%20CV%20Hari%20Dua%20Putra,%20saya%20ingin%20konsultasi" target="_blank" class="text-secondary text-decoration-none small d-flex align-items-center gap-1.5 fw-medium" style="font-size: 0.8rem;">
                        <i class="bi bi-whatsapp text-success"></i>
                        <span>Konsultasi CS</span>
                    </a>
                </div>
            </div>
        </nav>

        {{-- Global Flash Messages --}}
        @if(session('success') || session('error') || $errors->any())
            <div class="container-fluid px-3 px-lg-4 mt-3">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2" role="alert" style="border-radius: var(--radius-md); background: #ECFDF5; color: #065F46;">
                        <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2" role="alert" style="border-radius: var(--radius-md); background: #FEF2F2; color: #991B1B;">
                        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: var(--radius-md); background: #FEF2F2; color: #991B1B;">
                        <div class="fw-bold mb-1 d-flex align-items-center gap-2">
                            <i class="bi bi-x-circle-fill"></i> Terdapat beberapa kesalahan input:
                        </div>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
        @endif

        {{-- Main Page Content --}}
        <main class="flex-grow-1">
            @yield('content')
        </main>

        {{-- Back to Top Button --}}
        <button class="btn-back-to-top" id="btnBackToTop" title="Kembali ke Atas" aria-label="Kembali ke Atas">
            <i class="bi bi-arrow-up fs-5"></i>
        </button>

        {{-- Floating WhatsApp Button (Clean & Compact) --}}
        <div class="floating-wa-wrapper">
            <a href="https://wa.me/6288269026186?text=Halo%20Admin%20CV%20Hari%20Dua%20Putra,%20saya%20ingin%20konsultasi%20pemesanan%20cetak/sablon." target="_blank" class="floating-whatsapp" title="Chat WhatsApp CS" aria-label="Hubungi WhatsApp">
                <i class="bi bi-whatsapp"></i>
            </a>
        </div>

        {{-- Modern E-Commerce Footer --}}
        <footer class="ecommerce-footer pt-5">
            <div class="container-fluid px-3 px-lg-4 pb-4">
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="bg-white p-1.5 rounded-2 d-inline-flex align-items-center justify-content-center shadow-xs">
                                <img src="{{ asset('images/logo.png') }}" alt="Logo CV Hari Dua Putra" style="height: 32px;">
                            </div>
                            <div>
                                <h6 class="mb-0 text-white fw-bold">CV HARI DUA PUTRA</h6>
                                <small class="text-secondary" style="font-size: 0.72rem;">Percetakan Offset &amp; Sablon Jombang</small>
                            </div>
                        </div>
                        <p class="text-secondary mb-3" style="font-size: 0.84rem; line-height: 1.6;">
                            Solusi percetakan offset, digital printing spanduk banner, dan konveksi sablon kaos terpercaya dengan standar mutu teruji, harga bersahabat, dan garansi cetak 100%.
                        </p>
                        <div class="d-flex align-items-center gap-2">
                            <a href="https://wa.me/6288269026186" target="_blank" class="btn btn-wa-footer rounded-pill px-3 py-1.5 shadow-xs">
                                <i class="bi bi-whatsapp fs-6"></i> WhatsApp CS
                            </a>
                            <a href="{{ route('tracking') }}" class="btn btn-track-footer rounded-pill px-3 py-1.5 shadow-xs">
                                <i class="bi bi-geo-alt text-info"></i> Lacak Pesanan
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-6 col-6">
                        <h6>Kategori Produk</h6>
                        <ul class="list-unstyled mb-0">
                            <li><a href="{{ route('catalog', ['category' => 1]) }}">Sablon Kaos</a></li>
                            <li><a href="{{ route('catalog', ['category' => 2]) }}">Banner &amp; Spanduk</a></li>
                            <li><a href="{{ route('catalog', ['category' => 3]) }}">Brosur &amp; Flyer</a></li>
                            <li><a href="{{ route('catalog', ['category' => 4]) }}">Stiker &amp; Kemasan</a></li>
                            <li><a href="{{ route('catalog', ['category' => 5]) }}">Buku &amp; Kalender</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-2 col-md-6 col-6">
                        <h6>Bantuan Pelanggan</h6>
                        <ul class="list-unstyled mb-0">
                            <li><a href="{{ route('home') }}#cara-order">Cara Pemesanan</a></li>
                            <li><a href="{{ route('home') }}#simulasi">Estimasi Harga</a></li>
                            <li><a href="{{ route('tracking') }}">Lacak Status Pesanan</a></li>
                            <li><a href="{{ route('contact') }}">Konsultasi Desain</a></li>
                            <li><a href="{{ route('contact') }}">Kontak Toko</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <h6>Alamat &amp; Jam Operasional</h6>
                        <p class="text-secondary mb-2" style="font-size: 0.84rem; line-height: 1.5;">
                            <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                            Jl. Raya Percetakan No. 123, Kabupaten Jombang, Jawa Timur
                        </p>
                        <p class="text-secondary mb-2" style="font-size: 0.84rem;">
                            <i class="bi bi-clock-fill text-warning me-2"></i>
                            Senin - Sabtu: 08.00 - 17.00 WIB
                        </p>
                        <p class="text-secondary mb-3" style="font-size: 0.84rem;">
                            <i class="bi bi-envelope-fill text-info me-2"></i>
                            support@hariduaputra.com
                        </p>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success-subtle text-success border px-2.5 py-1.5 rounded-pill" style="font-size: 0.72rem;">
                                <i class="bi bi-shield-check me-1"></i> Garansi Cetak 100%
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Footer Bottom Subbar dengan Link Portal Petugas Formal --}}
                <div class="footer-bottom mt-4 pt-3 border-top border-white border-opacity-10 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="text-secondary small" style="font-size: 0.78rem;">
                        &copy; {{ date('Y') }} CV HARI DUA PUTRA &bull; Percetakan &amp; Sablon Jombang
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('home') }}" class="text-secondary text-decoration-none small" style="font-size: 0.78rem;">
                            <i class="bi bi-house me-1"></i> Beranda
                        </a>
                        <span class="text-white-50 opacity-25">&bull;</span>
                        <a href="{{ route('tracking') }}" class="text-secondary text-decoration-none small" style="font-size: 0.78rem;">
                            <i class="bi bi-truck me-1"></i> Lacak Pesanan
                        </a>
                        <span class="text-white-50 opacity-25">&bull;</span>
                        <a href="{{ route('login') }}" class="text-secondary text-decoration-none small" style="font-size: 0.78rem;" title="Portal Otentikasi Petugas Toko & Pemilik Toko">
                            <i class="bi bi-shield-lock me-1 text-primary"></i> Portal Petugas &amp; Pimpinan
                        </a>
                    </div>
                </div>
            </div>
        </footer>

    </div>

    {{-- Bootstrap Bundle JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Global Layout Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inisialisasi ikon Lucide jika tersedia
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // Inisialisasi semua dropdown Bootstrap secara eksplisit
            const dropdownElementList = document.querySelectorAll('[data-bs-toggle="dropdown"]');
            dropdownElementList.forEach(function(dropdownToggleEl) {
                new bootstrap.Dropdown(dropdownToggleEl);
            });

            // Scroll Reveal Observer (Animasi Halus & Profesional)
            const revealElements = document.querySelectorAll('.reveal, .reveal-scale');
            if ('IntersectionObserver' in window && revealElements.length > 0) {
                const revealObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('active');
                            revealObserver.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.08,
                    rootMargin: '0px 0px -40px 0px'
                });

                revealElements.forEach(el => revealObserver.observe(el));
            } else {
                revealElements.forEach(el => el.classList.add('active'));
            }

            // Back to top button
            const backToTopBtn = document.getElementById('btnBackToTop');
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopBtn.classList.add('show');
                } else {
                    backToTopBtn.classList.remove('show');
                }
            });

            backToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Sinkronisasi otomatis nomor pesanan ke seluruh tombol WhatsApp pelanggan
            const cachedOrder = localStorage.getItem('cvhdp_last_order');
            if (cachedOrder) {
                const waMessage = 'Halo Admin CV Hari Dua Putra, saya ingin menanyakan status pesanan saya dengan No. Pesanan *#' + cachedOrder + '*.';
                const waUrl = 'https://wa.me/6288269026186?text=' + encodeURIComponent(waMessage);

                // Update floating WA button
                const floatWa = document.querySelector('.floating-whatsapp');
                if (floatWa) {
                    floatWa.href = waUrl;
                    floatWa.setAttribute('title', 'Tanya Pesanan #' + cachedOrder + ' via WhatsApp');
                }

                // Update footer WhatsApp buttons
                document.querySelectorAll('.btn-wa-footer').forEach(function(btn) {
                    btn.href = waUrl;
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
