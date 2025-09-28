@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detail Penjualan #{{ $sale->id }}</h5>
            <div>
                <a href="{{ route('admin.sales.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-muted">Informasi Penjualan</h6>
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th style="width: 140px;">Nomor Penjualan</th>
                            <td>{{ $sale->id }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>{{ $sale->sale_date->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Kasir</th>
                            <td>{{ $sale->user->name }}</td>
                        </tr>
                        <tr>
                            <th>Total</th>
                            <td class="fw-bold">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6 class="text-muted">Informasi Pelanggan</h6>
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th style="width: 140px;">Nama</th>
                            <td>{{ $sale->customer->name }}</td>
                        </tr>
                        @if($sale->customer->phone)
                            <tr>
                                <th>Telepon</th>
                                <td>{{ $sale->customer->phone }}</td>
                            </tr>
                        @endif
                        @if($sale->customer->address)
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $sale->customer->address }}</td>
                            </tr>
                        @endif
                    </table>
                </div>
            </div>
            
            <h6 class="text-muted mb-3">Detail Produk</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produk</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->saleDetails as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $detail->product->name }}</td>
                                <td class="text-end">Rp {{ number_format($detail->product->price, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $detail->quantity }}</td>
                                <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total</th>
                            <th class="text-end">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
