@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Penjualan</h1>
        <a href="{{ route('staff.sales.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold">Pilih Produk</h6>
        </div>
        <div class="card-body">
            <div class="row" id="product-list">
                @forelse($products as $product)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            @if($product->image)
                                <img src="{{ asset('storage/products/'.$product->image) }}"
                                    class="card-img-top product-image" alt="{{ $product->name }}"
                                    onerror="this.src='{{ asset('images/no-image.png') }}'">
                            @else
                                <div class="text-center bg-light d-flex align-items-center justify-content-center product-image">
                                    <i class="fas fa-image text-secondary fa-3x"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">
                                    <span class="fw-bold">Harga:</span> Rp {{ number_format($product->price, 0, ',', '.') }}<br>
                                    <span class="fw-bold">Stok:</span>
                                    @if($product->stock < 10)
                                        <span class="badge bg-danger">{{ $product->stock }}</span>
                                    @elseif($product->stock < 20)
                                        <span class="badge bg-warning text-dark">{{ $product->stock }}</span>
                                    @else
                                        <span class="badge bg-success">{{ $product->stock }}</span>
                                    @endif
                                </p>
                                <div class="d-flex align-items-center mb-3">
                                    <button type="button" class="btn btn-sm btn-outline-secondary quantity-btn" data-action="decrease"
                                        data-product-id="{{ $product->id }}" @if(!$product->stock) disabled @endif>
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" class="form-control mx-2 quantity-input"
                                        id="quantity-{{ $product->id }}"
                                        value="0" min="0" max="{{ $product->stock }}"
                                        style="width: 60px; text-align: center;"
                                        data-product-id="{{ $product->id }}"
                                        data-product-name="{{ $product->name }}"
                                        data-product-price="{{ $product->price }}"
                                        @if(!$product->stock) disabled @endif>
                                    <button type="button" class="btn btn-sm btn-outline-secondary quantity-btn" data-action="increase"
                                        data-product-id="{{ $product->id }}" @if(!$product->stock) disabled @endif>
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-box-open fa-3x mb-3 text-muted"></i>
                        <h5>Tidak ada produk tersedia</h5>
                    </div>
                @endforelse
            </div>

            <div class="text-end mt-4">
                <button type="button" id="next-btn" class="btn btn-primary" disabled>
                    Selanjutnya <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Step 2: Checkout -->
    <div class="card shadow mb-4" id="checkout-card" style="display: none;">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold">Detail Pemesanan</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h5>Produk yang dipilih</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="selected-products-table">
                            <thead>
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Selected products will be inserted here -->
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total</th>
                                    <th id="total-price">Rp 0</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Member Status</h6>
                        </div>
                        <div class="card-body">
                            <form id="checkout-form" action="{{ route('staff.sales.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" id="member-status" name="member_status">
                                        <option value="non_member">Bukan Member</option>
                                        <option value="member">Member</option>
                                    </select>
                                </div>

                                <div class="mb-3" id="phone-container" style="display: none;">
                                    <label for="phone" class="form-label">Nomor Telepon Member</label>
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Masukkan nomor telepon">
                                        <button class="btn btn-outline-secondary" type="button" id="check-member">Cek</button>
                                    </div>
                                    <div id="member-info" class="d-none alert alert-info">
                                        <p class="mb-0">Member akan mendapatkan 1 poin untuk setiap pembelanjaan Rp 10.000</p>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="total-bayar" class="form-label">Total Bayar</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="text" class="form-control" id="total-bayar" name="total_bayar_formatted" placeholder="0" required>
                                    </div>
                                    <div class="invalid-feedback" id="payment-error">
                                        Total bayar tidak boleh kurang dari total belanja
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-success btn-block" id="pesan-btn">
                                        <i class="fas fa-shopping-cart"></i> Pesan
                                    </button>
                                </div>

                                <!-- Hidden inputs for selected products -->
                                <div id="selected-products-inputs"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quantityInputs = document.querySelectorAll('.quantity-input');
        const quantityBtns = document.querySelectorAll('.quantity-btn');
        const nextBtn = document.getElementById('next-btn');
        const checkoutCard = document.getElementById('checkout-card');
        const selectedProductsTable = document.getElementById('selected-products-table');
        const totalPriceEl = document.getElementById('total-price');
        const totalBayarInput = document.getElementById('total-bayar');
        const memberStatusSelect = document.getElementById('member-status');
        const phoneContainer = document.getElementById('phone-container');
        const phoneInput = document.getElementById('phone');
        const memberInfo = document.getElementById('member-info');
        const selectedProductsInputs = document.getElementById('selected-products-inputs');
        const checkoutForm = document.getElementById('checkout-form');

        let selectedProducts = [];
        let totalPrice = 0;

        function formatNumber(number) {
            if (number > 9007199254740991) {
                number = 9007199254740991;
            }
            return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function parseFormattedNumber(formattedString) {
            return parseInt(formattedString.replace(/\./g, '')) || 0;
        }

        quantityBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const action = this.dataset.action;
                const productId = this.dataset.productId;
                const input = document.getElementById(`quantity-${productId}`);
                let value = parseInt(input.value) || 0;

                if(action === 'decrease' && value > 0) {
                    value--;
                } else if(action === 'increase' && value < parseInt(input.max)) {
                    value++;
                }

                input.value = value;
                updateNextButtonState();
            });
        });

        quantityInputs.forEach(input => {
            input.addEventListener('change', function() {
                let value = parseInt(this.value) || 0;
                const max = parseInt(this.max) || 0;

                if(value < 0) {
                    value = 0;
                } else if(value > max) {
                    value = max;
                }

                this.value = value;
                updateNextButtonState();
            });
        });

        function updateNextButtonState() {
            let hasSelection = false;

            quantityInputs.forEach(input => {
                if(parseInt(input.value) > 0) {
                    hasSelection = true;
                }
            });

            nextBtn.disabled = !hasSelection;
        }

        nextBtn.addEventListener('click', function() {
            selectedProducts = [];
            totalPrice = 0;

            quantityInputs.forEach(input => {
                const quantity = parseInt(input.value) || 0;

                if(quantity > 0) {
                    const productId = input.dataset.productId;
                    const productName = input.dataset.productName;
                    const productPrice = parseFloat(input.dataset.productPrice);
                    const subtotal = quantity * productPrice;

                    selectedProducts.push({
                        id: productId,
                        name: productName,
                        price: productPrice,
                        quantity: quantity,
                        subtotal: subtotal
                    });

                    totalPrice += subtotal;
                }
            });

            const tbody = selectedProductsTable.querySelector('tbody');
            tbody.innerHTML = '';

            selectedProducts.forEach(product => {
                const row = document.createElement('tr');

                row.innerHTML = `
                    <td>${product.name}</td>
                    <td>Rp ${product.price.toLocaleString('id-ID')}</td>
                    <td>${product.quantity}</td>
                    <td>Rp ${product.subtotal.toLocaleString('id-ID')}</td>
                `;

                tbody.appendChild(row);
            });

            totalPriceEl.textContent = `Rp ${formatNumber(totalPrice)}`;

            totalBayarInput.value = formatNumber(totalPrice);
            validatePayment();

            document.getElementById('product-list').parentNode.parentNode.style.display = 'none';
            nextBtn.style.display = 'none';
            checkoutCard.style.display = 'block';

            updateHiddenProductInputs();
        });

        totalBayarInput.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');

            if (value.length > 15) {
                value = value.substring(0, 15);
            }

            if (value) {
                this.value = formatNumber(parseInt(value));
            }

            validatePayment();
        });

        function validatePayment() {
            const paymentAmount = parseFormattedNumber(totalBayarInput.value);

            if (paymentAmount < totalPrice) {
                totalBayarInput.classList.add('is-invalid');
                document.getElementById('payment-error').style.display = 'block';
                document.getElementById('pesan-btn').disabled = true;
            } else {
                totalBayarInput.classList.remove('is-invalid');
                document.getElementById('payment-error').style.display = 'none';
                document.getElementById('pesan-btn').disabled = false;
            }
        }

        memberStatusSelect.addEventListener('change', function() {
            if (this.value === 'member') {
                phoneContainer.style.display = 'block';
                phoneInput.required = true;
                memberInfo.classList.remove('d-none');
            } else {
                phoneContainer.style.display = 'none';
                phoneInput.required = false;
                phoneInput.value = '';
                memberInfo.classList.add('d-none');
            }
        });

        phoneInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '');
        });

        function updateHiddenProductInputs() {
            selectedProductsInputs.innerHTML = '';

            selectedProducts.forEach((product, index) => {
                const productIdInput = document.createElement('input');
                productIdInput.type = 'hidden';
                productIdInput.name = `products[${index}][product_id]`;
                productIdInput.value = product.id;

                const quantityInput = document.createElement('input');
                quantityInput.type = 'hidden';
                quantityInput.name = `products[${index}][quantity]`;
                quantityInput.value = product.quantity;

                selectedProductsInputs.appendChild(productIdInput);
                selectedProductsInputs.appendChild(quantityInput);
            });
        }

        checkoutForm.addEventListener('submit', function(e) {
            const paymentAmount = parseFormattedNumber(totalBayarInput.value);

            if (paymentAmount < totalPrice) {
                e.preventDefault();
                totalBayarInput.classList.add('is-invalid');
                document.getElementById('payment-error').style.display = 'block';
                return false;
            }

            const existingHiddenInput = this.querySelector('input[name="paid_amount"]');
            if (existingHiddenInput) {
                existingHiddenInput.remove();
            }

            const hiddenPaymentInput = document.createElement('input');
            hiddenPaymentInput.type = 'hidden';
            hiddenPaymentInput.name = 'paid_amount';
            hiddenPaymentInput.value = paymentAmount;
            this.appendChild(hiddenPaymentInput);

            totalBayarInput.disabled = true;

            // Additional validation for member
            if (memberStatusSelect.value === 'member' && !phoneInput.value) {
                e.preventDefault();
                phoneInput.classList.add('is-invalid');
                return false;
            }

            return true;
        });
    });
</script>
@endpush

@push('styles')
<style>
    .product-image {
        height: 160px;
        object-fit: cover;
    }
    .quantity-input::-webkit-inner-spin-button,
    .quantity-input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .quantity-input {
        -moz-appearance: textfield;
    }
    #payment-error {
        display: none;
        color: #dc3545;
    }
</style>
@endpush
@endsection
