@extends('layouts.customer')

@section('title', 'Keranjang Belanja - CV Hari Dua Putra')

@section('content')
<div class="container pt-2 pt-md-3 pb-5">
    
    {{-- Breadcrumb Navigation --}}
    <nav class="ecommerce-breadcrumb mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page">Keranjang Belanja</li>
        </ol>
    </nav>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">Keranjang Belanja Anda</h1>
            <p class="text-muted small mb-0">Periksa kembali item pesanan cetak atau sablon sebelum lanjut ke formulir checkout</p>
        </div>
        @if(count($cart) > 0)
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan semua item di keranjang belanja?');">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-trash3 me-1"></i> Kosongkan Keranjang
                </button>
            </form>
        @endif
    </div>

    @if(count($cart) > 0)
        <div class="row g-4">
            
            {{-- Left Column: Items List --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                    <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                        <span class="fw-bold text-dark" style="font-size: 0.95rem;">
                            <i class="bi bi-bag-check me-2" style="color: var(--primary-blue);"></i>Daftar Item ({{ count($cart) }})
                        </span>
                        <a href="{{ route('catalog') }}" class="small text-decoration-none fw-semibold" style="color: var(--primary-blue);">
                            + Tambah Produk Lain
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead style="background: #F8FAFC; border-bottom: 1px solid var(--border-color); font-size: 0.8rem; text-transform: uppercase; color: var(--text-muted-color);">
                                    <tr>
                                        <th class="ps-4 py-3" style="min-width: 260px;">Produk &amp; Rincian</th>
                                        <th class="py-3">Harga Satuan</th>
                                        <th class="text-center py-3" style="width: 140px;">Jumlah</th>
                                        <th class="text-end py-3">Subtotal</th>
                                        <th class="text-center pe-4 py-3" style="width: 60px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cart as $key => $item)
                                        <tr style="border-bottom: 1px solid var(--border-color);">
                                            {{-- Product & Specs --}}
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-start gap-3">
                                                    {{-- Thumbnail Image --}}
                                                    <div class="rounded-3 overflow-hidden border flex-shrink-0" style="width: 64px; height: 64px; background: #F1F5F9;">
                                                        @if(!empty($item['image']))
                                                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-100 h-100 object-fit-cover">
                                                        @else
                                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                                                <i class="bi bi-box-seam fs-4 opacity-50"></i>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    {{-- Info --}}
                                                    <div>
                                                        <span class="fw-bold text-dark d-block mb-1" style="font-size: 0.92rem;">{{ $item['name'] }}</span>
                                                        <span class="badge-category mb-1">{{ $item['category_name'] }}</span>
                                                        
                                                        @if(!empty($item['specification']))
                                                            <div class="small text-secondary mt-1" style="font-size: 0.78rem;">
                                                                <strong class="text-dark">Spesifikasi:</strong> {{ Str::limit($item['specification'], 70) }}
                                                            </div>
                                                        @endif

                                                        @if(($item['design_option'] ?? '') === 'request')
                                                            <div class="small mt-1 d-flex flex-wrap align-items-center gap-1" style="font-size: 0.78rem;">
                                                                <span class="badge bg-success-subtle text-success border">
                                                                    <i class="bi bi-brush me-1"></i>Bantu Didesainkan Toko
                                                                </span>
                                                                @if(!empty($item['design_file']))
                                                                    <a href="{{ asset('storage/' . $item['design_file']) }}" target="_blank" class="fw-semibold text-primary text-decoration-none ms-1">(Referensi Terlampir)</a>
                                                                @endif
                                                            </div>
                                                            @if(!empty($item['design_concept']))
                                                                <div class="small text-muted mt-0.5" style="font-size: 0.75rem;">
                                                                    <strong>Ide Desain:</strong> {{ Str::limit($item['design_concept'], 55) }}
                                                                </div>
                                                            @endif
                                                        @elseif(!empty($item['design_file']))
                                                            <div class="small text-success mt-1 d-flex align-items-center gap-1" style="font-size: 0.78rem;">
                                                                <span class="badge bg-primary-subtle text-primary border">
                                                                    <i class="bi bi-file-earmark-check me-1"></i>File Siap Cetak
                                                                </span>
                                                                <a href="{{ asset('storage/' . $item['design_file']) }}" target="_blank" class="fw-semibold text-primary text-decoration-none ms-1">(Buka File)</a>
                                                            </div>
                                                        @else
                                                            <div class="small text-muted fst-italic mt-1" style="font-size: 0.75rem;">
                                                                <i class="bi bi-info-circle me-1"></i>Desain bisa dikirim via WA
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            {{-- Price --}}
                                            <td class="py-3 text-secondary small">
                                                Rp {{ number_format($item['price'], 0, ',', '.') }}
                                            </td>

                                            {{-- Quantity Update --}}
                                            <td class="py-3 text-center">
                                                <form action="{{ route('cart.update', $key) }}" method="POST" class="d-flex align-items-center justify-content-center gap-1">
                                                    @csrf
                                                    <input type="number" name="quantity" class="form-control form-control-sm text-center fw-bold" value="{{ $item['quantity'] }}" min="1" style="width: 60px; border-radius: var(--radius-sm);" required>
                                                    <button type="submit" class="btn btn-sm btn-outline-primary p-1" title="Perbarui jumlah" style="border-radius: var(--radius-sm); width: 28px; height: 28px;">
                                                        <i class="bi bi-arrow-repeat"></i>
                                                    </button>
                                                </form>
                                            </td>

                                            {{-- Subtotal --}}
                                            <td class="py-3 text-end fw-bold text-dark" style="font-size: 0.95rem;">
                                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                            </td>

                                            {{-- Remove Button --}}
                                            <td class="pe-4 py-3 text-center">
                                                <form action="{{ route('cart.remove', $key) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $item['name'] }} dari keranjang?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm text-danger p-1 rounded-circle" title="Hapus item" style="width: 32px; height: 32px; background: rgba(239, 68, 68, 0.08);">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer bg-white p-3 px-4 border-top d-flex justify-content-between align-items-center">
                        <a href="{{ route('catalog') }}" class="btn btn-outline-custom btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Lanjut Belanja
                        </a>
                        <small class="text-muted">Total: {{ count($cart) }} jenis pesanan</small>
                    </div>
                </div>
            </div>

            {{-- Right Column: Sticky Order Summary Card --}}
            <div class="col-lg-4">
                <div class="position-sticky" style="top: 100px;">
                    <div class="card border-0 shadow-sm p-4 mb-3" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                        <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom" style="font-size: 1.05rem;">
                            <i class="bi bi-receipt me-2" style="color: var(--primary-blue);"></i>Ringkasan Pesanan
                        </h5>

                        <div class="d-flex justify-content-between mb-2 small text-secondary">
                            <span>Total Item:</span>
                            <span class="fw-semibold text-dark">{{ count($cart) }} jenis produk</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small text-secondary">
                            <span>Subtotal Produk:</span>
                            <span class="fw-semibold text-dark">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 small text-secondary">
                            <span>Konsultasi &amp; Cek Desain:</span>
                            <span class="badge bg-success-subtle text-success border">GRATIS</span>
                        </div>

                        {{-- Promo Code Box --}}
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Punya Voucher Promo?</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="coupon_code" placeholder="Contoh: HDPHEMAT">
                                <button class="btn btn-outline-primary" type="button" onclick="applyCoupon()">Gunakan</button>
                            </div>
                            <small id="coupon_feedback" class="text-success mt-1 d-none" style="font-size: 0.75rem;">
                                <i class="bi bi-check-circle-fill me-1"></i>Voucher berhasil diterapkan!
                            </small>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <span class="fw-bold text-dark d-block" style="font-size: 0.95rem;">Total Tagihan:</span>
                                <small class="text-muted" style="font-size: 0.72rem;">Belum termasuk ongkos kirim (jika ekspedisi)</small>
                            </div>
                            <div class="fs-4 fw-bold" style="color: var(--primary-blue);">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </div>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn btn-primary-custom w-100 py-3 fw-bold mb-3 shadow-sm">
                            <span>Lanjut ke Formulir Checkout</span>
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                        <div class="p-3 rounded-3 small text-muted" style="background: #F8FAFC; border: 1px solid var(--border-color);">
                            <div class="d-flex align-items-center gap-2 mb-1 text-dark fw-semibold">
                                <i class="bi bi-whatsapp text-success fs-5"></i>
                                <span>Notifikasi WhatsApp Otomatis</span>
                            </div>
                            <p class="mb-0 leading-relaxed" style="font-size: 0.75rem;">
                                Setelah checkout, Anda akan langsung menerima nomor pesanan unik dan tautan pelacakan pengerjaan via WhatsApp.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    @else
        {{-- Empty Cart State --}}
        <div class="card border-0 shadow-sm p-5 text-center my-4" style="border-radius: var(--radius-xl); background: #FFFFFF;">
            <div class="rounded-circle mx-auto p-4 mb-3 d-flex align-items-center justify-content-center" style="width: 90px; height: 90px; background: rgba(32, 92, 166, 0.08); color: var(--primary-blue);">
                <i class="bi bi-cart-x fs-1"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">Keranjang Belanja Masih Kosong</h4>
            <p class="text-muted small mb-4" style="max-width: 480px; margin: 0 auto;">
                Anda belum menambahkan produk percetakan atau sablon ke dalam keranjang. Silakan jelajahi katalog kami untuk menemukan kebutuhan cetak Anda.
            </p>
            <div>
                <a href="{{ route('catalog') }}" class="btn btn-primary-custom px-4 py-2">
                    <i class="bi bi-grid-fill me-1"></i> Buka Katalog Produk
                </a>
            </div>
        </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
    function applyCoupon() {
        const input = document.getElementById('coupon_code');
        const feedback = document.getElementById('coupon_feedback');
        if (input.value.trim().length > 0) {
            feedback.classList.remove('d-none');
            feedback.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Kode <strong>${input.value.toUpperCase()}</strong> aktif! Potongan akan diterapkan saat verifikasi pesanan.`;
        }
    }
</script>
@endpush
