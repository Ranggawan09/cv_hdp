@extends('layouts.app')

@section('title', 'Ubah Produk & Harga')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h4 class="fw-bold mb-0">Ubah Data Produk & Tarif Harga</h4>
                <small class="text-muted">Perubahan akan langsung ditampilkan pada katalog pelanggan</small>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-semibold">Kategori Layanan <span class="text-danger">*</span></label>
                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name', $product->name) }}"
                               placeholder="Nama produk" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Deskripsi Layanan</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description" name="description" rows="3"
                                  placeholder="Deskripsi produk">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Foto / Gambar Produk --}}
                    <div class="mb-3">
                        <label for="image" class="form-label fw-semibold">Foto / Gambar Produk</label>
                        @if($product->image)
                            <div class="mb-2 d-flex align-items-center gap-3">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="rounded border" style="width: 80px; height: 80px; object-fit: cover;">
                                <small class="text-muted">Gambar saat ini. Unggah file baru di bawah ini jika ingin menggantinya.</small>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted small">Format: JPG, PNG, WEBP (Maksimal 5MB).</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label fw-semibold">Tarif / Harga Jual Satuan (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('price') is-invalid @enderror"
                                       id="price" name="price" value="{{ old('price', (int)$product->price) }}"
                                       placeholder="0" min="0" required oninput="calcProfitPreview()">
                            </div>
                            @error('price')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label fw-semibold">Kapasitas Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('stock') is-invalid @enderror"
                                   id="stock" name="stock" value="{{ old('stock', $product->stock) }}"
                                   placeholder="0" min="0" required>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Perhitungan Biaya Bahan Pokok, Jasa Desain, & Estimasi Keuntungan --}}
                    <div class="p-3 mb-3 rounded-3" style="background-color: #f8fafc; border: 1px dashed #cbd5e1;">
                        <h6 class="fw-bold text-dark mb-2" style="font-size: 0.9rem;">
                            <i class="bi bi-calculator text-primary me-1.5"></i>Struktur Biaya Pokok &amp; Jasa Desain
                        </h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label for="material_cost" class="form-label small fw-semibold text-muted mb-1">
                                    Biaya Bahan Pokok (HPP) <span class="text-muted fw-normal">(Kain/Banner/Tinta)</span>
                                </label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('material_cost') is-invalid @enderror"
                                           id="material_cost" name="material_cost" value="{{ old('material_cost', (int)($product->material_cost ?? 0)) }}"
                                           placeholder="0" min="0" oninput="calcProfitPreview()">
                                </div>
                                @error('material_cost')
                                    <div class="text-danger small mt-0.5">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="design_fee" class="form-label small fw-semibold text-muted mb-1">
                                    Biaya Jasa Desain &amp; Setting <span class="text-muted fw-normal">(Setting film/cetak)</span>
                                </label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('design_fee') is-invalid @enderror"
                                           id="design_fee" name="design_fee" value="{{ old('design_fee', (int)($product->design_fee ?? 0)) }}"
                                           placeholder="0" min="0" oninput="calcProfitPreview()">
                                </div>
                                @error('design_fee')
                                    <div class="text-danger small mt-0.5">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-2.5 pt-2 border-top d-flex flex-wrap align-items-center justify-content-between text-muted small">
                            <span>Estimasi Untung Bersih per Pcs:</span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fw-bold fs-6" id="previewProfitText">
                                Rp 0 (Margin 0%)
                            </span>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">
                            <i class="bi bi-check-lg me-1"></i>Perbarui Produk
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary px-4">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function calcProfitPreview() {
    const price = parseFloat(document.getElementById('price').value) || 0;
    const mat = parseFloat(document.getElementById('material_cost').value) || 0;
    const des = parseFloat(document.getElementById('design_fee').value) || 0;
    const profit = Math.max(0, price - mat - des);
    const margin = price > 0 ? ((profit / price) * 100).toFixed(1) : 0;
    
    document.getElementById('previewProfitText').textContent = 'Rp ' + profit.toLocaleString('id-ID') + ' (Margin ' + margin + '%)';
}
document.addEventListener('DOMContentLoaded', calcProfitPreview);
</script>
@endpush
