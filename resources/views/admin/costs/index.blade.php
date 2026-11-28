@extends('layouts.app')

@section('title', 'Master Biaya Bahan & Desain')

@section('content')
{{-- Header Halaman --}}
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a>
                </li>
                <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Master Bahan &amp; Desain</li>
            </ol>
        </nav>
        <h4 class="fw-bold mb-1 text-dark">
            <i class="bi bi-palette2 me-2 text-primary"></i>Master Biaya Bahan &amp; Desain
        </h4>
        <small class="text-muted">
            Kelola rincian biaya bahan pokok, tarif jasa desain, perhitungan total HPP modal, dan estimasi keuntungan tiap produk
        </small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary fw-semibold shadow-xs d-inline-flex align-items-center gap-1.5 px-3 py-2 rounded-3">
            <i class="bi bi-box-seam"></i>
            <span>Buka Master Produk</span>
        </a>
    </div>
</div>

{{-- Alert Notifikasi Sukses / Error --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill fs-5 text-success"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <div class="d-flex align-items-center gap-2 mb-1">
            <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
            <strong class="text-danger">Terjadi kesalahan pada pengisian form:</strong>
        </div>
        <ul class="mb-0 small ps-4">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- 2 Kartu Metrik Ringkasan Informasi Desain --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary" style="width: 48px; height: 48px; flex-shrink: 0;">
                    <i class="bi bi-boxes fs-4"></i>
                </div>
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block" style="font-size: 0.7rem; letter-spacing: 0.04em;">Total Produk</span>
                    <h5 class="fw-bold mb-0 text-dark">{{ number_format($totalProductsCount) }} <small class="fs-7 text-muted fw-normal">Item Terdaftar</small></h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 d-flex align-items-center justify-content-center bg-info bg-opacity-10 text-info" style="width: 48px; height: 48px; flex-shrink: 0;">
                    <i class="bi bi-vector-pen fs-4"></i>
                </div>
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block" style="font-size: 0.7rem; letter-spacing: 0.04em;">Rata-rata Biaya Jasa Desain</span>
                    <h5 class="fw-bold mb-0 text-info-emphasis">Rp {{ number_format($avgDesignFee, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter Card: Pencarian, Kategori & Urutan Biaya --}}
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3.5">
        <form action="{{ route('admin.costs.index') }}" method="GET" class="row g-2.5 align-items-end">
            {{-- Pencarian --}}
            <div class="col-lg-5 col-md-6">
                <label for="filter_q" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-search me-1 text-primary"></i>Cari Produk
                </label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" id="filter_q" class="form-control border-start-0" 
                           placeholder="Cari nama produk cetak atau sablon..." value="{{ $search ?? '' }}">
                </div>
            </div>

            {{-- Kategori --}}
            <div class="col-lg-3 col-md-3">
                <label for="filter_category" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-tag me-1 text-primary"></i>Kategori Layanan
                </label>
                <select name="category_id" id="filter_category" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string)($categoryId ?? '') === (string)$cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Urutan --}}
            <div class="col-lg-2 col-md-3">
                <label for="filter_sort" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-sort-down me-1 text-primary"></i>Urutan
                </label>
                <select name="sort" id="filter_sort" class="form-select form-select-sm">
                    <option value="terbaru" {{ (($sort ?? 'terbaru') === 'terbaru') ? 'selected' : '' }}>
                        Terbaru Ditambahkan
                    </option>
                    <option value="nama" {{ (($sort ?? '') === 'nama') ? 'selected' : '' }}>
                        Nama Produk (A - Z)
                    </option>
                    <option value="desain_tertinggi" {{ (($sort ?? '') === 'desain_tertinggi') ? 'selected' : '' }}>
                        Jasa Desain Tertinggi
                    </option>
                    <option value="desain_terendah" {{ (($sort ?? '') === 'desain_terendah') ? 'selected' : '' }}>
                        Jasa Desain Terendah
                    </option>
                    <option value="harga_tertinggi" {{ (($sort ?? '') === 'harga_tertinggi') ? 'selected' : '' }}>
                        Harga Jual Tertinggi
                    </option>
                </select>
            </div>

            {{-- Tombol Filter & Reset --}}
            <div class="col-lg-2 col-md-12 d-flex gap-1.5 align-items-end">
                <button type="submit" class="btn btn-sm btn-primary px-3 fw-semibold shadow-xs flex-grow-1">
                    <i class="bi bi-funnel-fill me-1"></i>Filter
                </button>
                @if(!empty($search) || !empty($categoryId) || (!empty($sort) && $sort !== 'terbaru'))
                    <a href="{{ route('admin.costs.index') }}" class="btn btn-sm btn-outline-secondary px-2.5" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Master Bahan & Desain --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
    <div class="card-header bg-white p-3.5 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                <i class="bi bi-palette2 text-primary"></i>
                <span>Tabel Rincian Tarif &amp; Jasa Desain</span>
            </h6>
            <small class="text-muted">
                Daftar penetapan tarif harga jual dan estimasi biaya jasa desain per produk percetakan &amp; sablon
            </small>
        </div>
        <span class="badge bg-light text-dark border px-3 py-1.5 rounded-pill fw-semibold small">
            Menampilkan {{ $products->count() }} dari {{ $products->total() }} Produk
        </span>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase" style="letter-spacing: 0.03em; font-size: 0.75rem;">
                    <tr>
                        <th class="ps-4 text-center" style="width: 50px;">No</th>
                        <th style="min-width: 280px;">Foto &amp; Nama Produk</th>
                        <th style="min-width: 150px;">Kategori</th>
                        <th class="text-end" style="min-width: 160px;">Tarif / Harga Jual</th>
                        <th class="text-end pe-4" style="min-width: 200px;">Biaya Jasa Desain</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            {{-- No Urut --}}
                            <td class="ps-4 text-center text-muted fw-semibold">
                                {{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}
                            </td>

                            {{-- Foto & Nama Produk --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="rounded-3 me-3 border shadow-xs" style="width: 48px; height: 48px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded-3 p-2 me-3 text-primary d-flex align-items-center justify-content-center border" style="width: 48px; height: 48px;">
                                            <i class="bi bi-box-seam fs-4"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong class="text-dark d-block mb-0.5" style="font-size: 0.92rem;">{{ $product->name }}</strong>
                                        <small class="text-muted d-block text-truncate" style="max-width: 280px;">
                                            {{ $product->description ?? 'Layanan cetak & sablon CV Hari Dua Putra' }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            {{-- Kategori --}}
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border px-2.5 py-1 rounded-pill">
                                    {{ $product->category->name ?? 'Percetakan' }}
                                </span>
                            </td>

                            {{-- Tarif / Harga Jual --}}
                            <td class="text-end">
                                <span class="fw-bold text-dark fs-6">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                                <small class="text-muted d-block" style="font-size: 0.7rem;">per unit</small>
                            </td>

                            {{-- Biaya Jasa Desain --}}
                            <td class="text-end pe-4">
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2.5 py-1.5 fw-semibold fs-7">
                                    Rp {{ number_format($product->design_fee ?? 0, 0, ',', '.') }}
                                </span>
                                <small class="text-muted d-block mt-0.5" style="font-size: 0.7rem;">
                                    {{ $product->design_percentage }}% dari tarif
                                </small>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <div class="py-4">
                                    <i class="bi bi-palette2 display-4 d-block mb-2 text-muted opacity-50"></i>
                                    <h6 class="fw-bold text-dark">Belum Ada Data Produk</h6>
                                    <p class="small text-muted mb-3">Tidak ada produk yang sesuai dengan kriteria filter atau pencarian Anda.</p>
                                    <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary rounded-pill px-3.5">
                                        <i class="bi bi-plus-lg me-1"></i>Posting Produk di Master Produk
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($products->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
