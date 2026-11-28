@extends('layouts.customer')

@section('title', 'Lacak Pesanan & Riwayat Transaksi - CV Hari Dua Putra')

@section('content')
<div class="container pt-2 pt-md-3 pb-5">
    
    {{-- Breadcrumb Navigation --}}
    <nav class="ecommerce-breadcrumb mb-3 pt-1 pb-1" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Lacak Pesanan</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            
            {{-- Header Title --}}
            <div class="text-center mb-4" style="max-width: 600px; margin: 0 auto;">
                <span class="badge-category mb-2 d-inline-block">TRACKING SYSTEM</span>
                <h1 class="h2 fw-bold text-dark mb-2" style="letter-spacing: -0.02em;">Lacak Progres Pesanan Cetak &amp; Sablon</h1>
                <p class="text-muted small">
                    Pantau tahapan pengerjaan sablon kaos, banner, brosur, atau stiker Anda secara real-time tanpa harus bolak-balik bertanya ke toko.
                </p>
            </div>

            {{-- Main Tracking Card --}}
            <div class="card border-0 shadow-sm p-4 p-md-5 mb-5" style="border-radius: var(--radius-xl); background: #FFFFFF;">
                
                <style>
                    .tracking-search-bar {
                        border: 1.5px solid #CBD5E1 !important;
                        transition: all 0.2s ease;
                        background: #FFFFFF;
                    }
                    .tracking-search-bar:focus-within {
                        border-color: var(--primary-blue) !important;
                        box-shadow: 0 0 0 4px rgba(32, 92, 166, 0.12) !important;
                    }
                    .tracking-search-bar input::placeholder {
                        color: #94A3B8;
                        font-size: 0.92rem;
                    }
                    @media (max-width: 575.98px) {
                        .tracking-search-bar {
                            border-radius: 16px !important;
                            flex-direction: column !important;
                            padding: 0.6rem !important;
                            gap: 0.5rem !important;
                        }
                        .tracking-search-bar input {
                            width: 100% !important;
                        }
                        .tracking-search-bar button {
                            width: 100% !important;
                            border-radius: 12px !important;
                            justify-content: center !important;
                        }
                    }
                </style>

                <form action="{{ route('tracking') }}" method="GET" class="mb-3">
                    <label for="keyword" class="form-label fw-bold text-dark mb-2.5 d-flex align-items-center gap-2" style="font-size: 0.95rem;">
                        <i class="bi bi-upc-scan text-primary"></i>
                        <span>Masukkan Nomor Pesanan atau Nomor WhatsApp Anda</span>
                    </label>
                    <div class="tracking-search-bar d-flex align-items-center p-1.5 rounded-pill shadow-xs">
                        <div class="ps-3 pe-2 text-muted d-none d-sm-block">
                            <i class="bi bi-search fs-5 text-primary"></i>
                        </div>
                        <input type="text" name="keyword" id="keyword" class="form-control border-0 shadow-none px-3 py-2.5 fs-6" placeholder="Contoh: ORD-20261109-001 atau 081234567890" value="{{ $searchQuery ?? '' }}" required autofocus style="background: transparent;">
                        <button type="submit" class="btn btn-primary px-4 py-2.5 rounded-pill fw-semibold d-inline-flex align-items-center gap-2 shadow-sm text-nowrap">
                            <span>Lacak Sekarang</span>
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </form>

                <div class="row g-2 mt-2 pt-3 border-top small text-secondary">
                    <div class="col-md-6 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        <span>Ketik <strong>ORD-xxxx</strong> untuk melihat linimasa 1 pesanan.</span>
                    </div>
                    <div class="col-md-6 d-flex align-items-center gap-2">
                        <i class="bi bi-whatsapp text-success fs-5"></i>
                        <span>Ketik <strong>Nomor WhatsApp</strong> untuk melihat seluruh riwayat order Anda.</span>
                    </div>
                </div>

                {{-- Kontak Admin Info Banner --}}
                <div class="p-3 p-md-3.5 rounded-3 mt-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background: #F0FDF4; border: 1px solid #BBF7D0;">
                    <div class="d-flex align-items-center gap-3 text-dark">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" 
                             style="width: 44px; height: 44px; background: #25D366; color: #FFFFFF; box-shadow: 0 4px 10px rgba(37, 211, 102, 0.25);">
                            <i class="bi bi-whatsapp fs-4"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark" style="font-size: 0.92rem;">
                                Tanya Progres Pesanan via WhatsApp CS
                            </div>
                            <span id="waPromptText" class="text-secondary" style="font-size: 0.8rem;">
                                Nomor order Anda otomatis dicantumkan di pesan WhatsApp untuk mempercepat pengecekan status oleh admin.
                            </span>
                        </div>
                    </div>
                    <a href="https://wa.me/6288269026186?text=Halo%20Admin%20CV%20Hari%20Dua%20Putra,%20saya%20ingin%20mengecek%20status%20pesanan%20saya." 
                       id="waTrackingBtn"
                       target="_blank" 
                       class="btn text-white rounded-pill px-3.5 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-xs" 
                       style="background: #25D366; border: 1px solid #20BA5C;">
                        <i class="bi bi-whatsapp fs-5"></i>
                        <span id="waTrackingBtnLabel">Tanya Pesanan via WA</span>
                    </a>
                </div>

            </div>

            {{-- Riwayat Daftar Pesanan Pelanggan (Jika mencari via No. WhatsApp) --}}
            @if(isset($customerOrders) && count($customerOrders) > 0)
                <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                    <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">
                                <i class="bi bi-clock-history me-2" style="color: var(--primary-blue);"></i>Riwayat Pesanan Pelanggan
                            </h5>
                            <small class="text-muted">
                                Atas Nama: <strong>{{ $customerInfo->name ?? 'Pelanggan' }}</strong> &bull; WA: {{ $customerInfo->whatsapp ?? '-' }}
                            </small>
                        </div>
                        <span class="badge bg-primary px-3 py-2 rounded-pill">
                            {{ count($customerOrders) }} Transaksi Ditemukan
                        </span>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead style="background: #F8FAFC; border-bottom: 1px solid var(--border-color); font-size: 0.8rem; text-transform: uppercase; color: var(--text-muted-color);">
                                    <tr>
                                        <th class="ps-4 py-3">No. Pesanan &amp; Produk</th>
                                        <th class="py-3">Tanggal</th>
                                        <th class="py-3">Status Produksi</th>
                                        <th class="py-3">Total Biaya</th>
                                        <th class="text-end pe-4 py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($customerOrders as $order)
                                        <tr style="border-bottom: 1px solid var(--border-color);">
                                            <td class="ps-4 py-3">
                                                <strong class="text-primary d-block" style="font-size: 0.95rem;">#{{ $order->order_number }}</strong>
                                                <div class="small text-secondary mt-1">
                                                    @foreach($order->orderItems as $item)
                                                        <span class="badge bg-light text-dark border me-1">{{ $item->product->name ?? 'Produk' }} ({{ $item->quantity }} pcs)</span>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td class="py-3 small text-secondary">
                                                {{ $order->created_at->translatedFormat('d M Y') }}<br>
                                                <small class="text-muted">{{ $order->created_at->format('H:i') }} WIB</small>
                                            </td>
                                            <td class="py-3">
                                                @if($order->status === 'selesai')
                                                    <span class="badge bg-success text-white px-2 py-1"><i class="bi bi-patch-check-fill me-1"></i> Selesai</span>
                                                @elseif($order->status === 'dikirim')
                                                    <span class="badge text-white px-2 py-1" style="background-color: #0284c7;"><i class="bi bi-truck me-1"></i> Dikirim</span>
                                                @elseif($order->status === 'siap_diambil')
                                                    <span class="badge bg-success text-white px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i> Siap Diambil</span>
                                                @elseif($order->status === 'finishing')
                                                    <span class="badge text-white px-2 py-1" style="background-color: #7C3AED;"><i class="bi bi-hourglass-split me-1"></i> Finishing &amp; QC</span>
                                                @elseif($order->status === 'proses_sablon')
                                                    <span class="badge text-white px-2 py-1" style="background-color: #EA580C;"><i class="bi bi-arrow-repeat me-1"></i> Proses Sablon</span>
                                                @else
                                                    <span class="badge bg-warning text-dark px-2 py-1"><i class="bi bi-clock-history me-1"></i> Menunggu Desain</span>
                                                @endif
                                                <div>
                                                    @if(($order->payment_method ?? 'transfer') === 'transfer' && is_null($order->payment_confirmed_at))
                                                        <small class="text-warning-emphasis fw-bold" style="font-size: 0.72rem;"><i class="bi bi-hourglass-split me-1 text-danger"></i>Menunggu Konfirmasi Kasir</small>
                                                    @elseif($order->payment_status === 'lunas')
                                                        <small class="text-success fw-semibold" style="font-size: 0.72rem;"><i class="bi bi-check-circle me-1"></i>Lunas</small>
                                                    @elseif($order->payment_status === 'dp')
                                                        <small class="text-warning-emphasis fw-semibold" style="font-size: 0.72rem;"><i class="bi bi-coin me-1"></i>DP (Uang Muka)</small>
                                                    @else
                                                        <small class="text-danger fw-semibold" style="font-size: 0.72rem;"><i class="bi bi-exclamation-circle me-1"></i>Belum Lunas</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-3 fw-bold text-dark">
                                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                            </td>
                                            <td class="text-end pe-4 py-3 text-nowrap">
                                                <a href="https://wa.me/6288269026186?text={{ urlencode('Halo Admin CV Hari Dua Putra, saya ingin menanyakan status pesanan saya dengan No. Pesanan *#' . $order->order_number . '*.') }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-2.5 py-1 me-1 shadow-xs" title="Tanya status pesanan ini langsung via WhatsApp">
                                                    <i class="bi bi-whatsapp me-1"></i>Tanya WA
                                                </a>
                                                <a href="{{ route('tracking.show', $order->order_number) }}" class="btn btn-outline-custom btn-sm">
                                                    <span>Detail Progres</span>
                                                    <i class="bi bi-arrow-right ms-1"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function updateWhatsAppOrderLink(val) {
        const btn = document.getElementById('waTrackingBtn');
        const label = document.getElementById('waTrackingBtnLabel');
        const prompt = document.getElementById('waPromptText');
        if (!btn) return;

        let orderNumber = '';
        const trimmed = (val || '').trim();

        // Cek pola nomor order
        const match = trimmed.match(/ORD[-\s]?([0-9]{8})[-\s]?([0-9]{3,4})/i) || trimmed.match(/([0-9]{8})[-\s]?([0-9]{3,4})/);
        if (match) {
            orderNumber = 'ORD-' + match[1] + '-' + match[2];
        } else if (trimmed.startsWith('ORD-') || trimmed.startsWith('#ORD-')) {
            orderNumber = trimmed.replace('#', '');
        }

        if (!orderNumber) {
            // Cek apakah ada nomor order terakhir di localStorage
            const cachedOrder = localStorage.getItem('cvhdp_last_order');
            if (cachedOrder) {
                orderNumber = cachedOrder;
            }
        }

        if (orderNumber) {
            const text = 'Halo Admin CV Hari Dua Putra, saya ingin menanyakan status pesanan saya dengan No. Pesanan *#' + orderNumber + '*.';
            btn.href = 'https://wa.me/6288269026186?text=' + encodeURIComponent(text);
            if (label) label.textContent = 'Tanya Pesanan #' + orderNumber + ' via WA';
            if (prompt) prompt.innerHTML = 'Nomor order <strong>#' + orderNumber + '</strong> otomatis tercantum di pesan WhatsApp untuk admin.';
        } else {
            const text = 'Halo Admin CV Hari Dua Putra, saya ingin mengecek status pesanan saya.';
            btn.href = 'https://wa.me/6288269026186?text=' + encodeURIComponent(text);
            if (label) label.textContent = 'Tanya Pesanan via WA';
            if (prompt) prompt.textContent = 'Nomor order Anda otomatis dicantumkan di pesan WhatsApp untuk mempercepat pengecekan status oleh admin.';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('keyword');
        if (input) {
            input.addEventListener('input', function() {
                updateWhatsAppOrderLink(this.value);
            });
            updateWhatsAppOrderLink(input.value);
        } else {
            updateWhatsAppOrderLink('');
        }
    });
</script>
@endpush
