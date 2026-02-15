<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk - {{ $transaction->transaction_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', monospace;
            font-weight: 600;
            font-size: 8px;
            line-height: 1.3;
            padding: 5px;
            width: 58mm;
        }

        .header {
            text-align: center;
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #000;
        }

        .logo {
            max-width: 45px;
            height: auto;
            margin-bottom: 3px;
        }

        .header h1 {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .header p {
            font-size: 7px;
            margin: 1px 0;
        }

        .info {
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #000;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 1px 0;
            font-size: 7px;
        }

        .info-row span:first-child {
            max-width: 40%;
        }

        .info-row span:last-child {
            text-align: right;
            max-width: 60%;
            word-wrap: break-word;
        }

        .items {
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #000;
        }

        .item {
            margin: 4px 0;
        }

        .item-name {
            font-weight: bold;
            font-size: 8px;
            word-wrap: break-word;
        }

        .item-detail {
            display: flex;
            justify-content: space-between;
            font-size: 7px;
        }

        .totals {
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #000;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
            font-size: 7px;
        }

        .total-row.grand {
            font-size: 10px;
            font-weight: bold;
            margin-top: 4px;
            padding-top: 4px;
            border-top: 1px solid #000;
        }

        .payment {
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #000;
        }

        .footer {
            text-align: center;
            margin-top: 8px;
            font-size: 8px;
        }

        .footer p {
            margin: 2px 0;
        }

        .footer p:last-child {
            font-size: 6px;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    @php
        $logoPath = public_path('images/logo.png');
        $logoBase64 = '';

        if (file_exists($logoPath)) {
            $imageData = file_get_contents($logoPath);
            $base64 = base64_encode($imageData);
            $mimeType = mime_content_type($logoPath);
            $logoBase64 = 'data:' . $mimeType . ';base64,' . $base64;
        }
    @endphp

    @if($logoBase64)
        <img src="{{ $logoBase64 }}" class="logo" alt="Logo">
    @endif

    <h1>AMAMI CAFE n RESTO</h1>
    <p>Jl. Ridwan Rais No. 103</p>
    <p>Beji Timur, Beji</p>
    <p>Kota Depok, Jawa Barat</p>
    <p>Telp: (+62) 851-6731-8345</p>
</div>

<!-- Info -->
<div class="info">
    <div class="info-row">
        <span>No. Transaksi</span>
        <span><strong>{{ $transaction->transaction_number }}</strong></span>
    </div>
    <div class="info-row">
        <span>Tanggal</span>
        <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
    </div>
    <div class="info-row">
        <span>Tipe Order</span>
        <span>{{ $transaction->order->order_type_label }}</span>
    </div>
    @if($transaction->order->order_type === 'dine_in')
    <div class="info-row">
        <span>Meja</span>
        <span>{{ $transaction->order->table->table_number }}</span>
    </div>
    @endif
    <div class="info-row">
        <span>Pelanggan</span>
        <span>{{ $transaction->order->customer_name ?? '-' }}</span>
    </div>
    <div class="info-row">
        <span>Kasir</span>
        <span>{{ $transaction->cashier->name }}</span>
    </div>
</div>

<!-- Items -->
<div class="items">
    @foreach($transaction->order->items as $item)
        <div class="item">
            <div class="item-name">{{ $item->menu->name }}</div>
            <div class="item-detail">
                <span>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
    @endforeach
</div>

<!-- Totals -->
<div class="totals">
    <div class="total-row">
        <span>Subtotal</span>
        <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
    </div>
    <div class="total-row">
        <span>PPN (10%)</span>
        <span>Rp {{ number_format($transaction->tax, 0, ',', '.') }}</span>
    </div>
    @if($transaction->service_charge > 0)
        <div class="total-row">
            <span>Biaya Layanan</span>
            <span>Rp {{ number_format($transaction->service_charge, 0, ',', '.') }}</span>
        </div>
    @endif
    @if($transaction->discount > 0)
        <div class="total-row">
            <span>Diskon ({{ $transaction->formatted_discount }})</span>
            <span>- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
        </div>
    @endif
    <div class="total-row grand">
        <span>TOTAL</span>
        <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
    </div>
</div>

<!-- Payment -->
<div class="payment">
    <div class="total-row">
        <span>Metode Pembayaran</span>
        <span>{{ $transaction->payment_method_label }}</span>
    </div>
    @if($transaction->payment_proof)
        <div class="total-row">
            <span>Info</span>
            <span>{{ $transaction->payment_proof }}</span>
        </div>
    @endif
    @if($transaction->payment_method === 'cash')
        <div class="total-row">
            <span>Tunai</span>
            <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Kembalian</span>
            <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
        </div>
    @endif
</div>

<!-- Footer -->
<div class="footer">
    <p><strong>*** TERIMA KASIH ***</strong></p>
    <p>Atas kunjungan Anda</p>
    <p style="margin-top: 5px;">{{ now()->format('d/m/Y H:i:s') }}</p>
</div>

</body>
</html>
