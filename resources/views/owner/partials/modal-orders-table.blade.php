<div class="table-responsive">
    <table class="table table-hover align-middle mb-0" style="font-size: 0.825rem;">
        <thead class="table-light text-muted small border-bottom">
            <tr>
                <th class="ps-3.5">No. Order &amp; Waktu</th>
                <th>Pelanggan</th>
                <th>Total Nilai</th>
                <th>Metode</th>
                <th>Status Pembayaran</th>
                <th>Tahap Produksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $o)
                <tr>
                    <td class="ps-3.5 fw-bold text-dark">
                        <span class="text-primary">{{ $o->order_number }}</span>
                        <div class="text-muted" style="font-size: 0.7rem;">
                            {{ $o->created_at->format('d/m/Y H:i') }}
                        </div>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $o->customer?->name ?? 'Pelanggan Umum' }}</div>
                        @if($o->customer?->whatsapp)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $o->customer->whatsapp) }}" target="_blank" class="text-success text-decoration-none small d-inline-flex align-items-center gap-1" style="font-size: 0.725rem;" title="Hubungi via WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                                <span>{{ $o->customer->whatsapp }}</span>
                            </a>
                        @endif
                    </td>
                    <td class="fw-bold text-dark">
                        Rp {{ number_format($o->total_amount, 0, ',', '.') }}
                    </td>
                    <td>
                        @if($o->payment_method === 'cash')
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
                        @if($o->payment_status === 'lunas')
                            <span class="badge bg-success text-white rounded-pill px-2.5 py-0.5" style="font-size: 0.7rem;">
                                <i class="bi bi-check-circle-fill me-0.5"></i>Lunas
                            </span>
                        @elseif($o->payment_status === 'dp')
                            <span class="badge bg-warning text-dark rounded-pill px-2.5 py-0.5" style="font-size: 0.7rem;">
                                <i class="bi bi-clock-history me-0.5"></i>DP Masuk
                            </span>
                        @else
                            <span class="badge bg-danger text-white rounded-pill px-2.5 py-0.5" style="font-size: 0.7rem;">
                                <i class="bi bi-x-circle me-0.5"></i>Belum Lunas
                            </span>
                        @endif
                    </td>
                    <td>
                        @php
                            $statusInfo = match($o->status) {
                                'menunggu_desain' => ['bg' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle', 'label' => 'Menunggu Desain'],
                                'proses_sablon'   => ['bg' => 'bg-info-subtle text-info-emphasis border-info-subtle', 'label' => 'Proses Sablon'],
                                'finishing'       => ['bg' => 'bg-primary-subtle text-primary border-primary-subtle', 'label' => 'Finishing'],
                                'siap_diambil'    => ['bg' => 'bg-success-subtle text-success border-success-subtle', 'label' => 'Siap Diambil'],
                                'dikirim'         => ['bg' => 'bg-secondary-subtle text-secondary border-secondary-subtle', 'label' => 'Sedang Dikirim'],
                                'selesai'         => ['bg' => 'bg-success text-white border-0', 'label' => 'Selesai'],
                                default           => ['bg' => 'bg-light text-muted border', 'label' => ucfirst($o->status)],
                            };
                        @endphp
                        <span class="badge {{ $statusInfo['bg'] }} border rounded-pill px-2.5 py-0.5" style="font-size: 0.7rem;">
                            {{ $statusInfo['label'] }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-1 opacity-50"></i>
                        <span>{{ $emptyText ?? 'Tidak ada transaksi pada kategori ini.' }}</span>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
