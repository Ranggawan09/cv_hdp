@extends('layouts.app')

@section('title', 'Manajemen Pesanan Masuk & Status Produksi')

@section('content')
<style>
    .order-row-hover:hover {
        background-color: #f8fafc;
    }
    .status-badge-lg {
        font-size: 0.76rem;
        font-weight: 600;
        padding: 0.3rem 0.6rem;
        border-radius: 50rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        white-space: nowrap;
    }
    .table-order-th th {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-weight: 700;
        color: #475569;
        background-color: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
        vertical-align: middle;
        padding-top: 0.85rem;
        padding-bottom: 0.85rem;
        white-space: nowrap;
    }
    .table-order-th td {
        font-size: 0.85rem;
        vertical-align: top;
        padding-top: 0.85rem;
        padding-bottom: 0.85rem;
    }
    .phase-pill {
        font-size: 0.8rem;
        padding: 0.3rem 0.75rem;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .progress-mini {
        height: 4px;
        border-radius: 999px;
        background-color: #E2E8F0;
        overflow: hidden;
    }
</style>

{{-- Header Halaman --}}
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">
                        <i class="bi bi-house-door me-1"></i>Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">
                    Kelola Pesanan Masuk
                </li>
            </ol>
        </nav>
        <h4 class="fw-bold mb-1 text-dark">Manajemen Pesanan & Fase Produksi</h4>
        <small class="text-muted">Pantau antrean order secara detail, rincian item, perbarui status pengerjaan, dan kirim notifikasi WhatsApp otomatis</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.orders.create') }}" class="btn btn-primary fw-semibold shadow-sm d-inline-flex align-items-center gap-1.5 px-3 py-2 rounded-3">
            <i class="bi bi-plus-lg"></i>
            <span>Buat Pesanan Baru</span>
        </a>
    </div>
</div>

{{-- Banner Info Integrasi WhatsApp Gateway --}}
<div class="alert alert-info border-0 shadow-sm d-flex align-items-start mb-4 rounded-3 p-3" style="background: #EFF6FF; border-left: 4px solid var(--primary-blue) !important;">
    <div class="rounded-circle bg-white text-success p-2 d-flex align-items-center justify-content-center me-3 flex-shrink-0 shadow-xs" style="width: 40px; height: 40px;">
        <i class="bi bi-whatsapp fs-5"></i>
    </div>
    <div class="small flex-grow-1">
        <strong class="text-primary d-block mb-0.5">Otomatisasi Notifikasi WhatsApp API Pelanggan:</strong>
        <span class="text-secondary leading-relaxed">
            Klik tombol <strong><i class="bi bi-whatsapp text-success me-0.5"></i>Update & WA</strong> pada baris pesanan untuk memperbarui fase produksi (*Menunggu Desain &rarr; Proses Sablon &rarr; Finishing &rarr; Siap Diambil*). Sistem secara instan mengirimkan pesan konfirmasi perkembangan pengerjaan ke nomor WhatsApp pelanggan.
        </span>
    </div>
</div>

{{-- Filter Status Fase Produksi, Filter Tanggal & Form Pencarian Cepat --}}
<div class="card border-0 shadow-sm rounded-4 mb-3 bg-white">
    <div class="card-body p-3">
        {{-- Baris Filter Presets Tanggal Cepat --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-2 mb-3 border-bottom">
            <div class="d-flex flex-wrap gap-1.5 align-items-center">
                <span class="small fw-bold text-muted text-uppercase me-1" style="font-size: 0.75rem; letter-spacing: 0.04em;">
                    <i class="bi bi-calendar-event text-primary me-1"></i>Periode Tanggal:
                </span>
                <a href="{{ route('admin.orders.index', array_merge(request()->except(['preset', 'start_date', 'end_date', 'day', 'year', 'month', 'page']), ['preset' => 'hari_ini'])) }}" 
                   class="btn phase-pill rounded-pill {{ ($preset === 'hari_ini') ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-sun me-1"></i>Hari Ini
                </a>
                <a href="{{ route('admin.orders.index', array_merge(request()->except(['preset', 'start_date', 'end_date', 'day', 'year', 'month', 'page']), ['preset' => 'kemarin'])) }}" 
                   class="btn phase-pill rounded-pill {{ ($preset === 'kemarin') ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-clock-history me-1"></i>Kemarin
                </a>
                <a href="{{ route('admin.orders.index', array_merge(request()->except(['preset', 'start_date', 'end_date', 'day', 'year', 'month', 'page']), ['preset' => '7_hari'])) }}" 
                   class="btn phase-pill rounded-pill {{ ($preset === '7_hari') ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-calendar-week me-1"></i>7 Hari
                </a>
                <a href="{{ route('admin.orders.index', array_merge(request()->except(['preset', 'start_date', 'end_date', 'day', 'year', 'month', 'page']), ['preset' => 'bulan_ini'])) }}" 
                   class="btn phase-pill rounded-pill {{ ($preset === 'bulan_ini') ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-calendar-month me-1"></i>Bulan Ini
                </a>
                <a href="{{ route('admin.orders.index', array_merge(request()->except(['preset', 'start_date', 'end_date', 'day', 'year', 'month', 'page']), ['preset' => 'bulan_lalu'])) }}" 
                   class="btn phase-pill rounded-pill {{ ($preset === 'bulan_lalu') ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-calendar-check me-1"></i>Bulan Lalu
                </a>
                <a href="{{ route('admin.orders.index', array_merge(request()->except(['preset', 'start_date', 'end_date', 'day', 'year', 'month', 'page']), ['preset' => 'tahun_ini'])) }}" 
                   class="btn phase-pill rounded-pill {{ ($preset === 'tahun_ini') ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-calendar-range me-1"></i>Tahun Ini
                </a>
                <a href="{{ route('admin.orders.index', request()->except(['preset', 'start_date', 'end_date', 'day', 'year', 'month', 'page'])) }}" 
                   class="btn phase-pill rounded-pill {{ empty($startDate) && empty($endDate) && empty($preset) && empty($day) && empty($year) && empty($month) ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-archive me-1"></i>Semua Tanggal
                </a>
            </div>

            <div>
                @if(!empty($day))
                    <span class="badge bg-primary text-white px-3 py-1.5 rounded-pill small">
                        <i class="bi bi-calendar-day me-1"></i>
                        Filter Hari: {{ \Carbon\Carbon::parse($day)->translatedFormat('l, d F Y') }}
                    </span>
                @elseif(!empty($year) && !empty($month))
                    @php
                        $monthName = \Carbon\Carbon::createFromDate((int)$year, (int)$month, 1)->translatedFormat('F');
                    @endphp
                    <span class="badge bg-primary text-white px-3 py-1.5 rounded-pill small">
                        <i class="bi bi-calendar-month me-1"></i>
                        Filter Bulan: {{ $monthName }} {{ $year }}
                    </span>
                @elseif(!empty($year) && empty($month))
                    <span class="badge bg-primary text-white px-3 py-1.5 rounded-pill small">
                        <i class="bi bi-calendar-range me-1"></i>
                        Filter Tahun: {{ $year }}
                    </span>
                @elseif($startDate && $endDate)
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 rounded-pill small">
                        <i class="bi bi-calendar-check me-1"></i>
                        {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} &mdash; {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
                    </span>
                @elseif($startDate)
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 rounded-pill small">
                        <i class="bi bi-calendar-check me-1"></i>
                        Mulai: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }}
                    </span>
                @else
                    <span class="badge bg-light text-secondary border px-3 py-1.5 rounded-pill small">
                        <i class="bi bi-calendar-week me-1"></i>Seluruh Riwayat Tanggal
                    </span>
                @endif
            </div>
        </div>

        {{-- Baris Filter Tabs Fase Produksi --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-2 mb-3 border-bottom">
            <div class="d-flex flex-wrap gap-1.5 align-items-center">
                <span class="small fw-bold text-muted text-uppercase me-1" style="font-size: 0.75rem; letter-spacing: 0.04em;">
                    <i class="bi bi-funnel-fill text-primary me-1"></i>Filter Fase:
                </span>
                <a href="{{ route('admin.orders.index', request()->except(['status', 'page'])) }}" 
                   class="btn phase-pill rounded-pill {{ empty(request('status')) ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    Semua <span class="badge bg-white bg-opacity-25 ms-1">{{ $counts['all'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.orders.index', array_merge(request()->except(['status', 'page']), ['status' => 'menunggu_desain'])) }}" 
                   class="btn phase-pill rounded-pill {{ request('status') === 'menunggu_desain' ? 'btn-warning text-dark shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-clock me-1"></i>Menunggu Desain <span class="badge {{ request('status') === 'menunggu_desain' ? 'bg-dark text-white' : 'bg-light text-dark border' }} ms-1">{{ $counts['menunggu_desain'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.orders.index', array_merge(request()->except(['status', 'page']), ['status' => 'proses_sablon'])) }}" 
                   class="btn phase-pill rounded-pill {{ request('status') === 'proses_sablon' ? 'text-white shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}" 
                   style="{{ request('status') === 'proses_sablon' ? 'background-color: #f97316; border-color: #f97316;' : '' }}">
                    <i class="bi bi-paint-bucket me-1"></i>Proses Sablon <span class="badge bg-white {{ request('status') === 'proses_sablon' ? 'text-dark' : 'text-secondary border' }} ms-1">{{ $counts['proses_sablon'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.orders.index', array_merge(request()->except(['status', 'page']), ['status' => 'finishing'])) }}" 
                   class="btn phase-pill rounded-pill {{ request('status') === 'finishing' ? 'text-white shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}" 
                   style="{{ request('status') === 'finishing' ? 'background-color: #db2777; border-color: #db2777;' : '' }}">
                    <i class="bi bi-stars me-1"></i>Finishing <span class="badge bg-white {{ request('status') === 'finishing' ? 'text-dark' : 'text-secondary border' }} ms-1">{{ $counts['finishing'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.orders.index', array_merge(request()->except(['status', 'page']), ['status' => 'siap_diambil'])) }}" 
                   class="btn phase-pill rounded-pill {{ request('status') === 'siap_diambil' ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-bag-check-fill me-1"></i>Siap Diambil <span class="badge bg-white text-dark ms-1">{{ $counts['siap_diambil'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.orders.index', array_merge(request()->except(['status', 'page']), ['status' => 'dikirim'])) }}" 
                   class="btn phase-pill rounded-pill {{ request('status') === 'dikirim' ? 'text-white shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}" 
                   style="{{ request('status') === 'dikirim' ? 'background-color: #0284c7; border-color: #0284c7;' : '' }}">
                    <i class="bi bi-truck me-1"></i>Dikirim <span class="badge bg-white {{ request('status') === 'dikirim' ? 'text-dark' : 'text-secondary border' }} ms-1">{{ $counts['dikirim'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.orders.index', array_merge(request()->except(['status', 'page']), ['status' => 'selesai'])) }}" 
                   class="btn phase-pill rounded-pill {{ request('status') === 'selesai' ? 'btn-success shadow-sm fw-bold text-white' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-check-all me-1"></i>Selesai <span class="badge bg-white text-success ms-1">{{ $counts['selesai'] ?? 0 }}</span>
                </a>
            </div>

            @if(request('status') || request('payment_status') || request('q') || $startDate || $endDate || $preset)
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Semua Filter
                </a>
            @endif
        </div>

        {{-- Form Filter Detail: Tahun, Bulan, Hari, Rentang Tanggal, Status Bayar, Cara Bayar & Pencarian --}}
        <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-2 align-items-end">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            {{-- 1. Filter Tahun --}}
            <div class="col-lg-2 col-md-3">
                <label for="order_year" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-calendar-range me-1 text-primary"></i>Pilih Tahun
                </label>
                <select name="year" id="order_year" class="form-select form-select-sm">
                    <option value="">Semua Tahun</option>
                    @foreach($availableYears ?? [Carbon\Carbon::now()->year, Carbon\Carbon::now()->year - 1] as $yr)
                        <option value="{{ $yr }}" {{ (string)($year ?? '') === (string)$yr ? 'selected' : '' }}>
                            Tahun {{ $yr }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 2. Filter Bulan --}}
            <div class="col-lg-2 col-md-3">
                <label for="order_month" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-calendar-month me-1 text-primary"></i>Pilih Bulan
                </label>
                <select name="month" id="order_month" class="form-select form-select-sm">
                    <option value="">Semua Bulan</option>
                    @php
                        $monthsList = [
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                        ];
                    @endphp
                    @foreach($monthsList as $num => $namaBulan)
                        <option value="{{ $num }}" {{ (int)($month ?? 0) === $num ? 'selected' : '' }}>
                            {{ sprintf('%02d', $num) }} - {{ $namaBulan }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 3. Filter Hari / Tanggal Spesifik --}}
            <div class="col-lg-2 col-md-3">
                <label for="order_day" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-calendar-day me-1 text-primary"></i>Pilih Hari (Tanggal)
                </label>
                <input type="date" name="day" id="order_day" class="form-control form-control-sm" value="{{ $day ?? '' }}" title="Pilih hari spesifik">
            </div>

            {{-- 4. Rentang Tanggal: Awal & Akhir --}}
            <div class="col-lg-2 col-md-3">
                <label for="start_date" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-calendar-event me-1 text-primary"></i>Rentang Dari
                </label>
                <input type="date" name="start_date" id="start_date" class="form-control form-control-sm" value="{{ empty($day) && empty($year) && empty($month) ? ($startDate ?? '') : '' }}">
            </div>
            <div class="col-lg-2 col-md-3">
                <label for="end_date" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-calendar-check me-1 text-primary"></i>Rentang Sampai
                </label>
                <input type="date" name="end_date" id="end_date" class="form-control form-control-sm" value="{{ empty($day) && empty($year) && empty($month) ? ($endDate ?? '') : '' }}">
            </div>

            {{-- 5. Filter Status Bayar --}}
            <div class="col-lg-2 col-md-3">
                <label for="payment_status" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-coin me-1 text-primary"></i>Status Bayar
                </label>
                <select name="payment_status" id="payment_status" class="form-select form-select-sm">
                    <option value="" {{ empty(request('payment_status')) ? 'selected' : '' }}>Semua Status</option>
                    <option value="lunas" {{ request('payment_status') === 'lunas' ? 'selected' : '' }}>Lunas (100%)</option>
                    <option value="dp" {{ request('payment_status') === 'dp' ? 'selected' : '' }}>DP 50% (Uang Muka)</option>
                    <option value="belum" {{ request('payment_status') === 'belum' ? 'selected' : '' }}>Belum Lunas</option>
                </select>
            </div>

            {{-- 6. Filter Metode Bayar (Bayar Transfer vs Tunai di Toko) --}}
            <div class="col-lg-2 col-md-3">
                <label for="payment_method" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-wallet2 me-1 text-primary"></i>Cara Bayar
                </label>
                <select name="payment_method" id="payment_method" class="form-select form-select-sm">
                    <option value="" {{ empty(request('payment_method')) ? 'selected' : '' }}>Semua Cara Bayar</option>
                    <option value="transfer" {{ request('payment_method') === 'transfer' ? 'selected' : '' }}>Bayar Transfer</option>
                    <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Tunai di Toko</option>
                </select>
            </div>

            {{-- 7. Pencarian & Tombol Submit --}}
            <div class="col-lg-4 col-md-12 d-flex gap-1.5 align-items-end">
                <div class="input-group input-group-sm flex-grow-1">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0" placeholder="Cari No. Pesanan / Nama..." value="{{ request('q') }}">
                </div>
                <button class="btn btn-sm btn-primary px-3 fw-semibold shadow-xs text-nowrap" type="submit">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                @if(request('status') || request('payment_status') || request('payment_method') || request('q') || $startDate || $endDate || $preset || $day || $year || $month)
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary px-2.5" title="Reset Semua Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Data Pesanan Detail (Sesuai 6 Kolom: No Pesanan, Data Pelanggan, Rincian Item, Status Produksi, Pembayaran, Total Tagihan) --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 table-order-th">
                <thead>
                    <tr>
                        <th class="ps-4" style="min-width: 150px;">No Pesanan</th>
                        <th style="min-width: 180px;">Data Pelanggan</th>
                        <th style="min-width: 250px;">Rincian Item</th>
                        <th style="min-width: 165px;">Status Produksi</th>
                        <th style="min-width: 175px;">Pembayaran</th>
                        <th class="text-end" style="min-width: 135px;">Total Tagihan</th>
                        <th class="text-center pe-4" style="min-width: 175px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @php
                            $isPickup = str_contains(strtolower($order->customer->address ?? ''), 'ambil langsung');
                            $progressPct = match($order->status) {
                                'menunggu_desain' => 15,
                                'proses_sablon'   => 40,
                                'finishing'       => 65,
                                'siap_diambil'    => 85,
                                'dikirim'         => 90,
                                'selesai'         => 100,
                                default           => 10
                            };
                            $progressBarColor = match($order->status) {
                                'menunggu_desain' => '#eab308',
                                'proses_sablon'   => '#f97316',
                                'finishing'       => '#db2777',
                                'siap_diambil'    => '#1d4ed8',
                                'dikirim'         => '#0284c7',
                                'selesai'         => '#16a34a',
                                default           => '#64748b'
                            };
                            $initials = strtoupper(substr($order->customer->name ?? 'P', 0, 2));
                        @endphp
                        <tr class="order-row-hover">
                            {{-- 1. No Pesanan --}}
                            <td class="ps-4">
                                <div class="mb-1">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="fw-bold text-decoration-none text-primary fs-6" style="white-space: nowrap;" title="Buka Detail Pesanan">
                                        #{{ $order->order_number }}
                                    </a>
                                </div>
                                <div class="mb-1">
                                    @if($isPickup)
                                        <span class="badge bg-light text-secondary border px-2 py-0.5" style="font-size: 0.68rem; white-space: nowrap;">
                                            <i class="bi bi-shop text-primary me-1"></i>Ambil di Toko
                                        </span>
                                    @else
                                        <span class="badge bg-light text-secondary border px-2 py-0.5" style="font-size: 0.68rem; white-space: nowrap;">
                                            <i class="bi bi-truck text-success me-1"></i>Kirim Kurir
                                        </span>
                                    @endif
                                </div>
                                <div class="text-muted" style="font-size: 0.72rem; white-space: nowrap;">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $order->created_at->format('d/m/Y') }} &bull; {{ $order->created_at->format('H:i') }} WIB
                                </div>
                            </td>

                            {{-- 2. Data Pelanggan --}}
                            <td>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.75rem;">
                                        {{ $initials }}
                                    </div>
                                    <strong class="text-dark d-block" style="font-size: 0.88rem;">{{ $order->customer->name ?? '-' }}</strong>
                                </div>
                                <div class="mb-1">
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer->whatsapp ?? '') }}" target="_blank" class="small text-success text-decoration-none fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.76rem;">
                                        <i class="bi bi-whatsapp"></i><span>{{ $order->customer->whatsapp ?? '-' }}</span>
                                    </a>
                                </div>
                                <div class="small text-muted text-wrap" style="font-size: 0.72rem; max-width: 180px; line-height: 1.25;">
                                    <i class="bi bi-geo-alt text-danger me-0.5"></i>{{ Str::limit($order->customer->address ?? 'Ambil langsung di toko', 60) }}
                                </div>
                            </td>

                            {{-- 3. Rincian Item --}}
                            <td>
                                @if($order->orderItems->count() > 0)
                                    @foreach($order->orderItems as $item)
                                        <div class="p-2 rounded-2 bg-light border mb-1.5 small">
                                            <div class="d-flex align-items-center justify-content-between mb-0.5">
                                                <strong class="text-dark" style="font-size: 0.84rem;">{{ $item->product->name ?? 'Produk' }}</strong>
                                                <span class="badge bg-primary text-white px-2 py-0.5 fw-bold" style="font-size: 0.7rem;">{{ $item->quantity }} pcs</span>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between text-muted" style="font-size: 0.72rem;">
                                                <span>@ Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                                <span class="fw-bold text-dark">Subtotal: Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                                            </div>
                                            @if(!empty($item->specification))
                                                <div class="text-secondary mt-1 pt-1 border-top" style="font-size: 0.71rem; line-height: 1.25;">
                                                    <i class="bi bi-tag-fill text-primary me-1"></i><strong>Spek:</strong> {{ $item->specification }}
                                                </div>
                                            @endif
                                            @if(!empty($item->design_file))
                                                <div class="mt-1">
                                                    <a href="{{ asset('storage/' . $item->design_file) }}" target="_blank" class="badge bg-white text-primary border text-decoration-none" style="font-size: 0.68rem;">
                                                        <i class="bi bi-paperclip me-0.5"></i>Buka File Desain Pemesan
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                @else
                                    <span class="text-muted small">- Tidak ada rincian item -</span>
                                @endif
                            </td>

                            {{-- 4. Status Produksi --}}
                            <td>
                                <div class="mb-1">
                                    @switch($order->status)
                                        @case('menunggu_desain')
                                            <span class="status-badge-lg bg-warning text-dark"><i class="bi bi-clock me-1"></i>Menunggu Desain</span>
                                            @break
                                        @case('proses_sablon')
                                            <span class="status-badge-lg text-white" style="background-color: #f97316;"><i class="bi bi-paint-bucket me-1"></i>Proses Sablon/Cetak</span>
                                            @break
                                        @case('finishing')
                                            <span class="status-badge-lg text-white" style="background-color: #db2777;"><i class="bi bi-scissors me-1"></i>Finishing</span>
                                            @break
                                        @case('siap_diambil')
                                            <span class="status-badge-lg text-white" style="background-color: #1d4ed8;"><i class="bi bi-bag-check-fill me-1"></i>Siap Diambil</span>
                                            @break
                                        @case('dikirim')
                                            <span class="status-badge-lg text-white" style="background-color: #0284c7;"><i class="bi bi-truck me-1"></i>Sedang Dikirim</span>
                                            @break
                                        @case('selesai')
                                            <span class="status-badge-lg text-white" style="background-color: #16a34a;"><i class="bi bi-check-all me-1"></i>Selesai</span>
                                            @break
                                        @default
                                            <span class="status-badge-lg bg-secondary">{{ $order->status }}</span>
                                    @endswitch
                                </div>
                                <small class="text-muted d-block mb-1" style="font-size: 0.71rem;">
                                    Fase {{ match($order->status) { 'menunggu_desain' => '1/6: Antrean Desain', 'proses_sablon' => '2/6: Mesin Cetak', 'finishing' => '3/6: Finishing & QC', 'siap_diambil' => '4/6: Di Kasir Toko', 'dikirim' => '5/6: Kurir Ekspedisi', 'selesai' => '6/6: Tuntas / Diterima', default => '-' } }}
                                </small>
                                <div class="progress-mini mb-1.5" style="max-width: 140px;" title="Progres Produksi: {{ $progressPct }}%">
                                    <div class="progress-bar" style="width: {{ $progressPct }}%; background-color: {{ $progressBarColor }}; height: 100%;"></div>
                                </div>
                                @if($order->statusHistories->count() > 0)
                                    <div class="small text-muted text-truncate" style="max-width: 155px; font-size: 0.71rem;" title="{{ $order->statusHistories->last()->note }}">
                                        <i class="bi bi-chat-left-text me-1 text-primary"></i>{{ $order->statusHistories->last()->note }}
                                    </div>
                                @endif
                            </td>

                            {{-- 5. Pembayaran & Skema DP --}}
                            <td>
                                {{-- Cara Bayar: Bayar Transfer atau Tunai di Toko --}}
                                <div class="mb-1">
                                    @if(($order->payment_method ?? 'transfer') === 'cash')
                                        <span class="badge bg-success-subtle text-success border px-2 py-0.5 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.72rem;">
                                            <i class="bi bi-cash-stack"></i> Tunai di Toko
                                        </span>
                                    @else
                                        <span class="badge bg-primary-subtle text-primary border px-2 py-0.5 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.72rem;">
                                            <i class="bi bi-bank"></i> Bayar Transfer
                                        </span>
                                    @endif
                                </div>

                                <div class="mb-1">
                                    @if(($order->payment_method ?? 'transfer') === 'transfer' && is_null($order->payment_confirmed_at))
                                        <span class="status-badge-lg bg-warning text-dark border border-warning" style="white-space: nowrap;">
                                            <i class="bi bi-hourglass-split text-danger"></i> Menunggu Konfirmasi
                                        </span>
                                        <div class="mt-1">
                                            <button type="button" class="btn btn-xs btn-success w-100 py-1 px-1.5 fw-semibold shadow-xs" data-bs-toggle="modal" data-bs-target="#modalConfirmPayment{{ $order->id }}" style="font-size: 0.70rem;">
                                                <i class="bi bi-check2-circle me-1"></i>Konfirmasi Kasir
                                            </button>
                                        </div>
                                    @elseif($order->payment_status === 'lunas')
                                        <span class="status-badge-lg bg-success text-white">
                                            <i class="bi bi-check-circle-fill"></i> Lunas
                                        </span>
                                        @if(($order->payment_method ?? 'transfer') === 'transfer')
                                            <div class="text-success mt-0.5 fw-semibold" style="font-size: 0.65rem;">
                                                <i class="bi bi-shield-check"></i> Dikonfirmasi Kasir
                                            </div>
                                        @endif
                                    @elseif($order->payment_status === 'dp')
                                        <span class="status-badge-lg bg-warning text-dark">
                                            <i class="bi bi-coin"></i> DP 50%
                                        </span>
                                        @if(($order->payment_method ?? 'transfer') === 'transfer')
                                            <div class="text-success mt-0.5 fw-semibold" style="font-size: 0.65rem;">
                                                <i class="bi bi-shield-check"></i> Dikonfirmasi Kasir
                                            </div>
                                        @endif
                                    @else
                                        <span class="status-badge-lg bg-danger text-white">
                                            <i class="bi bi-exclamation-circle-fill"></i> Belum Lunas
                                        </span>
                                    @endif
                                </div>

                                <div class="small text-muted mb-1" style="font-size: 0.71rem;">
                                    {{ ($order->payment_method ?? 'transfer') === 'cash' ? 'Kasir Toko HDP' : 'Bank Jatim (0112837299)' }}
                                </div>

                                {{-- Detail Finansial DP vs Sisa --}}
                                @if($order->payment_status === 'dp' && $order->dp_amount > 0)
                                    <div class="p-1.5 rounded-2 bg-light border small mb-1" style="font-size: 0.71rem; line-height: 1.35;">
                                        <div class="d-flex justify-content-between text-success">
                                            <span>DP:</span>
                                            <strong>Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between text-danger">
                                            <span>Sisa:</span>
                                            <strong>Rp {{ number_format($order->remaining_amount, 0, ',', '.') }}</strong>
                                        </div>
                                    </div>
                                @endif

                                {{-- Bukti Transfer Dilampirkan --}}
                                @if(!empty($order->payment_proof))
                                    <div>
                                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="badge bg-primary-subtle text-primary border text-decoration-none" style="font-size: 0.69rem;" title="Klik untuk membuka bukti transfer">
                                            <i class="bi bi-file-earmark-check me-0.5"></i> Bukti Transfer
                                        </a>
                                    </div>
                                @endif
                            </td>

                            {{-- 6. Total Tagihan --}}
                            <td class="text-end" style="white-space: nowrap;">
                                <div class="fw-bold text-dark fs-6">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </div>
                                <div class="small text-muted mt-0.5" style="font-size: 0.72rem;">
                                    {{ $order->orderItems->sum('quantity') }} unit produk
                                </div>
                                <div class="mt-1">
                                    @if(($order->payment_method ?? 'transfer') === 'transfer' && is_null($order->payment_confirmed_at))
                                        <span class="badge bg-warning-subtle text-warning-emphasis border px-2 py-0.5" style="font-size: 0.67rem;">
                                            <i class="bi bi-clock-history me-0.5"></i>Perlu Konfirmasi Kasir
                                        </span>
                                    @elseif($order->payment_status === 'lunas')
                                        <span class="badge bg-success-subtle text-success border px-2 py-0.5" style="font-size: 0.67rem;">
                                            <i class="bi bi-check-all me-0.5"></i>Terbayar Penuh
                                        </span>
                                    @elseif($order->payment_status === 'dp')
                                        <span class="badge bg-warning-subtle text-warning-emphasis border px-2 py-0.5" style="font-size: 0.67rem;">
                                            <i class="bi bi-hourglass-split me-0.5"></i>Kurang Rp {{ number_format($order->remaining_amount, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border px-2 py-0.5" style="font-size: 0.67rem;">
                                            <i class="bi bi-exclamation-circle me-0.5"></i>Belum Bayar
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- 7. Kolom Aksi --}}
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center align-items-center gap-2 flex-nowrap">
                                    {{-- Tombol Modal Rincian Cepat --}}
                                    <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2.5 rounded-2 fw-semibold text-nowrap" data-bs-toggle="modal" data-bs-target="#modalOrderDetail{{ $order->id }}" title="Lihat Rincian Detail Lengkap">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>

                                    {{-- Tombol Update Status & Kirim Notifikasi WhatsApp --}}
                                    <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-sm btn-primary fw-semibold py-1 px-2.5 rounded-2 text-nowrap" title="Ubah Status & Kirim Notifikasi WA">
                                        <i class="bi bi-whatsapp me-1 text-light"></i>Update & WA
                                    </a>

                                    {{-- Tombol Hapus Pesanan --}}
                                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesanan #{{ $order->order_number }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2 rounded-2" title="Hapus Pesanan">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="py-4">
                                    <i class="bi bi-receipt display-4 d-block mb-2 text-muted opacity-50"></i>
                                    <h6 class="fw-bold text-dark mb-1">Belum Ada Pesanan</h6>
                                    <p class="text-muted small mb-3">Tidak ditemukan data pesanan pada kriteria filter yang Anda pilih.</p>
                                    @if(request('status') || request('payment_status') || request('q') || $startDate || $endDate || $preset)
                                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i>Tampilkan Semua Pesanan
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($orders->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    @endif
</div>

{{-- MODALS POP-UP DILETAKKAN DI LUAR TABEL CARD AGAR TIDAK MERUSAK DOM STRUKTUR TABEL --}}
@foreach($orders as $order)
    <div class="modal fade" id="modalOrderDetail{{ $order->id }}" tabindex="-1" aria-labelledby="modalOrderDetailLabel{{ $order->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-light p-3.5 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-receipt-cutoff fs-5"></i>
                        </div>
                        <div>
                            <h6 class="modal-title fw-bold text-dark mb-0" id="modalOrderDetailLabel{{ $order->id }}">
                                Rincian Pesanan #{{ $order->order_number }}
                            </h6>
                            <small class="text-muted">
                                Waktu Masuk: {{ $order->created_at->translatedFormat('l, d F Y - H:i') }} WIB
                            </small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    {{-- Kartu Data Pemesan & Pengiriman --}}
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <span class="text-muted small text-uppercase fw-bold d-block mb-1" style="font-size: 0.72rem;">Identitas Pelanggan</span>
                                <h6 class="fw-bold text-dark mb-1">{{ $order->customer->name ?? '-' }}</h6>
                                <p class="mb-1 small">
                                    <i class="bi bi-whatsapp text-success me-1"></i>
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer->whatsapp ?? '') }}" target="_blank" class="fw-bold text-success text-decoration-none">
                                        {{ $order->customer->whatsapp ?? '-' }}
                                    </a>
                                </p>
                                <p class="text-secondary small mb-0">
                                    <i class="bi bi-geo-alt me-1 text-danger"></i>{{ $order->customer->address ?? 'Ambil langsung di toko CV Hari Dua Putra' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <span class="text-muted small text-uppercase fw-bold d-block mb-1" style="font-size: 0.72rem;">Status & Pembayaran</span>
                                <div class="mb-2">
                                    <small class="text-muted d-block">Fase Produksi:</small>
                                    <span class="badge bg-primary px-2.5 py-1 fw-semibold">
                                        {{ \App\Models\Order::statusList()[$order->status] ?? ucfirst($order->status) }}
                                    </span>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Status Kasir:</small>
                                    @if(($order->payment_method ?? 'transfer') === 'transfer' && is_null($order->payment_confirmed_at))
                                        <span class="badge bg-warning text-dark border border-warning px-2.5 py-1">
                                            <i class="bi bi-hourglass-split text-danger me-1"></i>Menunggu Konfirmasi Kasir
                                        </span>
                                    @else
                                        <span class="badge {{ $order->payment_status === 'lunas' ? 'bg-success' : ($order->payment_status === 'dp' ? 'bg-warning text-dark' : 'bg-danger') }} px-2.5 py-1">
                                            {{ \App\Models\Order::paymentStatusList()[$order->payment_status] ?? strtoupper($order->payment_status) }}
                                        </span>
                                    @endif
                                    <span class="small text-muted ms-1">({{ ($order->payment_method ?? 'transfer') === 'cash' ? 'Bayar Tunai di Toko' : 'Bayar Transfer (Bank Jatim)' }})</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Banner Perhatian Konfirmasi Pembayaran Kasir --}}
                    @if(($order->payment_method ?? 'transfer') === 'transfer' && is_null($order->payment_confirmed_at))
                        <div class="alert alert-warning border border-warning-subtle shadow-xs p-3 rounded-3 mb-4">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <strong class="text-dark d-block"><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Pembayaran Transfer Perlu Dikonfirmasi Kasir</strong>
                                    <small class="text-muted">Pesanan belum dapat diproses pengerjaannya (sablon/cetak) sebelum bukti transfer diverifikasi & disahkan oleh kasir.</small>
                                </div>
                                <button type="button" class="btn btn-sm btn-success fw-bold px-3 shadow-xs" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#modalConfirmPayment{{ $order->id }}">
                                    <i class="bi bi-check2-circle me-1"></i> Konfirmasi Pembayaran Kasir
                                </button>
                            </div>
                        </div>
                    @elseif(($order->payment_method ?? 'transfer') === 'transfer' && !is_null($order->payment_confirmed_at))
                        <div class="alert alert-success border border-success-subtle p-2.5 rounded-3 mb-4 small d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check text-success fs-5"></i>
                            <div>
                                <strong>Pembayaran Telah Dikonfirmasi Kasir Toko</strong>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    Oleh: {{ $order->payment_confirmed_by ?? 'Kasir' }} &bull; Waktu: {{ $order->payment_confirmed_at?->translatedFormat('d M Y, H:i') }} WIB
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Tabel Rincian Item Dipesan --}}
                    <h6 class="fw-bold text-dark mb-2">
                        <i class="bi bi-box-seam me-1 text-primary"></i>Rincian Item yang Dipesan:
                    </h6>
                    <div class="table-responsive mb-4 border rounded-3 overflow-hidden">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th class="ps-3 py-2">Produk & Spesifikasi</th>
                                    <th class="text-center py-2" style="width: 70px;">Qty</th>
                                    <th class="text-end py-2" style="width: 120px;">Harga Satuan</th>
                                    <th class="text-end pe-3 py-2" style="width: 130px;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td class="ps-3 py-2.5">
                                            <strong class="text-dark d-block">{{ $item->product->name ?? 'Produk Cetak' }}</strong>
                                            @if(!empty($item->specification))
                                                <div class="text-muted small" style="font-size: 0.78rem;">
                                                    <strong>Spek:</strong> {{ $item->specification }}
                                                </div>
                                            @endif
                                            @if(!empty($item->design_file))
                                                <div class="mt-1">
                                                    <a href="{{ asset('storage/' . $item->design_file) }}" target="_blank" class="badge bg-light text-primary border text-decoration-none" style="font-size: 0.72rem;">
                                                        <i class="bi bi-paperclip me-1"></i>Lihat Berkas Desain Pemesan
                                                    </a>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-center py-2.5 fw-semibold">{{ $item->quantity }}</td>
                                        <td class="text-end py-2.5 small">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td class="text-end pe-3 py-2.5 fw-bold text-dark">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light border-top">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold py-2">Total Nilai Tagihan:</td>
                                    <td class="text-end pe-3 fw-bold text-primary py-2 fs-6">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                </tr>
                                @if($order->dp_amount > 0)
                                <tr>
                                    <td colspan="3" class="text-end py-1 text-muted small">Uang Muka (DP 50% Ditransfer):</td>
                                    <td class="text-end pe-3 fw-bold text-success py-1">Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                                @if($order->remaining_amount > 0)
                                <tr>
                                    <td colspan="3" class="text-end py-1 text-muted small">Sisa Pelunasan (Saat Selesai):</td>
                                    <td class="text-end pe-3 fw-bold text-danger py-1">Rp {{ number_format($order->remaining_amount, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                            </tfoot>
                        </table>
                    </div>

                    {{-- Berkas Bukti Transfer --}}
                    @if(!empty($order->payment_proof))
                        <div class="p-3 rounded-3 bg-light border mb-4">
                            <label class="form-label small fw-bold text-dark mb-2">
                                <i class="bi bi-file-earmark-image text-primary me-1"></i>Lampiran Bukti Transfer Pelanggan:
                            </label>
                            @php
                                $ext = pathinfo($order->payment_proof, PATHINFO_EXTENSION);
                            @endphp
                            @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp']))
                                <div class="text-center mb-2">
                                    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer" class="img-fluid rounded border shadow-xs" style="max-height: 220px; object-fit: contain;">
                                </div>
                            @endif
                            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Buka File Bukti Transfer Lengkap
                            </a>
                            @if(($order->payment_method ?? 'transfer') === 'transfer' && is_null($order->payment_confirmed_at))
                                <button type="button" class="btn btn-sm btn-success w-100 mt-2 fw-bold" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#modalConfirmPayment{{ $order->id }}">
                                    <i class="bi bi-check2-circle me-1"></i> Konfirmasi Pembayaran Kasir Sesuai Bukti Ini
                                </button>
                            @endif
                        </div>
                    @endif

                    {{-- Riwayat Status Pengerjaan --}}
                    <h6 class="fw-bold text-dark mb-2" style="font-size: 0.9rem;">
                        <i class="bi bi-clock-history me-1 text-primary"></i>Riwayat Catatan Operator:
                    </h6>
                    <div class="ps-2">
                        @forelse($order->statusHistories()->latest()->take(5)->get() as $history)
                            <div class="d-flex align-items-start gap-2 mb-2 pb-2 border-bottom small">
                                <span class="badge bg-light text-secondary border px-2 py-1" style="font-size: 0.72rem;">
                                    {{ $history->created_at->translatedFormat('d M H:i') }}
                                </span>
                                <div>
                                    <strong class="text-dark">{{ ucfirst(str_replace('_', ' ', $history->status)) }}</strong>:
                                    <span class="text-muted">{{ $history->note }}</span>
                                </div>
                            </div>
                        @empty
                            <span class="text-muted small">Belum ada catatan riwayat.</span>
                        @endforelse
                    </div>
                </div>
                <div class="modal-footer bg-light p-3 border-top d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
                    <div class="d-flex gap-2">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer->whatsapp ?? '') }}" target="_blank" class="btn btn-outline-success btn-sm px-3">
                            <i class="bi bi-whatsapp me-1"></i>Hubungi Pemesan
                        </a>
                        <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-primary btn-sm px-3 fw-semibold">
                            <i class="bi bi-whatsapp me-1"></i>Update & WA
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI PEMBAYARAN KASIR UNTUK SETIAP PESANAN --}}
    <div class="modal fade" id="modalConfirmPayment{{ $order->id }}" tabindex="-1" aria-labelledby="modalConfirmPaymentLabel{{ $order->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-success text-white p-3.5">
                    <h6 class="modal-title fw-bold" id="modalConfirmPaymentLabel{{ $order->id }}">
                        <i class="bi bi-shield-check me-1.5"></i>Konfirmasi Pembayaran Kasir #{{ $order->order_number }}
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.orders.confirm-payment', $order) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-start">
                        <div class="alert alert-light border small mb-3 p-2.5 rounded-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Pelanggan:</span>
                                <strong class="text-dark">{{ $order->customer->name ?? '-' }} ({{ $order->customer->whatsapp ?? '-' }})</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Total Tagihan:</span>
                                <strong class="text-primary fs-6">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Skema Pilihan:</span>
                                <span class="fw-semibold text-secondary">{{ $order->payment_type_label ?? 'Transfer Bank' }}</span>
                            </div>
                        </div>

                        @if(!empty($order->payment_proof))
                            <div class="mb-3 p-2 bg-light border rounded text-center">
                                <small class="text-muted d-block mb-1 fw-bold">Berkas Bukti Transfer:</small>
                                @php $ext = pathinfo($order->payment_proof, PATHINFO_EXTENSION); @endphp
                                @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp']))
                                    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer" class="img-fluid rounded border mb-2" style="max-height: 180px; object-fit: contain;">
                                @endif
                                <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="btn btn-outline-primary btn-sm py-1 px-3 d-inline-block">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Buka Bukti Asli
                                </a>
                            </div>
                        @else
                            <div class="alert alert-warning py-2 px-3 small rounded-3 mb-3">
                                <i class="bi bi-info-circle me-1"></i> Pelanggan belum melampirkan berkas bukti transfer via website. Pastikan mutasi bank telah Anda periksa secara manual.
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-dark">Pilih Status Pengesahan Pembayaran <span class="text-danger">*</span></label>
                            <div class="d-flex flex-column gap-2">
                                <label class="border rounded-3 p-2.5 d-flex align-items-center gap-2 cursor-pointer bg-light">
                                    <input type="radio" name="confirmation_type" value="dp" {{ $order->payment_type === 'dp_50' ? 'checked' : '' }} required>
                                    <div>
                                        <strong class="d-block text-dark small">Sahkan sebagai DP 50% (Uang Muka)</strong>
                                        <small class="text-muted" style="font-size: 0.73rem;">
                                            DP Diterima: <strong>Rp {{ number_format($order->dp_amount > 0 ? $order->dp_amount : ceil($order->total_amount * 0.5), 0, ',', '.') }}</strong> &bull; Sisa dilunasi saat pesanan selesai
                                        </small>
                                    </div>
                                </label>
                                <label class="border rounded-3 p-2.5 d-flex align-items-center gap-2 cursor-pointer bg-light">
                                    <input type="radio" name="confirmation_type" value="lunas" {{ $order->payment_type === 'full_100' ? 'checked' : '' }} required>
                                    <div>
                                        <strong class="d-block text-dark small">Sahkan sebagai LUNAS Penuh (100%)</strong>
                                        <small class="text-muted" style="font-size: 0.73rem;">
                                            Total Bayar: <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> (Tagihan selesai terbayar penuh)
                                        </small>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="confirm_note_{{ $order->id }}" class="form-label small fw-bold text-dark">Catatan Kasir (Opsional)</label>
                            <input type="text" name="note" id="confirm_note_{{ $order->id }}" class="form-control form-control-sm" placeholder="Contoh: Mutasi Bank Jatim dicek masuk jam 10:30 WIB.">
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3 border-top d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success btn-sm fw-bold px-3">
                            <i class="bi bi-check2-circle me-1"></i> Sahkan & Kirim WA Pelanggan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection
