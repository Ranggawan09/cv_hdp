@extends('layouts.app')

@section('title', 'Master Produk Percetakan')

@section('content')
{{-- Header Halaman --}}
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a>
                </li>
                <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Master Produk</li>
            </ol>
        </nav>
        <h4 class="fw-bold mb-1 text-dark">
            <i class="bi bi-box-seam me-2 text-primary"></i>Master Produk Percetakan
        </h4>
        <small class="text-muted">
            Kelola posting produk percetakan &amp; sablon, foto katalog, deskripsi cetak, tarif harga jual, dan stok
        </small>
    </div>
    <div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary fw-semibold shadow-sm d-inline-flex align-items-center gap-1.5 px-3 py-2 rounded-3">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Produk Baru</span>
        </a>
    </div>
</div>

{{-- 3 Ringkasan Metrik Katalog Master Produk --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary" style="width: 50px; height: 50px; flex-shrink: 0;">
                    <i class="bi bi-boxes fs-4"></i>
                </div>
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block" style="font-size: 0.72rem; letter-spacing: 0.04em;">Total Katalog Produk</span>
                    <h4 class="fw-bold mb-0 text-dark">{{ number_format($totalProductsCount ?? $products->total()) }} <small class="fs-6 text-muted fw-normal">Item</small></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success" style="width: 50px; height: 50px; flex-shrink: 0;">
                    <i class="bi bi-tags fs-4"></i>
                </div>
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block" style="font-size: 0.72rem; letter-spacing: 0.04em;">Kategori Layanan</span>
                    <h4 class="fw-bold mb-0 text-success">{{ number_format($totalCategoriesCount ?? $categories->count()) }} <small class="fs-6 text-muted fw-normal">Kategori</small></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 d-flex align-items-center justify-content-center bg-info bg-opacity-10 text-info" style="width: 50px; height: 50px; flex-shrink: 0;">
                    <i class="bi bi-check2-circle fs-4"></i>
                </div>
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block" style="font-size: 0.72rem; letter-spacing: 0.04em;">Status Katalog</span>
                    <h6 class="fw-bold mb-0 text-dark">Siap Tampil di Publik</h6>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter Card: Pencarian, Kategori & Urutan Tampilan --}}
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3.5">
        <form action="{{ route('admin.products.index') }}" method="GET" class="row g-2.5 align-items-end">
            {{-- 1. Pencarian Nama Produk --}}
            <div class="col-lg-5 col-md-6">
                <label for="filter_q" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-search me-1 text-primary"></i>Cari Produk
                </label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" id="filter_q" class="form-control border-start-0" 
                           placeholder="Cari nama produk atau deskripsi cetak..." value="{{ $search ?? '' }}">
                </div>
            </div>

            {{-- 2. Kategori --}}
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

            {{-- 3. Urutan Tampilan --}}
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
                    <option value="harga_tertinggi" {{ (($sort ?? '') === 'harga_tertinggi') ? 'selected' : '' }}>
                        Harga Tertinggi
                    </option>
                    <option value="harga_terendah" {{ (($sort ?? '') === 'harga_terendah') ? 'selected' : '' }}>
                        Harga Terendah
                    </option>
                </select>
            </div>

            {{-- 4. Tombol Filter & Reset --}}
            <div class="col-lg-2 col-md-12 d-flex gap-1.5 align-items-end">
                <button type="submit" class="btn btn-sm btn-primary px-3 fw-semibold shadow-xs flex-grow-1">
                    <i class="bi bi-funnel-fill me-1"></i>Filter
                </button>
                @if(!empty($search) || !empty($categoryId) || (!empty($sort) && $sort !== 'terbaru'))
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary px-2.5" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Master Produk --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
    <div class="card-header bg-white p-3.5 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                <i class="bi bi-box-seam-fill text-primary"></i>
                <span>Daftar Master Produk Percetakan</span>
            </h6>
            <small class="text-muted">
                Daftar katalog produk aktif untuk diposting dan dipesan oleh pelanggan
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
                        <th style="min-width: 260px;">Foto &amp; Nama Produk</th>
                        <th style="min-width: 150px;">Kategori</th>
                        <th class="text-end" style="min-width: 150px;">Tarif / Harga Jual</th>
                        <th class="text-center" style="width: 120px;">Kapasitas Stok</th>
                        <th class="text-center pe-4" style="width: 170px;">Aksi</th>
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
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="rounded-3 me-3 border shadow-xs" style="width: 52px; height: 52px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded-3 p-2 me-3 text-primary d-flex align-items-center justify-content-center border" style="width: 52px; height: 52px;">
                                            <i class="bi bi-box-seam fs-4"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong class="text-dark d-block mb-0.5" style="font-size: 0.94rem;">{{ $product->name }}</strong>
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
                                <small class="text-muted d-block" style="font-size: 0.72rem;">per unit/pcs</small>
                            </td>

                            {{-- Kapasitas Stok --}}
                            <td class="text-center">
                                @if($product->stock <= 0)
                                    <span class="badge bg-danger rounded-pill px-2.5 py-1">Habis</span>
                                @elseif($product->stock <= 10)
                                    <span class="badge bg-warning text-dark rounded-pill px-2.5 py-1">{{ $product->stock }} item</span>
                                @else
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-2.5 py-1">{{ $product->stock }} item</span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="text-center pe-4">
                                <div class="d-inline-flex align-items-center justify-content-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2.5 rounded-2 d-inline-flex align-items-center gap-1 shadow-xs" title="Ubah Produk">
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Ubah</span>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline m-0 p-0"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini dari katalog?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2.5 rounded-2 d-inline-flex align-items-center gap-1 shadow-xs" title="Hapus Produk">
                                            <i class="bi bi-trash"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="py-4">
                                    <i class="bi bi-box-seam display-4 d-block mb-2 text-muted opacity-50"></i>
                                    <h6 class="fw-bold text-dark">Belum Ada Produk</h6>
                                    <p class="small text-muted mb-3">Tidak ada produk yang sesuai dengan kriteria filter atau pencarian Anda.</p>
                                    <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary rounded-pill px-3.5">
                                        <i class="bi bi-plus-lg me-1"></i>Posting Produk Pertama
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
