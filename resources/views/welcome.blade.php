@extends('layouts.customer')

@section('title', 'Percetakan & Sablon Kaos Konveksi Jombang - CV Hari Dua Putra')

@section('content')

@php
    $heroKaos = $products->firstWhere('id', 1) ?? \App\Models\Product::find(1);
    $heroBanner = $products->firstWhere('id', 3) ?? \App\Models\Product::find(3);
    $heroStiker = $products->firstWhere('id', 6) ?? \App\Models\Product::find(6);
@endphp

{{-- ========================================================
     1. HERO SECTION: Clean, Elegant & Stable Product Showcase (Zero Layout Shift)
     ======================================================== --}}
<section class="position-relative overflow-hidden pt-3 pb-4 pt-lg-4 pb-lg-4" style="background: radial-gradient(ellipse 65% 55% at 80% 35%, rgba(32, 92, 166, 0.07) 0%, transparent 65%), radial-gradient(ellipse 55% 45% at 15% 75%, rgba(20, 91, 173, 0.05) 0%, transparent 60%), #FFFFFF; border-bottom: 1px solid var(--border-color);">
    <div id="heroPromoCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000" data-bs-pause="hover">

        <div class="carousel-inner">
            
            {{-- SLIDE 1: Sablon Kaos & Apparel --}}
            <div class="carousel-item active py-2 py-lg-3">
                <div class="container">
                    <div class="row align-items-center g-4 g-lg-5 hero-slide-row">
                        <div class="col-lg-6 hero-text-col">
                            <div class="hero-pill-badge mb-3">
                                <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill" style="background: var(--accent-soft); border: 1px solid rgba(32, 92, 166, 0.15);">
                                    <span class="badge rounded-pill" style="background: var(--primary-blue); font-size: 0.7rem; font-weight: 600;">KONVEKSI &amp; SABLON</span>
                                    <span class="small fw-semibold" style="color: var(--primary-blue);">Cotton Combed 30s Standar Distro</span>
                                </div>
                            </div>

                            <div class="hero-title-wrap mb-3">
                                <h1 class="hero-main-title fw-bold mb-0">
                                    Bikin Kaos Komunitas &amp; Seragam dengan <span style="background: linear-gradient(135deg, #205CA6, #145BAD); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Sablon Presisi Tinggi</span>
                                </h1>
                            </div>

                            <div class="hero-desc-wrap mb-4">
                                <p class="text-secondary fs-6 mb-0 leading-relaxed" style="max-width: 520px;">
                                    Menggunakan kain katun combed murni yang sejuk dan tinta sablon Plastisol &amp; DTF Jepang anti-retak. Awet, nyaman dipakai, dan bergaransi resmi.
                                </p>
                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-3 mb-4 hero-cta-group">
                                <a href="{{ route('catalog.show', $heroKaos->id ?? 1) }}" class="btn-primary-custom px-4 py-3 fs-6">
                                    <i class="bi bi-cart-check fs-5"></i>
                                    <span>Pesan Sablon Kaos</span>
                                </a>
                                <a href="{{ route('catalog', ['category' => $heroKaos->category_id ?? 1]) }}" class="btn-outline-custom px-4 py-3 fs-6">
                                    <i class="bi bi-collection"></i>
                                    <span>Katalog Apparel</span>
                                </a>
                            </div>

                            <div class="hero-badges-wrap pt-3 border-top d-flex flex-wrap align-items-center gap-3 text-secondary small">
                                <span class="hero-badge-pill"><i class="bi bi-check-circle-fill text-success"></i> Min. Order 12 pcs</span>
                                <span class="hero-badge-pill"><i class="bi bi-check-circle-fill text-success"></i> Free Konsultasi Desain</span>
                                <span class="hero-badge-pill"><i class="bi bi-check-circle-fill text-success"></i> Garansi Cetak 100%</span>
                            </div>
                        </div>

                        <div class="col-lg-6 hero-mockup-col">
                            <div class="hero-mockup-container">
                                <div class="hero-mockup-glow"></div>
                                <div class="floating-product-mockup">
                                    <div class="card border-0 hero-product-card position-relative mx-auto" style="max-width: 500px;">
                                        <div class="position-relative" style="height: 360px; background: #F8FAFC;">
                                            <img src="{{ asset('storage/' . ($heroKaos->image ?? 'products/catalog_kaos_combed30s.png')) }}" alt="{{ $heroKaos->name ?? 'Sablon Kaos Cotton Combed 30s' }}" class="w-100 h-100 object-fit-cover">
                                            <div class="position-absolute top-0 end-0 m-3">
                                                <span class="hero-chip-badge"><i class="bi bi-fire text-warning"></i> Terlaris Toko</span>
                                            </div>
                                            <div class="position-absolute top-0 start-0 m-3">
                                                <span class="hero-chip-badge"><span class="hero-live-dot"></span> Toko Ready</span>
                                            </div>
                                            <div class="position-absolute bottom-0 start-0 end-0 p-3 p-md-4" style="background: linear-gradient(180deg, transparent 0%, rgba(11, 19, 41, 0.45) 40%, rgba(11, 19, 41, 0.9) 100%);">
                                                <h5 class="text-white fw-bold mb-1">{{ $heroKaos->name ?? 'Sablon Kaos Cotton Combed 30s' }}</h5>
                                                <p class="text-white-50 small mb-0">Mulai Rp {{ number_format($heroKaos->price ?? 65000, 0, ',', '.') }} / pcs &bull; Diskon spesial untuk order partai besar</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SLIDE 2: Spanduk & Banner Outdoor Kilat --}}
            <div class="carousel-item py-2 py-lg-3">
                <div class="container">
                    <div class="row align-items-center g-4 g-lg-5 hero-slide-row">
                        <div class="col-lg-6 hero-text-col">
                            <div class="hero-pill-badge mb-3">
                                <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill" style="background: var(--accent-soft); border: 1px solid rgba(32, 92, 166, 0.15);">
                                    <span class="badge rounded-pill" style="background: var(--primary-blue); font-size: 0.7rem; font-weight: 600;">DIGITAL PRINTING</span>
                                    <span class="small fw-semibold" style="color: var(--primary-blue);">Outdoor &amp; Indoor High Resolution</span>
                                </div>
                            </div>

                            <div class="hero-title-wrap mb-3">
                                <h1 class="hero-main-title fw-bold mb-0">
                                    Banner &amp; Spanduk Outdoor <span style="background: linear-gradient(135deg, #205CA6, #145BAD); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Warna Tajam &amp; Tahan Cuaca</span>
                                </h1>
                            </div>

                            <div class="hero-desc-wrap mb-4">
                                <p class="text-secondary fs-6 mb-0 leading-relaxed" style="max-width: 520px;">
                                    Cetak spanduk flexi tebal untuk promosi usaha, toko, pameran, hingga roll-up banner portabel. Tinta tahan terik matahari dan hujan lebat.
                                </p>
                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-3 mb-4 hero-cta-group">
                                <a href="{{ route('catalog.show', $heroBanner->id ?? 3) }}" class="btn-primary-custom px-4 py-3 fs-6">
                                    <i class="bi bi-cart-check fs-5"></i>
                                    <span>Pesan Spanduk Sekarang</span>
                                </a>
                                <a href="{{ route('catalog', ['category' => $heroBanner->category_id ?? 2]) }}" class="btn-outline-custom px-4 py-3 fs-6">
                                    <i class="bi bi-aspect-ratio"></i>
                                    <span>Pilihan Banner &amp; Roll Up</span>
                                </a>
                            </div>

                            <div class="hero-badges-wrap pt-3 border-top d-flex flex-wrap align-items-center gap-3 text-secondary small">
                                <span class="hero-badge-pill"><i class="bi bi-check-circle-fill text-success"></i> Resolusi 1440 DPI</span>
                                <span class="hero-badge-pill"><i class="bi bi-check-circle-fill text-success"></i> Free Mata Keling</span>
                                <span class="hero-badge-pill"><i class="bi bi-check-circle-fill text-success"></i> Siap Kilat 24 Jam</span>
                            </div>
                        </div>

                        <div class="col-lg-6 hero-mockup-col">
                            <div class="hero-mockup-container">
                                <div class="hero-mockup-glow"></div>
                                <div class="floating-product-mockup">
                                    <div class="card border-0 hero-product-card position-relative mx-auto" style="max-width: 500px;">
                                        <div class="position-relative" style="height: 360px; background: #F8FAFC;">
                                            <img src="{{ asset('storage/' . ($heroBanner->image ?? 'products/catalog_spanduk_flexi.png')) }}" alt="{{ $heroBanner->name ?? 'Cetak Banner & Spanduk Flexi' }}" class="w-100 h-100 object-fit-cover">
                                            <div class="position-absolute top-0 end-0 m-3">
                                                <span class="hero-chip-badge"><i class="bi bi-lightning-charge-fill text-warning"></i> Siap 24 Jam</span>
                                            </div>
                                            <div class="position-absolute top-0 start-0 m-3">
                                                <span class="hero-chip-badge"><span class="hero-live-dot"></span> Mesin Sendiri</span>
                                            </div>
                                            <div class="position-absolute bottom-0 start-0 end-0 p-3 p-md-4" style="background: linear-gradient(180deg, transparent 0%, rgba(11, 19, 41, 0.45) 40%, rgba(11, 19, 41, 0.9) 100%);">
                                                <h5 class="text-white fw-bold mb-1">{{ $heroBanner->name ?? 'Cetak Banner & Spanduk Flexi' }}</h5>
                                                <p class="text-white-50 small mb-0">Hanya Rp {{ number_format($heroBanner->price ?? 25000, 0, ',', '.') }} / meter &bull; Free finishing mata ayam &amp; selongsong</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SLIDE 3: Stiker & Brosur Promosi UMKM --}}
            <div class="carousel-item py-2 py-lg-3">
                <div class="container">
                    <div class="row align-items-center g-4 g-lg-5 hero-slide-row">
                        <div class="col-lg-6 hero-text-col">
                            <div class="hero-pill-badge mb-3">
                                <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill" style="background: var(--accent-soft); border: 1px solid rgba(32, 92, 166, 0.15);">
                                    <span class="badge rounded-pill" style="background: var(--primary-blue); font-size: 0.7rem; font-weight: 600;">LABEL &amp; PROMOSI</span>
                                    <span class="small fw-semibold" style="color: var(--primary-blue);">Stiker Kemasan Waterproof &amp; Brosur</span>
                                </div>
                            </div>

                            <div class="hero-title-wrap mb-3">
                                <h1 class="hero-main-title fw-bold mb-0">
                                    Tingkatkan Brand Usaha dengan <span style="background: linear-gradient(135deg, #205CA6, #145BAD); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Kemasan &amp; Stiker Elegan</span>
                                </h1>
                            </div>

                            <div class="hero-desc-wrap mb-4">
                                <p class="text-secondary fs-6 mb-0 leading-relaxed" style="max-width: 520px;">
                                    Stiker Vinyl tahan air dengan mesin cutting pola custom presisi tinggi. Brosur promosi full color Art Paper untuk mendukung pemasaran produk bisnis Anda.
                                </p>
                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-3 mb-4 hero-cta-group">
                                <a href="{{ route('catalog.show', $heroStiker->id ?? 6) }}" class="btn-primary-custom px-4 py-3 fs-6">
                                    <i class="bi bi-cart-check fs-5"></i>
                                    <span>Pesan Stiker Label</span>
                                </a>
                                <a href="{{ route('catalog', ['category' => $heroStiker->category_id ?? 4]) }}" class="btn-outline-custom px-4 py-3 fs-6">
                                    <i class="bi bi-stickies"></i>
                                    <span>Katalog Stiker &amp; Label</span>
                                </a>
                            </div>

                            <div class="hero-badges-wrap pt-3 border-top d-flex flex-wrap align-items-center gap-3 text-secondary small">
                                <span class="hero-badge-pill"><i class="bi bi-check-circle-fill text-success"></i> 100% Anti Air</span>
                                <span class="hero-badge-pill"><i class="bi bi-check-circle-fill text-success"></i> Die Cut Presisi</span>
                                <span class="hero-badge-pill"><i class="bi bi-check-circle-fill text-success"></i> Kemasan Rapi</span>
                            </div>
                        </div>

                        <div class="col-lg-6 hero-mockup-col">
                            <div class="hero-mockup-container">
                                <div class="hero-mockup-glow"></div>
                                <div class="floating-product-mockup">
                                    <div class="card border-0 hero-product-card position-relative mx-auto" style="max-width: 500px;">
                                        <div class="position-relative" style="height: 360px; background: #F8FAFC;">
                                            <img src="{{ asset('storage/' . ($heroStiker->image ?? 'products/catalog_sticker_vinyl.png')) }}" alt="{{ $heroStiker->name ?? 'Sticker Vinyl / Bontax Die Cut' }}" class="w-100 h-100 object-fit-cover">
                                            <div class="position-absolute top-0 end-0 m-3">
                                                <span class="hero-chip-badge"><i class="bi bi-droplet-fill text-info"></i> Vinyl Waterproof</span>
                                            </div>
                                            <div class="position-absolute top-0 start-0 m-3">
                                                <span class="hero-chip-badge"><span class="hero-live-dot"></span> Cutting Presisi</span>
                                            </div>
                                            <div class="position-absolute bottom-0 start-0 end-0 p-3 p-md-4" style="background: linear-gradient(180deg, transparent 0%, rgba(11, 19, 41, 0.45) 40%, rgba(11, 19, 41, 0.9) 100%);">
                                                <h5 class="text-white fw-bold mb-1">{{ $heroStiker->name ?? 'Sticker Vinyl / Bontax Die Cut' }}</h5>
                                                <p class="text-white-50 small mb-0">Hanya Rp {{ number_format($heroStiker->price ?? 15000, 0, ',', '.') }} / lembar A3+ &bull; Potong pola rapi presisi</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

{{-- ========================================================
     2. MICRO-STATS RIBBON: Tenang & Terpercaya (Scroll Reveal)
     ======================================================== --}}
<section class="py-4 bg-white border-bottom shadow-xs reveal">
    <div class="container">
        <div class="row g-3 text-center">
            <div class="col-6 col-lg-3">
                <div class="p-3 rounded-3 bg-light h-100 border d-flex align-items-center justify-content-center gap-3">
                    <div class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: var(--accent-soft); color: var(--primary-blue);">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                    <div class="text-start">
                        <h5 class="fw-bold mb-0 text-dark" style="letter-spacing: -0.02em;">10.000+</h5>
                        <small class="text-muted" style="font-size: 0.75rem;">Pesanan Selesai</small>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="p-3 rounded-3 bg-light h-100 border d-flex align-items-center justify-content-center gap-3">
                    <div class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: var(--accent-soft); color: var(--primary-blue);">
                        <i class="bi bi-star-fill fs-4 text-warning"></i>
                    </div>
                    <div class="text-start">
                        <h5 class="fw-bold mb-0 text-dark" style="letter-spacing: -0.02em;">99.8%</h5>
                        <small class="text-muted" style="font-size: 0.75rem;">Kepuasan Pelanggan</small>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="p-3 rounded-3 bg-light h-100 border d-flex align-items-center justify-content-center gap-3">
                    <div class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: var(--accent-soft); color: var(--primary-blue);">
                        <i class="bi bi-clock-history fs-4"></i>
                    </div>
                    <div class="text-start">
                        <h5 class="fw-bold mb-0 text-dark" style="letter-spacing: -0.02em;">Tepat Waktu</h5>
                        <small class="text-muted" style="font-size: 0.75rem;">Garansi Deadline</small>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="p-3 rounded-3 bg-light h-100 border d-flex align-items-center justify-content-center gap-3">
                    <div class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: var(--accent-soft); color: #25D366;">
                        <i class="bi bi-whatsapp fs-4"></i>
                    </div>
                    <div class="text-start">
                        <h5 class="fw-bold mb-0 text-dark" style="letter-spacing: -0.02em;">Real-Time</h5>
                        <small class="text-muted" style="font-size: 0.75rem;">Lacak via WhatsApp</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================
     3. KATEGORI LAYANAN: Desain Rapi & Bersih (Scroll Reveal)
     ======================================================== --}}
<section class="py-5" id="kategori" style="background: var(--bg-color);">
    <div class="container py-lg-2">
        <div class="d-flex flex-wrap align-items-end justify-content-between mb-4 reveal">
            <div>
                <span class="badge-category mb-2 d-inline-block">KATEGORI PRODUK</span>
                <h2 class="h4 fw-bold mb-1" style="letter-spacing: -0.02em;">Layanan Percetakan &amp; Sablon Konveksi</h2>
                <p class="text-muted small mb-0">Pilih kategori untuk melihat spesifikasi dan penawaran harga terbaik</p>
            </div>
            <a href="{{ route('catalog') }}" class="btn btn-outline-custom btn-sm mt-2 mt-md-0">
                <span>Lihat Semua Produk</span>
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3">
            @php
                $categoryData = [
                    ['title' => 'Sablon Kaos', 'desc' => 'Cotton Combed, Plastisol & DTF', 'icon' => 'bi-layers', 'cat_id' => 1, 'badge' => 'Apparel'],
                    ['title' => 'Sablon Polo', 'desc' => 'Lacoste Pique, Bordir & Sablon', 'icon' => 'bi-tag', 'cat_id' => 1, 'badge' => 'Konveksi'],
                    ['title' => 'Banner & Spanduk', 'desc' => 'Flexi Outdoor & Roll Up Banner', 'icon' => 'bi-aspect-ratio', 'cat_id' => 2, 'badge' => 'Outdoor'],
                    ['title' => 'Brosur & Flyer', 'desc' => 'Art Paper Full Color Offset', 'icon' => 'bi-file-earmark-richtext', 'cat_id' => 3, 'badge' => 'Promosi'],
                    ['title' => 'Stiker & Label', 'desc' => 'Vinyl Anti Air & Die Cut', 'icon' => 'bi-stickies', 'cat_id' => 4, 'badge' => 'Waterproof'],
                    ['title' => 'Kartu Nama', 'desc' => 'Art Carton Doff & Glossy', 'icon' => 'bi-person-badge', 'cat_id' => 3, 'badge' => 'Bisnis'],
                    ['title' => 'Undangan Nikah', 'desc' => 'Custom Hardcover & Foil Emas', 'icon' => 'bi-envelope-paper-heart', 'cat_id' => 5, 'badge' => 'Custom'],
                    ['title' => 'Buku, Kalender & Jilid', 'desc' => 'Kalender Dinding & Majalah', 'icon' => 'bi-journal-bookmark', 'cat_id' => 5, 'badge' => 'Percetakan'],
                ];
            @endphp

            @foreach($categoryData as $idx => $cat)
                <div class="col-6 col-md-4 col-xl-3 reveal delay-{{ ($idx % 4 + 1) * 100 }}">
                    <a href="{{ route('catalog', ['category' => $cat['cat_id']]) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border p-3 card-ecommerce" style="border-radius: var(--radius-md); background: #FFFFFF;">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: var(--accent-soft); color: var(--primary-blue);">
                                    <i class="bi {{ $cat['icon'] }} fs-4"></i>
                                </div>
                                <span class="badge bg-light text-secondary border small" style="font-size: 0.68rem;">{{ $cat['badge'] }}</span>
                            </div>
                            <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.92rem;">{{ $cat['title'] }}</h6>
                            <p class="text-muted small mb-0" style="font-size: 0.76rem;">{{ $cat['desc'] }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ========================================================
     4. TABBED PRODUCT SHOWCASE: Jelajahi Produk Cepat (Scroll Reveal)
     ======================================================== --}}
<section class="py-5 bg-white border-top border-bottom">
    <div class="container py-lg-2">
        <div class="d-flex flex-wrap align-items-end justify-content-between mb-4 reveal">
            <div>
                <span class="badge-category mb-2 d-inline-block">KATALOG PILIHAN</span>
                <h2 class="h4 fw-bold mb-1" style="letter-spacing: -0.02em;">Pilihan Produk Cetak &amp; Sablon Terbaik</h2>
                <p class="text-muted small mb-0">Daftar harga transparan dan spesifikasi lengkap langsung dari toko</p>
            </div>

            {{-- Filter Tabs (Bersih & Tanpa Emoji AI) --}}
            <ul class="nav nav-pills gap-2 mt-3 mt-md-0" id="productHomeTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active rounded-pill px-3 py-1.5 small fw-semibold" id="tab-all" data-bs-toggle="pill" data-bs-target="#content-all" type="button" role="tab">
                        Semua Produk
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill px-3 py-1.5 small fw-semibold text-secondary" id="tab-apparel" data-bs-toggle="pill" data-bs-target="#content-apparel" type="button" role="tab">
                        Sablon Kaos
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill px-3 py-1.5 small fw-semibold text-secondary" id="tab-banner" data-bs-toggle="pill" data-bs-target="#content-banner" type="button" role="tab">
                        Banner &amp; Spanduk
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill px-3 py-1.5 small fw-semibold text-secondary" id="tab-stiker" data-bs-toggle="pill" data-bs-target="#content-stiker" type="button" role="tab">
                        Stiker &amp; Brosur
                    </button>
                </li>
            </ul>
        </div>

        {{-- Tab Content --}}
        <div class="tab-content" id="productHomeTabsContent">
            
            {{-- Tab 1: Semua Produk --}}
            <div class="tab-pane fade show active" id="content-all" role="tabpanel">
                <div class="row g-4">
                    @forelse($products as $idx => $product)
                        <div class="col-6 col-md-4 col-xl-3 reveal delay-{{ ($idx % 4 + 1) * 100 }}">
                            <div class="card-ecommerce">
                                {{-- Thumbnail Wrap --}}
                                <div class="product-img-wrap">
                                    @if(!empty($product->image))
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted" style="background: #F1F5F9;">
                                            <i class="bi bi-image fs-1 opacity-50"></i>
                                        </div>
                                    @endif
                                    <div class="position-absolute top-0 start-0 m-2">
                                        <span class="badge bg-primary px-2 py-1 rounded-pill" style="font-size: 0.65rem; font-weight: 600;">
                                            {{ $product->category->name ?? 'Percetakan' }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Card Body --}}
                                <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                                    <div>
                                        <div class="d-flex align-items-center gap-1 mb-1 text-warning" style="font-size: 0.72rem;">
                                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                            <span class="text-muted ms-1">(4.9 &bull; Terjual 250+)</span>
                                        </div>

                                        <h6 class="fw-bold mb-1 text-truncate" title="{{ $product->name }}">
                                            <a href="{{ route('catalog.show', $product) }}" class="text-decoration-none text-dark">
                                                {{ $product->name }}
                                            </a>
                                        </h6>
                                        <p class="text-muted small mb-2 text-truncate-2" style="font-size: 0.76rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.3em;">
                                            {{ $product->description ?? 'Layanan cetak dengan bahan bermutu tinggi dan hasil pengerjaan presisi.' }}
                                        </p>
                                    </div>

                                    <div class="pt-2 border-top">
                                        <div class="d-flex align-items-baseline justify-content-between mb-2">
                                            <div>
                                                <div class="price-tag">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                            </div>
                                            <small class="text-muted" style="font-size: 0.7rem;">/ pcs</small>
                                        </div>

                                        <div class="row g-1">
                                            <div class="col-5">
                                                <a href="{{ route('catalog.show', $product) }}" class="btn btn-outline-custom w-100 py-1.5 px-1 text-center" style="font-size: 0.76rem;">
                                                    Detail
                                                </a>
                                            </div>
                                            <div class="col-7">
                                                <a href="{{ route('catalog.show', $product) }}" class="btn btn-primary-custom w-100 py-1.5 px-1 text-center" style="font-size: 0.76rem;">
                                                    <i class="bi bi-cart-plus me-1"></i> Pesan
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <p class="text-muted">Belum ada produk untuk ditampilkan.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Tab 2: Apparel --}}
            <div class="tab-pane fade" id="content-apparel" role="tabpanel">
                <div class="row g-4">
                    @php
                        $tabApparel = $products->filter(function($p) {
                            return str_contains(strtolower($p->name), 'kaos') || str_contains(strtolower($p->category->name ?? ''), 'kaos') || str_contains(strtolower($p->category->name ?? ''), 'apparel') || in_array($p->category_id, [1, 6]);
                        })->take(4);
                    @endphp
                    @foreach($tabApparel as $product)
                        <div class="col-6 col-md-4 col-xl-3">
                            <div class="card-ecommerce">
                                <div class="product-img-wrap">
                                    <img src="{{ asset('storage/' . ($product->image ?? 'products/catalog_kaos_combed30s.png')) }}" alt="{{ $product->name }}">
                                    <div class="position-absolute top-0 start-0 m-2"><span class="badge bg-primary px-2 py-1 rounded-pill">Apparel</span></div>
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                                    <div>
                                        <h6 class="fw-bold mb-1 text-truncate">{{ $product->name }}</h6>
                                        <div class="price-tag mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                    </div>
                                    <a href="{{ route('catalog.show', $product) }}" class="btn btn-primary-custom w-100 py-2" style="font-size: 0.8rem;">Pesan Sekarang</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tab 3: Banner --}}
            <div class="tab-pane fade" id="content-banner" role="tabpanel">
                <div class="row g-4">
                    @php
                        $tabBanner = $products->filter(function($p) {
                            return str_contains(strtolower($p->name), 'banner') || str_contains(strtolower($p->name), 'spanduk') || str_contains(strtolower($p->category->name ?? ''), 'banner') || str_contains(strtolower($p->category->name ?? ''), 'spanduk') || $p->category_id == 2;
                        })->take(4);
                    @endphp
                    @foreach($tabBanner as $product)
                        <div class="col-6 col-md-4 col-xl-3">
                            <div class="card-ecommerce">
                                <div class="product-img-wrap">
                                    <img src="{{ asset('storage/' . ($product->image ?? 'products/catalog_spanduk_flexi.png')) }}" alt="{{ $product->name }}">
                                    <div class="position-absolute top-0 start-0 m-2"><span class="badge bg-primary px-2 py-1 rounded-pill">Outdoor</span></div>
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                                    <div>
                                        <h6 class="fw-bold mb-1 text-truncate">{{ $product->name }}</h6>
                                        <div class="price-tag mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                    </div>
                                    <a href="{{ route('catalog.show', $product) }}" class="btn btn-primary-custom w-100 py-2" style="font-size: 0.8rem;">Pesan Sekarang</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tab 4: Stiker & Brosur --}}
            <div class="tab-pane fade" id="content-stiker" role="tabpanel">
                <div class="row g-4">
                    @php
                        $tabStiker = $products->filter(function($p) {
                            return str_contains(strtolower($p->name), 'sticker') || str_contains(strtolower($p->name), 'stiker') || str_contains(strtolower($p->name), 'brosur') || str_contains(strtolower($p->category->name ?? ''), 'sticker') || str_contains(strtolower($p->category->name ?? ''), 'stiker') || str_contains(strtolower($p->category->name ?? ''), 'brosur') || in_array($p->category_id, [3, 4]);
                        })->take(4);
                    @endphp
                    @foreach($tabStiker as $product)
                        <div class="col-6 col-md-4 col-xl-3">
                            <div class="card-ecommerce">
                                <div class="product-img-wrap">
                                    <img src="{{ asset('storage/' . ($product->image ?? 'products/catalog_sticker_vinyl.png')) }}" alt="{{ $product->name }}">
                                    <div class="position-absolute top-0 start-0 m-2"><span class="badge bg-primary px-2 py-1 rounded-pill">Promosi</span></div>
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                                    <div>
                                        <h6 class="fw-bold mb-1 text-truncate">{{ $product->name }}</h6>
                                        <div class="price-tag mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                    </div>
                                    <a href="{{ route('catalog.show', $product) }}" class="btn btn-primary-custom w-100 py-2" style="font-size: 0.8rem;">Pesan Sekarang</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ========================================================
     5. SIMULASI KALKULATOR HARGA CETAK (Modern & Bersih)
     ======================================================== --}}
<section class="py-5" id="simulasi" style="background: var(--bg-color);">
    <div class="container py-lg-3">
        <div class="card border shadow-sm p-4 p-md-5 reveal" style="border-radius: var(--radius-xl); background: #FFFFFF;">
            <div class="row align-items-center g-5">
                
                {{-- Penjelasan Simulasi --}}
                <div class="col-lg-5">
                    <span class="badge-category mb-2 d-inline-block">KALKULATOR ESTIMASI</span>
                    <h2 class="h3 fw-bold text-dark mb-3" style="letter-spacing: -0.02em;">
                        Hitung Estimasi Biaya Cetak &amp; Diskon Grosir
                    </h2>
                    <p class="text-secondary mb-4 leading-relaxed small">
                        Dapatkan gambaran harga langsung sebelum memesan. Semakin banyak kuantitas pesanan Anda, semakin hemat biaya per satuan yang Anda peroleh.
                    </p>

                    <div class="d-flex flex-column gap-2.5 small text-secondary">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check2-circle text-success fs-5"></i>
                            <span>Pesanan &gt; 24 pcs: Diskon Otomatis 5%</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check2-circle text-success fs-5"></i>
                            <span>Pesanan &gt; 50 pcs: Diskon Grosir 10%</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check2-circle text-success fs-5"></i>
                            <span>Pesanan &gt; 100 pcs: Diskon Khusus Mitra 15%</span>
                        </div>
                    </div>
                </div>

                {{-- Widget Interactive Box --}}
                <div class="col-lg-7">
                    <div class="p-3 p-md-4 rounded-4 bg-light border">
                        <div class="row g-3">
                            {{-- Dropdown Pilihan Produk --}}
                            <div class="col-md-7 col-12">
                                <label for="simulasi_produk" class="form-label small fw-bold">Pilihan Produk / Layanan:</label>
                                <select id="simulasi_produk" class="form-select shadow-xs" onchange="hitungSimulasi()">
                                    <option value="65000" data-nama="Sablon Kaos Combed 30s">Sablon Kaos Cotton Combed 30s</option>
                                    <option value="85000" data-nama="Sablon Kaos Polo Lacoste">Kaos Polo Lacoste Pique</option>
                                    <option value="25000" data-nama="Banner Spanduk Flexi 280gr">Spanduk Banner Flexi</option>
                                    <option value="15000" data-nama="Sticker Vinyl Die Cut">Stiker Vinyl A3+ Die Cut</option>
                                    <option value="350000" data-nama="Brosur A4 Art Paper 1 Rim">Brosur A4 Full Color</option>
                                </select>
                            </div>

                            {{-- Jumlah Pcs --}}
                            <div class="col-md-5 col-12">
                                <label for="simulasi_qty" class="form-label small fw-bold">Jumlah Pesanan:</label>
                                <div class="input-group shadow-xs">
                                    <button class="btn btn-outline-secondary" type="button" onclick="ubahJumlahSimulasi(-5)">-5</button>
                                    <input type="number" id="simulasi_qty" class="form-control text-center fw-bold fs-6" value="24" min="1" oninput="hitungSimulasi()">
                                    <button class="btn btn-outline-secondary" type="button" onclick="ubahJumlahSimulasi(5)">+5</button>
                                </div>
                            </div>

                            {{-- Quick Quantity Buttons --}}
                            <div class="col-12">
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <span class="small text-muted me-1">Pilihan Cepat:</span>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2.5 rounded-pill" onclick="setJumlahSimulasi(12)">12 pcs</button>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2.5 rounded-pill" onclick="setJumlahSimulasi(24)">24 pcs</button>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2.5 rounded-pill" onclick="setJumlahSimulasi(50)">50 pcs</button>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2.5 rounded-pill" onclick="setJumlahSimulasi(100)">100 pcs</button>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2.5 rounded-pill" onclick="setJumlahSimulasi(250)">250 pcs</button>
                                </div>
                            </div>

                            {{-- Hasil Kalkulasi Box --}}
                            <div class="col-12 pt-2 border-top mt-2">
                                <div class="p-3 rounded-3 bg-white border">
                                    <div class="d-flex justify-content-between mb-2 small text-secondary">
                                        <span>Harga Normal:</span>
                                        <span id="simulasi_normal" class="fw-semibold text-dark">Rp 1.560.000</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2 small text-secondary">
                                        <span>Diskon Kuantitas:</span>
                                        <span id="simulasi_diskon" class="badge bg-success-subtle text-success border">Diskon 5% (- Rp 78.000)</span>
                                    </div>
                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="text-dark d-block">Estimasi Total:</strong>
                                            <small class="text-muted" style="font-size: 0.72rem;">*Harga perkiraan resmi</small>
                                        </div>
                                        <div class="fs-4 fw-bold text-primary" id="simulasi_total">
                                            Rp 1.482.000
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Tombol Aksi Langsung ke WhatsApp --}}
                            <div class="col-12 mt-2">
                                <button type="button" onclick="pesanHasilSimulasi()" class="btn btn-primary-custom w-100 py-2.5 fw-bold shadow-sm">
                                    <i class="bi bi-whatsapp me-2 fs-5"></i> Konsultasikan Pesanan Ini ke WhatsApp
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- ========================================================
     6. KEUNGGULAN LAYANAN: 4 Pilar Utama (Scroll Reveal)
     ======================================================== --}}
<section class="py-5" id="keunggulan" style="background: var(--bg-color);">
    <div class="container py-lg-3">
        <div class="text-center mb-5 reveal" style="max-width: 650px; margin: 0 auto;">
            <span class="badge-category mb-2 d-inline-block">NILAI LEBIH KAMI</span>
            <h2 class="h4 fw-bold mb-2">Mengapa Memilih CV Hari Dua Putra?</h2>
            <p class="text-muted small">Dedikasi kami untuk memberikan mutu terbaik, harga bersahabat, dan transparansi proses kepada setiap pelanggan.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3 reveal delay-100">
                <div class="card h-100 p-4 border text-center shadow-sm card-ecommerce" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                    <div class="rounded-circle mx-auto p-3 mb-3 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; background: var(--accent-soft); color: var(--primary-blue);">
                        <i class="bi bi-gear-wide-connected fs-3"></i>
                    </div>
                    <h6 class="fw-bold mb-2 text-dark">Mesin Cetak &amp; Sablon Modern</h6>
                    <p class="text-muted small mb-0">Teknologi cetak presisi menghasilkan warna tajam, garis tegas, dan ketahanan warna maksimal.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 reveal delay-200">
                <div class="card h-100 p-4 border text-center shadow-sm card-ecommerce" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                    <div class="rounded-circle mx-auto p-3 mb-3 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; background: var(--accent-soft); color: var(--primary-blue);">
                        <i class="bi bi-shield-check fs-3"></i>
                    </div>
                    <h6 class="fw-bold mb-2 text-dark">Bahan Baku Grade A</h6>
                    <p class="text-muted small mb-0">Kain Cotton Combed 100% murni yang sejuk dan tinta sablon standar ekspor tahan puluhan kali cuci.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 reveal delay-300">
                <div class="card h-100 p-4 border text-center shadow-sm card-ecommerce" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                    <div class="rounded-circle mx-auto p-3 mb-3 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; background: var(--accent-soft); color: var(--primary-blue);">
                        <i class="bi bi-stopwatch fs-3"></i>
                    </div>
                    <h6 class="fw-bold mb-2 text-dark">Ketepatan Waktu</h6>
                    <p class="text-muted small mb-0">Kapasitas toko mandiri menjaga jadwal tenggat waktu (deadline) acara Anda dengan aman.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 reveal delay-400">
                <div class="card h-100 p-4 border text-center shadow-sm card-ecommerce" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                    <div class="rounded-circle mx-auto p-3 mb-3 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; background: var(--accent-soft); color: var(--primary-blue);">
                        <i class="bi bi-whatsapp fs-3"></i>
                    </div>
                    <h6 class="fw-bold mb-2 text-dark">Notifikasi Otomatis WA</h6>
                    <p class="text-muted small mb-0">Sistem otomatis mengirim notifikasi WhatsApp setiap kali pesanan Anda berpindah fase produksi.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================
     8. TAHAPAN PEMESANAN (CARA ORDER) (Scroll Reveal)
     ======================================================== --}}
<section class="py-5 bg-white border-top border-bottom" id="cara-order">
    <div class="container py-lg-3">
        <div class="text-center mb-5 reveal" style="max-width: 650px; margin: 0 auto;">
            <span class="badge-category mb-2 d-inline-block">ALUR PRAKTIS</span>
            <h2 class="h4 fw-bold mb-2">4 Langkah Mudah Melakukan Pemesanan</h2>
            <p class="text-muted small">Pesan dari smartphone atau laptop Anda, kami kerjakan dengan teliti di toko.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3 reveal delay-100">
                <div class="card border p-4 h-100 shadow-xs position-relative" style="border-radius: var(--radius-lg); background: #F8FAFC;">
                    <span class="badge bg-primary position-absolute top-0 end-0 m-3 rounded-pill px-2.5 py-1">Step 1</span>
                    <div class="text-primary mb-3"><i class="bi bi-search fs-2"></i></div>
                    <h6 class="fw-bold text-dark mb-2">1. Pilih Produk &amp; Jumlah</h6>
                    <p class="text-muted small mb-0">Buka katalog online, tentukan opsi ukuran, warna kain, serta kuantitas pesanan Anda.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 reveal delay-200">
                <div class="card border p-4 h-100 shadow-xs position-relative" style="border-radius: var(--radius-lg); background: #F8FAFC;">
                    <span class="badge bg-primary position-absolute top-0 end-0 m-3 rounded-pill px-2.5 py-1">Step 2</span>
                    <div class="text-primary mb-3"><i class="bi bi-cloud-arrow-up fs-2"></i></div>
                    <h6 class="fw-bold text-dark mb-2">2. Upload / Diskusi Desain</h6>
                    <p class="text-muted small mb-0">Lampirkan file desain Anda atau minta bantuan penataan layout gratis ke tim desainer kami.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 reveal delay-300">
                <div class="card border p-4 h-100 shadow-xs position-relative" style="border-radius: var(--radius-lg); background: #F8FAFC;">
                    <span class="badge bg-primary position-absolute top-0 end-0 m-3 rounded-pill px-2.5 py-1">Step 3</span>
                    <div class="text-primary mb-3"><i class="bi bi-receipt-cutoff fs-2"></i></div>
                    <h6 class="fw-bold text-dark mb-2">3. Checkout &amp; Notifikasi WA</h6>
                    <p class="text-muted small mb-0">Isi kontak WhatsApp. Sistem akan menerbitkan Nomor Pesanan unik dan konfirmasi via WhatsApp.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 reveal delay-400">
                <div class="card border p-4 h-100 shadow-xs position-relative" style="border-radius: var(--radius-lg); background: #F8FAFC;">
                    <span class="badge bg-success position-absolute top-0 end-0 m-3 rounded-pill px-2.5 py-1">Step 4</span>
                    <div class="text-success mb-3"><i class="bi bi-bag-check-fill fs-2"></i></div>
                    <h6 class="fw-bold text-dark mb-2">4. Produksi &amp; Pengiriman</h6>
                    <p class="text-muted small mb-0">Pantau progres real-time. Pesanan siap diambil langsung di toko atau dikirim ke alamat Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================
     9. CTA BANNER: Konsultasi Cepat (Simple & Profesional)
     ======================================================== --}}
<section class="py-5" style="background: #FFFFFF;">
    <div class="container">
        <div class="p-4 p-md-5 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #164E8C 0%, #205CA6 100%);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-white text-dark mb-2 px-3 py-1.5 rounded-pill fw-bold shadow-xs" style="font-size: 0.75rem; letter-spacing: 0.04em;">
                        <i class="bi bi-stars text-warning me-1"></i> KONSULTASI GRATIS
                    </span>
                    <h3 class="fw-bold text-white mb-2" style="font-size: 1.85rem; letter-spacing: -0.02em;">
                        Siap Memulai Proyek Cetak &amp; Sablon Anda?
                    </h3>
                    <p class="text-white-50 mb-0" style="max-width: 600px; font-size: 0.95rem; line-height: 1.6;">
                        Dapatkan hasil sablon presisi dan cetakan berkelas untuk komunitas, instansi, atau brand bisnis Anda di CV Hari Dua Putra. Pengerjaan cepat, harga transparan, dan garansi 100%.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end align-items-center">
                        <a href="https://wa.me/6288269026186?text=Halo%20Admin%20CV%20Hari%20Dua%20Putra,%20saya%20ingin%20konsultasi%20pemesanan%20cetak/sablon." target="_blank" class="btn btn-light text-dark fw-bold px-4 py-2.5 rounded-pill shadow-sm">
                            <i class="bi bi-whatsapp text-success me-1 fs-5 align-middle"></i> Chat CS WhatsApp
                        </a>
                        <a href="{{ route('catalog') }}" class="btn btn-outline-light fw-medium px-4 py-2.5 rounded-pill">
                            Katalog Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Logika Kalkulator Simulasi Interaktif
    function hitungSimulasi() {
        const selectProduk = document.getElementById('simulasi_produk');
        if (!selectProduk) return;
        
        const unitPrice = parseFloat(selectProduk.value) || 0;
        let qty = parseInt(document.getElementById('simulasi_qty').value) || 1;
        if (qty < 1) qty = 1;

        let totalNormal = unitPrice * qty;
        let diskonPersen = 0;

        if (qty >= 100) {
            diskonPersen = 15;
        } else if (qty >= 50) {
            diskonPersen = 10;
        } else if (qty >= 24) {
            diskonPersen = 5;
        }

        let potongan = (totalNormal * diskonPersen) / 100;
        let grandTotal = totalNormal - potongan;

        document.getElementById('simulasi_normal').innerText = 'Rp ' + totalNormal.toLocaleString('id-ID');
        
        const diskonEl = document.getElementById('simulasi_diskon');
        if (diskonPersen > 0) {
            diskonEl.innerText = `Diskon ${diskonPersen}% (- Rp ${potongan.toLocaleString('id-ID')})`;
            diskonEl.className = 'badge bg-success-subtle text-success border';
        } else {
            diskonEl.innerText = 'Order min. 24 pcs untuk diskon grosir';
            diskonEl.className = 'badge bg-light text-muted border';
        }

        document.getElementById('simulasi_total').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
    }

    function ubahJumlahSimulasi(delta) {
        const input = document.getElementById('simulasi_qty');
        let current = parseInt(input.value) || 1;
        let newVal = current + delta;
        if (newVal < 1) newVal = 1;
        input.value = newVal;
        hitungSimulasi();
    }

    function setJumlahSimulasi(val) {
        document.getElementById('simulasi_qty').value = val;
        hitungSimulasi();
    }

    function pesanHasilSimulasi() {
        const select = document.getElementById('simulasi_produk');
        const namaProduk = select.options[select.selectedIndex].getAttribute('data-nama');
        const qty = document.getElementById('simulasi_qty').value;
        const total = document.getElementById('simulasi_total').innerText;

        const text = `Halo Admin CV Hari Dua Putra,%0A%0ASaya tertarik memesan melalui website:%0A- *Produk:* ${encodeURIComponent(namaProduk)}%0A- *Jumlah:* ${qty} pcs/satuan%0A- *Estimasi Biaya:* ${encodeURIComponent(total)}%0A%0ABagaimana prosedur pemesanan dan pengiriman desainnya? Terima kasih!`;
        window.open(`https://wa.me/6288269026186?text=${text}`, '_blank');
    }

    // Jalankan kalkulasi & inisialisasi smart hero carousel observer
    document.addEventListener('DOMContentLoaded', function() {
        hitungSimulasi();

        // Auto-pause Hero Carousel saat user scroll ke bawah
        // (Mencegah pergeseran tata letak / layout shift saat pelanggan melihat info produk & estimasi di bawah)
        const heroCarouselEl = document.getElementById('heroPromoCarousel');
        if (heroCarouselEl && typeof bootstrap !== 'undefined') {
            const heroCarousel = bootstrap.Carousel.getOrCreateInstance(heroCarouselEl);
            let isPausedByScroll = false;

            window.addEventListener('scroll', function() {
                if (window.scrollY > 150) {
                    if (!isPausedByScroll) {
                        heroCarousel.pause();
                        isPausedByScroll = true;
                    }
                } else {
                    if (isPausedByScroll) {
                        heroCarousel.cycle();
                        isPausedByScroll = false;
                    }
                }
            }, { passive: true });
        }
    });
</script>
@endpush
