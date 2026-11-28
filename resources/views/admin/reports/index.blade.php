@extends('layouts.app')

@section('title', 'Laporan Rekapitulasi Transaksi')

@section('content')
<style>
    .report-stat-card {
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        border: 1px solid rgba(226, 232, 240, 0.8) !important;
    }
    .report-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04) !important;
        border-color: rgba(203, 213, 225, 0.9) !important;
    }
    .filter-card {
        border: 1px solid rgba(226, 232, 240, 0.9);
        background: #ffffff;
    }
    .preset-pill {
        transition: all 0.2s ease;
        font-size: 0.825rem;
        padding: 0.38rem 0.95rem;
    }
    .table-report th {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-weight: 700;
        color: #475569;
        background-color: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
    }
    .table-report td {
        vertical-align: middle;
        font-size: 0.875rem;
    }
    .status-badge {
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.35rem 0.7rem;
        border-radius: 50rem;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .stat-amount {
        font-size: clamp(1.2rem, 1.8vw, 1.45rem);
        line-height: 1.25;
        word-break: break-word;
        white-space: normal;
    }
</style>

{{-- Header Halaman --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">
                        <i class="bi bi-house-door me-1"></i>Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">
                    Laporan Transaksi
                </li>
            </ol>
        </nav>
        <h4 class="fw-bold mb-1 text-dark">Laporan & Rekapitulasi Penjualan</h4>
        <p class="text-muted small mb-0">Rekapitulasi otomatis omzet, kas masuk, status pembayaran, dan riwayat pesanan</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.index', array_merge(request()->query(), ['print' => 1])) }}" target="_blank" class="btn btn-dark fw-semibold shadow-sm d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3">
            <i class="bi bi-printer-fill text-light"></i>
            <span>Cetak Laporan Formal (PDF / Print)</span>
        </a>
    </div>
</div>

{{-- Filter Periode & Presets --}}
<div class="card filter-card shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        {{-- Preset Tombol Cepat: Hari Ini, Kemarin, 7 Hari, Bulan Ini, Bulan Lalu, Tahun Ini, Semua --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3 border-bottom mb-3">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="small fw-bold text-muted text-uppercase" style="letter-spacing: 0.05em;">
                    <i class="bi bi-funnel-fill text-primary me-1"></i>Filter Cepat:
                </span>
                <a href="{{ route('admin.reports.index', array_merge(request()->except(['preset', 'start_date', 'end_date', 'day', 'year', 'month', 'page']), ['preset' => 'hari_ini'])) }}" 
                   class="btn preset-pill rounded-pill {{ ($preset === 'hari_ini') ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-sun me-1"></i>Hari Ini
                </a>
                <a href="{{ route('admin.reports.index', array_merge(request()->except(['preset', 'start_date', 'end_date', 'day', 'year', 'month', 'page']), ['preset' => 'kemarin'])) }}" 
                   class="btn preset-pill rounded-pill {{ ($preset === 'kemarin') ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-clock-history me-1"></i>Kemarin
                </a>
                <a href="{{ route('admin.reports.index', array_merge(request()->except(['preset', 'start_date', 'end_date', 'day', 'year', 'month', 'page']), ['preset' => '7_hari'])) }}" 
                   class="btn preset-pill rounded-pill {{ ($preset === '7_hari') ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-calendar-week me-1"></i>7 Hari
                </a>
                <a href="{{ route('admin.reports.index', array_merge(request()->except(['preset', 'start_date', 'end_date', 'day', 'year', 'month', 'page']), ['preset' => 'bulan_ini'])) }}" 
                   class="btn preset-pill rounded-pill {{ ($preset === 'bulan_ini') ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-calendar-month me-1"></i>Bulan Ini
                </a>
                <a href="{{ route('admin.reports.index', array_merge(request()->except(['preset', 'start_date', 'end_date', 'day', 'year', 'month', 'page']), ['preset' => 'bulan_lalu'])) }}" 
                   class="btn preset-pill rounded-pill {{ ($preset === 'bulan_lalu') ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-calendar-check me-1"></i>Bulan Lalu
                </a>
                <a href="{{ route('admin.reports.index', array_merge(request()->except(['preset', 'start_date', 'end_date', 'day', 'year', 'month', 'page']), ['preset' => 'tahun_ini'])) }}" 
                   class="btn preset-pill rounded-pill {{ ($preset === 'tahun_ini') ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-calendar-range me-1"></i>Tahun Ini
                </a>
                <a href="{{ route('admin.reports.index') }}" 
                   class="btn preset-pill rounded-pill {{ empty($startDate) && empty($endDate) && empty($preset) && empty($day) && empty($year) && empty($month) && empty($paymentStatus) && empty($status) && empty($paymentMethod) && empty($search) ? 'btn-primary shadow-sm fw-bold' : 'btn-light border text-secondary fw-medium' }}">
                    <i class="bi bi-archive me-1"></i>Semua Transaksi
                </a>
            </div>

            {{-- Label Status Periode Aktif --}}
            <div>
                @if(!empty($day))
                    <span class="badge bg-primary text-white px-3 py-2 rounded-pill small shadow-xs">
                        <i class="bi bi-calendar-day me-1"></i>
                        Filter Hari: {{ \Carbon\Carbon::parse($day)->translatedFormat('l, d F Y') }}
                    </span>
                @elseif(!empty($year) && !empty($month))
                    @php
                        $monthName = \Carbon\Carbon::createFromDate((int)$year, (int)$month, 1)->translatedFormat('F');
                    @endphp
                    <span class="badge bg-primary text-white px-3 py-2 rounded-pill small shadow-xs">
                        <i class="bi bi-calendar-month me-1"></i>
                        Filter Bulan: {{ $monthName }} {{ $year }}
                    </span>
                @elseif(!empty($year) && empty($month))
                    <span class="badge bg-primary text-white px-3 py-2 rounded-pill small shadow-xs">
                        <i class="bi bi-calendar-range me-1"></i>
                        Filter Tahun: {{ $year }}
                    </span>
                @elseif($startDate && $endDate)
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill small">
                        <i class="bi bi-calendar-check me-1"></i>
                        {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} &mdash; {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
                    </span>
                @elseif($startDate)
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill small">
                        <i class="bi bi-calendar-check me-1"></i>
                        Mulai: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }}
                    </span>
                @else
                    <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill small">
                        <i class="bi bi-calendar-week me-1"></i>Seluruh Riwayat Operasional
                    </span>
                @endif
            </div>
        </div>

        {{-- Form Filter Detail: Tahun, Bulan, Hari / Tanggal, Status & Pembayaran --}}
        <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-2.5">
            {{-- 1. Filter Tahun --}}
            <div class="col-lg-2 col-md-4">
                <label for="filter_year" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-calendar-range text-primary me-1"></i>Pilih Tahun
                </label>
                <select name="year" id="filter_year" class="form-select form-select-sm">
                    <option value="">Semua Tahun</option>
                    @foreach($availableYears ?? [Carbon\Carbon::now()->year, Carbon\Carbon::now()->year - 1] as $yr)
                        <option value="{{ $yr }}" {{ (string)($year ?? '') === (string)$yr ? 'selected' : '' }}>
                            Tahun {{ $yr }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 2. Filter Bulan --}}
            <div class="col-lg-2 col-md-4">
                <label for="filter_month" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-calendar-month text-primary me-1"></i>Pilih Bulan
                </label>
                <select name="month" id="filter_month" class="form-select form-select-sm">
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
            <div class="col-lg-2 col-md-4">
                <label for="filter_day" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-calendar-day text-primary me-1"></i>Pilih Hari (Tanggal)
                </label>
                <input type="date" name="day" id="filter_day" class="form-control form-control-sm" value="{{ $day ?? '' }}" title="Pilih tanggal tertentu jika ingin melihat pesanan di hari tersebut">
            </div>

            {{-- 4. Rentang Tanggal: Awal & Akhir --}}
            <div class="col-lg-2 col-md-6">
                <label for="start_date" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-calendar-event text-primary me-1"></i>Rentang Dari
                </label>
                <input type="date" name="start_date" id="start_date" class="form-control form-control-sm" value="{{ empty($day) && empty($year) && empty($month) ? ($startDate ?? '') : '' }}">
            </div>
            <div class="col-lg-2 col-md-6">
                <label for="end_date" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-calendar-check text-primary me-1"></i>Rentang Sampai
                </label>
                <input type="date" name="end_date" id="end_date" class="form-control form-control-sm" value="{{ empty($day) && empty($year) && empty($month) ? ($endDate ?? '') : '' }}">
            </div>

            {{-- 5. Tombol Filter & Reset --}}
            <div class="col-lg-2 col-md-12 d-flex align-items-end gap-1.5">
                <button type="submit" class="btn btn-primary btn-sm fw-semibold flex-grow-1 shadow-sm d-inline-flex align-items-center justify-content-center gap-1.5 py-1.5 rounded-2">
                    <i class="bi bi-funnel-fill"></i>
                    <span>Terapkan</span>
                </button>
                @if($startDate || $endDate || $preset || $day || $year || $month || $paymentStatus || $status || $paymentMethod || $search)
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm py-1.5 px-2.5 rounded-2" title="Reset Semua Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>

            {{-- Baris Kedua: Status Bayar, Cara Bayar, Status Produksi, & Pencarian --}}
            <div class="col-lg-3 col-md-4 pt-1">
                <label for="payment_status" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-coin text-primary me-1"></i>Status Bayar
                </label>
                <select name="payment_status" id="payment_status" class="form-select form-select-sm">
                    <option value="semua" {{ ($paymentStatus === 'semua' || empty($paymentStatus)) ? 'selected' : '' }}>Semua Status</option>
                    <option value="lunas" {{ ($paymentStatus === 'lunas') ? 'selected' : '' }}>Lunas (100%)</option>
                    <option value="dp" {{ ($paymentStatus === 'dp') ? 'selected' : '' }}>DP 50% (Uang Muka)</option>
                    <option value="belum" {{ ($paymentStatus === 'belum') ? 'selected' : '' }}>Belum Lunas</option>
                </select>
            </div>

            <div class="col-lg-3 col-md-4 pt-1">
                <label for="payment_method" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-wallet2 text-primary me-1"></i>Cara Bayar
                </label>
                <select name="payment_method" id="payment_method" class="form-select form-select-sm">
                    <option value="semua" {{ ($paymentMethod === 'semua' || empty($paymentMethod)) ? 'selected' : '' }}>Semua Cara Bayar</option>
                    <option value="transfer" {{ ($paymentMethod === 'transfer') ? 'selected' : '' }}>Bayar Transfer (Bank Jatim)</option>
                    <option value="cash" {{ ($paymentMethod === 'cash') ? 'selected' : '' }}>Tunai di Toko (Kasir)</option>
                </select>
            </div>

            <div class="col-lg-3 col-md-4 pt-1">
                <label for="status" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-gear-wide-connected text-primary me-1"></i>Fase Produksi
                </label>
                <select name="status" id="status" class="form-select form-select-sm">
                    <option value="semua" {{ ($status === 'semua' || empty($status)) ? 'selected' : '' }}>Semua Fase</option>
                    <option value="menunggu_desain" {{ ($status === 'menunggu_desain') ? 'selected' : '' }}>Menunggu Desain</option>
                    <option value="proses_sablon" {{ ($status === 'proses_sablon') ? 'selected' : '' }}>Proses Sablon</option>
                    <option value="finishing" {{ ($status === 'finishing') ? 'selected' : '' }}>Finishing</option>
                    <option value="siap_diambil" {{ ($status === 'siap_diambil') ? 'selected' : '' }}>Siap Diambil</option>
                    <option value="dikirim" {{ ($status === 'dikirim') ? 'selected' : '' }}>Sedang Dikirim</option>
                    <option value="selesai" {{ ($status === 'selesai') ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="col-lg-3 col-md-12 pt-1">
                <label for="q" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-search text-primary me-1"></i>Cari Transaksi
                </label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" id="q" class="form-control border-start-0" placeholder="No. Pesanan / Nama / WA..." value="{{ $search ?? '' }}">
                </div>
            </div>
        </form>
    </div>
</div>

{{-- 4 Stat Cards Ringkasan Eksekutif --}}
<div class="row g-3 mb-4">
    {{-- Card 1: Total Omzet Penjualan --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card report-stat-card shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <div class="rounded-3 p-3 d-flex align-items-center justify-content-center" style="background: rgba(29,78,216,0.12); width: 48px; height: 48px;">
                            <i class="bi bi-cash-stack text-primary fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="font-size: 0.725rem; letter-spacing: 0.05em;">Total Penjualan</p>
                        <h4 class="fw-bold mb-1 text-dark stat-amount" title="Rp {{ number_format($totalRevenue, 0, ',', '.') }}">
                            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                        </h4>
                        <small class="text-muted d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                            <i class="bi bi-graph-up-arrow text-primary"></i>
                            <span>Omzet kotor seluruh pesanan</span>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 2: Pembayaran Lunas (Kas Masuk Riil) --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card report-stat-card shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <div class="rounded-3 p-3 d-flex align-items-center justify-content-center" style="background: rgba(16,185,129,0.12); width: 48px; height: 48px;">
                            <i class="bi bi-check2-circle text-success fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="font-size: 0.725rem; letter-spacing: 0.05em;">Pembayaran Lunas</p>
                        <h4 class="fw-bold mb-1 text-success stat-amount" title="Rp {{ number_format($actualCashIn, 0, ',', '.') }}">
                            Rp {{ number_format($actualCashIn, 0, ',', '.') }}
                        </h4>
                        <small class="text-muted d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                            <i class="bi bi-shield-check text-success"></i>
                            <span>Kas masuk terverifikasi (Lunas + DP)</span>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 3: Volume Pesanan --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card report-stat-card shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <div class="rounded-3 p-3 d-flex align-items-center justify-content-center" style="background: rgba(2, 132, 199, 0.12); width: 48px; height: 48px;">
                            <i class="bi bi-receipt-cutoff fs-4" style="color: #0284c7;"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="font-size: 0.725rem; letter-spacing: 0.05em;">Volume Transaksi</p>
                        <h4 class="fw-bold mb-1 text-dark stat-amount">
                            {{ number_format($totalOrders) }} <span class="fs-6 fw-normal text-muted">Pesanan</span>
                        </h4>
                        <small class="text-muted d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                            <i class="bi bi-check-all" style="color: #0284c7;"></i>
                            <span>{{ number_format($completedCount) }} pesanan selesai</span>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 4: Dalam Pengerjaan --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card report-stat-card shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <div class="rounded-3 p-3 d-flex align-items-center justify-content-center" style="background: rgba(245,158,11,0.12); width: 48px; height: 48px;">
                            <i class="bi bi-hourglass-split text-warning fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="font-size: 0.725rem; letter-spacing: 0.05em;">Dalam Pengerjaan</p>
                        <h4 class="fw-bold mb-1 text-dark stat-amount">
                            {{ number_format($pendingCount) }} <span class="fs-6 fw-normal text-warning">Pesanan</span>
                        </h4>
                        <small class="text-muted d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                            <i class="bi bi-clock-history text-warning"></i>
                            <span>Antrean sablon & desain</span>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Bar Status Realisasi Kas Masuk (Kesehatan Keuangan) --}}
@php
    $paidPercentage = ($totalRevenue > 0) ? round(($actualCashIn / $totalRevenue) * 100) : 0;
@endphp
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3 p-md-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="small fw-bold text-dark">
                        <i class="bi bi-pie-chart me-1 text-primary"></i>Tingkat Pelunasan Pembayaran:
                    </span>
                    <span class="fw-bold text-primary small">{{ $paidPercentage }}% Terbayar</span>
                </div>
                <div class="progress" style="height: 10px; border-radius: 999px; background-color: #f1f5f9;">
                    <div class="progress-bar bg-success rounded-pill" role="progressbar" style="width: {{ $paidPercentage }}%;" aria-valuenow="{{ $paidPercentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="d-flex flex-wrap gap-3 mt-2 small text-muted" style="font-size: 0.75rem;">
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>Lunas 100%: <strong>Rp {{ number_format($fullLunasSum, 0, ',', '.') }}</strong></span>
                    <span><i class="bi bi-coin text-warning me-1"></i>DP 50% Masuk: <strong>Rp {{ number_format($dpReceivedSum, 0, ',', '.') }}</strong></span>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="d-flex justify-content-between justify-content-lg-end gap-4 text-end">
                    <div>
                        <small class="text-muted d-block" style="font-size: 0.75rem;">Kas Masuk (Lunas):</small>
                        <span class="fw-bold text-success fs-6">Rp {{ number_format($actualCashIn, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-start ps-3">
                        <small class="text-muted d-block" style="font-size: 0.75rem;">Piutang / Belum Lunas:</small>
                        <span class="fw-bold text-danger fs-6">Rp {{ number_format($totalReceivable, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Data Transaksi Rekapitulasi Detail --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
    <div class="card-header bg-white p-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="fw-bold mb-1 text-dark d-flex align-items-center gap-2">
                <i class="bi bi-table text-primary"></i>Rincian Rekapitulasi Transaksi
            </h5>
            <small class="text-muted">
                @if($startDate && $endDate)
                    Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</strong>
                @elseif($startDate)
                    Periode: <strong>Mulai {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }}</strong>
                @else
                    Periode: <strong>Seluruh Transaksi Terdata</strong>
                @endif
            </small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-semibold">
                <i class="bi bi-database me-1 text-secondary"></i>{{ $orders->total() }} Transaksi
            </span>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-report">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 45px;">No</th>
                        <th style="min-width: 140px;">No Pesanan</th>
                        <th style="min-width: 170px;">Pelanggan</th>
                        <th style="min-width: 220px;">Layanan / Produk Cetak</th>
                        <th style="min-width: 130px;">Tanggal Masuk</th>
                        <th style="min-width: 140px;">Status Produksi</th>
                        <th style="min-width: 170px;">Pembayaran & DP</th>
                        <th class="text-end" style="min-width: 120px;">Nominal Total</th>
                        <th class="text-center pe-4" style="min-width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="ps-4 fw-semibold text-muted">{{ $orders->firstItem() + $loop->index }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="fw-bold text-decoration-none text-primary d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-receipt text-secondary"></i>
                                    <span>{{ $order->order_number }}</span>
                                </a>
                            </td>
                            <td>
                                <span class="fw-bold d-block text-dark">{{ $order->customer->name ?? '-' }}</span>
                                @if(!empty($order->customer->whatsapp))
                                    <a href="https://wa.me/{{ $order->customer->whatsapp }}" target="_blank" class="text-success text-decoration-none small d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-whatsapp"></i>
                                        <span>{{ $order->customer->whatsapp }}</span>
                                    </a>
                                @endif
                            </td>
                            <td>
                                @if($order->orderItems->count() > 0)
                                    @foreach($order->orderItems as $item)
                                        <div class="small text-secondary mb-1">
                                            <i class="bi bi-dot text-primary"></i>
                                            <strong>{{ $item->product->name ?? 'Produk' }}</strong>
                                            <span class="badge bg-light text-secondary border ms-1">{{ $item->quantity }}x</span>
                                            @if(!empty($item->specification))
                                                <div class="text-muted" style="font-size: 0.72rem; margin-left: 14px;">
                                                    Spek: {{ Str::limit($item->specification, 45) }}
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="d-block text-dark fw-medium">{{ $order->created_at->translatedFormat('d M Y') }}</span>
                                <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $order->created_at->format('H:i') }} WIB</small>
                            </td>
                            <td>
                                @if($order->status === 'selesai')
                                    <span class="status-badge bg-success text-white">
                                        <i class="bi bi-patch-check-fill"></i> Selesai
                                    </span>
                                @elseif($order->status === 'dikirim')
                                    <span class="status-badge bg-info text-white">
                                        <i class="bi bi-truck"></i> Sedang Dikirim
                                    </span>
                                @elseif($order->status === 'siap_diambil')
                                    <span class="status-badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="bi bi-check-circle-fill"></i> Siap Diambil
                                    </span>
                                @elseif($order->status === 'finishing')
                                    <span class="status-badge bg-primary-subtle text-primary border border-primary-subtle">
                                        <i class="bi bi-stars"></i> Finishing
                                    </span>
                                @elseif($order->status === 'proses_sablon')
                                    <span class="status-badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                        <i class="bi bi-paint-bucket"></i> Proses Sablon
                                    </span>
                                @else
                                    <span class="status-badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                        <i class="bi bi-hourglass-split"></i> Menunggu Desain
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div>
                                    @if($order->payment_status === 'lunas')
                                        <span class="status-badge bg-success text-white mb-1">
                                            <i class="bi bi-check-lg"></i> Lunas
                                        </span>
                                    @elseif($order->payment_status === 'dp')
                                        <span class="status-badge bg-warning text-dark mb-1">
                                            <i class="bi bi-coin"></i> DP 50% Terbayar
                                        </span>
                                    @else
                                        <span class="status-badge bg-danger-subtle text-danger border border-danger-subtle mb-1">
                                            <i class="bi bi-exclamation-circle"></i> Belum Lunas
                                        </span>
                                    @endif
                                </div>
                                <div class="small text-muted" style="font-size: 0.75rem;">
                                    {{ ($order->payment_method ?? 'transfer') === 'cash' ? '💵 Bayar Tunai di Toko' : '💳 Bayar Transfer (Bank Jatim)' }}
                                </div>
                                @if($order->payment_status === 'dp' && $order->remaining_amount > 0)
                                    <div class="text-danger fw-semibold" style="font-size: 0.72rem;">
                                        Sisa: Rp {{ number_format($order->remaining_amount, 0, ',', '.') }}
                                    </div>
                                @endif
                                @if(!empty($order->payment_proof))
                                    <div>
                                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="badge bg-primary-subtle text-primary border text-decoration-none" style="font-size: 0.68rem;">
                                            <i class="bi bi-paperclip me-0.5"></i> Bukti Transfer
                                        </a>
                                    </div>
                                @endif
                            </td>
                            <td class="text-end fw-bold text-dark" style="white-space: nowrap;">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-1">
                                    {{-- Tombol Modal Detail Cepat --}}
                                    <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2 rounded-2" data-bs-toggle="modal" data-bs-target="#modalDetailOrder{{ $order->id }}" title="Lihat Rincian Detail Transaksi">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-light border py-1 px-2 rounded-2" title="Kelola & Update Pesanan">
                                        <i class="bi bi-pencil-square text-secondary"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <div class="py-4">
                                    <div class="mb-3">
                                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                            <i class="bi bi-inbox text-muted fs-1 opacity-50"></i>
                                        </div>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">Tidak Ada Data Transaksi</h6>
                                    <p class="text-muted small mb-3">Tidak ditemukan rekaman transaksi pada rentang periode atau kriteria yang Anda pilih.</p>
                                    @if($startDate || $endDate || $preset || $day || $year || $month || $paymentStatus || $status || $paymentMethod || $search)
                                        <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i>Tampilkan Semua Transaksi
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($orders->count() > 0)
                    <tfoot class="table-light border-top">
                        <tr>
                            <td colspan="7" class="text-end fw-bold ps-4 text-secondary">
                                Total Penjualan Halaman Ini ({{ $orders->count() }} Transaksi):
                            </td>
                            <td class="text-end fw-bold fs-6 text-primary" style="white-space: nowrap;">
                                Rp {{ number_format($orders->sum('total_amount'), 0, ',', '.') }}
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="7" class="text-end fw-bold ps-4 text-dark">
                                Total Akumulasi Seluruh Periode Terpilih:
                            </td>
                            <td class="text-end fw-bold fs-5 text-success" style="white-space: nowrap;">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
    @if($orders->hasPages())
        <div class="card-footer bg-white p-3 border-top d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    @endif
</div>

{{-- Modal Dialogs di Luar Tabel (Mencegah Kerusakan DOM HTML Table) --}}
@foreach($orders as $order)
    <div class="modal fade" id="modalDetailOrder{{ $order->id }}" tabindex="-1" aria-labelledby="modalDetailOrderLabel{{ $order->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-light p-3.5 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-receipt fs-5"></i>
                        </div>
                        <div>
                            <h6 class="modal-title fw-bold text-dark mb-0" id="modalDetailOrderLabel{{ $order->id }}">
                                Detail Transaksi #{{ $order->order_number }}
                            </h6>
                            <small class="text-muted">
                                Waktu: {{ $order->created_at->translatedFormat('l, d F Y - H:i') }} WIB
                            </small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    {{-- Informasi Pelanggan & Status --}}
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <span class="text-muted small text-uppercase fw-bold d-block mb-1" style="font-size: 0.72rem;">Data Pemesan</span>
                                <h6 class="fw-bold text-dark mb-1">{{ $order->customer->name ?? '-' }}</h6>
                                <p class="mb-1 small">
                                    <i class="bi bi-whatsapp text-success me-1"></i>
                                    <a href="https://wa.me/{{ $order->customer->whatsapp }}" target="_blank" class="fw-bold text-success text-decoration-none">
                                        {{ $order->customer->whatsapp ?? '-' }}
                                    </a>
                                </p>
                                <p class="text-secondary small mb-0">
                                    <i class="bi bi-geo-alt me-1 text-danger"></i>{{ $order->customer->address ?? 'Ambil langsung di toko' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <span class="text-muted small text-uppercase fw-bold d-block mb-1" style="font-size: 0.72rem;">Status & Pembayaran</span>
                                <div class="mb-2">
                                    <small class="text-muted d-block">Fase Pengerjaan:</small>
                                    <span class="badge bg-primary px-2.5 py-1 fw-semibold">
                                        {{ \App\Models\Order::statusList()[$order->status] ?? ucfirst($order->status) }}
                                    </span>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Status Kasir:</small>
                                    <span class="badge {{ $order->payment_status === 'lunas' ? 'bg-success' : ($order->payment_status === 'dp' ? 'bg-warning text-dark' : 'bg-danger') }} px-2.5 py-1">
                                        {{ \App\Models\Order::paymentStatusList()[$order->payment_status] ?? strtoupper($order->payment_status) }}
                                    </span>
                                    <span class="small text-muted ms-1">({{ ($order->payment_method ?? 'transfer') === 'cash' ? 'Bayar Tunai di Toko' : 'Bayar Transfer (Bank Jatim)' }})</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Rincian Item yang Dipesan --}}
                    <h6 class="fw-bold text-dark mb-2">
                        <i class="bi bi-box-seam me-1 text-primary"></i>Rincian Item Produk Dipesan:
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
                                                        <i class="bi bi-paperclip me-1"></i>Lihat File Desain Pelanggan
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
                                    <td colspan="3" class="text-end fw-bold py-2">Total Nilai Transaksi:</td>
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
                                    <td colspan="3" class="text-end py-1 text-muted small">Sisa Pelunasan Saat Selesai:</td>
                                    <td class="text-end pe-3 fw-bold text-danger py-1">Rp {{ number_format($order->remaining_amount, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                            </tfoot>
                        </table>
                    </div>

                    {{-- Bukti Transfer Jika Ada --}}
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
                                    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer" class="img-fluid rounded border shadow-xs" style="max-height: 200px; object-fit: contain;">
                                </div>
                            @endif
                            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Buka File Bukti Pembayaran Penuh
                            </a>
                        </div>
                    @endif

                    {{-- Riwayat Status Log --}}
                    <h6 class="fw-bold text-dark mb-2" style="font-size: 0.9rem;">
                        <i class="bi bi-clock-history me-1 text-primary"></i>Riwayat Progres Pengerjaan:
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
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-primary btn-sm px-3 fw-semibold">
                        <i class="bi bi-gear me-1"></i> Buka Halaman Kelola Pesanan
                    </a>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection
