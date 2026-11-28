@extends('layouts.customer')

@section('title', 'Profil Pelanggan & Riwayat Transaksi - CV Hari Dua Putra')

@section('content')
<div class="container pt-2 pt-md-3 pb-5">
    
    {{-- Breadcrumb Navigation --}}
    <nav class="ecommerce-breadcrumb mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Profil Pelanggan</li>
        </ol>
    </nav>

    <div class="row g-4 justify-content-center">
        
        {{-- Profile Sidebar / Card --}}
        <div class="col-lg-4 col-md-5">
            <div class="card border-0 shadow-sm p-4 text-center h-100" style="border-radius: var(--radius-xl); background: #FFFFFF;">
                
                {{-- Avatar --}}
                <div class="rounded-circle mx-auto p-1 mb-3 position-relative" style="width: 100px; height: 100px; background: linear-gradient(135deg, #205CA6, #145BAD);">
                    <div class="w-100 h-100 rounded-circle bg-white d-flex align-items-center justify-content-center text-primary fw-bold display-6">
                        @auth
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        @else
                            <i class="bi bi-person fs-1 text-muted"></i>
                        @endauth
                    </div>
                </div>

                <h4 class="fw-bold text-dark mb-1">
                    @auth
                        {{ auth()->user()->name }}
                    @else
                        Pelanggan Tamu (Guest)
                    @endauth
                </h4>

                <p class="text-muted small mb-3">
                    @auth
                        {{ auth()->user()->email }} &bull; <span class="badge bg-primary-subtle text-primary">{{ strtoupper(auth()->user()->role) }}</span>
                    @else
                        Pelanggan Percetakan &amp; Sablon
                    @endauth
                </p>

                <hr class="my-3">

                <div class="d-grid gap-2">
                    <a href="{{ route('tracking') }}" class="btn btn-primary-custom py-2">
                        <i class="bi bi-truck me-1"></i> Cek Riwayat Pesanan Saya
                    </a>

                    @auth
                        @if(auth()->user()->role === 'owner')
                            <a href="{{ route('owner.dashboard') }}" class="btn btn-warning py-2 text-dark fw-bold">
                                <i class="bi bi-graph-up-arrow me-1"></i> Dashboard Omset (Pemilik Toko)
                            </a>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary py-2">
                                <i class="bi bi-speedometer2 me-1"></i> Panel Operasional Toko
                            </a>
                        @elseif(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary py-2">
                                <i class="bi bi-speedometer2 me-1"></i> Buka Panel Admin Toko
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100 py-2">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar (Logout)
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-custom py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Akun
                        </a>
                    @endauth
                </div>

            </div>
        </div>

        {{-- Profile Details & Quick History Search --}}
        <div class="col-lg-8 col-md-7">
            <div class="card border-0 shadow-sm p-4 p-md-5 mb-4" style="border-radius: var(--radius-xl); background: #FFFFFF;">
                <h5 class="fw-bold text-dark mb-4 pb-2 border-bottom">
                    <i class="bi bi-person-vcard me-2" style="color: var(--primary-blue);"></i>Informasi Akun &amp; Pelanggan
                </h5>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label class="form-label text-muted small mb-1">Nama Lengkap</label>
                        <div class="p-2 rounded-3 border bg-light fw-bold text-dark">
                            {{ auth()->user()->name ?? 'Pengunjung / Pemesan' }}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label text-muted small mb-1">Email Terdaftar</label>
                        <div class="p-2 rounded-3 border bg-light fw-bold text-dark">
                            {{ auth()->user()->email ?? 'Belum login dengan email' }}
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small mb-1">Toko Percetakan Terkait</label>
                        <div class="p-2 rounded-3 border bg-light text-secondary small">
                            CV Hari Dua Putra &bull; Percetakan &amp; Sablon Konveksi Jombang, Jawa Timur
                        </div>
                    </div>
                </div>

                <div class="p-3 rounded-4 mb-4 border" style="background: #EFF6FF; border-color: #BFDBFE !important;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle p-2 bg-primary text-white d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="bi bi-clock-history fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Cari Riwayat Pesanan via WhatsApp</h6>
                            <small class="text-muted">Masukkan nomor WhatsApp Anda untuk melihat seluruh daftar transaksi yang pernah Anda buat di CV Hari Dua Putra.</small>
                        </div>
                    </div>

                    <form action="{{ route('tracking') }}" method="GET" class="mt-3">
                        <div class="input-group">
                            <input type="text" name="keyword" class="form-control" placeholder="Contoh: 081234567890" required>
                            <button type="submit" class="btn btn-primary-custom px-3">
                                <i class="bi bi-search me-1"></i> Cari Pesanan Saya
                            </button>
                        </div>
                    </form>
                </div>

                <div class="d-flex align-items-center justify-content-between pt-3 border-top text-muted small">
                    <span>Butuh bantuan terkait akun atau pesanan Anda?</span>
                    <a href="https://wa.me/6288269026186" target="_blank" class="fw-semibold text-success text-decoration-none d-flex align-items-center gap-1">
                        <i class="bi bi-whatsapp"></i> Chat Customer Service
                    </a>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection
