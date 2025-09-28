<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Receipt #{{ $sale->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            padding: 15px;
            color: #333;
        }
        .customer-info {
            margin-bottom: 20px;
        }
        .customer-info h2 {
            margin: 0 0 10px;
            font-size: 18px;
        }
        .customer-info p {
            margin: 3px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-table td {
            padding: 4px;
            border: none;
        }
        .summary-table .total-row {
            font-weight: bold;
        }
        .timestamp {
            text-align: center;
            font-size: 11px;
            color: #666;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="customer-info">
        <h2>{{ $sale->customer->name }}</h2>
        @if($sale->customer->phone !== '-')
        <p>Member Status: <strong>Member</strong></p>
        <p>No. HP: {{ $sale->customer->phone }}</p>
        <p>Bergabung Sejak: {{ $sale->customer->created_at->format('d F Y') }}</p>
        <p>Poin Member: {{ $pointsInfo['new_total'] ?? ($pointsInfo['current'] + $pointsInfo['earned']) }}</p>
        @else
        <p>Member Status: <strong>Non Member</strong></p>
        @endif
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th class="text-center">QTy</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Sub Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->saleDetails as $detail)
            <tr>
                <td>{{ $detail->product->name }}</td>
                <td class="text-center">{{ $detail->quantity }}</td>
                <td class="text-right">Rp. {{ number_format($detail->product->price, 0, ',', '.') }}</td>
                <td class="text-right">Rp. {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <table class="summary-table">
        <tr>
            <td>Total Harga</td>
            <td class="text-right">Rp. {{ number_format($sale->total_price, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Poin Digunakan</td>
            <td class="text-right">{{ $sale->points_used ?? 0 }}</td>
        </tr>
        <tr>
            <td>Harga Setelah Poin</td>
            <td class="text-right">Rp. {{ number_format($sale->total_price - ($sale->points_used ?? 0), 0, ',', '.') }}</td>
        </tr>
        <tr class="total-row">
            <td>Total Kembalian</td>
            <td class="text-right">Rp. {{ number_format($sale->change_amount, 0, ',', '.') }}</td>
        </tr>
    </table>
    
    <div class="timestamp">
        {{ $sale->created_at }} | Petugas: {{ $sale->user->name }}
    </div>
    
    <div class="footer">
        <p>Terima kasih atas pembelian Anda</p>
    </div>
</body>
</html>
