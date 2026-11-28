@extends('layouts.customer')

@section('title', $product->name . ' - CV Hari Dua Putra')

@section('content')
<div class="container pt-2 pt-md-3 pb-5">
    
    {{-- Breadcrumb --}}
    <nav class="ecommerce-breadcrumb mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Katalog Produk</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog', ['category' => $product->category_id]) }}">{{ $product->category->name ?? 'Kategori' }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($product->name, 28) }}</li>
        </ol>
    </nav>

    {{-- Main Product Detail Card --}}
    <div class="card border-0 shadow-sm p-4 p-lg-5 mb-5" style="border-radius: var(--radius-xl); background: #FFFFFF;">
        <div class="row g-5">
            
            {{-- Left Column: Large Product Image Showcase --}}
            <div class="col-lg-6">
                <div class="position-sticky" style="top: 100px;">
                    <div class="rounded-4 overflow-hidden border position-relative mb-3" style="background: #F1F5F9; box-shadow: var(--shadow-card);">
                        @if(!empty($product->image))
                            <img id="mainProductImg" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-100 object-fit-cover" style="aspect-ratio: 4/3; max-height: 480px; transition: transform 0.3s ease;">
                        @else
                            <div class="w-100 d-flex flex-column align-items-center justify-content-center text-muted" style="aspect-ratio: 4/3; max-height: 480px;">
                                <i class="bi bi-image display-1 opacity-25 mb-2"></i>
                                <span class="small">Foto Produk CV Hari Dua Putra</span>
                            </div>
                        @endif

                        {{-- Floating Badge --}}
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-primary px-3 py-2 rounded-pill fw-semibold shadow-sm" style="font-size: 0.75rem;">
                                {{ $product->category->name ?? 'Percetakan & Sablon' }}
                            </span>
                        </div>
                    </div>

                    {{-- Trust Guarantees Under Image --}}
                    <div class="row g-2 text-center text-secondary small pt-2">
                        <div class="col-4">
                            <div class="p-2 rounded-3 border bg-light">
                                <i class="bi bi-patch-check-fill text-primary d-block fs-5 mb-1"></i>
                                <strong class="text-dark d-block" style="font-size: 0.78rem;">Garansi Mutu</strong>
                                <span style="font-size: 0.7rem;">Bahan &amp; Sablon Awet</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 rounded-3 border bg-light">
                                <i class="bi bi-whatsapp text-success d-block fs-5 mb-1"></i>
                                <strong class="text-dark d-block" style="font-size: 0.78rem;">Tracking WA</strong>
                                <span style="font-size: 0.7rem;">Update Otomatis</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 rounded-3 border bg-light">
                                <i class="bi bi-shield-lock-fill text-warning d-block fs-5 mb-1"></i>
                                <strong class="text-dark d-block" style="font-size: 0.78rem;">Transaksi Aman</strong>
                                <span style="font-size: 0.7rem;">Toko Terverifikasi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Information, Options, & Action Form --}}
            <div class="col-lg-6">
                <div class="d-flex flex-column h-100">
                    
                    {{-- Category & Title --}}
                    <div class="mb-2">
                        <span class="badge-category">{{ $product->category->name ?? 'Layanan Percetakan' }}</span>
                    </div>
                    <h1 class="h2 fw-bold text-dark mb-2" style="letter-spacing: -0.02em;">{{ $product->name }}</h1>
                    
                    {{-- Rating & Sold Info --}}
                    <div class="d-flex align-items-center gap-2 mb-3 small">
                        <div class="text-warning">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                        </div>
                        <span class="fw-bold text-dark">5.0</span>
                        <span class="text-muted">&bull; Terjual 500+ pcs &bull; 100% Kepuasan Konsumen</span>
                    </div>

                    {{-- Price Tag Card --}}
                    <div class="p-3 rounded-3 mb-3 d-flex align-items-baseline gap-2" style="background: #EFF6FF; border: 1.5px solid #BFDBFE;">
                        <span class="small text-muted fw-semibold">Harga Satuan:</span>
                        <div class="display-6 fw-bold text-primary mb-0" style="font-size: 2rem;">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                        <span class="small text-muted">/ pcs</span>
                    </div>

                    {{-- Tiered Wholesale Pricing Box --}}
                    <div class="row g-2 mb-4">
                        <div class="col-4">
                            <div class="p-2 border rounded-3 bg-light text-center h-100">
                                <small class="text-muted d-block" style="font-size: 0.7rem;">1 - 23 pcs</small>
                                <strong class="text-dark small">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 border rounded-3 bg-light text-center h-100">
                                <small class="text-success d-block fw-semibold" style="font-size: 0.7rem;">24 - 49 pcs (-5%)</small>
                                <strong class="text-dark small">Rp {{ number_format($product->price * 0.95, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 border rounded-3 bg-light text-center h-100">
                                <small class="text-success d-block fw-semibold" style="font-size: 0.7rem;">&ge; 50 pcs (-10%)</small>
                                <strong class="text-dark small">Rp {{ number_format($product->price * 0.90, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>

                    {{-- Form Pemesanan & Upload Desain --}}
                    <form action="{{ route('cart.add', $product) }}" method="POST" enctype="multipart/form-data" id="orderForm">
                        @csrf

                        {{-- Quantity Selector --}}
                        <div class="mb-4">
                            <label for="quantity" class="form-label d-flex justify-content-between align-items-center">
                                <span>Jumlah / Kuantitas Pesanan <span class="text-danger">*</span></span>
                                <small class="text-muted">Min: 1 pcs</small>
                            </label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="input-group" style="width: 160px;">
                                    <button class="btn btn-outline-secondary px-3" type="button" onclick="decrementQty()" style="border-radius: var(--radius-md) 0 0 var(--radius-md);">-</button>
                                    <input type="number" name="quantity" id="quantity" class="form-control text-center fw-bold fs-6 @error('quantity') is-invalid @enderror" value="{{ old('quantity', 1) }}" min="1" required>
                                    <button class="btn btn-outline-secondary px-3" type="button" onclick="incrementQty()" style="border-radius: 0 var(--radius-md) var(--radius-md) 0;">+</button>
                                </div>
                                <span class="small text-muted">pcs</span>
                            </div>
                            
                            {{-- Quick Quantity Pills --}}
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                <span class="small text-muted me-1" style="font-size: 0.75rem;">Pilihan Cepat:</span>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0.5 px-2 rounded-pill" style="font-size: 0.75rem;" onclick="setDetailQty(12)">12</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0.5 px-2 rounded-pill" style="font-size: 0.75rem;" onclick="setDetailQty(24)">24</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0.5 px-2 rounded-pill" style="font-size: 0.75rem;" onclick="setDetailQty(50)">50</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0.5 px-2 rounded-pill" style="font-size: 0.75rem;" onclick="setDetailQty(100)">100</button>
                            </div>

                            @error('quantity')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Catatan Spesifikasi Pesanan --}}
                        <div class="mb-4">
                            <label for="specification" class="form-label">
                                Catatan Spesifikasi &amp; Variasi <span class="text-muted fw-normal">(Ukuran, Warna, Posisi Cetak)</span>
                            </label>
                            <textarea name="specification" id="specification" rows="3" class="form-control @error('specification') is-invalid @enderror" placeholder="Contoh: Kaos warna Hitam ukuran L (10 pcs) & XL (5 pcs). Sablon dada kiri logo 10cm, sablon punggung A3 full color.">{{ old('specification') }}</textarea>
                            @error('specification')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-muted small mt-1">
                                Tuliskan rincian ukuran, warna, jumlah per ukuran, atau instruksi khusus untuk operator cetak kami.
                            </div>
                        </div>

                        {{-- Pilihan Kesiapan Desain: Upload Desain vs Bantuan Desain --}}
                        <div class="mb-4">
                            <label class="form-label d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold text-dark">Kesiapan Desain Produk <span class="text-danger">*</span></span>
                                <span class="badge bg-success-subtle text-success border">Gratis Konsultasi</span>
                            </label>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="design-option-card p-3 text-center active" id="cardOptUpload" onclick="pilihOpsiDesain('upload')">
                                        <input type="radio" name="design_option" id="radioUpload" value="upload" class="d-none" checked>
                                        <div class="rounded-circle mx-auto p-2 mb-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #EFF6FF; color: var(--primary-blue);">
                                            <i class="bi bi-cloud-arrow-up fs-4"></i>
                                        </div>
                                        <strong class="d-block text-dark small mb-0.5">Sudah Punya Desain</strong>
                                        <span class="text-muted" style="font-size: 0.72rem;">Unggah file siap cetak</span>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="design-option-card p-3 text-center" id="cardOptRequest" onclick="pilihOpsiDesain('request')">
                                        <input type="radio" name="design_option" id="radioRequest" value="request" class="d-none">
                                        <div class="rounded-circle mx-auto p-2 mb-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #F0FDF4; color: #16A34A;">
                                            <i class="bi bi-brush fs-4"></i>
                                        </div>
                                        <strong class="d-block text-dark small mb-0.5">Bantu Didesainkan</strong>
                                        <span class="text-muted" style="font-size: 0.72rem;">Dibuatkan tim toko</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Panel 1: Unggah File Desain Siap Cetak --}}
                            <div id="panelUploadDesign" class="p-3 rounded-3 border" style="background: #F8FAFC;">
                                <label for="design_file" class="form-label d-flex align-items-center justify-content-between mb-1">
                                    <span class="fw-semibold text-dark d-flex align-items-center gap-2">
                                        <i class="bi bi-file-earmark-arrow-up text-primary fs-5"></i>
                                        Unggah File Desain Siap Cetak
                                    </span>
                                    <span class="badge bg-light text-secondary border">Maks. 25 MB</span>
                                </label>
                                <input type="file" name="design_file" id="design_file" class="form-control @error('design_file') is-invalid @enderror">
                                @error('design_file')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <div class="small text-muted mt-2 leading-relaxed" style="font-size: 0.76rem;">
                                    &bull; Format diterima: <strong>JPG, PNG, PDF, CDR, AI, PSD, ZIP</strong>.<br>
                                    &bull; Operator cetak kami akan memeriksa resolusi &amp; kesiapan file sebelum naik cetak.
                                </div>
                            </div>

                            {{-- Panel 2: Request Bantuan Didesainkan oleh Tim Toko --}}
                            <div id="panelRequestDesign" class="p-3 rounded-3 border d-none" style="background: #F0FDF4; border-color: #BBF7D0 !important;">
                                <div class="d-flex align-items-center gap-2 mb-2 text-success fw-semibold small">
                                    <i class="bi bi-palette-fill fs-5"></i>
                                    <span>Layanan Desain Eksklusif CV Hari Dua Putra</span>
                                </div>
                                <p class="small text-secondary mb-3 leading-relaxed" style="font-size: 0.78rem;">
                                    Belum punya file desain? Tenang! Tim desainer profesional kami akan membuatkan konsep desain Anda dan mengirimkan pratinjau (mockup preview) via WhatsApp untuk Anda setujui sebelum dicetak.
                                </p>

                                <div class="mb-3">
                                    <label for="design_concept" class="form-label small fw-semibold text-dark mb-1">
                                        Ide / Konsep Desain yang Diinginkan:
                                    </label>
                                    <textarea name="design_concept" id="design_concept" rows="3" class="form-control form-control-sm bg-white" placeholder="Contoh: Tulisan 'Alumni 2024 SMAN 1 Jombang', warna kaos hitam, sablon warna emas & putih di dada depan, ada logo burung di lengan.">{{ old('design_concept') }}</textarea>
                                </div>

                                <div>
                                    <label for="reference_file" class="form-label small fw-semibold text-dark mb-1 d-flex justify-content-between">
                                        <span>Contoh / Referensi Desain <span class="text-muted fw-normal">(Opsional)</span></span>
                                        <span class="badge bg-light text-secondary border">Foto / Coretan</span>
                                    </label>
                                    <input type="file" name="reference_file" id="reference_file" class="form-control form-control-sm bg-white">
                                    <div class="small text-muted mt-1" style="font-size: 0.72rem;">
                                        Anda dapat melampirkan foto contoh dari internet atau foto coretan sketsa di kertas jika ada.
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Estimasi Subtotal Kalkulasi Real-Time --}}
                        <div class="p-3 rounded-3 mb-4 d-flex justify-content-between align-items-center" style="background: #F1F5F9;">
                            <span class="small fw-semibold text-secondary d-flex align-items-center gap-2">
                                <i class="bi bi-calculator text-primary fs-5"></i>
                                Estimasi Subtotal:
                            </span>
                            <span class="fs-4 fw-bold" style="color: var(--primary-blue);" id="estimated_subtotal">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                        </div>

                        {{-- Action Buttons: Tambah ke Keranjang & Pesan Sekarang --}}
                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <button type="submit" name="action" value="cart" class="btn btn-outline-custom w-100 py-3 fw-bold">
                                    <i class="bi bi-cart-plus me-1 fs-5"></i> Tambah Keranjang
                                </button>
                            </div>
                            <div class="col-sm-6">
                                <button type="submit" name="buy_now" value="1" class="btn btn-primary-custom w-100 py-3 fw-bold">
                                    <i class="bi bi-bag-check-fill me-1 fs-5"></i> Pesan Sekarang
                                </button>
                            </div>
                        </div>

                        {{-- WhatsApp Consultation Button --}}
                        <div class="text-center">
                            <a href="https://wa.me/6288269026186?text=Halo%20Admin%20CV%20Hari%20Dua%20Putra,%20saya%20tertarik%20dengan%20produk%20*{{ urlencode($product->name) }}*.%20Boleh%20tanya-tanya%20detail%20dan%20harganya?" target="_blank" class="text-decoration-none small text-success fw-semibold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-whatsapp"></i> Tanya Langsung ke CS via WhatsApp
                            </a>
                        </div>
                    </form>

                </div>
            </div>

        </div>

        {{-- Description & Specification Tabs --}}
        <div class="mt-5 pt-4 border-top">
            <ul class="nav nav-tabs border-bottom mb-4" id="productTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold px-4 py-2" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc" type="button" role="tab" aria-controls="desc" aria-selected="true" style="color: var(--primary-blue);">
                        Deskripsi Lengkap
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold px-4 py-2 text-secondary" id="spec-tab" data-bs-toggle="tab" data-bs-target="#spec" type="button" role="tab" aria-controls="spec" aria-selected="false">
                        Spesifikasi Bahan &amp; Cetak
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold px-4 py-2 text-secondary" id="guide-tab" data-bs-toggle="tab" data-bs-target="#guide" type="button" role="tab" aria-controls="guide" aria-selected="false">
                        Panduan Order &amp; File
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="productTabContent">
                {{-- Tab 1: Deskripsi --}}
                <div class="tab-pane fade show active leading-relaxed text-secondary" id="desc" role="tabpanel" aria-labelledby="desc-tab">
                    <p class="fs-6 text-dark mb-3">
                        {{ $product->description ?? 'Layanan percetakan dan sablon profesional dari CV Hari Dua Putra. Kami menjamin hasil cetak rapi, presisi warna akurat, dan ketahanan bahan terbaik untuk menunjang kebutuhan branding, seragam, atau promosi Anda.' }}
                    </p>
                    <p class="small text-muted mb-0">
                        Diproduksi langsung di toko CV Hari Dua Putra Jombang dengan pengawasan mutu ketat di setiap tahapan pengerjaan (Quality Control).
                    </p>
                </div>

                {{-- Tab 2: Spesifikasi --}}
                <div class="tab-pane fade text-secondary" id="spec" role="tabpanel" aria-labelledby="spec-tab">
                    <div class="row g-3 small">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 border">
                                <strong class="text-dark d-block mb-1">Standar Material:</strong>
                                <span>Pilihan bahan berkualitas grade A, serat benang padat, permukaan halus, dan daya serap tinta optimal.</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 border">
                                <strong class="text-dark d-block mb-1">Teknologi Sablon &amp; Cetak:</strong>
                                <span>Plastisol, Rubber Matsui, Direct to Film (DTF), High-Resolution Digital Printing &amp; Offset Printing.</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab 3: Panduan --}}
                <div class="tab-pane fade text-secondary small" id="guide" role="tabpanel" aria-labelledby="guide-tab">
                    <div class="p-4 bg-light rounded-3 border">
                        <h6 class="fw-bold text-dark mb-2">Panduan Penyiapan File &amp; Bantuan Desain:</h6>
                        <ol class="mb-0 ps-3 leading-relaxed">
                            <li><strong>Sudah punya file?</strong> Kirimkan file dengan resolusi minimal <strong>300 DPI</strong> dengan mode warna <strong>CMYK</strong> untuk hasil cetak tajam dan akurat.</li>
                            <li>Format file yang didukung: <strong>JPG, PNG, PDF, CDR (CorelDraw), AI (Illustrator), PSD, ZIP</strong>. Jika format vektor, pastikan font sudah di-<em>convert to curves</em>.</li>
                            <li><strong>Belum punya desain?</strong> Pilih opsi <em>"Bantu Didesainkan"</em> pada formulir di atas. Tuliskan teks, tema warna, atau referensi gambar yang Anda inginkan.</li>
                            <li>Tim desainer CV Hari Dua Putra akan membuatkan konsep desain dan mengirimkan pratinjau (*preview*) revisi melalui WhatsApp untuk Anda setujui sebelum proses cetak/sablon dimulai.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Related Products --}}
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="mb-5">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <span class="badge-category mb-1 d-inline-block">REKOMENDASI</span>
                    <h3 class="h4 fw-bold text-dark mb-0">Produk Terkait Lainnya</h3>
                </div>
                <a href="{{ route('catalog', ['category' => $product->category_id]) }}" class="text-decoration-none fw-semibold" style="color: var(--primary-blue); font-size: 0.88rem;">
                    Lihat Semua di Kategori Ini &rarr;
                </a>
            </div>

            <div class="row g-4">
                @foreach($relatedProducts as $rel)
                    <div class="col-6 col-md-4">
                        <div class="card-ecommerce">
                            <div class="product-img-wrap">
                                @if(!empty($rel->image))
                                    <img src="{{ asset('storage/' . $rel->image) }}" alt="{{ $rel->name }}" loading="lazy">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted" style="background: #F1F5F9;">
                                        <i class="bi bi-image fs-1 opacity-50"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                                <div>
                                    <h6 class="fw-bold mb-1 text-truncate">{{ $rel->name }}</h6>
                                    <div class="price-tag mb-2">Rp {{ number_format($rel->price, 0, ',', '.') }}</div>
                                </div>
                                <a href="{{ route('catalog.show', $rel) }}" class="btn btn-outline-custom w-100 py-1" style="font-size: 0.82rem;">
                                    Detail Produk
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
    const unitPrice = {{ (float) $product->price }};
    const qtyInput = document.getElementById('quantity');
    const subtotalText = document.getElementById('estimated_subtotal');

    function updateSubtotal() {
        let qty = parseInt(qtyInput.value) || 1;
        if (qty < 1) qty = 1;
        
        let discount = 0;
        if (qty >= 50) {
            discount = 0.10;
        } else if (qty >= 24) {
            discount = 0.05;
        }

        let effectivePrice = unitPrice * (1 - discount);
        let total = qty * effectivePrice;
        
        if (discount > 0) {
            subtotalText.innerHTML = 'Rp ' + Math.round(total).toLocaleString('id-ID') + ` <span class="badge bg-success-subtle text-success border small ms-1" style="font-size: 0.72rem;">Diskon ${discount * 100}%</span>`;
        } else {
            subtotalText.innerText = 'Rp ' + Math.round(total).toLocaleString('id-ID');
        }
    }

    function setDetailQty(val) {
        qtyInput.value = val;
        updateSubtotal();
    }

    function incrementQty() {
        qtyInput.value = parseInt(qtyInput.value || 0) + 1;
        updateSubtotal();
    }

    function decrementQty() {
        let current = parseInt(qtyInput.value || 1);
        if (current > 1) {
            qtyInput.value = current - 1;
            updateSubtotal();
        }
    }

    qtyInput.addEventListener('input', updateSubtotal);
    document.addEventListener('DOMContentLoaded', updateSubtotal);

    // Fungsi Pengalih Pilihan Kesiapan Desain (Upload vs Minta Didesainkan)
    function pilihOpsiDesain(tipe) {
        const cardUpload = document.getElementById('cardOptUpload');
        const cardRequest = document.getElementById('cardOptRequest');
        const panelUpload = document.getElementById('panelUploadDesign');
        const panelRequest = document.getElementById('panelRequestDesign');
        const radioUpload = document.getElementById('radioUpload');
        const radioRequest = document.getElementById('radioRequest');

        if (tipe === 'upload') {
            cardUpload.classList.add('active');
            cardUpload.classList.remove('active-request');
            cardRequest.classList.remove('active', 'active-request');
            panelUpload.classList.remove('d-none');
            panelRequest.classList.add('d-none');
            radioUpload.checked = true;
        } else {
            cardRequest.classList.add('active-request');
            cardRequest.classList.remove('active');
            cardUpload.classList.remove('active', 'active-request');
            panelRequest.classList.remove('d-none');
            panelUpload.classList.add('d-none');
            radioRequest.checked = true;
        }
    }
</script>
@endpush
