@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold">Invoice Pembayaran</h6>
            <div>
                <button onclick="window.print()" class="btn btn-sm btn-primary">
                    <i class="fas fa-print"></i> Cetak
                </button>
                <a href="{{ route('staff.sales.index') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="card-body" id="invoice-print">
            <div class="text-center mb-4">
                <h4 class="mb-1">KASIR</h4>
                <p class="mb-0">Sistem Manajemen Kasir</p>
            </div>

            <div class="mb-4">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Invoice - #{{ $sale->id }}</h5>
                        <p class="mb-0">Tanggal: {{ $sale->sale_date->format('d F Y') }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">Kasir: {{ $sale->user->name }}</p>
                        <p class="mb-0">
                            {{ $sale->customer->name }}
                            {{ $sale->customer->phone !== '-' ? ' - ' . $sale->customer->phone : '' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Sub Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->saleDetails as $detail)
                        <tr>
                            <td>{{ $detail->product->name }}</td>
                            <td class="text-end">Rp {{ number_format($detail->product->price, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $detail->quantity }}</td>
                            <td class="text-end">Rp {{ number_format($detail->subtotal - $pointsInfo['new_total'], 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <p class="mb-1"><strong>KASIR</strong></p>
                        <p>{{ $sale->user->name }}</p>

                        @if($sale->customer->phone !== '-')
                        <p class="mb-1"><strong>POIN MEMBER</strong></p>
                        <p class="mb-1">Poin Sebelumnya: {{ $pointsInfo['current'] ?? 0 }}</p>
                        <p class="mb-1">Poin Diperoleh: +{{ $pointsInfo['earned'] ?? floor($sale->total_price / 10000) }}</p>
                        <p class="mb-0">Total Poin: {{ $pointsInfo['new_total'] ?? ($pointInfo['current'] + $pointsInfo['earned']) }}</p>
                        @else
                        <p class="mb-1"><strong>POIN DIGUNAKAN</strong></p>
                        <p>0</p>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <div class="d-flex justify-content-between mb-2">
                            <span>TOTAL BELANJA:</span>
                            <strong>Rp {{ number_format($sale->total_price, 0, ',', '.') }}</strong>
                        </div>
                        @if($sale->points_used > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>POTONGAN POIN:</span>
                            <strong>-Rp {{ number_format($sale->points_value, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>TOTAL BAYAR:</span>
                            <strong>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</strong>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between mb-2">
                            <span>Harga Setelah Menggunakan Poin:</span>
                            <strong>Rp {{ number_format($sale->total_amount - $pointsInfo['new_total'], 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>KEMBALIAN:</span>
                            <strong>Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <p>Terima kasih telah berbelanja!</p>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #invoice-print, #invoice-print * {
            visibility: visible;
        }
        #invoice-print {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none;
        }
    }
</style>
@endpush
@endsection
