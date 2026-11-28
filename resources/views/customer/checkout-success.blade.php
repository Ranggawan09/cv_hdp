@extends('layouts.customer')

@section('title', 'Pesanan Berhasil Dibuat #' . $order->order_number)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            
            <div class="card border-0 shadow-lg text-center p-4 p-md-5 position-relative overflow-hidden" style="border-radius: var(--radius-xl); background: #FFFFFF;">
                
                {{-- Top Glow Accent --}}
                <div class="position-absolute top-0 start-0 end-0" style="height: 6px; background: linear-gradient(90deg, #10B981, #059669);"></div>

                {{-- Success Icon --}}
                <div class="rounded-circle mx-auto p-3 mb-3 d-flex align-items-center justify-content-center" style="width: 76px; height: 76px; background: rgba(16, 185, 129, 0.12); color: #10B981;">
                    <i class="bi bi-check-circle-fill display-5"></i>
                </div>

                <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill fw-bold mb-2 mx-auto" style="font-size: 0.75rem;">
                    PESANAN BERHASIL TERCATAT
                </span>
                
                <h2 class="h3 fw-bold text-dark mb-2" style="letter-spacing: -0.02em;">
                    Terima Kasih, {{ $order->customer->name }}!
                </h2>
                
                <p class="text-secondary small mb-4" style="max-width: 520px; margin: 0 auto;">
                    Pesanan cetak &amp; sablon Anda telah resmi diterima oleh sistem <strong>CV Hari Dua Putra</strong> dan segera ditinjau oleh tim produksi kami.
                </p>

                {{-- Nomor Pesanan Card with Copy Button --}}
                <div class="p-4 rounded-4 mb-4 text-center border" style="background: #F8FAFC; border-color: var(--border-color) !important;">
                    <span class="small text-muted d-block text-uppercase fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                        Nomor Pesanan Unik Anda
                    </span>
                    <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                        <h3 class="fw-bold mb-0 text-primary" id="orderNumberText" style="letter-spacing: 0.02em;">
                            #{{ $order->order_number }}
                        </h3>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1" onclick="copyOrderNumber()" title="Salin Nomor Pesanan" style="font-size: 0.75rem;">
                            <i class="bi bi-clipboard me-1"></i> <span id="copyBtnText">Salin</span>
                        </button>
                    </div>
                    <small class="text-muted" style="font-size: 0.78rem;">
                        Simpan nomor ini untuk melacak perkembangan pengerjaan secara mandiri kapan saja.
                    </small>
                </div>

                {{-- WhatsApp Notification Alert Card --}}
                <div class="p-3 rounded-3 text-start mb-4 border d-flex align-items-start gap-3" style="background: #F0FDF4; border-color: #BBF7D0 !important;">
                    <div class="rounded-circle p-2 bg-success text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;">
                        <i class="bi bi-whatsapp fs-5"></i>
                    </div>
                    <div class="small">
                        <strong class="text-success d-block mb-1">Notifikasi WhatsApp Otomatis:</strong>
                        <span class="text-secondary leading-relaxed">
                            Konfirmasi rincian pesanan dan tautan pelacakan real-time telah dikirimkan ke nomor <strong>{{ $order->customer->whatsapp }}</strong>. Anda juga akan menerima notifikasi setiap kali ada kemajuan proses produksi.
                        </span>
                    </div>
                </div>

                {{-- Rincian Singkat Tagihan --}}
                <div class="p-3 rounded-3 mb-4 text-start border bg-light">
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Total Nilai Pesanan:</span>
                        <strong class="text-primary fs-6">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Metode Pembayaran:</span>
                        <span class="fw-semibold text-dark">
                            @if(($order->payment_method ?? 'transfer') === 'cash')
                                <i class="bi bi-cash-stack text-success me-1"></i>Tunai / Cash (Kasir Toko)
                            @else
                                <i class="bi bi-bank text-primary me-1"></i>Transfer Bank Jatim
                            @endif
                        </span>
                    </div>
                    @if(($order->payment_method ?? 'transfer') === 'transfer')
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Rekening Resmi Toko:</span>
                        <span class="fw-bold text-dark">Bank Jatim 0112837299 (a.n. CV HARI DUA PUTRA)</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Skema Pembayaran:</span>
                        <span class="badge bg-primary-subtle text-primary border fw-semibold">
                            {{ $order->payment_type_label ?? 'Transfer Bank' }}
                        </span>
                    </div>
                    @if($order->dp_amount > 0)
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">{{ $order->payment_type === 'dp_50' ? 'Uang Muka (DP 50% Ditransfer):' : 'Nominal Ditransfer:' }}</span>
                        <strong class="text-success">Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</strong>
                    </div>
                    @endif
                    @if($order->remaining_amount > 0)
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Sisa Pelunasan (Saat Pesanan Selesai):</span>
                        <strong class="text-danger">Rp {{ number_format($order->remaining_amount, 0, ',', '.') }}</strong>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Status Pembayaran:</span>
                        @if($order->payment_status === 'lunas')
                            <span class="badge bg-success">LUNAS</span>
                        @elseif($order->payment_status === 'dp')
                            <span class="badge bg-warning text-dark">DP (UANG MUKA)</span>
                        @else
                            <span class="badge bg-danger">BELUM LUNAS</span>
                        @endif
                    </div>
                    @if(!empty($order->payment_proof))
                    <div class="d-flex justify-content-between align-items-center mb-2 small pt-2 border-top">
                        <span class="text-muted"><i class="bi bi-paperclip me-1"></i>Bukti Transfer:</span>
                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="fw-semibold text-primary text-decoration-none">
                            <i class="bi bi-eye me-1"></i>Lihat Bukti Transfer
                        </a>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between small pt-2 border-top">
                        <span class="text-muted">Fase Produksi Awal:</span>
                        <span class="badge bg-primary">Menunggu Konfirmasi Desain</span>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <a href="{{ route('tracking.show', $order->order_number) }}" class="btn btn-primary-custom px-4 py-2 fw-semibold">
                        <i class="bi bi-geo-alt-fill me-1"></i> Lacak Status Pesanan
                    </a>
                    <a href="https://wa.me/6288269026186?text=Halo%20Admin%20CV%20Hari%20Dua%20Putra,%20saya%20sudah%20membuat%20pesanan%20dengan%20No.%20Pesanan%20*#{{ $order->order_number }}*." target="_blank" class="btn btn-outline-success px-4 py-2 fw-semibold">
                        <i class="bi bi-whatsapp me-1"></i> Chat Admin Toko
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-custom px-4 py-2">
                        Kembali ke Beranda
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Simpan nomor order ke localStorage agar otomatis tercantum di WhatsApp saat pelanggan menghubungi CS
    localStorage.setItem('cvhdp_last_order', '{{ $order->order_number }}');

    function copyOrderNumber() {
        const text = '{{ $order->order_number }}';
        navigator.clipboard.writeText(text).then(function() {
            const btnText = document.getElementById('copyBtnText');
            btnText.innerText = 'Tersalin!';
            setTimeout(() => {
                btnText.innerText = 'Salin';
            }, 2500);
        });
    }
</script>
@endpush
