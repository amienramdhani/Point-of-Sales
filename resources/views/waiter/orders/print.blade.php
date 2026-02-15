<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order {{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
            color: #000;
        }

        .header p {
            font-size: 11px;
            color: #666;
        }

        .order-info {
            margin-bottom: 25px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
        }

        .order-info table {
            width: 100%;
        }

        .order-info td {
            padding: 5px 0;
        }

        .order-info td:first-child {
            width: 35%;
            font-weight: bold;
            color: #555;
        }

        .order-number {
            font-size: 18px;
            font-weight: bold;
            color: #000;
            margin-bottom: 15px;
            text-align: center;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .items-table thead {
            background: #333;
            color: white;
        }

        .items-table th {
            padding: 10px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }

        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .items-table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .item-notes {
            font-size: 10px;
            color: #666;
            font-style: italic;
            margin-top: 3px;
        }

        .totals {
            float: right;
            width: 300px;
            margin-top: 20px;
        }

        .totals table {
            width: 100%;
        }

        .totals td {
            padding: 8px 0;
        }

        .totals td:first-child {
            text-align: left;
            color: #666;
        }

        .totals td:last-child {
            text-align: right;
            font-weight: bold;
        }

        .totals .total-row {
            border-top: 2px solid #333;
            font-size: 14px;
            color: #000;
        }

        .totals .total-row td {
            padding-top: 12px;
        }

        .footer {
            clear: both;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 10px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-pending { background: #f3f4f6; color: #6b7280; }
        .status-confirmed { background: #dbeafe; color: #1e40af; }
        .status-cooking { background: #fef3c7; color: #92400e; }
        .status-ready { background: #d1fae5; color: #065f46; }
        .status-served { background: #e0e7ff; color: #3730a3; }
        .status-completed { background: #d1fae5; color: #065f46; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }

        .notes-section {
            margin-top: 20px;
            padding: 15px;
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            border-radius: 5px;
        }

        .notes-section h4 {
            margin-bottom: 8px;
            color: #92400e;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>🍽️ RESTAURANT POS</h1>
        <p>Jl. Raya Restoran No. 123, Bandung, Jawa Barat</p>
        <p>Telp: (022) 1234-5678 | Email: info@restaurant.com</p>
    </div>

    <!-- Order Number -->
    <div class="order-number">
        PESANAN #{{ $order->order_number }}
    </div>

    <!-- Order Info -->
    <div class="order-info">
        <table>
            <tr>
                <td>Tanggal & Waktu</td>
                <td>: {{ $order->created_at->format('d F Y, H:i') }} WIB</td>
            </tr>
            <tr>
                <td>Meja</td>
                <td>: Meja {{ $order->table->table_number }} ({{ $order->table->location }})</td>
            </tr>
            <tr>
                <td>Nama Pelanggan</td>
                <td>: {{ $order->customer_name ?? '-' }}</td>
            </tr>
            <tr>
                <td>Jumlah Tamu</td>
                <td>: {{ $order->customer_count }} Orang</td>
            </tr>
            <tr>
                <td>Waiter</td>
                <td>: {{ $order->waiter->name }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>: <span class="status-badge status-{{ $order->status }}">{{ $order->status_label['text'] }}</span></td>
            </tr>
        </table>
    </div>

    <!-- Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 45%;">Item</th>
                <th style="width: 15%;" class="text-right">Harga</th>
                <th style="width: 10%;" class="text-center">Qty</th>
                <th style="width: 25%;" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $item->menu->name }}</strong><br>
                        <span style="font-size: 10px; color: #666;">{{ $item->menu->category->name }}</span>
                        @if($item->notes)
                            <div class="item-notes">📝 {{ $item->notes }}</div>
                        @endif
                    </td>
                    <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals -->
    <div class="totals">
        <table>
            <tr>
                <td>Subtotal</td>
                <td>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>PPN (10%)</td>
                <td>Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
            </tr>
            @if($order->discount > 0)
                <tr>
                    <td>Diskon</td>
                    <td style="color: #dc2626;">- Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr class="total-row">
                <td>TOTAL</td>
                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <!-- Notes -->
    @if($order->notes)
        <div class="notes-section">
            <h4>Catatan Pesanan:</h4>
            <p>{{ $order->notes }}</p>
        </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB</p>
        <p style="margin-top: 10px; font-size: 9px;">Dokumen ini digenerate otomatis oleh Restaurant POS System</p>
    </div>
</body>
</html>
