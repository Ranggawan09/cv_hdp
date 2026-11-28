@extends('layouts.customer')

@section('title', 'Hubungi Kami & Lokasi Toko - CV Hari Dua Putra')

@section('content')
<div class="container pt-2 pt-md-3 pb-5">
    
    {{-- Breadcrumb Navigation --}}
    <nav class="ecommerce-breadcrumb mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Kontak &amp; Toko</li>
        </ol>
    </nav>

    {{-- Header Banner --}}
    <div class="text-center mb-5" style="max-width: 650px; margin: 0 auto;">
        <span class="badge-category mb-2 d-inline-block">HUBUNGI KAMI</span>
        <h1 class="h2 fw-bold text-dark mb-2" style="letter-spacing: -0.02em;">Kontak &amp; Lokasi Toko</h1>
        <p class="text-muted small">
            Kami siap melayani kebutuhan percetakan offset, digital printing, dan sablon konveksi Anda. Silakan hubungi kami atau kunjungi toko langsung di Jombang.
        </p>
    </div>

    <div class="row g-4 mb-5">
        
        {{-- Left Column: Informasi Kontak & Toko --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4 p-md-5 h-100" style="border-radius: var(--radius-xl); background: #FFFFFF;">
                <h5 class="fw-bold text-dark mb-4 pb-2 border-bottom">
                    <i class="bi bi-geo-alt-fill me-2" style="color: var(--primary-blue);"></i>Informasi Toko
                </h5>

                {{-- Address --}}
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="rounded-circle p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: rgba(32, 92, 166, 0.1); color: var(--primary-blue);">
                        <i class="bi bi-geo-alt fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Alamat Toko</h6>
                        <p class="text-secondary small mb-2 leading-relaxed">
                            <strong>Percetakan &amp; Sablon CV Hari Dua Putra</strong><br>
                            Jl. Dusun Kepuhpandak RT. 1 RW. 1, Sidowarek, Kec. Ngoro, Kabupaten Jombang, Jawa Timur 61473
                        </p>
                        <a href="https://maps.app.goo.gl/DGYiEBHdXMy7G5rS9" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.78rem;">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Google Maps
                        </a>
                    </div>
                </div>

                {{-- WhatsApp --}}
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="rounded-circle p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: rgba(16, 185, 129, 0.1); color: #10B981;">
                        <i class="bi bi-whatsapp fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">WhatsApp &amp; Layanan Konsumen</h6>
                        <p class="text-secondary small mb-2">
                            +62 882-6902-6186 (Customer Service &amp; Notifikasi)
                        </p>
                        <a href="https://wa.me/6288269026186?text=Halo%20Admin%20CV%20Hari%20Dua%20Putra,%20saya%20ingin%20konsultasi%20pemesanan%20cetak/sablon." target="_blank" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.78rem;">
                            <i class="bi bi-chat-dots me-1"></i> Chat WhatsApp
                        </a>
                    </div>
                </div>

                {{-- Jam Operasional --}}
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="rounded-circle p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                        <i class="bi bi-clock-history fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Jam Operasional Toko</h6>
                        <p class="text-secondary small mb-0 leading-relaxed">
                            <strong>Senin - Jumat:</strong> 08.00 - 17.00 WIB<br>
                            <strong>Sabtu:</strong> 08.00 - 15.00 WIB<br>
                            <span class="text-muted">Minggu / Tanggal Merah: Libur (Pemesanan online tetap buka)</span>
                        </p>
                    </div>
                </div>

                {{-- Email --}}
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-circle p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: rgba(32, 92, 166, 0.1); color: var(--primary-blue);">
                        <i class="bi bi-envelope fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Email Resmi</h6>
                        <p class="text-secondary small mb-0">
                            info@hariduaputra.com / percetakanhdp@gmail.com
                        </p>
                    </div>
                </div>

            </div>
        </div>

        {{-- Right Column: Form Konsultasi & Pertanyaan Cepat --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 p-md-5 h-100" style="border-radius: var(--radius-xl); background: #FFFFFF;">
                <h5 class="fw-bold text-dark mb-2">
                    <i class="bi bi-send me-2" style="color: var(--primary-blue);"></i>Kirim Pesan &amp; Konsultasi Desain
                </h5>
                <p class="text-muted small mb-4">
                    Punya pertanyaan mengenai bahan, minimal order, estimasi harga cetak, atau ingin meminta penawaran resmi untuk instansi/perusahaan? Tulis pesan Anda di bawah:
                </p>

                <form onsubmit="handleContactSubmit(event)">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="contact_name" class="form-label">Nama Lengkap / Instansi <span class="text-danger">*</span></label>
                            <input type="text" id="contact_name" class="form-control" placeholder="Nama Anda" required>
                        </div>
                        <div class="col-md-6">
                            <label for="contact_wa" class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" id="contact_wa" class="form-control" placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div class="col-12">
                            <label for="contact_service" class="form-label">Layanan yang Ditanyakan</label>
                            <select id="contact_service" class="form-select">
                                <option value="Sablon Kaos & Apparel">Sablon Kaos &amp; Konveksi Distro</option>
                                <option value="Banner & Spanduk Outdoor">Cetak Banner &amp; Spanduk Outdoor</option>
                                <option value="Stiker & Label Kemasan">Stiker Vinyl &amp; Label Kemasan</option>
                                <option value="Brosur, Flyer & Undangan">Brosur, Flyer, Kartu Nama &amp; Undangan</option>
                                <option value="Pesanan Custom Lainnya">Kebutuhan Percetakan Lainnya</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="contact_message" class="form-label">Detail Pertanyaan / Kebutuhan <span class="text-danger">*</span></label>
                            <textarea id="contact_message" rows="4" class="form-control" placeholder="Jelaskan kebutuhan jumlah pcs, ukuran, atau deadline pengerjaan yang diinginkan..." required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary-custom w-100 py-3 fw-bold">
                                <i class="bi bi-whatsapp me-2"></i> Kirim Langsung ke WhatsApp CS
                            </button>
                        </div>
                    </div>
                </form>

                <div class="p-3 rounded-3 mt-4 bg-light border text-muted small leading-relaxed" style="font-size: 0.78rem;">
                    <i class="bi bi-shield-check text-success me-1"></i> Data Anda aman dan hanya digunakan untuk kepentingan konsultasi pemesanan di CV Hari Dua Putra.
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function handleContactSubmit(e) {
        e.preventDefault();
        const name = document.getElementById('contact_name').value;
        const wa = document.getElementById('contact_wa').value;
        const srv = document.getElementById('contact_service').value;
        const msg = document.getElementById('contact_message').value;

        const text = `Halo Admin CV Hari Dua Putra,%0A%0ASaya *${encodeURIComponent(name)}* (${encodeURIComponent(wa)}) ingin berkonsultasi mengenai layanan *${encodeURIComponent(srv)}*:%0A%0A"${encodeURIComponent(msg)}"`;
        window.open(`https://wa.me/6288269026186?text=${text}`, '_blank');
    }
</script>
@endpush
