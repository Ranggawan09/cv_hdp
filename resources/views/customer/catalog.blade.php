@extends('layouts.customer')

@section('title', 'Katalog Produk & Layanan Percetakan CV Hari Dua Putra')

@section('content')
<div class="container pt-2 pt-md-3 pb-5">
    
    {{-- Breadcrumb Navigation --}}
    <nav class="ecommerce-breadcrumb mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Katalog Produk</li>
        </ol>
    </nav>

    {{-- Header Banner --}}
    <div class="p-4 p-md-5 rounded-4 mb-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #145BAD 0%, #205CA6 100%); color: #FFFFFF;">
        <div class="position-relative" style="z-index: 2; max-width: 650px;">
            <span class="badge bg-white text-dark px-3 py-1.5 rounded-pill fw-bold mb-2 shadow-xs" style="font-size: 0.72rem;">
                <i class="bi bi-grid-fill text-primary me-1"></i> KATALOG ONLINE LENGKAP
            </span>
            <h1 class="h2 fw-bold text-white mb-2" style="letter-spacing: -0.02em;">Katalog Produk &amp; Layanan Cetak</h1>
            <p class="text-white-50 mb-0 small leading-relaxed">
                Temukan aneka kebutuhan sablon kaos distro, spanduk banner outdoor, stiker label kemasan, brosur promosi, dan produk percetakan berkualitas tinggi dengan harga transparan di CV Hari Dua Putra.
            </p>
        </div>
        <div class="position-absolute end-0 top-50 translate-middle-y me-4 d-none d-lg-block opacity-25">
            <i class="bi bi-grid-3x3-gap display-1 text-white"></i>
        </div>
    </div>

    {{-- Filter, Search, & Sorting Toolbar --}}
    <div class="card border-0 shadow-sm p-3 p-md-4 mb-4" style="border-radius: var(--radius-lg); background: #FFFFFF;">
        <form action="{{ route('catalog') }}" method="GET" id="catalogFilterForm" class="row g-3 align-items-center">
            
            {{-- Search Bar --}}
            <div class="col-lg-5 col-md-6">
                <div class="position-relative">
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    <input type="text" name="q" value="{{ $searchKey ?? '' }}" placeholder="Cari kaos, banner, stiker, brosur..." class="form-control ps-5" style="border-radius: var(--radius-md);">
                </div>
            </div>

            {{-- Category Dropdown (for mobile/tablet fallback) --}}
            <div class="col-lg-4 col-md-3 col-6">
                <select name="category" class="form-select" onchange="document.getElementById('catalogFilterForm').submit()" style="border-radius: var(--radius-md);">
                    <option value="">Semua Kategori ({{ $categories->sum('products_count') }})</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ ($activeCat == $cat->id) ? 'selected' : '' }}>
                            {{ $cat->name }} ({{ $cat->products_count }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Sorting Dropdown --}}
            <div class="col-lg-3 col-md-3 col-6">
                <select name="sort" class="form-select" onchange="document.getElementById('catalogFilterForm').submit()" style="border-radius: var(--radius-md);">
                    <option value="latest" {{ ($sort ?? '') == 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                    <option value="price_asc" {{ ($sort ?? '') == 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                    <option value="price_desc" {{ ($sort ?? '') == 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                    <option value="name_asc" {{ ($sort ?? '') == 'name_asc' ? 'selected' : '' }}>Nama: A - Z</option>
                </select>
            </div>
        </form>

        {{-- Category Pills Row --}}
        <div class="d-flex align-items-center gap-2 mt-3 pt-3 border-top overflow-x-auto pb-1" style="white-space: nowrap;">
            <span class="small fw-semibold text-muted me-1"><i class="bi bi-funnel me-1"></i>Filter Kategori:</span>
            <a href="{{ route('catalog', array_merge(request()->except(['category', 'page']))) }}" 
               class="badge {{ empty($activeCat) ? 'bg-primary text-white' : 'bg-light text-secondary border' }} px-3 py-2 rounded-pill text-decoration-none fw-semibold">
                Semua Produk ({{ $categories->sum('products_count') }})
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('catalog', array_merge(request()->except(['page']), ['category' => $cat->id])) }}" 
                   class="badge {{ ($activeCat == $cat->id) ? 'bg-primary text-white' : 'bg-light text-secondary border' }} px-3 py-2 rounded-pill text-decoration-none fw-semibold">
                    {{ $cat->name }} ({{ $cat->products_count }})
                </a>
            @endforeach

            @if($searchKey || $activeCat || ($sort ?? 'latest') !== 'latest')
                <a href="{{ route('catalog') }}" class="badge bg-danger-subtle text-danger border px-3 py-2 rounded-pill text-decoration-none ms-auto">
                    <i class="bi bi-x-circle me-1"></i>Reset Filter
                </a>
            @endif
        </div>
    </div>

    {{-- Product Grid Header Summary --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="small text-muted">
            Menampilkan <strong>{{ $products->total() }}</strong> produk percetakan &amp; sablon
            @if($searchKey) untuk pencarian <em>"{{ $searchKey }}"</em> @endif
        </div>
    </div>

    {{-- Product Grid --}}
    <div class="row g-4 mb-5">
        @forelse($products as $product)
            <div class="col-6 col-md-4 col-xl-3">
                <div class="card-ecommerce">
                    {{-- Product Image Thumbnail --}}
                    <div class="product-img-wrap">
                        @if(!empty($product->image))
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted" style="background: #F1F5F9;">
                                <i class="bi bi-image fs-1 opacity-50"></i>
                            </div>
                        @endif
                        <div class="position-absolute top-0 start-0 m-2">
                            <span class="badge bg-primary px-2 py-1 rounded-pill" style="font-size: 0.65rem; font-weight: 600;">
                                {{ $product->category->name ?? 'Percetakan' }}
                            </span>
                        </div>
                    </div>

                    {{-- Product Card Body --}}
                    <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                        <div>
                            {{-- Rating --}}
                            <div class="d-flex align-items-center gap-1 mb-1 text-warning" style="font-size: 0.72rem;">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                <span class="text-muted ms-1">(4.9 &bull; Terjual 200+)</span>
                            </div>

                            <h6 class="fw-bold mb-1 text-truncate" title="{{ $product->name }}">
                                <a href="{{ route('catalog.show', $product) }}" class="text-decoration-none text-dark">
                                    {{ $product->name }}
                                </a>
                            </h6>
                            <p class="text-muted small mb-2" style="font-size: 0.78rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.4em;">
                                {{ $product->description ?? 'Layanan cetak dengan spesifikasi presisi dan material bermutu tinggi.' }}
                            </p>
                        </div>

                        <div class="pt-2 border-top">
                            <div class="d-flex align-items-baseline justify-content-between mb-2">
                                <div>
                                    <div class="price-tag">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                </div>
                                <small class="text-muted" style="font-size: 0.72rem;">/ pcs</small>
                            </div>
                            
                            {{-- Two Action Buttons: Detail & Pesan --}}
                            <div class="row g-1">
                                <div class="col-5">
                                    <a href="{{ route('catalog.show', $product) }}" class="btn btn-outline-custom w-100 py-2 px-1 text-center" style="font-size: 0.78rem;">
                                        Detail
                                    </a>
                                </div>
                                <div class="col-7">
                                    <a href="{{ route('catalog.show', $product) }}" class="btn btn-primary-custom w-100 py-2 px-1 text-center" style="font-size: 0.78rem;">
                                        <i class="bi bi-cart-plus me-1"></i> Pesan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="card border-0 shadow-sm p-5 text-center" style="border-radius: var(--radius-lg); background: #FFFFFF;">
                    <div class="rounded-circle mx-auto p-3 mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: rgba(32, 92, 166, 0.08); color: var(--primary-blue);">
                        <i class="bi bi-search fs-1"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">Produk Tidak Ditemukan</h5>
                    <p class="text-muted small mb-4">Mohon maaf, tidak ada produk atau layanan cetak yang cocok dengan kata kunci atau filter yang Anda pilih.</p>
                    <div>
                        <a href="{{ route('catalog') }}" class="btn btn-primary-custom px-4 py-2">
                            <i class="bi bi-arrow-clockwise me-1"></i> Tampilkan Semua Produk
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Modern Pagination --}}
    <div class="d-flex justify-content-center">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection
