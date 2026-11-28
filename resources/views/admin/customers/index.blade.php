@extends('layouts.app')

@section('title', 'Master Pelanggan')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Master Pelanggan</li>
            </ol>
        </nav>
        <h4 class="fw-bold mb-1">Master Pelanggan</h4>
        <p class="text-muted small mb-0">
            Daftar pelanggan berdasarkan data transaksi master pesanan yang telah <strong>Selesai</strong> atau berstatus <strong>Lunas</strong>.
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fs-6">
            <i class="bi bi-shield-check me-1"></i>{{ $completedOrders->total() }} Pesanan Selesai / Lunas
        </span>
    </div>
</div>

{{-- Bar Pencarian --}}
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.customers.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-9 col-lg-10">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" 
                           placeholder="Cari berdasarkan No. Pemesanan, Nama Pemesan, atau Produk..." 
                           value="{{ $search ?? '' }}">
                    @if(!empty($search))
                        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary" title="Hapus Filter">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-md-3 col-lg-2 d-grid">
                <button type="submit" class="btn btn-primary fw-semibold">
                    <i class="bi bi-filter me-1"></i>Filter Data
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Master Pelanggan --}}
<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light border-bottom text-uppercase fs-7 text-secondary" style="letter-spacing: 0.04em;">
                    <tr>
                        <th class="ps-3 py-3 text-center" width="60">No</th>
                        <th class="py-3" width="220">No Pemesanan</th>
                        <th class="py-3" width="260">Nama Pemesan</th>
                        <th class="py-3">Jumlah Produk yang Dipesan</th>
                        <th class="py-3" width="180">Status</th>
                        <th class="pe-3 py-3 text-center" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($completedOrders as $order)
                        @php
                            $totalQty = $order->orderItems->sum('quantity');
                            if ($totalQty == 0) $totalQty = 1;
                        @endphp
                        <tr>
                            {{-- No Urut --}}
                            <td class="ps-3 text-center text-muted fw-semibold">
                                {{ $loop->iteration + ($completedOrders->currentPage() - 1) * $completedOrders->perPage() }}
                            </td>

                            {{-- No Pemesanan --}}
                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="fw-bold font-monospace text-primary text-decoration-none d-inline-flex align-items-center gap-1 fs-6">
                                    <i class="bi bi-receipt"></i>#{{ $order->order_number }}
                                </a>
                                <small class="text-muted d-block mt-0.5" style="font-size: 0.78rem;">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $order->created_at ? $order->created_at->translatedFormat('d M Y, H:i') : '-' }} WIB
                                </small>
                            </td>

                            {{-- Nama Pemesan --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; flex-shrink: 0; font-size: 0.85rem;">
                                        {{ strtoupper(substr($order->customer->name ?? 'P', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $order->customer->name ?? 'Pelanggan Umum' }}</div>
                                        @if(!empty($order->customer->whatsapp))
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer->whatsapp) }}" target="_blank" class="small text-success text-decoration-none fw-semibold d-inline-flex align-items-center">
                                                <i class="bi bi-whatsapp me-1"></i>{{ $order->customer->whatsapp }}
                                            </a>
                                        @else
                                            <small class="text-muted">-</small>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Jumlah Produk yang Dipesan --}}
                            <td>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge bg-primary text-white px-2.5 py-1.5 fw-bold fs-6 shadow-xs">
                                        <i class="bi bi-box-seam me-1"></i>{{ number_format($totalQty, 0, ',', '.') }} pcs
                                    </span>
                                    <span class="text-muted small">
                                        ({{ $order->orderItems->count() }} jenis item)
                                    </span>
                                </div>
                                <div class="small text-secondary">
                                    @forelse($order->orderItems as $item)
                                        <div class="text-truncate" style="max-width: 420px;" title="{{ $item->product->name ?? 'Produk' }} ({{ $item->quantity }} pcs)">
                                            • <strong class="text-dark">{{ $item->product->name ?? 'Produk' }}</strong> 
                                            <span class="text-muted">({{ $item->quantity }} pcs)</span>
                                        </div>
                                    @empty
                                        <span class="text-muted">Produk pesanan kustom</span>
                                    @endforelse
                                </div>
                            </td>

                            {{-- Status Pesanan & Pembayaran --}}
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    @if($order->status === 'selesai')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small text-start">
                                            <i class="bi bi-check-circle-fill me-1"></i>Pesanan Selesai
                                        </span>
                                    @else
                                        <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 small text-start">
                                            <i class="bi bi-gear-fill me-1"></i>{{ \App\Models\Order::statusList()[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    @endif

                                    @if($order->payment_status === 'lunas')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small text-start">
                                            <i class="bi bi-cash-stack me-1"></i>Pembayaran Lunas
                                        </span>
                                    @elseif($order->payment_status === 'dp')
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 small text-start">
                                            <i class="bi bi-coin me-1"></i>DP (Uang Muka)
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- Aksi --}}
                            <td class="pe-3 text-center">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary shadow-xs px-2.5 py-1" title="Lihat Rincian Transaksi">
                                    <i class="bi bi-eye me-1"></i>Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="py-3">
                                    <i class="bi bi-clipboard-x fs-1 text-secondary opacity-50 d-block mb-2"></i>
                                    <h6 class="fw-semibold text-secondary mb-1">Belum Ada Data Pelanggan Selesai / Lunas</h6>
                                    <p class="small text-muted mb-0">
                                        Data pada tabel ini akan otomatis terisi ketika pesanan berstatus <strong>Selesai</strong> atau pembayaran <strong>Lunas</strong>.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($completedOrders->hasPages())
        <div class="card-footer bg-white border-top p-3 d-flex justify-content-between align-items-center">
            <small class="text-muted">
                Menampilkan {{ $completedOrders->firstItem() ?? 0 }} - {{ $completedOrders->lastItem() ?? 0 }} dari {{ $completedOrders->total() }} data
            </small>
            <div>
                {{ $completedOrders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
