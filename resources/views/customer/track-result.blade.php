@extends('layouts.customer')

@section('title', 'Pelacakan Pesanan: #' . $order->order_number)

@section('content')
@php
    $phases = [
        'menunggu_desain' => [
            'step' => 1,
            'title' => 'Menunggu Desain',
            'desc' => 'Desain dalam antrean / persetujuan pelanggan',
            'icon' => 'bi-pencil-square',
            'color' => '#EAB308'
        ],
        'proses_sablon' => [
            'step' => 2,
            'title' => 'Proses Cetak & Sablon',
            'desc' => 'Pengerjaan cetak/sablon sedang diproduksi',
            'icon' => 'bi-gear-wide-connected',
            'color' => '#EA580C'
        ],
        'finishing' => [
            'step' => 3,
            'title' => 'Finishing & QC',
            'desc' => 'Pemotongan, jahit, perapian, & quality control',
            'icon' => 'bi-scissors',
            'color' => '#7C3AED'
        ],
        'siap_diambil' => [
            'step' => 4,
            'title' => 'Siap Diambil',
            'desc' => 'Pesanan siap diambil di toko / dipacking',
            'icon' => 'bi-bag-check-fill',
            'color' => '#10B981'
        ],
        'dikirim' => [
            'step' => 5,
            'title' => 'Sedang Dikirim',
            'desc' => 'Pesanan dalam perjalanan kurir online / ekspedisi',
            'icon' => 'bi-truck',
            'color' => '#0284C7'
        ],
        'selesai' => [
            'step' => 6,
            'title' => 'Selesai / Diterima',
            'desc' => 'Pesanan telah selesai & diterima oleh pelanggan',
            'icon' => 'bi-patch-check-fill',
            'color' => '#16A34A'
        ]
    ];

    $currentStep = $phases[$order->status]['step'] ?? 1;
    $isOrderSelesai = ($order->status === 'selesai');
    $progressPercent = $isOrderSelesai ? 100 : round(($currentStep / 6) * 100);
    $trackPercent = $isOrderSelesai ? 100 : round((($currentStep - 1) / 5) * 100);
@endphp

<div class="container pt-2 pt-md-3 pb-5">
    
    {{-- Breadcrumb Navigation --}}
    <nav class="ecommerce-breadcrumb mb-3 pt-1 pb-1" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('tracking') }}">Lacak Pesanan</a></li>
            <li class="breadcrumb-item active" aria-current="page">#{{ $order->order_number }}</li>
        </ol>
    </nav>

    {{-- Header Action Bar --}}
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: var(--radius-lg); background: #FFFFFF;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('tracking') }}" class="btn btn-outline-custom btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <div>
                    <span class="badge-category mb-1 d-inline-block">STATUS REAL-TIME</span>
                    <h2 class="h4 fw-bold text-dark mb-0" style="letter-spacing: -0.02em;">
                        Pesanan: #{{ $order->order_number }}
                    </h2>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                @if($order->status === 'selesai')
                    <span class="badge bg-success px-3 py-2 text-white fw-bold"><i class="bi bi-patch-check-fill me-1"></i> Selesai / Diterima</span>
                @elseif($order->status === 'dikirim')
                    <span class="badge text-white px-3 py-2 fw-bold" style="background-color: #0284C7;"><i class="bi bi-truck me-1"></i> Sedang Dikirim Online</span>
                @elseif($order->status === 'siap_diambil')
                    <span class="badge bg-success px-3 py-2 text-white fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Siap Diambil</span>
                @elseif($order->status === 'finishing')
                    <span class="badge text-white px-3 py-2 fw-bold" style="background-color: #7C3AED;"><i class="bi bi-hourglass-split me-1"></i> Finishing &amp; QC</span>
                @elseif($order->status === 'proses_sablon')
                    <span class="badge text-white px-3 py-2 fw-bold" style="background-color: #EA580C;"><i class="bi bi-arrow-repeat me-1"></i> Proses Sablon</span>
                @else
                    <span class="badge bg-warning text-dark px-3 py-2 fw-bold"><i class="bi bi-clock-history me-1"></i> Menunggu Desain</span>
                @endif

                @if(($order->payment_method ?? 'transfer') === 'transfer' && is_null($order->payment_confirmed_at))
                    <span class="badge bg-warning text-dark border border-warning-subtle px-3 py-2 fw-bold"><i class="bi bi-hourglass-split me-1 text-danger"></i> MENUNGGU KONFIRMASI KASIR</span>
                @elseif($order->payment_status === 'lunas')
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-bold"><i class="bi bi-check-all me-1"></i> LUNAS</span>
                @elseif($order->payment_status === 'dp')
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 fw-bold"><i class="bi bi-coin me-1"></i> DP (UANG MUKA)</span>
                @else
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 fw-bold"><i class="bi bi-exclamation-circle me-1"></i> BELUM LUNAS</span>
                @endif

                <a href="https://wa.me/6288269026186?text={{ urlencode('Halo Admin CV Hari Dua Putra, saya ingin menanyakan status pesanan saya dengan No. Pesanan *#' . $order->order_number . '*.') }}" target="_blank" class="btn btn-success btn-sm fw-semibold shadow-xs" title="Tanya status pesanan ini langsung via WhatsApp">
                    <i class="bi bi-whatsapp me-1"></i> Tanya via WA
                </a>

                <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-printer me-1"></i> Cetak Invoice
                </button>
            </div>
        </div>
    </div>

    {{-- Modern Connected Production Stepper --}}
    <div class="card border-0 shadow-sm p-4 p-md-5 mb-4" style="border-radius: var(--radius-xl); background: #FFFFFF;">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-2 border-bottom gap-2">
            <div>
                <h5 class="fw-bold text-dark mb-0">
                    <i class="bi bi-diagram-3 me-2" style="color: var(--primary-blue);"></i>Linimasa Fase Pengerjaan Toko
                </h5>
                <small class="text-muted">Pantau progres pengerjaan pesanan Anda secara transparan &amp; terstruktur</small>
            </div>
            <div>
                <span class="badge {{ $isOrderSelesai ? 'bg-success' : 'bg-primary' }} px-3 py-2 rounded-pill fw-semibold" style="font-size: 0.8rem;">
                    <i class="bi {{ $isOrderSelesai ? 'bi-check-circle-fill' : 'bi-arrow-repeat' }} me-1"></i>
                    {{ $isOrderSelesai ? 'Pesanan Selesai 100%' : 'Progres ' . $progressPercent . '% (Tahap ' . $currentStep . ' dari 6)' }}
                </span>
            </div>
        </div>

        {{-- Highlight Status Terkini --}}
        <div class="p-3 p-md-4 rounded-4 mb-4 border" style="background: {{ $isOrderSelesai ? '#F0FDF4; border-color: #BBF7D0 !important;' : '#F8FAFC; border-color: #E2E8F0 !important;' }}">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" 
                         style="width: 48px; height: 48px; background: {{ $isOrderSelesai ? '#10B981' : 'var(--primary-blue)' }}; box-shadow: 0 4px 12px {{ $isOrderSelesai ? 'rgba(16,185,129,0.25)' : 'rgba(32,92,166,0.2)' }};">
                        <i class="bi {{ $isOrderSelesai ? 'bi-patch-check-fill' : ($phases[$order->status]['icon'] ?? 'bi-box-seam') }} fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-bold d-block text-uppercase" style="letter-spacing: 0.05em; font-size: 0.72rem;">Status Pengerjaan Terkini:</span>
                        <h5 class="fw-bold mb-0 {{ $isOrderSelesai ? 'text-success' : 'text-dark' }}" style="font-size: 1.1rem;">
                            {{ $phases[$order->status]['title'] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                        </h5>
                        <span class="text-muted small" style="font-size: 0.8rem;">{{ $phases[$order->status]['desc'] ?? '' }}</span>
                    </div>
                </div>
                <div class="text-md-end w-100 w-md-auto" style="min-width: 220px;">
                    <div class="d-flex justify-content-between small fw-semibold text-secondary mb-1">
                        <span>Total Capaian:</span>
                        <span class="{{ $isOrderSelesai ? 'text-success' : 'text-primary' }} fw-bold">{{ $progressPercent }}%</span>
                    </div>
                    <div class="progress" style="height: 7px; background-color: #E2E8F0; border-radius: 999px;">
                        <div class="progress-bar {{ $isOrderSelesai ? 'bg-success' : 'bg-primary' }}" 
                             role="progressbar" 
                             style="width: {{ $progressPercent }}%; border-radius: 999px; transition: width 0.6s ease;" 
                             aria-valuenow="{{ $progressPercent }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stepper Horizontal untuk Layar Komputer / Desktop --}}
        <div class="d-none d-lg-block position-relative pt-3 pb-2 px-2">
            {{-- Track Line Background --}}
            <div class="position-absolute" style="top: 36px; left: 8.33%; right: 8.33%; height: 4px; background: #E2E8F0; z-index: 1; border-radius: 4px;">
                <div style="height: 100%; width: {{ $trackPercent }}%; background: #10B981; border-radius: 4px; transition: width 0.5s ease;"></div>
            </div>

            {{-- 6 Step Nodes --}}
            <div class="d-flex justify-content-between position-relative" style="z-index: 2;">
                @foreach($phases as $key => $phase)
                    @php
                        $isStepDone = $phase['step'] < $currentStep || ($phase['step'] === 6 && $isOrderSelesai);
                        $isStepCurrent = ($phase['step'] === $currentStep && !$isOrderSelesai);
                        $isStepPending = $phase['step'] > $currentStep;
                    @endphp
                    <div class="text-center" style="flex: 1; max-width: 16.666%; padding: 0 6px;">
                        {{-- Circle Node --}}
                        <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center text-white mb-3" 
                             style="width: 44px; height: 44px; font-size: 1.05rem; transition: all 0.3s ease; border: 3px solid #FFFFFF;
                                    @if($isStepDone)
                                        background: #10B981; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
                                    @elseif($isStepCurrent)
                                        background: var(--primary-blue); box-shadow: 0 0 0 5px rgba(32, 92, 166, 0.18), 0 4px 12px rgba(32, 92, 166, 0.25);
                                    @else
                                        background: #FFFFFF; border: 2px solid #CBD5E1; color: #94A3B8;
                                    @endif">
                            @if($isStepDone)
                                <i class="bi bi-check-lg fw-bold" style="font-size: 1.25rem;"></i>
                            @elseif($isStepCurrent)
                                <i class="bi {{ $phase['icon'] }}"></i>
                            @else
                                <span class="fw-bold" style="font-size: 0.95rem; color: #94A3B8;">{{ $phase['step'] }}</span>
                            @endif
                        </div>

                        {{-- Step Pill Tag --}}
                        @if($isStepDone && $key === 'selesai')
                            <span class="badge bg-success text-white px-2 py-0.5 rounded-pill fw-bold mb-1 shadow-sm" style="font-size: 0.68rem;">
                                <i class="bi bi-patch-check-fill me-0.5"></i>SELESAI
                            </span>
                        @elseif($isStepDone)
                            <span class="badge bg-success-subtle text-success px-2 py-0.5 rounded-pill fw-semibold mb-1" style="font-size: 0.68rem;">
                                <i class="bi bi-check-lg me-0.5"></i>SELESAI
                            </span>
                        @elseif($isStepCurrent)
                            <span class="badge bg-primary text-white px-2 py-0.5 rounded-pill fw-bold mb-1 shadow-sm" style="font-size: 0.68rem;">
                                <i class="bi bi-arrow-repeat me-0.5"></i>DIPROSES
                            </span>
                        @else
                            <span class="badge bg-light text-muted border px-2 py-0.5 rounded-pill mb-1" style="font-size: 0.68rem;">
                                TAHAP {{ $phase['step'] }}
                            </span>
                        @endif

                        {{-- Step Title --}}
                        <div class="fw-bold mt-1 mb-1 {{ ($isStepDone || $isStepCurrent) ? 'text-dark' : 'text-muted' }}" style="font-size: 0.85rem; line-height: 1.25;">
                            {{ $phase['title'] }}
                        </div>

                        {{-- Step Description --}}
                        <p class="text-muted small mb-0 px-1" style="font-size: 0.72rem; line-height: 1.35;">
                            {{ $phase['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Stepper Vertikal untuk Layar Mobile / Tablet --}}
        <div class="d-block d-lg-none mt-2">
            <div class="position-relative ps-4" style="border-left: 3px solid #E2E8F0; margin-left: 14px;">
                @foreach($phases as $key => $phase)
                    @php
                        $isStepDone = $phase['step'] < $currentStep || ($phase['step'] === 6 && $isOrderSelesai);
                        $isStepCurrent = ($phase['step'] === $currentStep && !$isOrderSelesai);
                        $isStepPending = $phase['step'] > $currentStep;
                    @endphp
                    <div class="position-relative mb-3 pb-1">
                        {{-- Dot Marker --}}
                        <div class="position-absolute rounded-circle d-flex align-items-center justify-content-center text-white" 
                             style="width: 28px; height: 28px; left: -30px; top: -2px; border: 3px solid #FFFFFF;
                                    @if($isStepDone)
                                        background: #10B981; box-shadow: 0 2px 6px rgba(16,185,129,0.3);
                                    @elseif($isStepCurrent)
                                        background: var(--primary-blue); box-shadow: 0 0 0 3px rgba(32,92,166,0.2);
                                    @else
                                        background: #CBD5E1; color: #64748B;
                                    @endif">
                            @if($isStepDone)
                                <i class="bi bi-check-lg" style="font-size: 0.85rem;"></i>
                            @elseif($isStepCurrent)
                                <i class="bi {{ $phase['icon'] }}" style="font-size: 0.8rem;"></i>
                            @else
                                <span style="font-size: 0.72rem; color: #475569; font-weight: 700;">{{ $phase['step'] }}</span>
                            @endif
                        </div>

                        {{-- Step Content Box --}}
                        <div class="p-3 rounded-3 border" style="background: {{ $isStepCurrent ? '#EFF6FF' : ($isStepDone ? '#F8FAFC' : '#FFFFFF') }}; border-color: {{ $isStepCurrent ? '#93C5FD' : '#E2E8F0' }} !important;">
                            <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                                <h6 class="fw-bold mb-0 {{ ($isStepDone || $isStepCurrent) ? 'text-dark' : 'text-muted' }}" style="font-size: 0.88rem;">
                                   {{ $phase['title'] }}
                                </h6>
                                @if($isStepDone && $key === 'selesai')
                                    <span class="badge bg-success text-white px-2 py-0.5 rounded-pill" style="font-size: 0.65rem;">SELESAI</span>
                                @elseif($isStepDone)
                                    <span class="badge bg-success-subtle text-success px-2 py-0.5 rounded-pill fw-semibold" style="font-size: 0.65rem;">SELESAI</span>
                                @elseif($isStepCurrent)
                                    <span class="badge bg-primary text-white px-2 py-0.5 rounded-pill fw-bold" style="font-size: 0.65rem;">DIPROSES</span>
                                @else
                                    <span class="badge bg-light text-muted border px-2 py-0.5 rounded-pill" style="font-size: 0.65rem;">TAHAP {{ $phase['step'] }}</span>
                                @endif
                            </div>
                            <p class="text-muted small mb-0" style="font-size: 0.76rem; line-height: 1.35;">{{ $phase['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Detail Pesanan & Riwayat Audit Log (2 Kolom) --}}
    <div class="row g-4">
        
        {{-- Kolom Kiri: Rincian Produk & Pemesan --}}
        <div class="col-lg-7">
            {{-- Data Pelanggan & Pengiriman --}}
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom" style="font-size: 1.05rem;">
                    <i class="bi bi-person-check me-2" style="color: var(--primary-blue);"></i>Informasi Pemesan
                </h5>
                <div class="row g-3 small">
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Nama Lengkap:</span>
                        <strong class="text-dark fs-6">{{ $order->customer->name ?? '-' }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Nomor WhatsApp:</span>
                        <a href="https://wa.me/{{ $order->customer->whatsapp }}" target="_blank" class="fw-bold text-success text-decoration-none">
                            <i class="bi bi-whatsapp me-1"></i>{{ $order->customer->whatsapp ?? '-' }}
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Alamat Pengiriman / Pengambilan:</span>
                        <span class="text-dark">{{ $order->customer->address ?? 'Ambil langsung di toko CV Hari Dua Putra' }}</span>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Metode & Skema Pembayaran:</span>
                        <strong class="text-dark">
                            @if(($order->payment_method ?? 'transfer') === 'cash')
                                <i class="bi bi-cash-stack text-success me-1"></i>Tunai / Cash (Kasir Toko)
                            @else
                                <i class="bi bi-bank text-primary me-1"></i>Transfer Bank Jatim ({{ $order->payment_type_label ?? 'DP 50%' }})
                            @endif
                        </strong>
                        <div class="mt-1 d-flex flex-wrap gap-1 align-items-center">
                            @if(($order->payment_method ?? 'transfer') === 'transfer' && is_null($order->payment_confirmed_at))
                                <span class="badge bg-warning text-dark border border-warning" style="font-size: 0.72rem;">
                                    <i class="bi bi-hourglass-split text-danger me-1"></i>MENUNGGU KONFIRMASI KASIR
                                </span>
                            @elseif($order->payment_status === 'lunas')
                                <span class="badge bg-success" style="font-size: 0.72rem;">LUNAS</span>
                                @if(($order->payment_method ?? 'transfer') === 'transfer')
                                    <span class="badge bg-success-subtle text-success border" style="font-size: 0.70rem;"><i class="bi bi-shield-check me-0.5"></i>Dikonfirmasi Kasir</span>
                                @endif
                            @elseif($order->payment_status === 'dp')
                                <span class="badge bg-warning text-dark" style="font-size: 0.72rem;">DP (UANG MUKA)</span>
                                @if(($order->payment_method ?? 'transfer') === 'transfer')
                                    <span class="badge bg-success-subtle text-success border" style="font-size: 0.70rem;"><i class="bi bi-shield-check me-0.5"></i>Dikonfirmasi Kasir</span>
                                @endif
                            @else
                                <span class="badge bg-danger" style="font-size: 0.72rem;">BELUM LUNAS</span>
                            @endif
                            @if(!empty($order->payment_proof))
                                <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="badge bg-primary-subtle text-primary border text-decoration-none" style="font-size: 0.72rem;">
                                    <i class="bi bi-paperclip me-1"></i>Bukti Transfer Terlampir
                                </a>
                            @endif
                        </div>

                        {{-- Info Verifikasi Kasir & Form Upload Susulan Bukti Transfer --}}
                        @if(($order->payment_method ?? 'transfer') === 'transfer' && is_null($order->payment_confirmed_at))
                            <div class="alert alert-warning border border-warning-subtle small mt-2 p-2.5 rounded-3 mb-0" style="font-size: 0.78rem;">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="bi bi-info-circle-fill text-warning fs-6"></i>
                                    <div>
                                        <strong class="d-block text-dark">Pembayaran Transfer Sedang Diverifikasi Kasir</strong>
                                        <span class="text-secondary">Sesuai alur toko, pesanan akan langsung masuk ke tahap <strong>Proses Sablon/Cetak</strong> segera setelah kasir memverifikasi transfer bank Anda.</span>
                                    </div>
                                </div>
                                @if(empty($order->payment_proof))
                                    <div class="mt-2 pt-2 border-top">
                                        <form action="{{ route('tracking.upload-proof', $order->order_number) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <label class="form-label fw-bold text-dark mb-1" style="font-size: 0.75rem;">Unggah Bukti Transfer Sekarang:</label>
                                            <div class="input-group input-group-sm">
                                                <input type="file" name="payment_proof" class="form-control" accept="image/*,.pdf" required>
                                                <button class="btn btn-primary" type="submit"><i class="bi bi-upload me-1"></i>Kirim</button>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Daftar Item Pesanan --}}
            <div class="card border-0 shadow-sm p-4" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom" style="font-size: 1.05rem;">
                    <i class="bi bi-box-seam me-2" style="color: var(--primary-blue);"></i>Rincian Item yang Dipesan
                </h5>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead style="background: #F8FAFC; font-size: 0.8rem; text-transform: uppercase; color: var(--text-muted-color);">
                            <tr>
                                <th class="py-2">Produk</th>
                                <th class="py-2 text-center">Qty</th>
                                <th class="py-2 text-end">Harga</th>
                                <th class="py-2 text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td class="py-3">
                                        <strong class="text-dark d-block" style="font-size: 0.9rem;">{{ $item->product->name ?? 'Produk Cetak' }}</strong>
                                        @if(!empty($item->specification))
                                            <div class="small text-muted" style="font-size: 0.78rem;">
                                                <strong>Spek:</strong> {{ $item->specification }}
                                            </div>
                                        @endif
                                        @if(!empty($item->design_file))
                                            <div class="small text-success mt-1" style="font-size: 0.78rem;">
                                                <i class="bi bi-paperclip me-1"></i>File Desain: 
                                                <a href="{{ asset('storage/' . $item->design_file) }}" target="_blank" class="fw-semibold text-primary text-decoration-none">(Lihat File)</a>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center py-3 fw-semibold">{{ $item->quantity }}</td>
                                    <td class="text-end py-3 small text-secondary">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-end py-3 fw-bold text-dark">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-top">
                            <tr>
                                <td colspan="3" class="text-end fw-bold py-2">Total Nilai Pesanan:</td>
                                <td class="text-end fw-bold text-primary py-2 fs-5">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            </tr>
                            @if($order->dp_amount > 0)
                            <tr class="table-light">
                                <td colspan="3" class="text-end py-1 text-muted small">
                                    {{ $order->payment_type === 'dp_50' ? 'Uang Muka (DP 50% Ditransfer):' : 'Nominal Ditransfer:' }}
                                </td>
                                <td class="text-end fw-bold text-success py-1">Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            @if($order->remaining_amount > 0)
                            <tr class="table-light">
                                <td colspan="3" class="text-end py-1 text-muted small">Sisa Pelunasan (Saat Pesanan Selesai):</td>
                                <td class="text-end fw-bold text-danger py-1">Rp {{ number_format($order->remaining_amount, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Riwayat Status & Catatan Operator --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom" style="font-size: 1.05rem;">
                    <i class="bi bi-clock-history me-2" style="color: var(--primary-blue);"></i>Log Riwayat Pengerjaan
                </h5>

                <div class="position-relative ps-3" style="border-left: 2px solid var(--border-color); margin-left: 10px;">
                    @forelse($order->statusHistories()->latest()->get() as $history)
                        <div class="position-relative mb-4 ps-3">
                            {{-- Dot Indicator --}}
                            <div class="position-absolute rounded-circle" style="width: 12px; height: 12px; background: var(--primary-blue); left: -22px; top: 4px; border: 2px solid #FFFFFF;"></div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-primary-subtle text-primary border" style="font-size: 0.72rem;">
                                    {{ ucfirst(str_replace('_', ' ', $history->status)) }}
                                </span>
                                <small class="text-muted" style="font-size: 0.72rem;">
                                    {{ $history->created_at->translatedFormat('d M Y, H:i') }} WIB
                                </small>
                            </div>
                            <p class="text-secondary small mb-0 leading-relaxed" style="font-size: 0.8rem;">
                                {{ $history->note ?? 'Status pesanan berhasil diperbarui.' }}
                            </p>
                        </div>
                    @empty
                        <p class="text-muted small">Belum ada catatan riwayat status.</p>
                    @endforelse
                </div>
            </div>

            {{-- WhatsApp Help Card --}}
            <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: var(--radius-lg); background: #F0FDF4; border: 1px solid #BBF7D0 !important;">
                <div class="rounded-circle mx-auto p-2 mb-2 d-flex align-items-center justify-content-center bg-success text-white shadow-xs" style="width: 48px; height: 48px;">
                    <i class="bi bi-whatsapp fs-4"></i>
                </div>
                <h6 class="fw-bold text-dark mb-1">Ada Pertanyaan Mengenai Pesanan Ini?</h6>
                <p class="text-muted small mb-3">
                    Nomor pesanan <strong>#{{ $order->order_number }}</strong> otomatis tercantum dalam pesan WhatsApp saat Anda mengklik tombol di bawah.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="https://wa.me/6288269026186?text={{ urlencode('Halo Admin CV Hari Dua Putra, saya ingin menanyakan perkembangan pesanan dengan No. Pesanan *#' . $order->order_number . '*.') }}" target="_blank" class="btn btn-success fw-bold rounded-pill px-4 py-2 shadow-xs">
                        <i class="bi bi-whatsapp me-1"></i> Tanya Admin via WhatsApp
                    </a>
                    <button type="button" class="btn btn-outline-success rounded-pill px-3.5 py-2 fw-semibold" onclick="copyWaText()">
                        <i class="bi bi-clipboard-check me-1"></i> <span id="copyWaBtnLabel">Salin Format Pesan WA</span>
                    </button>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    // Simpan nomor order ke localStorage browser agar otomatis terpakai di seluruh tombol WA
    localStorage.setItem('cvhdp_last_order', '{{ $order->order_number }}');

    function copyWaText() {
        const text = 'Halo Admin CV Hari Dua Putra, saya ingin menanyakan perkembangan pesanan dengan No. Pesanan *#{{ $order->order_number }}*.';
        navigator.clipboard.writeText(text).then(function() {
            const label = document.getElementById('copyWaBtnLabel');
            if (label) {
                label.textContent = 'Format Pesan Tersalin!';
                setTimeout(() => { label.textContent = 'Salin Format Pesan WA'; }, 2500);
            }
        });
    }
</script>
@endpush
