@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Produk</h1>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Tambah Produk
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold">Daftar Produk</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th width="100">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="text-center">
                                @if($product->image)
                                    <img src="{{ asset('storage/products/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="img-thumbnail"
                                         style="height: 1000px; width: 1000px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('images/no-image.png') }}" 
                                         alt="No Image" 
                                         class="img-thumbnail"
                                         style="height: 50px; width: 50px; object-fit: cover;">
                                @endif
                            </td>
                            <td>{{ $product->name }}</td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>
                                @if($product->stock < 10)
                                    <span class="badge bg-danger">{{ $product->stock }}</span>
                                @elseif($product->stock < 20)
                                    <span class="badge bg-warning text-dark">{{ $product->stock }}</span>
                                @else
                                    <span class="badge bg-success">{{ $product->stock }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#updateStockModal{{ $product->id }}">
                                        <i class="fas fa-cubes"></i>
                                    </button>
                                    <!-- Ubah button delete -->
                                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteProduct('{{ $product->id }}', '{{ $product->name }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <form id="delete-form-{{ $product->id }}" action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>

                                <!-- Modal Update Stok -->
                                <div class="modal fade" id="updateStockModal{{ $product->id }}" tabindex="-1" aria-labelledby="updateStockModalLabel{{ $product->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="updateStockModalLabel{{ $product->id }}">Update Stok - {{ $product->name }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('admin.products.update-stock', $product->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="stock" class="form-label">Stok Saat Ini</label>
                                                        <input type="number" class="form-control" value="{{ $product->stock }}" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="stock_change" class="form-label">Perubahan Stok</label>
                                                        <div class="input-group">
                                                            <button type="button" class="btn btn-outline-secondary stock-change-btn" data-value="-">-</button>
                                                            <input type="number" class="form-control" name="stock_change" id="stock_change{{ $product->id }}" value="0" required>
                                                            <button type="button" class="btn btn-outline-secondary stock-change-btn" data-value="+">+</button>
                                                        </div>
                                                        <small class="text-muted">Gunakan nilai positif untuk menambah stok dan nilai negatif untuk mengurangi</small>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="note" class="form-label">Catatan (opsional)</label>
                                                        <textarea class="form-control" name="note" id="note" rows="2"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    const stockChangeBtns = document.querySelectorAll('.stock-change-btn');
    stockChangeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.parentElement.querySelector('input');
            const currentValue = parseInt(input.value) || 0;

            if (this.dataset.value === '+') {
                input.value = currentValue + 1;
            } else {
                input.value = currentValue - 1;
            }
        });
    });

    $('#dataTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });

    // Delete product confirmation
    document.querySelectorAll('.delete-product').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.id;
            const productName = this.dataset.name;
            
            Swal.fire({
                title: 'Hapus Produk?',
                html: `Anda yakin ingin menghapus produk <strong>${productName}</strong>?<br>
                       <small class="text-danger">Tindakan ini tidak dapat dibatalkan!</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return document.getElementById(`delete-form-${productId}`).submit();
                },
                allowOutsideClick: () => !Swal.isLoading()
            });
        });
    });
});

function deleteProduct(productId, productName) {
    Swal.fire({
        title: 'Hapus Produk?',
        html: `Apakah Anda yakin ingin menghapus produk <strong>${productName}</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        focusCancel: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`delete-form-${productId}`).submit();
        }
    });
}

// Jika ada pesan sukses dari controller, tampilkan notifikasi
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 1500,
        showConfirmButton: false
    });
@endif

// Jika ada pesan error dari controller, tampilkan notifikasi
@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '{{ session('error') }}',
        timer: 1500,
        showConfirmButton: false
    });
@endif
</script>
@endpush

@push('styles')
<style>
    .product-image {
        width: 120px;
        height: 120px;
        object-fit: cover;
        transition: transform 0.2s;
    }
    .product-image:hover {
        transform: scale(1.3);
        z-index: 100;
        box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
    .img-thumbnail {
        transition: transform 0.2s;
        max-width: 120px;
        max-height: 120px;
        object-fit: cover;
    }
    .img-thumbnail:hover {
        transform: scale(1.3);
        z-index: 100;
        box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
    .btn-group form {
        display: inline-block;
    }
    .modal-dialog {
        max-width: 500px;
    }
    
    /* SweetAlert2 Custom Styles */
    .swal2-popup {
        font-size: 0.9rem;
    }
    .swal2-title {
        font-size: 1.5rem;
        font-weight: 600;
    }
    .swal2-html-container {
        margin: 1em 1.6em 0.3em;
    }
    .swal2-html-container strong {
        color: #dc3545;
    }
    .swal2-actions button {
        padding: 8px 20px;
    }
    /* Custom style untuk SweetAlert */
    .swal2-popup {
        font-size: 0.9rem;
    }
    .swal2-title {
        font-size: 1.3rem;
        font-weight: 600;
    }
    .swal2-html-container {
        margin-top: 0.5rem;
    }
    .swal2-html-container strong {
        color: #d33;
    }
</style>
@endpush
@endsection
