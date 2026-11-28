@extends('layouts.app')

@section('title', 'Perbarui Status: ' . $order->order_number)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Pesanan</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></li>
                <li class="breadcrumb-item active">Update Status</li>
            </ol>
        </nav>
        <h3 class="fw-bold mb-0">Update Fase Produksi & Pembayaran</h3>
    </div>
    <div>
        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Batal
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white p-4 border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0">Form Pembaruan Pesanan #{{ $order->order_number }}</h5>
                        <small class="text-muted">Pelanggan: {{ $order->customer->name ?? '-' }} ({{ $order->customer->whatsapp ?? '-' }})</small>
                    </div>
                </div>
            </div>

            <div class="card-body p-4 p-md-5">
                @if($order->payment_method === 'transfer' && is_null($order->payment_confirmed_at))
                    <div class="alert alert-warning border border-warning-subtle shadow-sm mb-4 p-3 rounded-3">
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1">Perhatian Kasir: Bukti Transfer Belum Dikonfirmasi!</h6>
                                <p class="small text-muted mb-2">
                                    Pesanan dengan metode transfer <strong>harus dikonfirmasi pembayarannya terlebih dahulu</strong> (DP 50% atau Lunas) sebelum status pengerjaan dapat di-update ke <em>Proses Sablon/Cetak</em> atau tahapan produksi berikutnya.
                                </p>
                                @if(!empty($order->payment_proof))
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2.5">
                                            <i class="bi bi-file-earmark-image me-1"></i> Buka File Bukti Transfer Pelanggan
                                        </a>
                                    </div>
                                @else
                                    <div class="text-danger small mb-2"><i class="bi bi-info-circle me-1"></i>Pelanggan belum melampirkan berkas bukti transfer.</div>
                                @endif
                                <div class="small text-secondary">
                                    <em>Tip: Anda dapat langsung memilih status pembayaran <strong>DP (Uang Muka Terverifikasi)</strong> atau <strong>Lunas</strong> pada pilihan di bawah untuk sekaligus mengesahkan pembayaran transfer.</em>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-4">
                    <i class="bi bi-whatsapp fs-3 me-3 text-success"></i>
                    <div class="small">
                        <strong>Otomatisasi WhatsApp API:</strong> Mengubah status produksi akan otomatis mengirimkan pesan pembaruan langsung ke WhatsApp pelanggan.
                    </div>
                </div>

                <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Fase Produksi --}}
                    <div class="mb-4">
                        <label for="status" class="form-label fw-semibold">Fase / Status Produksi <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select form-select-lg @error('status') is-invalid @enderror" required>
                            @foreach($statuses as $value => $label)
                                <option value="{{ $value }}" {{ old('status', $order->status) === $value ? 'selected' : '' }}>
                                    {{ $loop->iteration }}. {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted mt-2">
                            Alur: Menunggu Desain &rarr; Proses Sablon / Cetak &rarr; Finishing &rarr; Siap Diambil &rarr; Sedang Dikirim &rarr; Selesai
                        </div>
                    </div>

                    {{-- Status Pembayaran --}}
                    <div class="mb-4">
                        <label for="payment_status" class="form-label fw-semibold">Status Pembayaran <span class="text-danger">*</span></label>
                        <select name="payment_status" id="payment_status" class="form-select @error('payment_status') is-invalid @enderror" required>
                            @foreach($paymentStatuses as $value => $label)
                                <option value="{{ $value }}" {{ old('payment_status', $order->payment_status) === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('payment_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Catatan Perubahan Status --}}
                    <div class="mb-4">
                        <label for="note" class="form-label fw-semibold">Catatan Pengerjaan / Keterangan (Opsional)</label>
                        <textarea name="note" id="note" rows="3" class="form-control @error('note') is-invalid @enderror" placeholder="Contoh: Desain telah di-ACC pelanggan, mulai proses sablon di meja cetak 2.">{{ old('note') }}</textarea>
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">
                            Catatan ini akan tersimpan pada riwayat linimasa (timeline) dan dapat dibaca oleh pelanggan saat melacak pesanan.
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">
                            <i class="bi bi-check-circle me-1"></i> Simpan & Kirim Notifikasi WA
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

