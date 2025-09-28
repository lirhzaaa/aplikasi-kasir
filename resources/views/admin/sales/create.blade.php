@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Tambah Penjualan Baru</h5>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.sales.store') }}" method="POST" id="sale-form">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="customer_id" class="form-label">Pelanggan</label>
                            <select class="form-select @error('customer_id') is-invalid @enderror" name="customer_id" id="customer_id" required>
                                <option value="">Pilih Pelanggan</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} {{ $customer->phone ? '- '.$customer->phone : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="sale_date" class="form-label">Tanggal</label>
                            <input type="date" class="form-control @error('sale_date') is-invalid @enderror" id="sale_date" name="sale_date" value="{{ old('sale_date', date('Y-m-d')) }}" required>
                            @error('sale_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">Produk</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="products-table">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th style="width: 120px;">Harga</th>
                                        <th style="width: 120px;">Jumlah</th>
                                        <th style="width: 150px;">Subtotal</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr id="empty-row">
                                        <td colspan="5" class="text-center">Belum ada produk dipilih</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-success btn-sm" id="add-product">
                            <i class="fas fa-plus"></i> Tambah Produk
                        </button>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-end">
                            <h5>Total: <span id="grand-total">Rp 0</span></h5>
                        </div>
                    </div>
                </div>

                <div class="d-flex">
                    <button type="submit" class="btn btn-primary" id="submit-btn" disabled>Simpan Penjualan</button>
                    <a href="{{ route('admin.sales.index') }}" class="btn btn-secondary ms-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Product Modal -->
<div class="modal fade" id="product-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pilih Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="product-select" class="form-label">Produk</label>
                    <select class="form-select" id="product-select">
                        <option value="">Pilih Produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">
                                {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="quantity" class="form-label">Jumlah</label>
                    <input type="number" class="form-control" id="quantity" min="1" value="1">
                    <small id="stock-info" class="text-muted">Stok tersedia: <span id="available-stock">0</span></small>
                </div>
                <div class="mb-3">
                    <label for="subtotal" class="form-label">Subtotal</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" class="form-control" id="subtotal" readonly>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="add-product-btn">Tambahkan</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let productModal = new bootstrap.Modal(document.getElementById('product-modal'));
        let productSelect = document.getElementById('product-select');
        let quantityInput = document.getElementById('quantity');
        let subtotalInput = document.getElementById('subtotal');
        let availableStockSpan = document.getElementById('available-stock');
        let addProductBtn = document.getElementById('add-product-btn');
        let productsTable = document.getElementById('products-table');
        let emptyRow = document.getElementById('empty-row');
        let grandTotal = document.getElementById('grand-total');
        let submitBtn = document.getElementById('submit-btn');
        let currentProductId = null;
        let currentIndex = null;
        let products = [];

        document.getElementById('add-product').addEventListener('click', function() {
            resetModal();
            productModal.show();
        });

        function calculateSubtotal() {
            let productId = productSelect.value;
            let quantity = parseInt(quantityInput.value) || 0;
            if (productId) {
                let option = productSelect.options[productSelect.selectedIndex];
                let price = parseFloat(option.dataset.price) || 0;
                let stock = parseInt(option.dataset.stock) || 0;

                availableStockSpan.textContent = stock;

                if (quantity > stock) {
                    quantity = stock;
                    quantityInput.value = stock;
                }

                let subtotal = price * quantity;
                subtotalInput.value = subtotal.toLocaleString('id-ID');

                addProductBtn.disabled = quantity <= 0 || quantity > stock;
            }
        }

        productSelect.addEventListener('change', calculateSubtotal);
        quantityInput.addEventListener('input', calculateSubtotal);

        addProductBtn.addEventListener('click', function() {
            let productId = productSelect.value;
            if (!productId) return;

            let option = productSelect.options[productSelect.selectedIndex];
            let productName = option.text.split(' - ')[0];
            let price = parseFloat(option.dataset.price);
            let quantity = parseInt(quantityInput.value);
            let subtotal = price * quantity;

            let existingProductIndex = products.findIndex(p => p.product_id === productId);

            if (existingProductIndex !== -1 && currentIndex === null) {
                let existingProduct = products[existingProductIndex];
                existingProduct.quantity += quantity;
                existingProduct.subtotal = existingProduct.quantity * price;
            } else if (currentIndex !== null) {
                products[currentIndex].product_id = productId;
                products[currentIndex].name = productName;
                products[currentIndex].price = price;
                products[currentIndex].quantity = quantity;
                products[currentIndex].subtotal = subtotal;
                currentIndex = null;
            } else {
                products.push({
                    product_id: productId,
                    name: productName,
                    price: price,
                    quantity: quantity,
                    subtotal: subtotal
                });
            }

            updateTable();
            productModal.hide();
        });

        function updateTable() {
            let tbody = productsTable.querySelector('tbody');
            tbody.innerHTML = '';

            if (products.length === 0) {
                tbody.appendChild(emptyRow);
                submitBtn.disabled = true;
                return;
            }

            submitBtn.disabled = false;

            let total = 0;

            products.forEach((product, index) => {
                let row = document.createElement('tr');

                let nameCell = document.createElement('td');
                nameCell.textContent = product.name;

                let priceCell = document.createElement('td');
                priceCell.textContent = `Rp ${product.price.toLocaleString('id-ID')}`;

                let quantityCell = document.createElement('td');
                quantityCell.textContent = product.quantity;

                let subtotalCell = document.createElement('td');
                subtotalCell.textContent = `Rp ${product.subtotal.toLocaleString('id-ID')}`;

                let actionsCell = document.createElement('td');
                let deleteBtn = document.createElement('button');
                deleteBtn.type = 'button';
                deleteBtn.className = 'btn btn-danger btn-sm';
                deleteBtn.innerHTML = '<i class="fas fa-trash"></i>';
                deleteBtn.addEventListener('click', function() {
                    products.splice(index, 1);
                    updateTable();
                });

                let editBtn = document.createElement('button');
                editBtn.type = 'button';
                editBtn.className = 'btn btn-warning btn-sm me-1';
                editBtn.innerHTML = '<i class="fas fa-edit"></i>';
                editBtn.addEventListener('click', function() {
                    editProduct(index);
                });

                actionsCell.appendChild(editBtn);
                actionsCell.appendChild(deleteBtn);

                row.appendChild(nameCell);
                row.appendChild(priceCell);
                row.appendChild(quantityCell);
                row.appendChild(subtotalCell);
                row.appendChild(actionsCell);

                tbody.appendChild(row);

                total += product.subtotal;
            });

            grandTotal.textContent = `Rp ${total.toLocaleString('id-ID')}`;

            products.forEach((product, index) => {
                let productIdInput = document.createElement('input');
                productIdInput.type = 'hidden';
                productIdInput.name = `products[${index}][product_id]`;
                productIdInput.value = product.product_id;

                let quantityInput = document.createElement('input');
                quantityInput.type = 'hidden';
                quantityInput.name = `products[${index}][quantity]`;
                quantityInput.value = product.quantity;

                document.getElementById('sale-form').appendChild(productIdInput);
                document.getElementById('sale-form').appendChild(quantityInput);
            });
        }

        function editProduct(index) {
            currentIndex = index;
            let product = products[index];

            productSelect.value = product.product_id;
            quantityInput.value = product.quantity;
            subtotalInput.value = product.subtotal.toLocaleString('id-ID');

            let option = productSelect.options[productSelect.selectedIndex];
            availableStockSpan.textContent = parseInt(option.dataset.stock);

            productModal.show();
        }

        function resetModal() {
            currentIndex = null;
            productSelect.value = '';
            quantityInput.value = 1;
            subtotalInput.value = '';
            availableStockSpan.textContent = '0';
            addProductBtn.disabled = true;
        }

        document.getElementById('sale-form').addEventListener('submit', function(e) {
            if (products.length === 0) {
                e.preventDefault();
                alert('Anda harus menambahkan minimal satu produk');
            }
        });
    });
</script>
@endpush

@endsection
