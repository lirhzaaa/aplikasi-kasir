@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Pembelian</h1>
        <div>
            <a href="{{ route('staff.sales.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Tambah Penjualan
            </a>
            <a href="{{ route('staff.sales.export') }}" class="btn btn-success">
                <i class="fas fa-file-excel"></i> Export Penjualan
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold">Daftar Penjualan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal Penjualan</th>
                            <th>Total Harga</th>
                            <th>Dibuat Oleh</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $sale->customer->name ?? 'N/A' }}</td>
                            <td>{{ $sale->sale_date ? $sale->sale_date->format('d/m/Y') : ($sale->created_at ? $sale->created_at->format('d/m/Y') : 'N/A') }}</td>
                            <td>Rp {{ number_format($sale->total_amount ?? $sale->total_price ?? 0, 0, ',', '.') }}</td>
                            <td>{{ $sale->user->name ?? 'N/A' }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('staff.sales.show', $sale->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                    <a href="{{ route('staff.sales.receipt', $sale->id) }}" class="btn btn-sm btn-primary" target="_blank">
                                        <i class="fas fa-file-pdf"></i> Unduh Bukti
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data penjualan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
