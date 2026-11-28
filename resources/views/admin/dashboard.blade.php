@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
{{-- Stat Cards Utama --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="rounded-3 p-3" style="background: rgba(29,78,216,0.12);">
                            <i class="bi bi-receipt text-primary fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small mb-1">Total Pesanan</p>
                        <h4 class="fw-bold mb-0">{{ number_format($totalOrders) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="rounded-3 p-3" style="background: rgba(245,158,11,0.1);">
                            <i class="bi bi-hourglass-split text-warning fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small mb-1">Pesanan Pending</p>
                        <h4 class="fw-bold mb-0">{{ number_format($pendingOrders) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="rounded-3 p-3" style="background: rgba(244,63,94,0.12);">
                            <i class="bi bi-box-seam fs-4" style="color: #f43f5e;"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small mb-1">Total Produk</p>
                        <h4 class="fw-bold mb-0">{{ number_format($totalProducts) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="rounded-3 p-3" style="background: rgba(2, 132, 199, 0.12);">
                            <i class="bi bi-people fs-4" style="color: #0284c7 !important;"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small mb-1">Total Pelanggan</p>
                        <h4 class="fw-bold mb-0">{{ number_format($totalCustomers) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 4 Kotakan Status Fase Produksi (Menunggu Desain, Proses Sablon, Finishing, Siap Ambil) --}}
<div class="d-flex flex-wrap align-items-center justify-content-between mb-3 gap-2">
    <div>
        <h6 class="fw-bold mb-0 text-dark">
            <i class="bi bi-kanban me-2 text-primary"></i>Fase Produksi &amp; Status Pengerjaan
        </h6>
        <small class="text-muted">Pantau antrean sablon &amp; percetakan secara real-time berdasarkan tahapan produksi</small>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
        <i class="bi bi-list-check me-1"></i>Semua Pesanan
    </a>
</div>

<div class="row g-3 mb-4">
    {{-- Kotak 1: Menunggu Desain --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 status-card-hover" style="border-left: 4px solid #f59e0b !important;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="rounded-3 p-3 d-flex align-items-center justify-content-center" style="background: rgba(245,158,11,0.12); width: 50px; height: 50px;">
                            <i class="bi bi-pencil-square text-warning fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3 overflow-hidden">
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="font-size: 0.725rem; letter-spacing: 0.04em;">Menunggu Desain</p>
                        <h4 class="fw-bold mb-1 text-dark">{{ number_format($menungguDesainCount) }}</h4>
                        <a href="{{ route('admin.orders.index', ['status' => 'menunggu_desain']) }}" class="small text-warning text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
                            <span>Lihat Antrean</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kotak 2: Proses Sablon --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 status-card-hover" style="border-left: 4px solid #f97316 !important;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="rounded-3 p-3 d-flex align-items-center justify-content-center" style="background: rgba(249,115,22,0.12); width: 50px; height: 50px;">
                            <i class="bi bi-paint-bucket fs-4" style="color: #f97316;"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3 overflow-hidden">
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="font-size: 0.725rem; letter-spacing: 0.04em;">Proses Sablon</p>
                        <h4 class="fw-bold mb-1 text-dark">{{ number_format($prosesSablonCount) }}</h4>
                        <a href="{{ route('admin.orders.index', ['status' => 'proses_sablon']) }}" class="small text-decoration-none fw-semibold d-inline-flex align-items-center gap-1" style="color: #f97316;">
                            <span>Sedang Dicetak</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kotak 3: Finishing --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 status-card-hover" style="border-left: 4px solid #db2777 !important;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="rounded-3 p-3 d-flex align-items-center justify-content-center" style="background: rgba(219,39,119,0.12); width: 50px; height: 50px;">
                            <i class="bi bi-stars fs-4" style="color: #db2777;"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3 overflow-hidden">
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="font-size: 0.725rem; letter-spacing: 0.04em;">Finishing</p>
                        <h4 class="fw-bold mb-1 text-dark">{{ number_format($finishingCount) }}</h4>
                        <a href="{{ route('admin.orders.index', ['status' => 'finishing']) }}" class="small text-decoration-none fw-semibold d-inline-flex align-items-center gap-1" style="color: #db2777;">
                            <span>QC &amp; Packing</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kotak 4: Siap Ambil --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 status-card-hover" style="border-left: 4px solid #1d4ed8 !important;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="rounded-3 p-3 d-flex align-items-center justify-content-center" style="background: rgba(29,78,216,0.14); width: 50px; height: 50px;">
                            <i class="bi bi-bag-check-fill fs-4" style="color: #1d4ed8;"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3 overflow-hidden">
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="font-size: 0.725rem; letter-spacing: 0.04em;">Siap Ambil</p>
                        <h4 class="fw-bold mb-1 text-dark">{{ number_format($siapDiambilCount) }}</h4>
                        <a href="{{ route('admin.orders.index', ['status' => 'siap_diambil']) }}" class="small text-decoration-none fw-semibold d-inline-flex align-items-center gap-1" style="color: #1d4ed8;">
                            <span>Siap Diambil</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .status-card-hover {
        transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .status-card-hover:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08) !important;
    }
</style>

{{-- Recent Orders & Produk Terlaris Bulan Ini --}}
<div class="row g-3">
    {{-- Kolom Kiri: Pesanan Terbaru --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100 bg-white rounded-3">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history me-2 text-primary"></i>Pesanan Terbaru</h6>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.84rem;">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3 py-2.5">No Pesanan</th>
                                <th class="py-2.5">Pelanggan</th>
                                <th class="py-2.5">Total</th>
                                <th class="py-2.5">Status</th>
                                <th class="py-2.5 pe-3 text-end">Tgl</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td class="ps-3">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-decoration-none fw-bold text-primary">
                                            #{{ $order->order_number }}
                                        </a>
                                    </td>
                                    <td>{{ $order->customer->name ?? '-' }}</td>
                                    <td class="fw-bold text-dark">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                    <td>
                                        @switch($order->status)
                                            @case('menunggu_desain')
                                                <span class="badge bg-warning text-dark">Menunggu Desain</span>
                                                @break
                                            @case('proses_sablon')
                                                <span class="badge text-white" style="background-color: #f97316;">Proses Sablon</span>
                                                @break
                                            @case('finishing')
                                                <span class="badge text-white" style="background-color: #db2777;">Finishing</span>
                                                @break
                                            @case('siap_diambil')
                                                <span class="badge text-white" style="background-color: #1d4ed8;">Siap Diambil</span>
                                                @break
                                            @case('dikirim')
                                                <span class="badge text-white" style="background-color: #0284c7;">Sedang Dikirim</span>
                                                @break
                                            @case('selesai')
                                                <span class="badge bg-success">Selesai</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ $order->status }}</span>
                                        @endswitch
                                    </td>
                                    <td class="text-muted pe-3 text-end small">{{ $order->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        Belum ada pesanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Produk Terlaris Bulan Ini --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100 bg-white rounded-3">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-trophy-fill text-warning me-2"></i>Produk Terlaris
                    </h6>
                    <small class="text-muted">Bulan {{ Carbon\Carbon::now()->translatedFormat('F Y') }}</small>
                </div>
                <a href="{{ route('admin.products.index', ['sort' => 'terlaris', 'preset' => 'bulan_ini']) }}" class="btn btn-sm btn-outline-warning text-dark border-warning rounded-pill px-3 fw-semibold">
                    Semua Peringkat <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-3">
                @if($topProducts->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-1 opacity-50"></i>
                        <small>Belum ada data penjualan produk</small>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($topProducts as $idx => $tp)
                            <div class="list-group-item px-0 py-2.5 border-bottom border-light">
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold fs-6 flex-shrink-0 {{ $idx === 0 ? 'bg-warning text-dark' : ($idx === 1 ? 'bg-secondary text-white' : ($idx === 2 ? 'bg-dark text-white' : 'bg-light text-secondary border')) }}" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                        #{{ $idx + 1 }}
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <strong class="text-dark d-block text-truncate small" title="{{ $tp->name }}">{{ $tp->name }}</strong>
                                        <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 0.72rem;">
                                            <span>Terjual: <strong class="text-dark">{{ number_format($tp->sold_qty) }} pcs</strong></span>
                                            <span>&bull;</span>
                                            <span>{{ $tp->category->name ?? 'Percetakan' }}</span>
                                        </div>
                                    </div>
                                    <div class="text-end flex-shrink-0">
                                        <div class="fw-bold text-primary small">
                                            Rp {{ number_format($tp->sold_revenue, 0, ',', '.') }}
                                        </div>
                                        <small class="text-muted" style="font-size: 0.7rem;">omzet</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
