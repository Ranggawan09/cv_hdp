@extends('layouts.app')

@section('title', 'Detail Pesanan: ' . $order->order_number)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Pesanan</a></li>
                <li class="breadcrumb-item active">{{ $order->order_number }}</li>
            </ol>
        </nav>
        <h3 class="fw-bold mb-0">Rincian Transaksi Pesanan</h3>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
        <button onclick="window.print()" class="btn btn-outline-dark">
            <i class="bi bi-printer me-1"></i>Cetak Nota
        </button>
        <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-primary">
            <i class="bi bi-pencil-square me-1"></i>Update Status / Pembayaran
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Info Header Nota & Status --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white p-4 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-1">Nota Pesanan #{{ $order->order_number }}</h5>
                    <small class="text-muted">Tanggal: {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</small>
                </div>
                <div>
                    @if($order->status === 'selesai')
                        <span class="badge px-3 py-2 fs-6 text-white" style="background-color: #16a34a;"><i class="bi bi-check-all me-1"></i>Selesai</span>
                    @elseif($order->status === 'dikirim')
                        <span class="badge px-3 py-2 fs-6 text-white" style="background-color: #0284c7;"><i class="bi bi-truck me-1"></i>Sedang Dikirim</span>
                    @elseif($order->status === 'siap_diambil')
                        <span class="badge px-3 py-2 fs-6 text-white" style="background-color: #1d4ed8;"><i class="bi bi-bag-check me-1"></i>Siap Diambil</span>
                    @elseif($order->status === 'finishing')
                        <span class="badge px-3 py-2 fs-6 text-white" style="background-color: #db2777;"><i class="bi bi-scissors me-1"></i>Finishing</span>
                    @elseif($order->status === 'proses_sablon')
                        <span class="badge px-3 py-2 fs-6 text-white" style="background-color: #f97316;"><i class="bi bi-gear-wide-connected me-1"></i>Proses Sablon/Cetak</span>
                    @else
                        <span class="badge bg-warning text-dark px-3 py-2 fs-6"><i class="bi bi-clock me-1"></i>Menunggu Desain</span>
                    @endif
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Item Produk</th>
                                <th>Kategori</th>
                                <th class="text-center">Kuantitas</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end pe-4">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td class="ps-4">
                                        <span class="fw-bold d-block">{{ $item->product->name ?? 'Produk Custom' }}</span>
                                        @if(!empty($item->specification))
                                            <div class="small text-muted mt-1"><strong>Spesifikasi:</strong> {{ $item->specification }}</div>
                                        @endif
                                        @if(!empty($item->design_file))
                                            <div class="mt-1">
                                                <a href="{{ asset('storage/' . $item->design_file) }}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.78rem;">
                                                    <i class="bi bi-file-earmark-arrow-down me-1"></i>Unduh File Desain
                                                </a>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                            {{ $item->product->category->name ?? 'Percetakan' }}
                                        </span>
                                    </td>
                                    <td class="text-center fw-semibold">{{ $item->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-end pe-4 fw-bold">
                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="4" class="text-end fw-bold ps-4">Total Tagihan:</td>
                                <td class="text-end pe-4 fw-bold fs-5 text-primary">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Log Riwayat Status --}}
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white p-4 border-bottom">
                <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Histori Perubahan Status Produksi</h5>
            </div>
            <div class="card-body p-4">
                @if($order->statusHistories->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($order->statusHistories as $history)
                            <div class="list-group-item px-0 py-3 d-flex align-items-start border-bottom">
                                <div class="bg-primary text-white rounded-circle p-2 me-3" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-check2"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="fw-bold mb-1 text-primary">
                                            {{ \App\Models\Order::statusList()[$history->status] ?? ucfirst($history->status) }}
                                        </h6>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ \Carbon\Carbon::parse($history->created_at)->translatedFormat('d M Y, H:i') }} WIB
                                        </small>
                                    </div>
                                    <p class="text-muted small mb-0">{{ $history->note ?? 'Perubahan status dicatat sistem.' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0 small">Belum ada riwayat status.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Info Pelanggan & Pembayaran --}}
    <div class="col-lg-4">
        {{-- Pelanggan --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white p-3 border-bottom">
                <h6 class="fw-bold mb-0"><i class="bi bi-person me-2"></i>Data Pelanggan</h6>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <small class="text-muted d-block">Nama Lengkap</small>
                    <span class="fw-bold fs-6">{{ $order->customer->name ?? '-' }}</span>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">Nomor WhatsApp</small>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer->whatsapp ?? '') }}" target="_blank" class="fw-semibold text-success text-decoration-none">
                        <i class="bi bi-whatsapp me-1"></i>{{ $order->customer->whatsapp ?? '-' }}
                    </a>
                </div>
                <div class="mb-0">
                    <small class="text-muted d-block">Alamat Pengiriman / Catatan</small>
                    <span>{{ $order->customer->address ?? 'Ambil di Toko' }}</span>
                </div>
            </div>
        </div>

        {{-- Pembayaran --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-cash-stack me-2"></i>Status & Bukti Pembayaran</h6>
                <span class="badge bg-light text-secondary border">
                    {{ $order->payment_type_label ?? (($order->payment_method ?? 'transfer') === 'cash' ? 'Cash / Tunai' : 'Transfer Bank') }}
                </span>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Metode Pembayaran:</span>
                    <strong class="text-dark">
                        @if(($order->payment_method ?? 'transfer') === 'cash')
                            <i class="bi bi-cash-stack text-success me-1"></i>Tunai / Cash (Kasir Toko)
                        @else
                            <i class="bi bi-bank text-primary me-1"></i>Transfer Bank Jatim (Rek: 0112837299)
                        @endif
                    </strong>
                </div>
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Skema Pembayaran:</span>
                    <span class="fw-semibold text-primary">{{ $order->payment_type_label ?? 'Transfer Bank' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Total Nilai Pesanan:</span>
                    <strong class="text-dark">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </div>
                @if($order->dp_amount > 0)
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">{{ $order->payment_type === 'dp_50' ? 'Uang Muka (DP 50%):' : 'Nominal Ditransfer:' }}</span>
                    <strong class="text-success">Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</strong>
                </div>
                @endif
                @if($order->remaining_amount > 0)
                <div class="d-flex justify-content-between mb-3 small">
                    <span class="text-muted">Sisa Pelunasan:</span>
                    <strong class="text-danger">Rp {{ number_format($order->remaining_amount, 0, ',', '.') }}</strong>
                </div>
                @endif

                <div class="text-center pt-2 border-top">
                    <span class="text-muted d-block small mb-1">Status Verifikasi Kasir:</span>
                    @if($order->payment_method === 'transfer' && is_null($order->payment_confirmed_at))
                        <span class="badge bg-warning text-dark px-3 py-2 fs-6 mb-1 border border-warning">
                            <i class="bi bi-hourglass-split text-danger me-1"></i>MENUNGGU KONFIRMASI KASIR
                        </span>
                        <p class="text-danger small mb-2 fw-semibold">Pembayaran transfer belum diverifikasi kasir toko. Pesanan harus dikonfirmasi terlebih dahulu sebelum proses pengerjaan dapat dimulai.</p>
                        <button type="button" class="btn btn-success btn-sm w-100 fw-bold shadow-xs py-2 mb-2" data-bs-toggle="modal" data-bs-target="#modalConfirmPaymentShow">
                            <i class="bi bi-check2-circle me-1"></i> Konfirmasi Pembayaran Kasir
                        </button>
                    @elseif($order->payment_status === 'lunas')
                        <span class="badge bg-success px-4 py-2 fs-6 mb-1"><i class="bi bi-check-circle-fill me-1"></i>LUNAS</span>
                        <p class="text-muted small mb-0">Pembayaran telah diverifikasi penuh.</p>
                        @if($order->payment_confirmed_by)
                            <small class="text-success d-block fw-semibold" style="font-size: 0.72rem;"><i class="bi bi-shield-check"></i> Dikonfirmasi: {{ $order->payment_confirmed_by }} ({{ $order->payment_confirmed_at?->translatedFormat('d M Y, H:i') }})</small>
                        @endif
                    @elseif($order->payment_status === 'dp')
                        <span class="badge bg-warning text-dark px-4 py-2 fs-6 mb-1"><i class="bi bi-coin me-1"></i>DP (UANG MUKA)</span>
                        <p class="text-muted small mb-0">Uang muka terverifikasi, pelunasan sisa tagihan saat pesanan diambil.</p>
                        @if($order->payment_confirmed_by)
                            <small class="text-success d-block fw-semibold" style="font-size: 0.72rem;"><i class="bi bi-shield-check"></i> Dikonfirmasi: {{ $order->payment_confirmed_by }} ({{ $order->payment_confirmed_at?->translatedFormat('d M Y, H:i') }})</small>
                        @endif
                    @else
                        <span class="badge bg-danger px-4 py-2 fs-6 mb-1">BELUM LUNAS</span>
                        <p class="text-muted small mb-0">Menunggu pembayaran atau transfer dari pelanggan.</p>
                    @endif
                </div>

                @if(!empty($order->payment_proof))
                    <div class="mt-3 pt-3 border-top">
                        <label class="form-label small fw-bold text-dark d-flex align-items-center mb-2">
                            <i class="bi bi-file-earmark-check text-primary me-1"></i> Bukti Transfer Pelanggan:
                        </label>
                        @php
                            $proofExt = pathinfo($order->payment_proof, PATHINFO_EXTENSION);
                        @endphp
                        @if(in_array(strtolower($proofExt), ['jpg', 'jpeg', 'png', 'webp']))
                            <div class="position-relative text-center border rounded-3 p-2 bg-light mb-2">
                                <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;">
                            </div>
                        @endif
                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="btn btn-outline-primary btn-sm w-100 fw-semibold">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka File Bukti Pembayaran
                        </a>
                    </div>
                @else
                    <div class="mt-3 pt-3 border-top text-center text-muted small">
                        <i class="bi bi-info-circle me-1"></i> Belum ada file bukti transfer dilampirkan.
                    </div>
                @endif
            </div>
        </div>

        {{-- WhatsApp Gateway Info --}}
        <div class="card border-0 shadow-sm rounded-3 bg-success bg-opacity-10 border-success border-opacity-25">
            <div class="card-body p-4">
                <h6 class="fw-bold text-success mb-2">
                    <i class="bi bi-whatsapp me-2"></i>WhatsApp Gateway API
                </h6>
                <p class="text-muted small mb-3">
                    Setiap kali Anda memperbarui status pesanan pada tombol di atas, notifikasi real-time otomatis dipicu ke nomor WhatsApp pelanggan (<strong>{{ $order->customer->whatsapp }}</strong>).
                </p>
                <a href="{{ route('tracking.show', $order->order_number) }}" target="_blank" class="btn btn-outline-success btn-sm w-100">
                    <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Tampilan Pelanggan
                </a>
            </div>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI PEMBAYARAN KASIR --}}
<div class="modal fade" id="modalConfirmPaymentShow" tabindex="-1" aria-labelledby="modalConfirmPaymentShowLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-success text-white p-3.5">
                <h6 class="modal-title fw-bold" id="modalConfirmPaymentShowLabel">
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
                            <small class="text-muted d-block mb-1 fw-bold">Bukti Transfer:</small>
                            @php $ext = pathinfo($order->payment_proof, PATHINFO_EXTENSION); @endphp
                            @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp']))
                                <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer" class="img-fluid rounded border mb-2" style="max-height: 180px; object-fit: contain;">
                            @endif
                            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="btn btn-outline-primary btn-sm py-1 px-3 d-inline-block">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Buka File Bukti Asli
                            </a>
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
                                        DP Diterima: <strong>Rp {{ number_format($order->dp_amount > 0 ? $order->dp_amount : ceil($order->total_amount * 0.5), 0, ',', '.') }}</strong> &bull; Sisa dilunasi saat selesai
                                    </small>
                                </div>
                            </label>
                            <label class="border rounded-3 p-2.5 d-flex align-items-center gap-2 cursor-pointer bg-light">
                                <input type="radio" name="confirmation_type" value="lunas" {{ $order->payment_type === 'full_100' ? 'checked' : '' }} required>
                                <div>
                                    <strong class="d-block text-dark small">Sahkan sebagai LUNAS Penuh (100%)</strong>
                                    <small class="text-muted" style="font-size: 0.73rem;">
                                        Total Bayar: <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> (Tagihan selesai)
                                    </small>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="confirm_note_show" class="form-label small fw-bold text-dark">Catatan Kasir (Opsional)</label>
                        <input type="text" name="note" id="confirm_note_show" class="form-control form-control-sm" placeholder="Contoh: Mutasi Bank Jatim dicek masuk jam 10:30 WIB.">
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
@endsection

