@extends('layouts.app')

@section('title', 'Buat Pesanan Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h5 class="fw-bold mb-0">Buat Pesanan Baru</h5>
        </div>

        <form action="{{ route('admin.orders.store') }}" method="POST" id="orderForm">
            @csrf

            {{-- Customer Selection --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-person me-2"></i>Informasi Pelanggan</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="customer_id" class="form-label fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                            <select class="form-select @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} - {{ $customer->whatsapp }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order Items --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0"><i class="bi bi-cart me-2"></i>Item Pesanan</h6>
                    <button type="button" class="btn btn-sm btn-success" id="addItemBtn">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Item
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="itemsTable">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3" width="40">#</th>
                                    <th>Produk</th>
                                    <th width="120">Jumlah</th>
                                    <th width="180">Harga Satuan</th>
                                    <th width="180">Subtotal</th>
                                    <th width="60"></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                                {{-- Dynamic rows added by JS --}}
                            </tbody>
                            <tfoot>
                                <tr class="bg-light">
                                    <td colspan="4" class="text-end fw-bold ps-3">Total:</td>
                                    <td class="fw-bold text-primary" id="grandTotal">Rp 0</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-check-lg me-1"></i>Simpan Pesanan
                </button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-lg">
                    <i class="bi bi-x-lg me-1"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const products = @json($products);
    let itemIndex = 0;

    function addItem() {
        const tbody = document.getElementById('itemsBody');
        const row = document.createElement('tr');
        row.setAttribute('data-index', itemIndex);

        let productOptions = '<option value="">-- Pilih Produk --</option>';
        products.forEach(p => {
            productOptions += `<option value="${p.id}" data-price="${p.price}">${p.name} (Stok: ${p.stock})</option>`;
        });

        row.innerHTML = `
            <td class="ps-3 text-muted row-number">${itemIndex + 1}</td>
            <td>
                <select class="form-select form-select-sm product-select" name="items[${itemIndex}][product_id]" required onchange="onProductChange(this)">
                    ${productOptions}
                </select>
            </td>
            <td>
                <input type="number" class="form-control form-control-sm qty-input" name="items[${itemIndex}][quantity]"
                       value="1" min="1" required onchange="calculateRow(this)" oninput="calculateRow(this)">
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control form-control-sm price-input" name="items[${itemIndex}][price]"
                           value="0" min="0" required onchange="calculateRow(this)" oninput="calculateRow(this)" readonly>
                </div>
            </td>
            <td>
                <span class="subtotal-display fw-semibold">Rp 0</span>
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeItem(this)">
                    <i class="bi bi-x-lg"></i>
                </button>
            </td>
        `;

        tbody.appendChild(row);
        itemIndex++;
        updateRowNumbers();
    }

    function onProductChange(select) {
        const row = select.closest('tr');
        const selectedOption = select.options[select.selectedIndex];
        const price = selectedOption.dataset.price || 0;
        row.querySelector('.price-input').value = price;
        calculateRow(select);
    }

    function calculateRow(el) {
        const row = el.closest('tr');
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const subtotal = qty * price;
        row.querySelector('.subtotal-display').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        calculateTotal();
    }

    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('#itemsBody tr').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            total += qty * price;
        });
        document.getElementById('grandTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    function removeItem(btn) {
        const row = btn.closest('tr');
        row.remove();
        updateRowNumbers();
        calculateTotal();
    }

    function updateRowNumbers() {
        document.querySelectorAll('#itemsBody tr').forEach((row, index) => {
            row.querySelector('.row-number').textContent = index + 1;
        });
    }

    document.getElementById('addItemBtn').addEventListener('click', addItem);

    // Add first item row on load
    addItem();
</script>
@endpush
