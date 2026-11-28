@extends('layouts.customer')

@section('title', 'Checkout Pesanan - CV Hari Dua Putra')

@section('content')
<div class="container pt-2 pt-md-3 pb-5">
    
    {{-- Breadcrumb Navigation --}}
    <nav class="ecommerce-breadcrumb mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Keranjang Belanja</a></li>
            <li class="breadcrumb-item active" aria-current="page">Checkout Pesanan</li>
        </ol>
    </nav>

    {{-- Progress Steps --}}
    <div class="row justify-content-center mb-5">
        <div class="col-lg-8">
            <div class="d-flex align-items-center justify-content-between position-relative">
                <div class="d-flex flex-column align-items-center position-relative" style="z-index: 2;">
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-success text-white fw-bold mb-1" style="width: 38px; height: 38px;">
                        <i class="bi bi-check-lg fs-5"></i>
                    </div>
                    <small class="fw-semibold text-dark">Keranjang</small>
                </div>

                <div class="flex-grow-1 border-top border-2 border-primary mx-2" style="margin-top: -16px;"></div>

                <div class="d-flex flex-column align-items-center position-relative" style="z-index: 2;">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold mb-1 shadow-sm" style="width: 38px; height: 38px; background: var(--primary-blue);">
                        2
                    </div>
                    <small class="fw-bold text-primary">Informasi &amp; Checkout</small>
                </div>

                <div class="flex-grow-1 border-top border-2 border-secondary-subtle mx-2" style="margin-top: -16px;"></div>

                <div class="d-flex flex-column align-items-center position-relative" style="z-index: 2;">
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-light text-muted fw-bold mb-1 border" style="width: 38px; height: 38px;">
                        3
                    </div>
                    <small class="text-muted">Konfirmasi &amp; Lacak</small>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">
            
            {{-- Left Column: Form Informasi Pelanggan --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                    <h5 class="fw-bold text-dark mb-4 pb-2 border-bottom" style="font-size: 1.1rem;">
                        <i class="bi bi-person-lines-fill me-2" style="color: var(--primary-blue);"></i>Informasi Pelanggan &amp; Pengiriman
                    </h5>

                    {{-- Nama Lengkap --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            Nama Lengkap Pemesan <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Budi Santoso / CV Berkah Bersama" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nomor WhatsApp --}}
                    <div class="mb-3">
                        <label for="whatsapp" class="form-label">
                            Nomor WhatsApp Aktif <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-success fw-bold" style="border-radius: var(--radius-md) 0 0 var(--radius-md);">
                                <i class="bi bi-whatsapp me-1"></i> +62
                            </span>
                            <input type="text" name="whatsapp" id="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror" placeholder="81234567890 / 081234567890" value="{{ old('whatsapp') }}" style="border-radius: 0 var(--radius-md) var(--radius-md) 0;" required>
                        </div>
                        @error('whatsapp')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted small mt-1">
                            <i class="bi bi-info-circle text-primary me-1"></i>
                            Pemberitahuan perubahan status (Desain, Cetak/Sablon, Finishing, Siap Diambil) dan invoice resmi akan dikirim otomatis ke WhatsApp ini.
                        </div>
                    </div>

                    {{-- Metode Pengambilan Pesanan --}}
                    <div class="mb-3">
                        <label class="form-label">Metode Pengambilan / Penyerahan Pesanan</label>
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <div class="border rounded-3 p-3 bg-light h-100 position-relative">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="delivery_method" id="method_workshop" value="workshop" checked onchange="toggleAddressHint(this.value)">
                                        <label class="form-check-label fw-bold text-dark small" for="method_workshop">
                                            Ambil di Toko HDP
                                        </label>
                                    </div>
                                    <div class="text-muted small ps-4 mt-1" style="font-size: 0.75rem;">
                                        Ambil langsung di toko Jombang tanpa biaya kirim (Gratis).
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="border rounded-3 p-3 bg-light h-100 position-relative">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="delivery_method" id="method_shipping" value="shipping" onchange="toggleAddressHint(this.value)">
                                        <label class="form-check-label fw-bold text-dark small" for="method_shipping">
                                            Dikirim Ekspedisi / Kurir
                                        </label>
                                    </div>
                                    <div class="text-muted small ps-4 mt-1" style="font-size: 0.75rem;">
                                        JNE, J&amp;T, SiCepat, atau kurir lokal (Ongkir dikonfirmasi via WA).
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Alamat Pengiriman / Domisili --}}
                    <div class="mb-3">
                        <label for="address" class="form-label">
                            Alamat Lengkap / Keterangan Penyerahan
                        </label>
                        <textarea name="address" id="address" rows="3" class="form-control @error('address') is-invalid @enderror" placeholder="Tuliskan alamat lengkap pengiriman atau biarkan default jika ambil di toko">{{ old('address', 'Ambil langsung di toko CV Hari Dua Putra (Jl. KH. Wahid Hasyim No. 45 Jombang)') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Catatan Pesanan --}}
                    <div class="mb-0">
                        <label for="note" class="form-label">
                            Catatan Tambahan untuk Petugas Cetak <span class="text-muted fw-normal">(Opsional)</span>
                        </label>
                        <textarea name="note" id="note" rows="2" class="form-control @error('note') is-invalid @enderror" placeholder="Contoh: Butuh mendesak tanggal 25, mohon konfirmasi via WA sebelum naik cetak.">{{ old('note') }}</textarea>
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- Payment Methods Card --}}
                {{-- Card Pilihan Skema & Metode Pembayaran --}}
                <div class="card border-0 shadow-sm p-4" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="bi bi-credit-card-2-front-fill me-2" style="color: var(--primary-blue);"></i>Pilih Metode Pembayaran <span class="text-danger">*</span>
                        </h6>
                        <span class="badge bg-primary-subtle text-primary border small fw-semibold">Wajib DP / Lunas</span>
                    </div>
                    <p class="text-secondary small mb-3">
                        Untuk pesanan sablon &amp; percetakan, silakan pilih membayar <strong>Uang Muka (DP 50%)</strong> terlebih dahulu atau <strong>Bayar Lunas 100%</strong>:
                    </p>

                    @error('payment_type')
                        <div class="alert alert-danger py-2 small mb-3">{{ $message }}</div>
                    @enderror
                    @error('payment_proof')
                        <div class="alert alert-danger py-2 small mb-3">{{ $message }}</div>
                    @enderror

                    @php
                        $dpNominal = (int) ceil($subtotal * 0.5);
                        $sisaNominal = $subtotal - $dpNominal;
                    @endphp

                    {{-- Hidden input backward-compatible untuk payment_method --}}
                    <input type="hidden" name="payment_method" id="payment_method_input" value="{{ old('payment_method', old('payment_type') === 'cash' ? 'cash' : 'transfer') }}">

                    <div class="row g-3 mb-3">
                        {{-- Opsi 1: Transfer Bank DP 50% (Rekomendasi Utama) --}}
                        <div class="col-md-6">
                            <label class="payment-method-card p-3 rounded-3 border d-block position-relative h-100 cursor-pointer" 
                                   for="type_dp" 
                                   id="card_dp"
                                   style="background: #EFF6FF; border: 2px solid var(--primary-blue); transition: all 0.2s ease;">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="radio" name="payment_type" id="type_dp" value="dp_50" {{ old('payment_type', 'dp_50') === 'dp_50' ? 'checked' : '' }} onchange="selectPaymentType('dp_50')">
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <strong class="text-dark d-block">Transfer DP 50%</strong>
                                            <span class="badge bg-primary text-white" style="font-size: 0.68rem;">Uang Muka</span>
                                        </div>
                                        <div class="text-primary fw-bold fs-6 mb-1">
                                            Rp {{ number_format($dpNominal, 0, ',', '.') }}
                                        </div>
                                        <p class="text-secondary small mb-2" style="font-size: 0.78rem; line-height: 1.35;">
                                            Bayar uang muka 50% sekarang untuk mulai produksi. Sisa <strong>Rp {{ number_format($sisaNominal, 0, ',', '.') }}</strong> dilunasi saat siap diambil.
                                        </p>
                                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                            <span class="badge bg-white text-dark border px-2 py-0.5" style="font-size: 0.68rem;"><i class="bi bi-bank text-primary me-1"></i>Bank Jatim</span>
                                            <span class="badge bg-success-subtle text-success border px-2 py-0.5" style="font-size: 0.68rem;">Mulai Produksi</span>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>

                        {{-- Opsi 2: Transfer Bank Bayar Lunas 100% --}}
                        <div class="col-md-6">
                            <label class="payment-method-card p-3 rounded-3 border d-block position-relative h-100 cursor-pointer" 
                                   for="type_lunas" 
                                   id="card_lunas"
                                   style="background: #F8FAFC; border: 2px solid #CBD5E1; transition: all 0.2s ease;">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="radio" name="payment_type" id="type_lunas" value="full_100" {{ old('payment_type') === 'full_100' ? 'checked' : '' }} onchange="selectPaymentType('full_100')">
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <strong class="text-dark d-block">Transfer Bayar Lunas</strong>
                                            <span class="badge bg-success text-white" style="font-size: 0.68rem;">Lunas 100%</span>
                                        </div>
                                        <div class="text-success fw-bold fs-6 mb-1">
                                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                                        </div>
                                        <p class="text-secondary small mb-2" style="font-size: 0.78rem; line-height: 1.35;">
                                            Bayar lunas 100% di awal. Pesanan langsung diproduksi dan dapat langsung diambil/dikirim tanpa sisa tagihan.
                                        </p>
                                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                            <span class="badge bg-white text-dark border px-2 py-0.5" style="font-size: 0.68rem;"><i class="bi bi-bank text-primary me-1"></i>Bank Jatim</span>
                                            <span class="badge bg-info-subtle text-info-emphasis border px-2 py-0.5" style="font-size: 0.68rem;">Tanpa Sisa Tagihan</span>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>

                        {{-- Opsi 3: Tunai di Kasir Toko --}}
                        <div class="col-12">
                            <label class="payment-method-card p-3 rounded-3 border d-block position-relative cursor-pointer" 
                                   for="type_cash" 
                                   id="card_cash"
                                   style="background: #F8FAFC; border: 2px solid #CBD5E1; transition: all 0.2s ease;">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="radio" name="payment_type" id="type_cash" value="cash" {{ old('payment_type') === 'cash' ? 'checked' : '' }} onchange="selectPaymentType('cash')">
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <strong class="text-dark d-block">Tunai / Cash di Kasir Toko</strong>
                                            <span class="badge bg-secondary text-white" style="font-size: 0.68rem;">Kasir Toko</span>
                                        </div>
                                        <p class="text-secondary small mb-1" style="font-size: 0.78rem; line-height: 1.35;">
                                            Datang langsung ke kasir toko CV Hari Dua Putra untuk membayar uang muka (DP 50%) atau bayar lunas secara tunai.
                                        </p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Kotak Rekening Toko & Upload Bukti Transfer --}}
                    <div id="transfer_details_box" class="p-3.5 rounded-3 border mt-3" style="background: #F8FAFC; border-color: #E2E8F0 !important;">
                        <h6 class="fw-bold text-dark mb-2 d-flex align-items-center gap-2" style="font-size: 0.92rem;">
                            <i class="bi bi-bank text-primary"></i> Rekening Resmi CV Hari Dua Putra
                        </h6>
                        <p class="text-secondary small mb-3" style="font-size: 0.8rem;">
                            Silakan transfer nominal <strong id="transfer_amount_label" class="text-primary fs-6">Rp {{ number_format($dpNominal, 0, ',', '.') }}</strong> ke rekening resmi Bank Jatim di bawah:
                        </p>

                        {{-- Kartu Rekening Bank Jatim --}}
                        <div class="p-3 rounded-3 bg-white border mb-3 shadow-xs d-flex flex-wrap align-items-center justify-content-between gap-3" style="border-left: 4px solid var(--primary-blue) !important;">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge bg-primary px-2.5 py-1 text-white fw-bold" style="font-size: 0.72rem; letter-spacing: 0.03em;">BANK JATIM</span>
                                    <span class="badge bg-light text-secondary border" style="font-size: 0.7rem;">Rekening Resmi Toko</span>
                                </div>
                                <div class="fw-bold text-dark fs-5" style="letter-spacing: 0.05em;">0112837299</div>
                                <small class="text-muted" style="font-size: 0.78rem;"><i class="bi bi-person-check me-1"></i>a.n. <strong>CV HARI DUA PUTRA</strong></small>
                            </div>
                            <div>
                                <button type="button" class="btn btn-outline-primary px-3 py-2 rounded-pill fw-semibold shadow-xs" onclick="copyRekening('0112837299', this)" style="font-size: 0.82rem;">
                                    <i class="bi bi-clipboard me-1"></i> Salin No. Rekening
                                </button>
                            </div>
                        </div>

                        {{-- Form Unggah Bukti Transfer --}}
                        <div class="bg-white p-3 rounded-3 border">
                            <label for="payment_proof" class="form-label fw-bold d-flex align-items-center justify-content-between mb-1" style="font-size: 0.86rem;">
                                <span>
                                    <i class="bi bi-receipt-cutoff text-success me-1"></i> Unggah Bukti Transfer <span class="text-danger">*</span>
                                </span>
                                <span class="badge bg-light text-secondary border fw-normal" style="font-size: 0.7rem;">Maks 5 MB (JPG, PNG, PDF)</span>
                            </label>
                            <p class="text-secondary small mb-2" style="font-size: 0.78rem;">
                                Lampirkan struk ATM, bukti m-Banking, atau screenshot transfer DP 50% / Lunas Anda:
                            </p>
                            <input type="file" name="payment_proof" id="payment_proof" class="form-control form-control-sm @error('payment_proof') is-invalid @enderror" accept="image/*,.pdf" onchange="previewPaymentProof(this)">
                            @error('payment_proof')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            {{-- Preview Gambar Bukti Transfer --}}
                            <div id="payment_proof_preview_container" class="mt-2 text-center p-2 rounded-2 border bg-light d-none" style="max-width: 260px; margin: 0 auto;">
                                <img id="payment_proof_preview" src="#" alt="Preview Bukti Transfer" class="img-fluid rounded-2 shadow-xs mb-1" style="max-height: 180px; object-fit: contain;">
                                <div class="small text-success fw-medium" id="payment_proof_filename" style="font-size: 0.75rem;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Rincian Produk & Total Tagihan --}}
            <div class="col-lg-5">
                <div class="position-sticky" style="top: 100px;">
                    <div class="card border-0 shadow-sm p-4 mb-3" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                        <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom" style="font-size: 1.05rem;">
                            <i class="bi bi-bag-check me-2" style="color: var(--primary-blue);"></i>Rincian Pesanan
                        </h5>

                        {{-- Item List Review --}}
                        <div class="mb-3" style="max-height: 280px; overflow-y: auto;">
                            @foreach($cart as $item)
                                <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-2 overflow-hidden border flex-shrink-0" style="width: 44px; height: 44px; background: #F1F5F9;">
                                            @if(!empty($item['image']))
                                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-100 h-100 object-fit-cover">
                                            @else
                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                                    <i class="bi bi-box-seam fs-6"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="fw-bold text-dark d-block small">{{ Str::limit($item['name'], 24) }}</span>
                                            <span class="text-muted d-block" style="font-size: 0.75rem;">
                                                {{ $item['quantity'] }} pcs &bull; Rp {{ number_format($item['price'], 0, ',', '.') }}
                                            </span>
                                            @if(($item['design_option'] ?? '') === 'request')
                                                <span class="badge bg-success-subtle text-success border mt-1" style="font-size: 0.65rem;">
                                                    <i class="bi bi-brush me-0.5"></i>Bantu Didesainkan
                                                </span>
                                            @elseif(!empty($item['design_file']))
                                                <span class="badge bg-primary-subtle text-primary border mt-1" style="font-size: 0.65rem;">
                                                    <i class="bi bi-paperclip me-0.5"></i>Ada File Desain
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-end fw-bold text-dark small">
                                        Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Cost Breakdown --}}
                        <div class="d-flex justify-content-between mb-2 small text-secondary">
                            <span>Subtotal:</span>
                            <span class="fw-semibold text-dark">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small text-secondary">
                            <span>Biaya Pengambilan:</span>
                            <span class="text-success fw-semibold">Gratis (Toko)</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 small text-secondary">
                            <span>Pengecekan File Desain:</span>
                            <span class="badge bg-success-subtle text-success border">GRATIS</span>
                        </div>

                        {{-- Box Ringkasan Skema Pembayaran --}}
                        <div class="p-3.5 rounded-3 mb-3 border shadow-xs" style="background: #F8FAFC;">
                            <div class="d-flex justify-content-between mb-1.5 small">
                                <span class="text-muted">Total Tagihan:</span>
                                <strong class="text-dark">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1.5 small">
                                <span class="text-muted">Skema Bayar:</span>
                                <span class="fw-semibold text-primary" id="summary_scheme_label">Transfer DP 50%</span>
                            </div>
                            <hr class="my-2 opacity-15">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div>
                                    <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;">Wajib Bayar Sekarang:</span>
                                    <small class="text-muted" id="summary_now_hint" style="font-size: 0.72rem;">Uang Muka 50% untuk mulai produksi</small>
                                </div>
                                <div class="fs-5 fw-bold text-primary" id="summary_amount_now">
                                    Rp {{ number_format((int) ceil($subtotal * 0.5), 0, ',', '.') }}
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top small" id="summary_remaining_row">
                                <span class="text-muted">Sisa Pelunasan Nanti:</span>
                                <strong class="text-danger" id="summary_amount_remaining">
                                    Rp {{ number_format($subtotal - (int) ceil($subtotal * 0.5), 0, ',', '.') }}
                                </strong>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 py-3 fw-bold mb-3 shadow-sm">
                            <i class="bi bi-send-check me-2"></i> Konfirmasi &amp; Kirim Pesanan
                        </button>

                        <div class="text-center">
                            <a href="{{ route('cart.index') }}" class="small text-muted text-decoration-none">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Keranjang
                            </a>
                        </div>
                    </div>

                    {{-- Security Notice --}}
                    <div class="text-center text-muted small" style="font-size: 0.75rem;">
                        <i class="bi bi-shield-check text-success me-1"></i> Transaksi langsung terhubung dengan database CV Hari Dua Putra.
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
    const totalSubtotal = {{ (int) $subtotal }};
    const dpSubtotal = Math.ceil(totalSubtotal * 0.5);
    const sisaSubtotal = totalSubtotal - dpSubtotal;

    function formatRupiah(number) {
        return 'Rp ' + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function toggleAddressHint(method) {
        const addressTextarea = document.getElementById('address');
        if (method === 'shipping') {
            if (addressTextarea.value.includes('Ambil langsung di')) {
                addressTextarea.value = '';
                addressTextarea.placeholder = 'Tuliskan Nama Jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten, dan Kode Pos untuk pengiriman kurir/ekspedisi.';
                addressTextarea.focus();
            }
        } else {
            if (addressTextarea.value.trim() === '') {
                addressTextarea.value = 'Ambil langsung di toko CV Hari Dua Putra (Jl. KH. Wahid Hasyim No. 45 Jombang)';
            }
        }
    }

    function selectPaymentType(type) {
        const cardDp = document.getElementById('card_dp');
        const cardLunas = document.getElementById('card_lunas');
        const cardCash = document.getElementById('card_cash');
        const transferBox = document.getElementById('transfer_details_box');
        const methodInput = document.getElementById('payment_method_input');
        const transferAmountLabel = document.getElementById('transfer_amount_label');
        const summaryScheme = document.getElementById('summary_scheme_label');
        const summaryNow = document.getElementById('summary_amount_now');
        const summaryNowHint = document.getElementById('summary_now_hint');
        const summaryRemainingRow = document.getElementById('summary_remaining_row');
        const summaryRemaining = document.getElementById('summary_amount_remaining');
        const proofInput = document.getElementById('payment_proof');

        // Reset cards
        if (cardDp) { cardDp.style.borderColor = '#CBD5E1'; cardDp.style.background = '#F8FAFC'; }
        if (cardLunas) { cardLunas.style.borderColor = '#CBD5E1'; cardLunas.style.background = '#F8FAFC'; }
        if (cardCash) { cardCash.style.borderColor = '#CBD5E1'; cardCash.style.background = '#F8FAFC'; }

        if (type === 'dp_50') {
            if (cardDp) { cardDp.style.borderColor = 'var(--primary-blue)'; cardDp.style.background = '#EFF6FF'; }
            if (transferBox) transferBox.classList.remove('d-none');
            if (methodInput) methodInput.value = 'transfer';
            if (transferAmountLabel) transferAmountLabel.textContent = formatRupiah(dpSubtotal) + ' (DP 50%)';
            if (summaryScheme) summaryScheme.textContent = 'Transfer DP 50%';
            if (summaryNow) summaryNow.textContent = formatRupiah(dpSubtotal);
            if (summaryNowHint) summaryNowHint.textContent = 'Uang Muka 50% untuk mulai produksi';
            if (summaryRemainingRow) summaryRemainingRow.classList.remove('d-none');
            if (summaryRemaining) summaryRemaining.textContent = formatRupiah(sisaSubtotal);
        } else if (type === 'full_100') {
            if (cardLunas) { cardLunas.style.borderColor = '#16A34A'; cardLunas.style.background = '#F0FDF4'; }
            if (transferBox) transferBox.classList.remove('d-none');
            if (methodInput) methodInput.value = 'transfer';
            if (transferAmountLabel) transferAmountLabel.textContent = formatRupiah(totalSubtotal) + ' (Lunas 100%)';
            if (summaryScheme) summaryScheme.textContent = 'Transfer Lunas 100%';
            if (summaryNow) summaryNow.textContent = formatRupiah(totalSubtotal);
            if (summaryNowHint) summaryNowHint.textContent = 'Bayar lunas 100% penuh';
            if (summaryRemainingRow) summaryRemainingRow.classList.add('d-none');
        } else {
            if (cardCash) { cardCash.style.borderColor = '#64748B'; cardCash.style.background = '#F1F5F9'; }
            if (transferBox) transferBox.classList.add('d-none');
            if (methodInput) methodInput.value = 'cash';
            if (summaryScheme) summaryScheme.textContent = 'Tunai di Kasir Toko';
            if (summaryNow) summaryNow.textContent = 'Bayar di Kasir';
            if (summaryNowHint) summaryNowHint.textContent = 'Bayar DP 50% atau lunas di kasir toko';
            if (summaryRemainingRow) summaryRemainingRow.classList.remove('d-none');
            if (summaryRemaining) summaryRemaining.textContent = formatRupiah(totalSubtotal);
        }
    }

    function copyRekening(rek, btn) {
        navigator.clipboard.writeText(rek).then(function() {
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check2"></i> Tersalin!';
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-success');
            setTimeout(() => {
                btn.innerHTML = originalHtml;
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-primary');
            }, 2000);
        });
    }

    function previewPaymentProof(input) {
        const previewContainer = document.getElementById('payment_proof_preview_container');
        const previewImg = document.getElementById('payment_proof_preview');
        const filenameLabel = document.getElementById('payment_proof_filename');

        if (input.files && input.files[0]) {
            const file = input.files[0];
            if (filenameLabel) filenameLabel.textContent = file.name + ' (' + (file.size / 1024).toFixed(0) + ' KB)';
            
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (previewImg) previewImg.src = e.target.result;
                    if (previewContainer) previewContainer.classList.remove('d-none');
                }
                reader.readAsDataURL(file);
            } else {
                if (previewImg) previewImg.src = 'https://placehold.co/180x120/EFF6FF/205CA6?text=Dokumen+PDF';
                if (previewContainer) previewContainer.classList.remove('d-none');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const checkedType = document.querySelector('input[name="payment_type"]:checked');
        if (checkedType) {
            selectPaymentType(checkedType.value);
        } else {
            selectPaymentType('dp_50');
        }
    });
</script>
@endpush
