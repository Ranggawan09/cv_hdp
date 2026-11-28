<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Transaksi - CV Hari Dua Putra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff;
            color: #000;
            font-size: 11.5px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .report-header {
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .table-print th {
            background-color: #f1f5f9 !important;
            color: #1e293b !important;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0 !important;
            }
            @page {
                size: A4 portrait;
                margin: 1.2cm;
            }
        }
    </style>
</head>
<body class="p-4">
    {{-- Tombol Navigasi Cetak --}}
    <div class="no-print mb-4 d-flex justify-content-between align-items-center bg-light p-3 rounded border">
        <div>
            <span class="fw-bold">Pratinjau Cetak Laporan Rekapitulasi Penjualan</span>
            <span class="text-muted small ms-2">Gunakan tombol di samping untuk mencetak dokumen atau simpan sebagai file PDF.</span>
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-primary btn-sm fw-bold">
                Cetak Dokumen (Ctrl + P)
            </button>
            <button onclick="window.close()" class="btn btn-secondary btn-sm ms-1">
                Tutup Halaman
            </button>
        </div>
    </div>

    {{-- Kop Surat Perusahaan --}}
    <div class="report-header d-flex align-items-center justify-content-center gap-4">
        <img src="{{ asset('images/logo.png') }}" alt="Logo HDP" style="height: 65px; max-width: 110px; object-fit: contain;">
        <div class="text-center">
            <h3 class="fw-bold mb-1 tracking-wider text-uppercase">CV HARI DUA PUTRA</h3>
            <p class="mb-1 fw-semibold">Layanan Percetakan Digital, Sablon Kaos & Apparel, Banner & Konveksi</p>
            <p class="mb-0 text-muted small">
                Jl. KH. Wahid Hasyim No. 45, Kepuhpandak, Kec. Ngoro, Kabupaten Jombang - Jawa Timur &bull; WhatsApp: +62 882-6902-6186 &bull; Rekening: Bank Jatim (0112837299)
            </p>
        </div>
    </div>

    {{-- Judul Laporan & Periode --}}
    <div class="text-center mb-3">
        <h5 class="fw-bold text-uppercase mb-1 text-decoration-underline">LAPORAN REKAPITULASI TRANSAKSI PENJUALAN</h5>
        <p class="text-muted mb-0 small">
            @if($startDate && $endDate)
                Periode Laporan: <strong>{{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}</strong>
            @elseif($startDate)
                Periode Laporan: <strong>Mulai {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }}</strong>
            @else
                Periode Laporan: <strong>Seluruh Transaksi Terdata</strong>
            @endif
            @if(!empty($paymentStatus) && $paymentStatus !== 'semua')
                &bull; Status Bayar: <strong>{{ strtoupper($paymentStatus) }}</strong>
            @endif
            @if(!empty($status) && $status !== 'semua')
                &bull; Status Produksi: <strong>{{ ucfirst(str_replace('_', ' ', $status)) }}</strong>
            @endif
        </p>
    </div>

    {{-- Ringkasan Metrik Finansial --}}
    <div class="row g-2 mb-3">
        <div class="col-3">
            <div class="p-2 border rounded text-center">
                <span class="d-block text-muted small" style="font-size: 10px;">VOLUME TRANSAKSI</span>
                <strong class="fs-6">{{ $totalOrders }} Pesanan</strong>
                <div class="text-muted" style="font-size: 10px;">{{ $completedCount }} pesanan selesai</div>
            </div>
        </div>
        <div class="col-3">
            <div class="p-2 border rounded text-center">
                <span class="d-block text-muted small" style="font-size: 10px;">TOTAL OMZET PENJUALAN</span>
                <strong class="fs-6 text-primary">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
                <div class="text-muted" style="font-size: 10px;">Nilai kotor transaksi</div>
            </div>
        </div>
        <div class="col-3">
            <div class="p-2 border rounded text-center">
                <span class="d-block text-muted small" style="font-size: 10px;">KAS MASUK (LUNAS & DP)</span>
                <strong class="fs-6 text-success">Rp {{ number_format($actualCashIn, 0, ',', '.') }}</strong>
                <div class="text-muted" style="font-size: 10px;">Lunas + DP 50% terbayar</div>
            </div>
        </div>
        <div class="col-3">
            <div class="p-2 border rounded text-center">
                <span class="d-block text-muted small" style="font-size: 10px;">SISA PIUTANG / TAGIHAN</span>
                <strong class="fs-6 text-danger">Rp {{ number_format($totalReceivable, 0, ',', '.') }}</strong>
                <div class="text-muted" style="font-size: 10px;">Sisa pelunasan saat selesai</div>
            </div>
        </div>
    </div>

    {{-- Tabel Rincian Data Transaksi Detail --}}
    <table class="table table-bordered table-sm align-middle mb-4 table-print">
        <thead class="text-center align-middle">
            <tr>
                <th width="30">No</th>
                <th width="110">No Pesanan</th>
                <th width="130">Pelanggan</th>
                <th>Rincian Produk & Spesifikasi</th>
                <th width="80">Tanggal</th>
                <th width="100">Fase Produksi</th>
                <th width="110">Pembayaran</th>
                <th width="105" class="text-end">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="fw-bold">{{ $order->order_number }}</td>
                    <td>
                        <strong>{{ $order->customer->name ?? '-' }}</strong>
                        <div class="text-muted" style="font-size: 10px;">{{ $order->customer->whatsapp ?? '-' }}</div>
                    </td>
                    <td>
                        @foreach($order->orderItems as $item)
                            <div class="mb-0.5">
                                &bull; <strong>{{ $item->product->name ?? 'Produk' }}</strong> ({{ $item->quantity }}x)
                                @if(!empty($item->specification))
                                    <span class="text-muted" style="font-size: 10px;">- {{ Str::limit($item->specification, 35) }}</span>
                                @endif
                            </div>
                        @endforeach
                    </td>
                    <td class="text-center">{{ $order->created_at->format('d/m/Y') }}</td>
                    <td class="text-center">
                        {{ \App\Models\Order::statusList()[$order->status] ?? ucfirst($order->status) }}
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $order->payment_status === 'lunas' ? 'bg-success' : ($order->payment_status === 'dp' ? 'bg-warning text-dark' : 'bg-danger') }}">
                            {{ \App\Models\Order::paymentStatusList()[$order->payment_status] ?? strtoupper($order->payment_status) }}
                        </span>
                        <div class="text-muted" style="font-size: 9.5px;">
                            {{ ($order->payment_method ?? 'transfer') === 'cash' ? 'Tunai Kasir' : 'Bank Jatim' }}
                        </div>
                        @if($order->payment_status === 'dp' && $order->remaining_amount > 0)
                            <div class="text-danger" style="font-size: 9px;">Sisa: Rp {{ number_format($order->remaining_amount, 0, ',', '.') }}</div>
                        @endif
                    </td>
                    <td class="text-end fw-bold">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-3 text-muted">Tidak ada data transaksi pada filter periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot class="table-light">
            <tr>
                <td colspan="7" class="text-end fw-bold">TOTAL OMZET PENJUALAN REKAPITULASI:</td>
                <td class="text-end fw-bold fs-6">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="7" class="text-end fw-bold text-success">TOTAL KAS MASUK RIIL (LUNAS + DP DITERIMA):</td>
                <td class="text-end fw-bold text-success">Rp {{ number_format($actualCashIn, 0, ',', '.') }}</td>
            </tr>
            @if($totalReceivable > 0)
            <tr>
                <td colspan="7" class="text-end fw-bold text-danger">TOTAL SISA PIUTANG / PELUNASAN:</td>
                <td class="text-end fw-bold text-danger">Rp {{ number_format($totalReceivable, 0, ',', '.') }}</td>
            </tr>
            @endif
        </tfoot>
    </table>

    {{-- Lembar Pengesahan / Tanda Tangan --}}
    <div class="row mt-4 pt-2">
        <div class="col-6 text-center">
            <p class="mb-1">Petugas Administrasi / Kasir Toko,</p>
            <div style="height: 60px;"></div>
            <p class="fw-bold mb-0 text-decoration-underline">Admin CV Hari Dua Putra</p>
            <small class="text-muted">Tanggal Cetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</small>
        </div>
        <div class="col-6 text-center">
            <p class="mb-1">Mengetahui,</p>
            <p class="mb-1">Pimpinan CV HARI DUA PUTRA</p>
            <div style="height: 45px;"></div>
            <p class="fw-bold mb-0 text-decoration-underline">H. Hari / Pimpinan Usaha</p>
            <small class="text-muted">Jombang, Jawa Timur</small>
        </div>
    </div>
</body>
</html>
