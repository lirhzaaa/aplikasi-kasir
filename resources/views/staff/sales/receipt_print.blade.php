<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt #{{ $sale->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
        }
        .info {
            margin-bottom: 20px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        .info-row div {
            width: 48%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f2f2f2;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
        .summary-box {
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 20px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }
        .flex-container {
            display: flex;
            justify-content: space-between;
        }
        .flex-container > div {
            width: 48%;
        }
        .btn {
            padding: 8px 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 20px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" class="btn">Print Receipt</button>
        <a href="{{ route('admin.sales.index') }}" class="btn" style="background-color: #555; text-decoration: none; display: inline-block;">Back to Sales</a>
    </div>

    <div class="header">
        <h1>KASIR</h1>
        <p>Sistem Manajemen Kasir</p>
    </div>

    <div class="info">
        <div class="info-row">
            <div>
                <p><strong>Invoice #{{ $sale->id }}</strong></p>
                <p>Tanggal: {{ $sale->sale_date->format('d F Y') }}</p>
            </div>
            <div style="text-align: right;">
                <p>Kasir: {{ $sale->user->name }}</p>
                <p>
                    {{ $sale->customer->name }}
                    {{ $sale->customer->phone !== '-' ? ' - ' . $sale->customer->phone : '' }}
                </p>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th class="text-right">Harga</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->saleDetails as $detail)
            <tr>
                <td>{{ $detail->product->name }}</td>
                <td class="text-right">Rp {{ number_format($detail->product->price, 0, ',', '.') }}</td>
                <td class="text-center">{{ $detail->quantity }}</td>
                <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="flex-container">
        <div>
            <div class="summary-box">
                <p><strong>KASIR</strong></p>
                <p>{{ $sale->user->name }}</p>

                @if($sale->customer->phone !== '-')
                <p><strong>POIN MEMBER</strong></p>
                <p>Poin Sebelumnya: {{ $pointsInfo['current'] ?? 0 }}</p>
                <p>Poin Diperoleh: +{{ $pointsInfo['earned'] ?? floor($sale->total_price / 10000) }}</p>
                <p>Total Poin: {{ $pointsInfo['new_total'] ?? ($pointsInfo['current'] + $pointsInfo['earned']) }}</p>
                @else
                <p><strong>POIN DIGUNAKAN</strong></p>
                <p>0</p>
                @endif
            </div>
        </div>
        <div>
            <div class="summary-box">
                <div class="summary-row">
                    <span><strong>TOTAL BELANJA:</strong></span>
                    <span><strong>Rp {{ number_format($sale->total_price, 0, ',', '.') }}</strong></span>
                </div>
                @if($sale->points_used > 0)
                <div class="summary-row" style="color: #28a745;">
                    <span><strong>POTONGAN POIN:</strong></span>
                    <span><strong>-Rp {{ number_format($sale->points_value, 0, ',', '.') }}</strong></span>
                </div>
                <div class="summary-row">
                    <span><strong>TOTAL BAYAR:</strong></span>
                    <span><strong>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</strong></span>
                </div>
                @endif
                <div class="summary-row">
                    <span><strong>BAYAR:</strong></span>
                    <span><strong>Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</strong></span>
                </div>
                <div class="summary-row">
                    <span><strong>Total Setelah Dikurangi Poin:</strong></span>
                    <span><strong>Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</strong></span>
                </div>
                <div class="summary-row">
                    <span><strong>KEMBALIAN:</strong></span>
                    <span><strong>Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</strong></span>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>Terima kasih telah berbelanja!</p>
    </div>

    <script>
        window.onload = function() {
            if (window.location.href.includes('/receipt/')) {
                setTimeout(function() {
                    window.print();
                }, 500);
            }
        }
    </script>
</body>
</html>
