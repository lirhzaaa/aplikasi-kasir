@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

    @if(auth()->user()->role === 'admin')
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2 stat-card primary">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-title primary-text mb-1">Total Produk</div>
                            <div class="stat-value">{{ $productCount ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300 stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2 stat-card success">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-title success-text mb-1">Total Pelanggan</div>
                            <div class="stat-value">{{ $customerCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300 stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2 stat-card warning">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-title warning-text mb-1">Stok Hampir Habis</div>
                            <div class="stat-value">{{ $lowStockCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300 stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2 stat-card info">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-title info-text mb-1">Transaksi Hari Ini</div>
                            <div class="stat-value">{{ $todayTransactions }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300 stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mt-4">
        <!-- Line Chart - Grafik Jumlah Penjualan -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold">Grafik Jumlah Penjualan</h6>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="height: 300px;">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Doughnut Chart - Persentase Penjualan Produk -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold">Persentase Penjualan Produk</h6>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="height: 300px;">
                        <canvas id="productSalesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Tampilan untuk Staff -->
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2 stat-card primary">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-title primary-text mb-1">Penjualan Hari Ini</div>
                            <div class="stat-value">Rp {{ number_format($todaySales ?? 0, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-gray-300 stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2 stat-card success">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-title success-text mb-1">Transaksi Hari Ini</div>
                            <div class="stat-value">{{ $todayTransactions ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300 stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2 stat-card info">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-title info-text mb-1">Penjualan Bulan Ini</div>
                            <div class="stat-value">Rp {{ number_format($monthlySales ?? 0, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300 stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Transaksi Terbaru (untuk semua pengguna) -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold">Transaksi Terbaru</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            @if(auth()->user()->role === 'admin')
                            <th>Kasir</th>
                            @endif
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSales ?? [] as $sale)
                        <tr>
                            <td>{{ $sale->id }}</td>
                            <td>{{ $sale->sale_date ? $sale->sale_date->format('d/m/Y') : ($sale->created_at ? $sale->created_at->format('d/m/Y') : '-') }}</td>
                            <td>{{ $sale->customer->name ?? '-' }}</td>
                            @if(auth()->user()->role === 'admin')
                            <td>{{ $sale->user->name ?? '-' }}</td>
                            @endif
                            <td>Rp {{ number_format($sale->total_amount ?? $sale->total_price ?? 0, 0, ',', '.') }}</td>
                            <td>
                                @if(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.sales.show', $sale->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                @else
                                <a href="{{ route('staff.sales.show', $sale->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? '6' : '5' }}" class="text-center">Tidak ada transaksi terbaru</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->role === 'admin')
<!-- Tambahkan Chart.js untuk Admin -->
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
        const salesData = {
        labels: {!! json_encode($dailyLabels) !!},
        datasets: [{
            label: 'Jumlah Penjualan',
            backgroundColor: 'rgba(78, 115, 223, 0.2)',
            borderColor: 'rgba(78, 115, 223, 1)',
            borderWidth: 2,
            data: {!! json_encode($dailySalesData) !!},
            pointBackgroundColor: 'rgba(78, 115, 223, 1)',
            pointBorderColor: '#fff',
            pointRadius: 4,
            pointHoverRadius: 6
        }]
    };

    const lineChartConfig = {
    type: 'line',
    data: salesData,
    options: {
        maintainAspectRatio: false,
        layout: {
            padding: {
                left: 10,
                right: 25,
                top: 25,
                bottom: 0
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100, // nilai maksimum
                grid: {
                    color: "rgba(0, 0, 0, 0.05)"
                },
                ticks: {
                    stepSize: 10, // interval antar nilai
                    callback: function(value) {
                        return value + ' produk';
                    }
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        },
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        }
    }
};
    const productSalesData = {
        labels: {!! json_encode($topProductNames ?? ['Produk 1', 'Produk 2', 'Produk 3', 'Produk 4', 'Lainnya']) !!},
        datasets: [{
            data: {!! json_encode($topProductSales ?? [30, 25, 15, 10, 20]) !!},
            backgroundColor: [
                'rgba(78, 115, 223, 0.8)',
                'rgba(28, 200, 138, 0.8)',
                'rgba(246, 194, 62, 0.8)',
                'rgba(54, 185, 204, 0.8)',
                'rgba(133, 135, 150, 0.8)'
            ],
            borderColor: '#ffffff',
            borderWidth: 2
        }]
    };

    const doughnutChartConfig = {
        type: 'doughnut',
        data: productSalesData,
        options: {
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 15
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            let value = context.raw || 0;
                            let total = context.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                            let percentage = Math.round((value / total) * 100);
                            return `${label}: ${percentage}% (${value})`;
                        }
                    }
                }
            }
        }
    };

    const lineCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(lineCtx, lineChartConfig);

    const doughnutCtx = document.getElementById('productSalesChart').getContext('2d');
    new Chart(doughnutCtx, doughnutChartConfig);
});
</script>
@endpush
@endif
@endsection
