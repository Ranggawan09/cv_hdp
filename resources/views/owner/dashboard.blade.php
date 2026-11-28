@extends('layouts.app')

@section('title', 'Dashboard Pemilik Toko - Laporan Omset & Finansial')

@push('styles')
<style>
    /* Executive Card Accents */
    .owner-card-hero {
        background: linear-gradient(135deg, #0b1736 0%, #102454 50%, #1d4ed8 100%);
        color: #ffffff;
        border-radius: 1rem;
        position: relative;
        overflow: hidden;
    }
    .owner-card-hero::after {
        content: '';
        position: absolute;
        top: -40%;
        right: -10%;
        width: 320px;
        height: 320px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.15) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .kpi-stat-card {
        border-radius: 0.85rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        border: 1px solid rgba(226, 232, 240, 0.8);
        cursor: pointer;
    }
    .kpi-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px -5px rgba(29, 78, 216, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.04) !important;
        border-color: #3b82f6 !important;
    }
    .kpi-click-badge {
        font-size: 0.68rem;
        transition: all 0.2s ease;
    }
    .kpi-stat-card:hover .kpi-click-badge {
        background-color: #1d4ed8 !important;
        color: #ffffff !important;
        border-color: #1d4ed8 !important;
    }

    .stat-icon-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Rank Badges */
    .rank-badge {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.8rem;
    }
    .rank-1 { background-color: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
    .rank-2 { background-color: #e2e8f0; color: #475569; border: 1px solid #cbd5e1; }
    .rank-3 { background-color: #ffedd5; color: #c2410c; border: 1px solid #fed7aa; }
    .rank-other { background-color: #f1f5f9; color: #64748b; }

    /* CSS Bar Chart (Fallback & Pure Rendering) */
    .bar-chart-container {
        display: flex;
        align-items: flex-end;
        gap: 12px;
        height: 210px;
        padding-top: 25px;
        border-bottom: 2px solid #e2e8f0;
    }
    .bar-col {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        height: 100%;
        justify-content: flex-end;
    }
    .bar-fill {
        width: 100%;
        max-width: 44px;
        background: linear-gradient(180deg, #3b82f6 0%, #1d4ed8 100%);
        border-radius: 6px 6px 0 0;
        transition: height 0.6s ease;
        position: relative;
        min-height: 4px;
    }
    .bar-fill:hover {
        background: linear-gradient(180deg, #60a5fa 0%, #2563eb 100%);
    }
    .bar-tooltip {
        position: absolute;
        top: -26px;
        left: 50%;
        transform: translateX(-50%);
        background: #0f172a;
        color: #fff;
        padding: 2px 6px;
        font-size: 0.68rem;
        border-radius: 4px;
        white-space: nowrap;
        opacity: 0.9;
        font-weight: 600;
    }
    .bar-label {
        font-size: 0.725rem;
        color: #64748b;
        margin-top: 8px;
        font-weight: 600;
        text-align: center;
    }
</style>
@endpush

@section('content')
{{-- 1. Executive Hero Header --}}
<div class="owner-card-hero p-4 p-md-4 mb-4 shadow-sm">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <div class="d-inline-flex align-items-center gap-2 px-2.5 py-1 rounded-pill bg-white bg-opacity-10 text-white mb-2" style="font-size: 0.78rem;">
                <i class="bi bi-shield-check text-warning"></i>
                <span class="fw-semibold">Portal Eksekutif &bull; Pimpinan CV Hari Dua Putra</span>
            </div>
            <h3 class="fw-bold text-white mb-1">
                Dashboard Finansial &amp; Performa Omset
            </h3>
            <p class="text-white-50 mb-0 small" style="max-width: 680px;">
                Pantau penerimaan kas, realisasi pesanan lunas, saldo tagihan piutang, dan tren pendapatan workshop secara real-time.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                <a href="{{ route('admin.reports.index', ['print' => 1, 'preset' => 'bulan_ini']) }}" target="_blank" class="btn btn-warning text-dark fw-bold rounded-pill px-3 py-2 shadow-sm d-inline-flex align-items-center gap-1.5" style="font-size: 0.85rem;">
                    <i class="bi bi-printer-fill"></i>
                    <span>Cetak Laporan Bulan Ini</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-light rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1.5" style="font-size: 0.85rem;">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Semua Laporan</span>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- 2. Row 4 Primary KPI Cards (Interaktif: Klik untuk Melihat Data Transaksi Otomatis) --}}
<div class="row g-3 mb-4">
    {{-- Card 1: Total Omset Keseluruhan --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-stat-card border-0 shadow-sm h-100 bg-white" data-bs-toggle="modal" data-bs-target="#modalTotalOmset" role="button" title="Klik untuk melihat rincian seluruh data transaksi">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Total Omset Toko</span>
                    <div class="d-flex align-items-center gap-1.5">
                        <span class="badge bg-light text-primary border rounded-pill px-2 py-0.5 kpi-click-badge">
                            <i class="bi bi-search me-0.5"></i>Lihat Data
                        </span>
                        <div class="stat-icon-wrapper" style="background: rgba(29, 78, 216, 0.1);">
                            <i class="bi bi-cash-stack text-primary fs-5"></i>
                        </div>
                    </div>
                </div>
                <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </h4>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2 small text-muted">
                    <span>Lunas: <strong class="text-success">Rp {{ number_format($lunasRevenue, 0, ',', '.') }}</strong></span>
                    <span>DP: <strong class="text-warning">Rp {{ number_format($dpRevenue, 0, ',', '.') }}</strong></span>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 2: Omset Bulan Ini --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-stat-card border-0 shadow-sm h-100 bg-white" data-bs-toggle="modal" data-bs-target="#modalBulanIni" role="button" title="Klik untuk melihat rincian transaksi bulan ini">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Omset Bulan Ini</span>
                    <div class="d-flex align-items-center gap-1.5">
                        <span class="badge bg-light text-success border rounded-pill px-2 py-0.5 kpi-click-badge">
                            <i class="bi bi-search me-0.5"></i>Lihat Data
                        </span>
                        <div class="stat-icon-wrapper" style="background: rgba(16, 185, 129, 0.1);">
                            <i class="bi bi-calendar-check text-success fs-5"></i>
                        </div>
                    </div>
                </div>
                <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">
                    Rp {{ number_format($thisMonthRevenue, 0, ',', '.') }}
                </h4>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2 small">
                    <span class="text-muted">{{ $thisMonthOrdersCount }} transaksi</span>
                    @if($monthGrowthPercent >= 0)
                        <span class="badge bg-success-subtle text-success fw-bold">
                            <i class="bi bi-arrow-up-right me-0.5"></i>+{{ $monthGrowthPercent }}% vs bln lalu
                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger fw-bold">
                            <i class="bi bi-arrow-down-right me-0.5"></i>{{ $monthGrowthPercent }}% vs bln lalu
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Card 3: Omset Hari Ini --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-stat-card border-0 shadow-sm h-100 bg-white" data-bs-toggle="modal" data-bs-target="#modalHariIni" role="button" title="Klik untuk melihat rincian transaksi hari ini">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Omset Hari Ini</span>
                    <div class="d-flex align-items-center gap-1.5">
                        <span class="badge bg-light text-warning border rounded-pill px-2 py-0.5 kpi-click-badge">
                            <i class="bi bi-search me-0.5"></i>Lihat Data
                        </span>
                        <div class="stat-icon-wrapper" style="background: rgba(245, 158, 11, 0.1);">
                            <i class="bi bi-lightning-charge text-warning fs-5"></i>
                        </div>
                    </div>
                </div>
                <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">
                    Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                </h4>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2 small text-muted">
                    <span>{{ $todayOrdersCount }} order hari ini</span>
                    <span>Kemarin: <strong>Rp {{ number_format($yesterdayRevenue, 0, ',', '.') }}</strong></span>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 4: Rata-rata Order & Piutang --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-stat-card border-0 shadow-sm h-100 bg-white" data-bs-toggle="modal" data-bs-target="#modalPiutang" role="button" title="Klik untuk melihat rincian tagihan piutang belum lunas">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Rata-rata Nilai Order (AOV)</span>
                    <div class="d-flex align-items-center gap-1.5">
                        <span class="badge bg-light text-danger border rounded-pill px-2 py-0.5 kpi-click-badge">
                            <i class="bi bi-search me-0.5"></i>Lihat Piutang
                        </span>
                        <div class="stat-icon-wrapper" style="background: rgba(139, 92, 246, 0.1);">
                            <i class="bi bi-calculator text-primary fs-5" style="color: #7c3aed !important;"></i>
                        </div>
                    </div>
                </div>
                <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">
                    Rp {{ number_format($averageOrderValue, 0, ',', '.') }}
                </h4>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2 small">
                    <span class="text-muted">Total {{ $totalOrders }} pesanan</span>
                    @if($unpaidRevenue > 0)
                        <span class="text-danger fw-semibold" title="{{ $unpaidOrdersCount }} pesanan belum lunas">
                            Piutang: Rp {{ number_format($unpaidRevenue, 0, ',', '.') }}
                        </span>
                    @else
                        <span class="text-success fw-semibold">
                            <i class="bi bi-check-circle me-1"></i>Nol Piutang
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 2b. Row Analisis Biaya Pokok, Jasa Desain & Estimasi Keuntungan Toko --}}
<div class="card border-0 shadow-sm rounded-3 bg-white mb-4 overflow-hidden">
    <div class="card-header bg-white border-0 pt-3.5 px-3.5 pb-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h6 class="fw-bold text-dark mb-0">
                <i class="bi bi-pie-chart text-success me-2"></i>Analisis Biaya Pokok, Jasa Desain &amp; Estimasi Keuntungan Toko
            </h6>
            <small class="text-muted">Perhitungan agregat bahan pokok, alokasi jasa desain, dan perolehan laba bersih dari seluruh produk</small>
        </div>
        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 fw-bold">
            <i class="bi bi-graph-up-arrow me-1"></i>Margin Laba Rata-rata: {{ $totalPeriodProfitMargin }}%
        </span>
    </div>
    <div class="card-body px-3.5 pt-2 pb-3.5">
        <div class="row g-3">
            {{-- Total Omset Terhitung --}}
            <div class="col-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-muted small fw-semibold">Omset Produk Terjual</span>
                        <span class="rounded-circle p-1 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                            <i class="bi bi-tag" style="font-size: 0.75rem;"></i>
                        </span>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">
                        Rp {{ number_format($totalPeriodProductSales, 0, ',', '.') }}
                    </h5>
                    <small class="text-muted" style="font-size: 0.72rem;">{{ number_format($totalPeriodProductQty) }} pcs total terjual</small>
                </div>
            </div>

            {{-- Biaya Bahan Pokok (HPP) --}}
            <div class="col-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background-color: #eff6ff; border: 1px solid #bfdbfe;">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-primary small fw-semibold">Total Bahan Pokok (HPP)</span>
                        <span class="rounded-circle p-1 bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                            <i class="bi bi-box-seam" style="font-size: 0.75rem;"></i>
                        </span>
                    </div>
                    <h5 class="fw-bold text-primary mb-1">
                        Rp {{ number_format($totalPeriodMaterialCost, 0, ',', '.') }}
                    </h5>
                    <div class="d-flex align-items-center justify-content-between text-muted" style="font-size: 0.72rem;">
                        <span>Kain, Flexi, Tinta, Kertas</span>
                        <span class="badge bg-primary text-white px-1.5 py-0.5">{{ $totalPeriodMaterialPercent }}%</span>
                    </div>
                </div>
            </div>

            {{-- Biaya Jasa Desain & Setting --}}
            <div class="col-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background-color: #faf5ff; border: 1px solid #e9d5ff;">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small fw-semibold" style="color: #7e22ce;">Total Jasa Desain</span>
                        <span class="rounded-circle p-1 text-white d-inline-flex align-items-center justify-content-center" style="background: #7e22ce; width: 24px; height: 24px;">
                            <i class="bi bi-palette" style="font-size: 0.75rem;"></i>
                        </span>
                    </div>
                    <h5 class="fw-bold mb-1" style="color: #6b21a8;">
                        Rp {{ number_format($totalPeriodDesignFee, 0, ',', '.') }}
                    </h5>
                    <div class="d-flex align-items-center justify-content-between text-muted" style="font-size: 0.72rem;">
                        <span>Setting layout &amp; film cetak</span>
                        <span class="badge text-white px-1.5 py-0.5" style="background: #7e22ce;">{{ $totalPeriodDesignPercent }}%</span>
                    </div>
                </div>
            </div>

            {{-- Total Keuntungan / Laba Bersih Toko --}}
            <div class="col-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background-color: #f0fdf4; border: 1px solid #bbf7d0;">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-success small fw-semibold">Estimasi Untung Bersih</span>
                        <span class="rounded-circle p-1 bg-success text-white d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                            <i class="bi bi-wallet2" style="font-size: 0.75rem;"></i>
                        </span>
                    </div>
                    <h5 class="fw-bold text-success mb-1">
                        +Rp {{ number_format($totalPeriodProfit, 0, ',', '.') }}
                    </h5>
                    <div class="d-flex align-items-center justify-content-between text-muted" style="font-size: 0.72rem;">
                        <span>Laba kotor operasional</span>
                        <span class="badge bg-success text-white px-1.5 py-0.5">Margin {{ $totalPeriodProfitMargin }}%</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Progress Bar Visual Proporsi Struktur Keuangan --}}
        <div class="mt-3 pt-2.5 border-top">
            <div class="d-flex justify-content-between text-muted small mb-1.5" style="font-size: 0.75rem;">
                <span><i class="bi bi-info-circle me-1"></i>Komposisi Nilai Finansial Penjualan Produk:</span>
                <div class="d-flex gap-3">
                    <span class="d-flex align-items-center gap-1">
                        <span class="badge rounded-pill bg-primary p-1"></span> Bahan Pokok ({{ $totalPeriodMaterialPercent }}%)
                    </span>
                    <span class="d-flex align-items-center gap-1">
                        <span class="badge rounded-pill p-1" style="background: #7e22ce;"></span> Jasa Desain ({{ $totalPeriodDesignPercent }}%)
                    </span>
                    <span class="d-flex align-items-center gap-1">
                        <span class="badge rounded-pill bg-success p-1"></span> Untung Bersih ({{ $totalPeriodProfitMargin }}%)
                    </span>
                </div>
            </div>
            <div class="progress" style="height: 10px; border-radius: 999px;">
                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $totalPeriodMaterialPercent }}%;" title="Bahan Pokok: {{ $totalPeriodMaterialPercent }}%"></div>
                <div class="progress-bar" role="progressbar" style="background-color: #7e22ce; width: {{ $totalPeriodDesignPercent }}%;" title="Jasa Desain: {{ $totalPeriodDesignPercent }}%"></div>
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $totalPeriodProfitMargin }}%;" title="Untung Bersih: {{ $totalPeriodProfitMargin }}%"></div>
            </div>
        </div>
    </div>
</div>

{{-- 3. Row Grafik Tren Bulanan & Saluran Kas Pembayaran --}}
<div class="row g-3 mb-4">
    {{-- Kolom Kiri: Tren Pendapatan 6 Bulan Terakhir --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100 bg-white rounded-3">
            <div class="card-header bg-white border-0 pt-3.5 px-3.5 pb-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-graph-up text-primary me-2"></i>Tren Pendapatan Bulanan (6 Bulan Terakhir)
                    </h6>
                    <small class="text-muted">Fluktuasi omset penjualan &amp; produksi sablon konveksi CV Hari Dua Putra</small>
                </div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1 small">
                    Tahun {{ Carbon\Carbon::now()->year }}
                </span>
            </div>
            <div class="card-body px-3.5 pt-3 pb-3">
                {{-- Diagram Batang Visual Responsive --}}
                <div class="bar-chart-container mb-3">
                    @php
                        $chartMax = $maxMonthlyRevenue > 0 ? $maxMonthlyRevenue * 1.15 : 1000000;
                    @endphp
                    @foreach($monthlyTrend as $trend)
                        @php
                            $heightPercent = $chartMax > 0 ? min(100, max(6, round(($trend['revenue'] / $chartMax) * 100))) : 6;
                        @endphp
                        <div class="bar-col">
                            <div class="bar-fill" style="height: {{ $heightPercent }}%;" title="{{ $trend['month_name'] }}: Rp {{ number_format($trend['revenue'], 0, ',', '.') }} ({{ $trend['orders_count'] }} pesanan)">
                                @if($trend['revenue'] > 0)
                                    <div class="bar-tooltip">Rp {{ number_format($trend['revenue'] / 1000, 0) }}k</div>
                                @endif
                            </div>
                            <div class="bar-label">{{ $trend['short_name'] }}</div>
                        </div>
                    @endforeach
                </div>

                {{-- Baris Rangkuman Bawah Grafik --}}
                <div class="row g-2 text-center pt-2 border-top">
                    <div class="col-4">
                        <small class="text-muted d-block" style="font-size: 0.725rem;">Total 6 Bulan</small>
                        <span class="fw-bold text-dark small">
                            Rp {{ number_format(collect($monthlyTrend)->sum('revenue'), 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="col-4 border-start border-end">
                        <small class="text-muted d-block" style="font-size: 0.725rem;">Bulan Berjalan</small>
                        <span class="fw-bold text-success small">
                            Rp {{ number_format($thisMonthRevenue, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="col-4">
                        <small class="text-muted d-block" style="font-size: 0.725rem;">Omset Tahun Ini</small>
                        <span class="fw-bold text-primary small">
                            Rp {{ number_format($thisYearRevenue, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Saluran Kas & Metode Pembayaran --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100 bg-white rounded-3">
            <div class="card-header bg-white border-0 pt-3.5 px-3.5 pb-0">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <div class="rounded-2 p-1.5 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; flex-shrink: 0;">
                        <i class="bi bi-cash-stack fs-6"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-0">Arus Kas &amp; Saluran Bayar</h6>
                </div>
                <small class="text-muted d-block">Komposisi metode pembayaran yang dipilih konsumen</small>
            </div>
            <div class="card-body px-3.5 pt-3 pb-3">
                {{-- Transfer Bank / QRIS --}}
                <div class="mb-3.5 p-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                    <div class="d-flex align-items-center justify-content-between mb-1.5">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-2 p-1.5 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                                <i class="bi bi-bank2" style="font-size: 0.85rem;"></i>
                            </span>
                            <span class="fw-bold text-dark small">Transfer Bank / QRIS</span>
                        </div>
                        <span class="fw-bold text-primary small">{{ $transferPercent }}%</span>
                    </div>
                    <div class="progress mb-2" style="height: 6px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $transferPercent }}%;"></div>
                    </div>
                    <div class="d-flex justify-content-between text-muted" style="font-size: 0.75rem;">
                        <span>Rp {{ number_format($transferRevenue, 0, ',', '.') }}</span>
                        <span>{{ $transferCount }} pesanan</span>
                    </div>
                </div>

                {{-- Tunai / Cash Kasir --}}
                <div class="mb-3.5 p-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                    <div class="d-flex align-items-center justify-content-between mb-1.5">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-2 p-1.5 bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                                <i class="bi bi-cash-stack" style="font-size: 0.85rem;"></i>
                            </span>
                            <span class="fw-bold text-dark small">Tunai di Kasir Workshop</span>
                        </div>
                        <span class="fw-bold text-success small">{{ $cashPercent }}%</span>
                    </div>
                    <div class="progress mb-2" style="height: 6px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $cashPercent }}%;"></div>
                    </div>
                    <div class="d-flex justify-content-between text-muted" style="font-size: 0.75rem;">
                        <span>Rp {{ number_format($cashRevenue, 0, ',', '.') }}</span>
                        <span>{{ $cashCount }} pesanan</span>
                    </div>
                </div>

                {{-- Status Pelunasan Pembayaran --}}
                <div class="pt-2 border-top">
                    <small class="text-muted fw-semibold d-block mb-2" style="font-size: 0.75rem;">Status Pelunasan Keseluruhan:</small>
                    <div class="d-flex align-items-center justify-content-between mb-1.5 small">
                        <span class="d-flex align-items-center gap-1.5">
                            <span class="badge rounded-pill bg-success p-1"></span> Lunas
                        </span>
                        <span class="fw-bold text-dark">{{ $lunasOrdersCount }} pesanan</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-1.5 small">
                        <span class="d-flex align-items-center gap-1.5">
                            <span class="badge rounded-pill bg-warning p-1"></span> DP (Uang Muka)
                        </span>
                        <span class="fw-bold text-dark">{{ $dpOrdersCount }} pesanan</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between small">
                        <span class="d-flex align-items-center gap-1.5">
                            <span class="badge rounded-pill bg-danger p-1"></span> Belum Lunas
                        </span>
                        <span class="fw-bold text-dark">{{ $unpaidOrdersCount }} pesanan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 4. Row Seluruh Katalog Produk & Peringkat Terlaris (Tabel Rapi & Mudah Dipahami) --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-white rounded-3 overflow-hidden">
            <div class="card-header bg-white border-0 pt-3.5 px-3.5 pb-2">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2.5">
                    <div>
                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-trophy-fill text-warning fs-5"></i>
                            <span>5 Produk Kontributor Omset Terbesar &amp; Seluruh Katalog Produk</span>
                        </h6>
                        <small class="text-muted">
                            Tabel rincian seluruh produk diurutkan dari yang paling laris berdasarkan pesanan, omset, dan perolehan keuntungan toko ({{ $topProducts->count() }} Produk Ditampilkan)
                        </small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @if(!empty($productYear) && !empty($productMonth))
                            @php
                                $mName = \Carbon\Carbon::createFromDate((int)$productYear, (int)$productMonth, 1)->translatedFormat('F Y');
                            @endphp
                            <span class="badge bg-primary text-white rounded-pill px-3 py-1.5 fw-semibold">
                                <i class="bi bi-calendar-check me-1"></i>Periode: {{ $mName }}
                            </span>
                        @elseif(!empty($productYear))
                            <span class="badge bg-primary text-white rounded-pill px-3 py-1.5 fw-semibold">
                                <i class="bi bi-calendar-check me-1"></i>Tahun {{ $productYear }}
                            </span>
                        @else
                            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1.5 fw-semibold">
                                <i class="bi bi-calendar-event me-1"></i>Semua Waktu
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Filter Periode Bulan & Tahun Khusus Produk --}}
                <div class="p-2.5 rounded-3 mb-1" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                    <form action="{{ route('owner.dashboard') }}" method="GET" class="row g-2 align-items-center">
                        <div class="col-auto">
                            <span class="small fw-bold text-secondary d-flex align-items-center gap-1">
                                <i class="bi bi-funnel"></i> Filter Peringkat:
                            </span>
                        </div>
                        <div class="col-sm-4 col-md-3">
                            <select name="product_month" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">Semua Bulan (Sepanjang Tahun)</option>
                                @php
                                    $mList = [
                                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                    ];
                                @endphp
                                @foreach($mList as $mNum => $mTxt)
                                    <option value="{{ $mNum }}" {{ (int)($productMonth ?? 0) === $mNum ? 'selected' : '' }}>
                                        {{ $mTxt }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-3 col-md-2">
                            <select name="product_year" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">Semua Tahun</option>
                                @foreach($productYears ?? [Carbon\Carbon::now()->year, Carbon\Carbon::now()->year - 1] as $pYr)
                                    <option value="{{ $pYr }}" {{ (string)($productYear ?? '') === (string)$pYr ? 'selected' : '' }}>
                                        Tahun {{ $pYr }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-auto d-flex gap-1.5">
                            <button type="submit" class="btn btn-sm btn-primary px-3 fw-semibold">
                                <i class="bi bi-filter me-1"></i>Terapkan
                            </button>
                            @if($productYear || $productMonth || $productPreset)
                                <a href="{{ route('owner.dashboard') }}" class="btn btn-sm btn-outline-secondary px-2.5" title="Reset Filter">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                                </a>
                            @endif
                        </div>
                        <div class="col-auto ms-auto text-muted small">
                            <span><i class="bi bi-info-circle text-primary me-1"></i>Klik tombol <strong>Atur</strong> untuk menyesuaikan HPP Bahan &amp; Jasa Desain</span>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card-body p-0">
                @if($topProducts->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                        <h6>Belum ada data produk di sistem</h6>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.835rem;">
                            <thead class="table-light text-muted small border-bottom border-top">
                                <tr>
                                    <th class="ps-3.5 text-center" style="width: 85px;">Peringkat</th>
                                    <th style="min-width: 220px;">Produk &amp; Kategori</th>
                                    <th class="text-end" style="min-width: 110px;">Harga Satuan</th>
                                    <th class="text-end" style="min-width: 125px;">Bahan: (HPP)</th>
                                    <th class="text-end" style="min-width: 115px;">Desain:</th>
                                    <th class="text-end" style="min-width: 135px;">Untung: / Pcs</th>
                                    <th class="text-center" style="min-width: 95px;">Volume Terjual</th>
                                    <th class="text-end" style="min-width: 130px;">Total Omzet</th>
                                    <th class="text-end" style="min-width: 135px;">Total Untung Toko</th>
                                    <th class="text-center pe-3.5" style="width: 95px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topProducts as $index => $item)
                                    @php
                                        $prodShare = $totalPeriodProductSales > 0 ? round(($item->total_sales / $totalPeriodProductSales) * 100, 1) : 0;
                                    @endphp
                                    <tr>
                                        {{-- 1. Peringkat --}}
                                        <td class="ps-3.5 text-center">
                                            @if(!empty($item->sales_rank))
                                                @if($item->sales_rank === 1)
                                                    <span class="badge bg-warning text-dark px-2.5 py-1.5 rounded-pill fw-bold shadow-xs">
                                                        <i class="bi bi-trophy-fill me-0.5"></i>#1
                                                    </span>
                                                @elseif($item->sales_rank === 2)
                                                    <span class="badge bg-secondary text-white px-2.5 py-1.5 rounded-pill fw-bold">
                                                        <i class="bi bi-award-fill me-0.5"></i>#2
                                                    </span>
                                                @elseif($item->sales_rank === 3)
                                                    <span class="badge bg-dark text-white px-2.5 py-1.5 rounded-pill fw-bold">
                                                        <i class="bi bi-medal-fill me-0.5"></i>#3
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-secondary border px-2 py-1 rounded-pill fw-semibold">
                                                        #{{ $item->sales_rank }}
                                                    </span>
                                                @endif
                                            @else
                                                <span class="badge bg-light text-muted border px-2 py-1 rounded-pill small" title="Belum ada penjualan">-</span>
                                            @endif
                                        </td>

                                        {{-- 2. Produk & Kategori --}}
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item->image)
                                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="rounded-2 me-2.5 border" style="width: 38px; height: 38px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded-2 p-1 me-2.5 text-primary d-flex align-items-center justify-content-center border" style="width: 38px; height: 38px;">
                                                        <i class="bi bi-box-seam fs-6"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <strong class="text-dark d-block fw-semibold text-truncate" style="max-width: 240px;" title="{{ $item->name }}">
                                                        {{ $item->name }}
                                                    </strong>
                                                    <span class="badge bg-light text-secondary border rounded-pill" style="font-size: 0.7rem;">
                                                        {{ $item->category->name ?? 'Percetakan' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- 3. Harga Jual Satuan --}}
                                        <td class="text-end fw-bold text-dark">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </td>

                                        {{-- 4. Biaya Bahan Pokok (HPP) --}}
                                        <td class="text-end">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 0.78rem;">
                                                Bahan: Rp {{ number_format($item->material_cost, 0, ',', '.') }}
                                            </span>
                                        </td>

                                        {{-- 5. Biaya Jasa Desain --}}
                                        <td class="text-end">
                                            <span class="badge px-2 py-1" style="background-color: #faf5ff; color: #7e22ce; border: 1px solid #e9d5ff; font-size: 0.78rem;">
                                                Desain: Rp {{ number_format($item->design_fee, 0, ',', '.') }}
                                            </span>
                                        </td>

                                        {{-- 6. Untung per Pcs (Margin %) --}}
                                        <td class="text-end">
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-bold" style="font-size: 0.8rem;">
                                                Untung: +Rp {{ number_format($item->unit_profit, 0, ',', '.') }}
                                            </span>
                                            <small class="d-block text-muted mt-0.5" style="font-size: 0.69rem;">
                                                Margin {{ $item->unit_profit_margin }}%
                                            </small>
                                        </td>

                                        {{-- 7. Terjual --}}
                                        <td class="text-center">
                                            @if($item->total_qty > 0)
                                                <span class="fw-bold text-dark fs-6">{{ number_format($item->total_qty) }}</span>
                                                <span class="text-muted small">pcs</span>
                                            @else
                                                <span class="text-muted small">0 pcs</span>
                                            @endif
                                        </td>

                                        {{-- 8. Total Omset --}}
                                        <td class="text-end">
                                            @if($item->total_sales > 0)
                                                <strong class="text-dark d-block">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</strong>
                                                <div class="d-flex align-items-center justify-content-end gap-1 mt-0.5">
                                                    <div class="progress" style="width: 45px; height: 4px; border-radius: 999px;">
                                                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $prodShare }}%;"></div>
                                                    </div>
                                                    <small class="text-muted" style="font-size: 0.68rem;">{{ $prodShare }}%</small>
                                                </div>
                                            @else
                                                <span class="text-muted small">Rp 0</span>
                                            @endif
                                        </td>

                                        {{-- 9. Total Untung Toko --}}
                                        <td class="text-end">
                                            @if($item->total_profit > 0)
                                                <span class="badge bg-success text-white px-2.5 py-1.5 rounded-pill fw-bold shadow-xs" style="font-size: 0.82rem;">
                                                    +Rp {{ number_format($item->total_profit, 0, ',', '.') }}
                                                </span>
                                            @else
                                                <span class="text-muted small">Rp 0</span>
                                            @endif
                                        </td>

                                        {{-- 10. Aksi --}}
                                        <td class="text-center pe-3.5">
                                            <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2.5 rounded-pill shadow-xs" style="font-size: 0.75rem;" data-bs-toggle="modal" data-bs-target="#modalEditBiaya{{ $item->id }}" title="Ubah Biaya Bahan Pokok &amp; Jasa Desain">
                                                <i class="bi bi-pencil-square me-1"></i>Atur
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light border-top fw-semibold small">
                                <tr>
                                    <td colspan="6" class="ps-3.5 text-muted">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span><i class="bi bi-check2-circle text-success me-1"></i>Menampilkan seluruh <strong>{{ $topProducts->count() }}</strong> produk terdaftar dalam katalog toko.</span>
                                            <button type="button" class="btn btn-sm btn-link text-decoration-none fw-semibold p-0" data-bs-toggle="modal" data-bs-target="#modalSemuaPeringkatProduk">
                                                <i class="bi bi-arrows-fullscreen me-1"></i>Buka Modal Lengkap
                                            </button>
                                        </div>
                                    </td>
                                    <td class="text-center text-dark">
                                        <strong>{{ number_format($totalPeriodProductQty) }} pcs</strong>
                                    </td>
                                    <td class="text-end text-primary">
                                        <strong>Rp {{ number_format($totalPeriodProductSales, 0, ',', '.') }}</strong>
                                    </td>
                                    <td class="text-end text-success">
                                        <strong class="fs-6">+Rp {{ number_format($totalPeriodProfit, 0, ',', '.') }}</strong>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- 5. Row 10 Transaksi Finansial Terkini --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-white rounded-3">
            <div class="card-header bg-white border-0 pt-3.5 px-3.5 pb-0 d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-clock-history text-primary me-2"></i>Transaksi Finansial Terkini
                    </h6>
                    <small class="text-muted">10 order terbaru dan status penerimaan pembayarannya</small>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-1" style="font-size: 0.75rem;">
                    Rekap Transaksi
                </a>
            </div>
            <div class="card-body px-3.5 pt-2 pb-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.825rem;">
                        <thead class="text-muted small border-bottom">
                            <tr>
                                <th class="ps-0">No. Order</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th>Status Bayar</th>
                                <th class="text-end pe-0">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $order)
                                <tr>
                                    <td class="ps-0 fw-bold text-dark">
                                        <span class="text-primary">{{ $order->order_number }}</span>
                                        <div class="text-muted" style="font-size: 0.7rem;">
                                            {{ $order->created_at->format('d/m/y H:i') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark text-truncate" style="max-width: 130px;">
                                            {{ $order->customer->name ?? '-' }}
                                        </div>
                                        <small class="text-muted" style="font-size: 0.7rem;">{{ $order->customer->whatsapp ?? '' }}</small>
                                    </td>
                                    <td class="fw-bold text-dark">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @if($order->payment_method === 'cash')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0.5" style="font-size: 0.7rem;">
                                                <i class="bi bi-cash me-0.5"></i>Tunai
                                            </span>
                                        @else
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-0.5" style="font-size: 0.7rem;">
                                                <i class="bi bi-bank me-0.5"></i>Transfer
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($order->payment_status === 'lunas')
                                            <span class="badge bg-success text-white rounded-pill px-2 py-0.5" style="font-size: 0.7rem;">
                                                <i class="bi bi-check-circle-fill me-0.5"></i>Lunas
                                            </span>
                                        @elseif($order->payment_status === 'dp')
                                            <span class="badge bg-warning text-dark rounded-pill px-2 py-0.5" style="font-size: 0.7rem;">
                                                <i class="bi bi-clock-history me-0.5"></i>DP Masuk
                                            </span>
                                        @else
                                            <span class="badge bg-danger text-white rounded-pill px-2 py-0.5" style="font-size: 0.7rem;">
                                                <i class="bi bi-x-circle me-0.5"></i>Belum
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-0">
                                        <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-light border py-0.5 px-2 text-secondary" title="Buka Rekap Transaksi">
                                            <i class="bi bi-file-earmark-text"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL 1: Rincian Total Omset Toko --}}
<div class="modal fade" id="modalTotalOmset" tabindex="-1" aria-labelledby="modalTotalOmsetLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #0b1736 0%, #102454 50%, #1d4ed8 100%);">
                <div>
                    <h6 class="modal-title fw-bold text-white mb-0" id="modalTotalOmsetLabel">Rincian Data: Total Omset Toko</h6>
                    <small class="text-white-50">Menampilkan seluruh {{ $totalOrders }} pesanan transaksi &bull; Total Rp {{ number_format($totalRevenue, 0, ',', '.') }}</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                @include('owner.partials.modal-orders-table', ['orders' => $allOrders, 'emptyText' => 'Belum ada transaksi di toko.'])
            </div>
            <div class="modal-footer bg-light border-top d-flex flex-wrap justify-content-between py-2.5 px-3.5 gap-2">
                <div class="small text-muted">
                    <span>Lunas: <strong class="text-success">Rp {{ number_format($lunasRevenue, 0, ',', '.') }}</strong></span> &bull; 
                    <span>Belum Lunas: <strong class="text-danger">Rp {{ number_format($unpaidRevenue, 0, ',', '.') }}</strong></span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.reports.index', ['preset' => 'semua', 'print' => 1]) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="bi bi-printer me-1"></i> Cetak Laporan
                    </a>
                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3.5" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL 2: Rincian Omset Bulan Ini --}}
<div class="modal fade" id="modalBulanIni" tabindex="-1" aria-labelledby="modalBulanIniLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #065f46 0%, #059669 100%);">
                <div>
                    <h6 class="modal-title fw-bold text-white mb-0" id="modalBulanIniLabel">Rincian Data: Omset Bulan Ini ({{ Carbon\Carbon::now()->translatedFormat('F Y') }})</h6>
                    <small class="text-white-50">Tercatat {{ $thisMonthOrdersCount }} transaksi bulan ini &bull; Total Rp {{ number_format($thisMonthRevenue, 0, ',', '.') }}</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                @include('owner.partials.modal-orders-table', ['orders' => $thisMonthOrders, 'emptyText' => 'Belum ada transaksi pada bulan ini.'])
            </div>
            <div class="modal-footer bg-light border-top d-flex flex-wrap justify-content-between py-2.5 px-3.5 gap-2">
                <div class="small text-muted">
                    Total: <strong class="text-success">Rp {{ number_format($thisMonthRevenue, 0, ',', '.') }}</strong> ({{ $thisMonthOrdersCount }} pesanan)
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.reports.index', ['preset' => 'bulan_ini', 'print' => 1]) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="bi bi-printer me-1"></i> Cetak Laporan Bulan Ini
                    </a>
                    <button type="button" class="btn btn-sm btn-success rounded-pill px-3.5" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL 3: Rincian Omset Hari Ini --}}
<div class="modal fade" id="modalHariIni" tabindex="-1" aria-labelledby="modalHariIniLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #b45309 0%, #d97706 100%);">
                <div>
                    <h6 class="modal-title fw-bold text-white mb-0" id="modalHariIniLabel">Rincian Data: Omset Hari Ini ({{ Carbon\Carbon::today()->translatedFormat('d F Y') }})</h6>
                    <small class="text-white-50">Tercatat {{ $todayOrdersCount }} transaksi hari ini &bull; Total Rp {{ number_format($todayRevenue, 0, ',', '.') }}</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                @include('owner.partials.modal-orders-table', ['orders' => $todayOrders, 'emptyText' => 'Belum ada transaksi yang masuk hari ini.'])
            </div>
            <div class="modal-footer bg-light border-top d-flex flex-wrap justify-content-between py-2.5 px-3.5 gap-2">
                <div class="small text-muted">
                    Total Hari Ini: <strong class="text-warning-emphasis">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.reports.index', ['preset' => 'hari_ini', 'print' => 1]) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="bi bi-printer me-1"></i> Cetak Laporan Hari Ini
                    </a>
                    <button type="button" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-3.5" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL 4: Rincian Piutang Belum Lunas --}}
<div class="modal fade" id="modalPiutang" tabindex="-1" aria-labelledby="modalPiutangLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);">
                <div>
                    <h6 class="modal-title fw-bold text-white mb-0" id="modalPiutangLabel">Rincian Data: Tagihan &amp; Piutang Belum Lunas</h6>
                    <small class="text-white-50">Menampilkan {{ $unpaidOrdersCount }} pesanan belum lunas &bull; Total Piutang Rp {{ number_format($unpaidRevenue, 0, ',', '.') }}</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                @include('owner.partials.modal-orders-table', ['orders' => $unpaidOrders, 'emptyText' => 'Alhamdulillah, tidak ada tagihan piutang belum lunas!'])
            </div>
            <div class="modal-footer bg-light border-top d-flex flex-wrap justify-content-between py-2.5 px-3.5 gap-2">
                <div class="small text-danger fw-semibold">
                    <i class="bi bi-info-circle me-1"></i>Sisa Piutang yang Perlu Ditagih: Rp {{ number_format($unpaidRevenue, 0, ',', '.') }}
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                        <i class="bi bi-list-check me-1"></i> Buka Rekap Laporan
                    </a>
                    <button type="button" class="btn btn-sm btn-danger rounded-pill px-3.5" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- MODAL 5: Rincian Lengkap Seluruh Produk & Struktur Biaya / Untung --}}
<div class="modal fade" id="modalSemuaPeringkatProduk" tabindex="-1" aria-labelledby="modalSemuaPeringkatProdukLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                <div>
                    <h6 class="modal-title fw-bold text-white mb-0" id="modalSemuaPeringkatProdukLabel">
                        <i class="bi bi-trophy text-warning me-2"></i>Rincian Seluruh Katalog Produk: Struktur Biaya Pokok, Desain &amp; Untung
                    </h6>
                    <small class="text-white-50">Menampilkan {{ $topProducts->count() }} produk terdata beserta perolehan laba kotor toko</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                        <thead class="table-light text-muted small border-bottom">
                            <tr>
                                <th class="ps-3 py-2.5" style="width: 50px;">#</th>
                                <th class="py-2.5" style="min-width: 200px;">Produk</th>
                                <th class="py-2.5">Kategori</th>
                                <th class="text-end py-2.5">Harga Jual</th>
                                <th class="text-end py-2.5">Bahan Pokok (HPP)</th>
                                <th class="text-end py-2.5">Jasa Desain</th>
                                <th class="text-end py-2.5">Untung / Pcs</th>
                                <th class="text-center py-2.5">Terjual</th>
                                <th class="text-end py-2.5">Total Omzet</th>
                                <th class="text-end py-2.5">Total Untung</th>
                                <th class="text-center pe-3 py-2.5">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $item)
                                <tr>
                                    <td class="ps-3">
                                        @if(!empty($item->sales_rank))
                                            <span class="badge {{ $item->sales_rank === 1 ? 'bg-warning text-dark' : ($item->sales_rank === 2 ? 'bg-secondary text-white' : ($item->sales_rank === 3 ? 'bg-dark text-white' : 'bg-light text-secondary border')) }} rounded-pill px-2 py-0.5 fw-bold">
                                                #{{ $item->sales_rank }}
                                            </span>
                                        @else
                                            <span class="badge bg-light text-muted border px-2 py-0.5 small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->image)
                                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="rounded me-2 border" style="width: 34px; height: 34px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded p-1 me-2 text-primary d-flex align-items-center justify-content-center border" style="width: 34px; height: 34px;">
                                                    <i class="bi bi-box-seam"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong class="text-dark d-block">{{ $item->name }}</strong>
                                                <small class="text-muted">{{ Str::limit($item->description ?? '', 35) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-secondary border">{{ $item->category->name ?? 'Percetakan' }}</span>
                                    </td>
                                    <td class="text-end fw-bold text-dark">
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end text-primary">
                                        Rp {{ number_format($item->material_cost, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end" style="color: #7e22ce;">
                                        Rp {{ number_format($item->design_fee, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end fw-bold text-success">
                                        +Rp {{ number_format($item->unit_profit, 0, ',', '.') }}
                                        <small class="d-block text-muted" style="font-size: 0.68rem;">({{ $item->unit_profit_margin }}%)</small>
                                    </td>
                                    <td class="text-center fw-bold text-dark">
                                        {{ number_format($item->total_qty) }} pcs
                                    </td>
                                    <td class="text-end fw-bold text-dark">
                                        Rp {{ number_format($item->total_sales, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end fw-bold text-success">
                                        +Rp {{ number_format($item->total_profit, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center pe-3">
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0.5 px-2 rounded-pill" style="font-size: 0.72rem;" data-bs-toggle="modal" data-bs-target="#modalEditBiaya{{ $item->id }}" data-bs-dismiss="modal">
                                            <i class="bi bi-pencil-square me-1"></i>Atur Biaya
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-4 text-muted">Belum ada data produk di sistem.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light border-top d-flex justify-content-between py-2 px-3.5">
                <div class="small text-muted">
                    Total: <strong class="text-success">+Rp {{ number_format($totalPeriodProfit, 0, ',', '.') }}</strong> keuntungan bersih dari seluruh produk.
                </div>
                <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- MODALS: Atur Biaya Bahan Pokok & Jasa Desain per Produk --}}
@foreach($topProducts as $item)
    <div class="modal fade" id="modalEditBiaya{{ $item->id }}" tabindex="-1" aria-labelledby="modalEditBiayaLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <form action="{{ route('owner.products.updateCost', $item->id) }}" method="POST">
                    @csrf
                    <div class="modal-header bg-light border-bottom">
                        <div>
                            <h6 class="modal-title fw-bold text-dark mb-0" id="modalEditBiayaLabel{{ $item->id }}">
                                <i class="bi bi-calculator text-primary me-1.5"></i>Atur Struktur Biaya &amp; Untung
                            </h6>
                            <small class="text-muted">Kelola HPP bahan pokok &amp; alokasi jasa desain</small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3 p-2.5 rounded-3 bg-light border">
                            <strong class="text-dark d-block small mb-1">{{ $item->name }}</strong>
                            <div class="d-flex align-items-center justify-content-between text-muted small" style="font-size: 0.75rem;">
                                <span>Kategori: <strong>{{ $item->category->name ?? 'Percetakan' }}</strong></span>
                                <span>Harga Jual: <strong class="text-primary fs-6">Rp {{ number_format($item->price, 0, ',', '.') }}</strong></span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="mat_cost_{{ $item->id }}" class="form-label small fw-semibold text-dark mb-1">
                                Biaya Bahan Pokok (HPP) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="mat_cost_{{ $item->id }}" name="material_cost"
                                       value="{{ (int)$item->material_cost }}" min="0" required
                                       oninput="updateModalProfitPreview({{ $item->id }}, {{ (int)$item->price }})">
                            </div>
                            <small class="text-muted" style="font-size: 0.71rem;">Biaya kaos polos, tinta sablon plastisol/DTF, flexi banner, kertas art paper, jilid lem panas, dsb.</small>
                        </div>

                        <div class="mb-3">
                            <label for="des_fee_{{ $item->id }}" class="form-label small fw-semibold text-dark mb-1">
                                Biaya Jasa Desain &amp; Setting <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="des_fee_{{ $item->id }}" name="design_fee"
                                       value="{{ (int)$item->design_fee }}" min="0" required
                                       oninput="updateModalProfitPreview({{ $item->id }}, {{ (int)$item->price }})">
                            </div>
                            <small class="text-muted" style="font-size: 0.71rem;">Ongkos layouting, pemisahan film warna, raster cetak, atau pisau pond die-cut.</small>
                        </div>

                        <div class="p-3 rounded-3" style="background-color: #f0fdf4; border: 1px solid #bbf7d0;">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-success small fw-semibold">Estimasi Untung Bersih per Pcs:</span>
                                <span class="fw-bold text-success fs-6" id="modalProfitPreview{{ $item->id }}">
                                    +Rp {{ number_format($item->unit_profit, 0, ',', '.') }} ({{ $item->unit_profit_margin }}%)
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top py-2 px-3 d-flex justify-content-between">
                        <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3.5 fw-semibold shadow-xs">
                            <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@push('scripts')
<script>
function updateModalProfitPreview(id, price) {
    const matInput = document.getElementById('mat_cost_' + id);
    const desInput = document.getElementById('des_fee_' + id);
    const previewEl = document.getElementById('modalProfitPreview' + id);
    
    if (!matInput || !desInput || !previewEl) return;
    
    const mat = parseFloat(matInput.value) || 0;
    const des = parseFloat(desInput.value) || 0;
    const profit = Math.max(0, price - mat - des);
    const margin = price > 0 ? ((profit / price) * 100).toFixed(1) : 0;
    
    previewEl.textContent = '+Rp ' + profit.toLocaleString('id-ID') + ' (' + margin + '%)';
}
</script>
@endpush
@endsection
