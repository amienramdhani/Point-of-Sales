<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.6;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #000;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
            color: #000;
        }

        .header p {
            font-size: 10px;
            color: #666;
        }

        .report-info {
            margin-bottom: 20px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
        }

        .report-info h2 {
            font-size: 16px;
            margin-bottom: 10px;
            color: #000;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }

        .summary {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .summary-card {
            flex: 1;
            background: #f0f0f0;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }

        .summary-card h3 {
            font-size: 10px;
            color: #666;
            margin-bottom: 5px;
        }

        .summary-card p {
            font-size: 18px;
            font-weight: bold;
            color: #000;
        }

        .section {
            margin-bottom: 25px;
        }

        .section h3 {
            font-size: 14px;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table thead {
            background: #333;
            color: white;
        }

        table th {
            padding: 8px;
            text-align: left;
            font-size: 10px;
            font-weight: bold;
        }

        table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            font-size: 10px;
        }

        table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-row {
            background: #e0e0e0 !important;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 9px;
            color: #666;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>RESTAURANT POS</h1>
        <p>Jl. Raya Restoran No. 123, Bandung, Jawa Barat</p>
        <p>Telp: (022) 1234-5678 | Email: info@restaurant.com</p>
    </div>

    <!-- Report Info -->
    <div class="report-info">
        <h2>LAPORAN PENJUALAN</h2>
        <div class="info-row">
            <span>Periode</span>
            <span><strong>{{ $startDate->format('d F Y') }} - {{ $endDate->format('d F Y') }}</strong></span>
        </div>
        <div class="info-row">
            <span>Tanggal Cetak</span>
            <span>{{ now()->format('d F Y, H:i') }}</span>
        </div>
    </div>

    <!-- Summary -->
    <div class="summary">
        <div class="summary-card">
            <h3>TOTAL PENDAPATAN</h3>
            <p>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="summary-card">
            <h3>TOTAL TRANSAKSI</h3>
            <p>{{ $totalTransactions }}</p>
        </div>
        <div class="summary-card">
            <h3>RATA-RATA</h3>
            <p>Rp {{ number_format($totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Top Selling Items -->
    <div class="section">
        <h3>Top 10 Menu Terlaris</h3>
        <table>
            <thead>
                <tr>
                    <th style="width: 10%;">Rank</th>
                    <th style="width: 50%;">Menu</th>
                    <th style="width: 20%;" class="text-center">Terjual</th>
                    <th style="width: 20%;" class="text-right">Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topItems as $index => $item)
                    <tr>
                        <td class="text-center"><strong>#{{ $index + 1 }}</strong></td>
                        <td>{{ $item->name }}</td>
                        <td class="text-center">{{ $item->total_qty }} porsi</td>
                        <td class="text-right">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Transactions -->
    <div class="section">
        <h3>Detail Transaksi</h3>
        <table>
            <thead>
                <tr>
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 20%;">No. Transaksi</th>
                    <th style="width: 10%;">Meja</th>
                    <th style="width: 20%;">Kasir</th>
                    <th style="width: 15%;">Metode</th>
                    <th style="width: 20%;" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @foreach($transactions as $transaction)
                    @php $grandTotal += $transaction->total; @endphp
                    <tr>
                        <td>{{ $transaction->created_at->format('d/m/Y') }}</td>
                        <td>{{ $transaction->transaction_number }}</td>
                        <td>{{ $transaction->order->order_type === 'dine_in' ? 'Meja ' . $transaction->order->table->table_number : 'Take Away' }}</td>
                        <td>{{ $transaction->cashier->name }}</td>
                        <td>{{ $transaction->payment_method_label }}</td>
                        <td class="text-right">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="5" class="text-right"><strong>GRAND TOTAL</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini digenerate otomatis oleh Restaurant POS System</p>
        <p>Dicetak pada: {{ now()->format('d F Y, H:i:s') }}</p>
    </div>
</body>
</html>
