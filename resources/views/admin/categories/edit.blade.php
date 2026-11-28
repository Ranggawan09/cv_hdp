@extends('layouts.app')

@section('title', 'Edit Kategori Layanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">
        {{-- Breadcrumb & Navigasi Kembali --}}
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.categories.index') }}" class="text-decoration-none text-muted">Master Kategori</a>
                    </li>
                    <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Edit Kategori</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center gap-2 mt-2">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-secondary rounded-3 px-2.5 py-1.5" title="Kembali ke Daftar Kategori">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-0 text-dark">Edit Kategori Layanan</h4>
                    <small class="text-muted">Perbarui informasi kategori #KAT-{{ str_pad($category->id, 3, '0', STR_PAD_LEFT) }}</small>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="card-header bg-white border-bottom p-3.5 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square text-primary"></i>
                    <span>Formulir Edit Kategori</span>
                </h6>
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2.5 py-1 rounded-pill">
                    {{ $category->products()->count() }} Produk Terkait
                </span>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="form-label small fw-semibold text-dark">
                            Nama Kategori Layanan <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-tag"></i></span>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $category->name) }}"
                                   placeholder="Contoh: Sablon Kaos, Banner & Spanduk, Kartu Nama..." required autofocus>
                        </div>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @else
                            <div class="form-text small">Perubahan nama akan langsung terupdate pada seluruh produk dan katalog pelanggan.</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-secondary px-3 py-2 rounded-3">
                            <i class="bi bi-x-lg me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-sm btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm">
                            <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
