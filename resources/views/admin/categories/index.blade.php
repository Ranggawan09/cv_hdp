@extends('layouts.app')

@section('title', 'Master Kategori Layanan')

@section('content')
{{-- Header Halaman --}}
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a>
                </li>
                <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Master Kategori</li>
            </ol>
        </nav>
        <h4 class="fw-bold mb-1 text-dark">
            <i class="bi bi-tags-fill me-2 text-primary"></i>Master Kategori Layanan
        </h4>
        <small class="text-muted">
            Kelola pengelompokan layanan cetak &amp; sablon, klasifikasi produk katalog, dan navigasi pemesanan
        </small>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary fw-semibold shadow-sm d-inline-flex align-items-center gap-1.5 px-3 py-2 rounded-3"
                data-bs-toggle="modal" data-bs-target="#createCategoryModal">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Kategori</span>
        </button>
    </div>
</div>

{{-- Alert Notifikasi Sukses / Gagal --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill fs-5 text-success"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <div class="d-flex align-items-center gap-2 mb-1">
            <i class="bi bi-exclamation-octagon-fill fs-5 text-danger"></i>
            <strong class="text-danger">Terjadi kesalahan pada data yang dimasukkan:</strong>
        </div>
        <ul class="mb-0 small ps-4">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- 4 Kartu Metrik Ringkasan Master Kategori --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary" style="width: 50px; height: 50px; flex-shrink: 0;">
                    <i class="bi bi-tags-fill fs-4"></i>
                </div>
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block" style="font-size: 0.7rem; letter-spacing: 0.04em;">Total Kategori</span>
                    <h4 class="fw-bold mb-0 text-dark">{{ number_format($totalCategoriesCount) }} <small class="fs-7 text-muted fw-normal">Layanan</small></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success" style="width: 50px; height: 50px; flex-shrink: 0;">
                    <i class="bi bi-box-seam-fill fs-4"></i>
                </div>
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block" style="font-size: 0.7rem; letter-spacing: 0.04em;">Produk Terdaftar</span>
                    <h4 class="fw-bold mb-0 text-success">{{ number_format($totalProductsInCategories) }} <small class="fs-7 text-muted fw-normal">Item</small></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 d-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning" style="width: 50px; height: 50px; flex-shrink: 0;">
                    <i class="bi bi-trophy-fill fs-4"></i>
                </div>
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block" style="font-size: 0.7rem; letter-spacing: 0.04em;">Kategori Terbanyak</span>
                    <h6 class="fw-bold mb-0 text-dark text-truncate" style="max-width: 140px;" title="{{ $topCategory->name ?? 'Belum ada' }}">
                        {{ $topCategory->name ?? '-' }}
                    </h6>
                    <small class="text-muted" style="font-size: 0.72rem;">{{ $topCategory->products_count ?? 0 }} produk aktif</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 d-flex align-items-center justify-content-center bg-info bg-opacity-10 text-info" style="width: 50px; height: 50px; flex-shrink: 0;">
                    <i class="bi bi-patch-check-fill fs-4"></i>
                </div>
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block" style="font-size: 0.7rem; letter-spacing: 0.04em;">Status Integrasi</span>
                    <h6 class="fw-bold mb-0 text-dark">Siap Digunakan</h6>
                    <small class="text-muted" style="font-size: 0.72rem;">Aktif di Katalog Publik</small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter Card: Pencarian & Urutan Kategori --}}
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3.5">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="row g-2.5 align-items-end">
            {{-- Pencarian Nama Kategori --}}
            <div class="col-lg-6 col-md-7">
                <label for="filter_q" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-search me-1 text-primary"></i>Cari Kategori
                </label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" id="filter_q" class="form-control border-start-0" 
                           placeholder="Cari nama kategori cetak, sablon, banner..." value="{{ $search ?? '' }}">
                </div>
            </div>

            {{-- Urutan Tampilan --}}
            <div class="col-lg-3 col-md-5">
                <label for="filter_sort" class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bi bi-sort-down me-1 text-primary"></i>Urutan
                </label>
                <select name="sort" id="filter_sort" class="form-select form-select-sm">
                    <option value="terbaru" {{ (($sort ?? 'terbaru') === 'terbaru') ? 'selected' : '' }}>
                        Terbaru Ditambahkan
                    </option>
                    <option value="nama" {{ (($sort ?? '') === 'nama') ? 'selected' : '' }}>
                        Nama Kategori (A - Z)
                    </option>
                    <option value="produk_terbanyak" {{ (($sort ?? '') === 'produk_terbanyak') ? 'selected' : '' }}>
                        Jumlah Produk Terbanyak
                    </option>
                    <option value="produk_tersedikit" {{ (($sort ?? '') === 'produk_tersedikit') ? 'selected' : '' }}>
                        Jumlah Produk Tersedikit
                    </option>
                    <option value="terlama" {{ (($sort ?? '') === 'terlama') ? 'selected' : '' }}>
                        ID Terlama
                    </option>
                </select>
            </div>

            {{-- Tombol Filter & Reset --}}
            <div class="col-lg-3 col-md-12 d-flex gap-1.5 align-items-end">
                <button type="submit" class="btn btn-sm btn-primary px-3 fw-semibold shadow-xs flex-grow-1">
                    <i class="bi bi-funnel-fill me-1"></i>Filter
                </button>
                @if(!empty($search) || (!empty($sort) && $sort !== 'terbaru'))
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-secondary px-2.5" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Master Kategori --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
    <div class="card-header bg-white p-3.5 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                <i class="bi bi-tags-fill text-primary"></i>
                <span>Daftar Master Kategori Percetakan &amp; Sablon</span>
            </h6>
            <small class="text-muted">
                Daftar kategori aktif yang digunakan untuk mengelompokkan produk di katalog publik CV Hari Dua Putra
            </small>
        </div>
        <span class="badge bg-light text-dark border px-3 py-1.5 rounded-pill fw-semibold small">
            Menampilkan {{ $categories->count() }} dari {{ $categories->total() }} Kategori
        </span>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase" style="letter-spacing: 0.03em; font-size: 0.75rem;">
                    <tr>
                        <th class="ps-4 text-center" style="width: 50px;">No</th>
                        <th class="text-center" style="width: 105px;">ID Sistem</th>
                        <th style="min-width: 240px;">Nama Kategori Layanan</th>
                        <th style="min-width: 290px;">Rincian &amp; Produk Terkait</th>
                        <th class="text-end" style="min-width: 170px;">Rentang Tarif</th>
                        <th class="text-center" style="width: 130px;">Status Katalog</th>
                        <th class="text-center pe-4" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        @php
                            $catLower = strtolower($category->name);
                            $catIcon = 'bi-tags-fill';
                            $catDesc = 'Layanan percetakan resmi CV Hari Dua Putra';
                            if (str_contains($catLower, 'kaos') || str_contains($catLower, 'sablon') || str_contains($catLower, 'apparel')) {
                                $catIcon = 'bi-person-badge';
                                $catDesc = 'Produk sablon pakaian, kaos combed, raglan, polo & jersey';
                            } elseif (str_contains($catLower, 'banner') || str_contains($catLower, 'spanduk')) {
                                $catIcon = 'bi-flag';
                                $catDesc = 'Media outdoor, banner flexi, spanduk, x-banner & roll banner';
                            } elseif (str_contains($catLower, 'brosur') || str_contains($catLower, 'flyer')) {
                                $catIcon = 'bi-file-earmark-richtext';
                                $catDesc = 'Media promosi cetak kertas art paper, flyer & brosur lipat';
                            } elseif (str_contains($catLower, 'sticker') || str_contains($catLower, 'stiker') || str_contains($catLower, 'label')) {
                                $catIcon = 'bi-stickies';
                                $catDesc = 'Cetak stiker vinyl, stiker chromo, cutting & label kemasan';
                            } elseif (str_contains($catLower, 'buku') || str_contains($catLower, 'kalender') || str_contains($catLower, 'jilid')) {
                                $catIcon = 'bi-journal-bookmark';
                                $catDesc = 'Cetak kalender dinding/meja, agenda, buku & jasa jilid';
                            }
                        @endphp
                        <tr>
                            {{-- No Urut --}}
                            <td class="ps-4 text-center text-muted fw-semibold">
                                {{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}
                            </td>

                            {{-- ID Sistem --}}
                            <td class="text-center">
                                <span class="badge bg-light text-secondary border font-monospace px-2.5 py-1">
                                    #KAT-{{ str_pad($category->id, 3, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>

                            {{-- Nama Kategori --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-3 p-2 me-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center border border-primary-subtle" style="width: 44px; height: 44px; flex-shrink: 0;">
                                        <i class="bi {{ $catIcon }} fs-5"></i>
                                    </div>
                                    <div>
                                        <strong class="text-dark d-block mb-0.5" style="font-size: 0.94rem;">{{ $category->name }}</strong>
                                        <small class="text-muted d-block" style="font-size: 0.75rem; max-width: 250px;">
                                            {{ $catDesc }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            {{-- Rincian & Produk Terkait --}}
                            <td>
                                <div class="mb-1.5 d-flex flex-wrap align-items-center gap-1.5">
                                    @if(($category->products_count ?? $category->products->count()) > 0)
                                        <a href="{{ route('admin.products.index', ['category_id' => $category->id]) }}" 
                                           class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 text-decoration-none fw-semibold"
                                           title="Filter produk kategori ini di Master Produk">
                                            <i class="bi bi-box-seam me-1"></i>{{ $category->products_count ?? $category->products->count() }} Produk Aktif
                                        </a>
                                        <span class="badge bg-light text-secondary border px-2 py-1" style="font-size: 0.72rem;">
                                            <i class="bi bi-stack me-1"></i>Stok: {{ number_format($category->products->sum('stock')) }} pcs
                                        </span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border px-2.5 py-1">
                                            0 Produk
                                        </span>
                                    @endif
                                </div>

                                {{-- List Nama Produk --}}
                                <div class="small">
                                    @forelse($category->products->take(2) as $prod)
                                        <div class="text-truncate text-secondary d-flex align-items-center gap-1 mb-0.5" style="max-width: 320px; font-size: 0.78rem;">
                                            <i class="bi bi-dot text-primary fs-5 lh-1"></i>
                                            <span class="text-dark fw-semibold text-truncate">{{ $prod->name }}</span>
                                            <span class="text-muted ms-auto" style="font-size: 0.72rem;">(Rp {{ number_format($prod->price, 0, ',', '.') }})</span>
                                        </div>
                                    @empty
                                        <span class="text-muted small fst-italic" style="font-size: 0.75rem;">Belum ada produk pada kategori ini</span>
                                    @endforelse
                                    @if(($category->products_count ?? $category->products->count()) > 2)
                                        <a href="{{ route('admin.products.index', ['category_id' => $category->id]) }}" class="small text-primary text-decoration-none fw-semibold d-inline-block mt-0.5" style="font-size: 0.74rem;">
                                            +{{ ($category->products_count ?? $category->products->count()) - 2 }} produk lainnya &rarr;
                                        </a>
                                    @endif
                                </div>
                            </td>

                            {{-- Rentang Tarif / Harga --}}
                            <td class="text-end">
                                @if(($category->products_count ?? $category->products->count()) > 0)
                                    @php
                                        $minPrice = $category->products->min('price');
                                        $maxPrice = $category->products->max('price');
                                    @endphp
                                    @if($minPrice == $maxPrice)
                                        <span class="fw-bold text-dark fs-6 d-block">
                                            Rp {{ number_format($minPrice, 0, ',', '.') }}
                                        </span>
                                        <small class="text-muted" style="font-size: 0.7rem;">Tarif Satuan</small>
                                    @else
                                        <span class="fw-bold text-dark fs-7 d-block">
                                            Rp {{ number_format($minPrice, 0, ',', '.') }} - {{ number_format($maxPrice, 0, ',', '.') }}
                                        </span>
                                        <small class="text-muted" style="font-size: 0.7rem;">Rentang Tarif</small>
                                    @endif
                                @else
                                    <span class="text-muted small fst-italic">-</span>
                                @endif
                            </td>

                            {{-- Status Katalog --}}
                            <td class="text-center">
                                @if(($category->products_count ?? $category->products->count()) > 0)
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-2.5 py-1 rounded-pill">
                                        <i class="bi bi-check-circle me-1"></i>Aktif
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning-emphasis border border-warning px-2.5 py-1 rounded-pill">
                                        <i class="bi bi-clock me-1"></i>Siap Pakai
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="text-center pe-4">
                                <div class="d-inline-flex align-items-center justify-content-center gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2.5 rounded-2 d-inline-flex align-items-center gap-1 shadow-xs"
                                            data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $category->id }}" title="Edit Kategori">
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Edit</span>
                                    </button>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline m-0 p-0"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori \'{{ $category->name }}\'?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2.5 rounded-2 d-inline-flex align-items-center gap-1 shadow-xs" title="Hapus Kategori">
                                            <i class="bi bi-trash"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- Modal Edit Kategori --}}
                        <div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1" aria-labelledby="editCategoryLabel{{ $category->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-4">
                                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-bottom p-3.5">
                                            <div>
                                                <h5 class="modal-title fw-bold text-dark" id="editCategoryLabel{{ $category->id }}">
                                                    <i class="bi bi-pencil-square me-1.5 text-primary"></i>Edit Kategori
                                                </h5>
                                                <small class="text-muted">Perbarui nama kategori layanan percetakan</small>
                                            </div>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="mb-3">
                                                <label for="name_{{ $category->id }}" class="form-label small fw-semibold text-dark">
                                                    Nama Kategori <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" name="name" id="name_{{ $category->id }}" class="form-control"
                                                       value="{{ old('name', $category->name) }}" placeholder="Contoh: Sablon Kaos & Apparel" required>
                                                <div class="form-text small">Nama kategori yang akan tampil pada filter dan katalog produk.</div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top p-3 bg-light d-flex justify-content-between">
                                            <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-sm btn-primary px-3 fw-semibold shadow-sm">
                                                <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="py-4">
                                    <i class="bi bi-tags display-4 d-block mb-2 text-muted opacity-50"></i>
                                    <h6 class="fw-bold text-dark">Belum Ada Kategori</h6>
                                    <p class="small text-muted mb-3">Tidak ada kategori yang sesuai dengan kata kunci pencarian Anda.</p>
                                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3.5"
                                            data-bs-toggle="modal" data-bs-target="#createCategoryModal">
                                        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori Pertama
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($categories->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
            {{ $categories->links() }}
        </div>
    @endif
</div>

{{-- Modal Tambah Kategori Baru --}}
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom p-3.5">
                    <div>
                        <h5 class="modal-title fw-bold text-dark" id="createCategoryModalLabel">
                            <i class="bi bi-plus-circle me-1.5 text-primary"></i>Tambah Kategori Baru
                        </h5>
                        <small class="text-muted">Buat kategori layanan baru untuk katalog percetakan &amp; sablon</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="create_name" class="form-label small fw-semibold text-dark">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" id="create_name" class="form-control"
                               placeholder="Contoh: Sablon Kaos, Banner & Spanduk, Kartu Nama..." required autofocus>
                        <div class="form-text small">Pastikan nama kategori jelas agar mudah dipahami oleh pelanggan.</div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3 bg-light d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary px-3 fw-semibold shadow-sm">
                        <i class="bi bi-check-lg me-1"></i>Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
