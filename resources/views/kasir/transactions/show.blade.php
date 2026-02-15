@extends('layouts.app-dashboard')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('sidebar')
    <x-sidebar.kasir-sidebar />
@endsection

@section('content')
    <div class="mb-6">
        <a href="{{ route('kasir.transactions.index') }}" class="text-indigo-600 hover:text-indigo-900 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    <!-- Success Message with Auto Print -->
    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative flex justify-between items-center">
            <span class="block sm:inline">{{ session('success') }}</span>
            @if(session('auto_print'))
                <button onclick="printReceipt()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Print Struk Sekarang
                </button>
            @endif
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Transaction Details -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $transaction->transaction_number }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $transaction->created_at->format('d F Y, H:i') }} WIB</p>
                    </div>
                    @if($transaction->status === 'paid')
                        <span class="px-4 py-2 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                            ✓ LUNAS
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-4 border-t pt-4">
                    <div>
                        <p class="text-sm text-gray-600">Nomor Order</p>
                        <p class="font-semibold">{{ $transaction->order->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tipe Order</p>
                        <p class="font-semibold">
                            @if($transaction->order->order_type === 'dine_in')
                                🍽️ Dine In - Meja {{ $transaction->order->table->table_number }}
                            @else
                                🥡 Take Away
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Pelanggan</p>
                        <p class="font-semibold">{{ $transaction->order->customer_name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Kasir</p>
                        <p class="font-semibold">{{ $transaction->cashier->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Metode Pembayaran</p>
                        <p class="font-semibold">{{ $transaction->payment_method_label }}</p>
                        @if($transaction->payment_proof)
                            <p class="text-xs text-gray-600 mt-1">{{ $transaction->payment_proof }}</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Waktu Bayar</p>
                        <p class="font-semibold">{{ $transaction->paid_at ? $transaction->paid_at->format('H:i') : '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Items -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Item Pesanan</h3>
                <div class="space-y-3">
                    @foreach($transaction->order->items as $item)
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">{{ $item->menu->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $item->menu->category->name }}</p>
                                <p class="text-sm text-gray-600">Rp {{ number_format($item->price, 0, ',', '.') }} x {{ $item->quantity }}</p>
                            </div>
                            <p class="text-lg font-bold text-indigo-600">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($transaction->notes)
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                    <h4 class="font-semibold text-yellow-800 mb-2">Catatan:</h4>
                    <p class="text-yellow-700">{{ $transaction->notes }}</p>
                </div>
            @endif
        </div>

        <!-- Summary & Actions -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Summary -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Ringkasan Pembayaran</h3>

                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-medium">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">PPN (10%)</span>
                        <span class="font-medium">Rp {{ number_format($transaction->tax, 0, ',', '.') }}</span>
                    </div>
                    @if($transaction->service_charge > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Biaya Layanan</span>
                            <span class="font-medium">Rp {{ number_format($transaction->service_charge, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if($transaction->discount > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Diskon</span>
                            <span class="font-medium text-red-600">
                                - {{ $transaction->formatted_discount }}
                                @if($transaction->discount_type === 'percentage')
                                    (Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }})
                                @endif
                            </span>
                        </div>
                    @endif
                    <div class="border-t pt-3 flex justify-between">
                        <span class="text-lg font-bold">Total</span>
                        <span class="text-lg font-bold text-indigo-600">{{ $transaction->formatted_total }}</span>
                    </div>
                </div>

                @if($transaction->payment_method === 'cash')
                    <div class="mt-4 pt-4 border-t space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Jumlah Bayar</span>
                            <span class="font-medium">{{ $transaction->formatted_paid_amount }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-bold">Kembalian</span>
                            <span class="font-bold text-green-600">{{ $transaction->formatted_change_amount }}</span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Aksi</h3>

                <div class="space-y-3">
                    @if($transaction->status === 'paid')
                        <!-- Print Thermal Button (JavaScript Print) -->
                        <button onclick="printReceipt()"
                            class="block w-full bg-green-600 hover:bg-green-700 text-white text-center py-3 rounded-lg font-medium">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            Print Struk Thermal
                        </button>

                        <!-- Download PDF Button -->
                        <a href="{{ route('kasir.transactions.print', $transaction) }}"
                            class="block w-full bg-red-600 hover:bg-red-700 text-white text-center py-3 rounded-lg font-medium">
                            📄 Download PDF
                        </a>
                    @endif

                    <a href="{{ route('kasir.transactions.index') }}"
                        class="block w-full bg-gray-600 hover:bg-gray-700 text-white text-center py-3 rounded-lg font-medium">
                        📋 Lihat Semua Transaksi
                    </a>

                    <a href="{{ route('kasir.transactions.pending-orders') }}"
                        class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white text-center py-3 rounded-lg font-medium">
                        💰 Transaksi Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

<!-- Hidden Print Template -->
<div id="printTemplate" style="display: none;">
    <div style="width: 42mm; margin: 0 2mm; font-family: 'Courier New', monospace; font-size: 9px; font-weight: bold; color: #000; line-height: 1.2;">

        <div style="text-align: center; margin-bottom: 5px;">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 35px; height: auto; margin-bottom: 3px; display: block; margin-left: auto; margin-right: auto;">

            <h2 style="margin: 0; font-size: 11px; font-weight: 900; text-transform: uppercase;">AMAMI CAFE N RESTO</h2>
            <p style="margin: 0; font-size: 8px;">Jl. Ridwan Rais No. 103</p>
            <p style="margin: 0; font-size: 8px;">0851-6731-8345</p>
        </div>

        <div style="border-bottom: 1px dashed #000; margin-bottom: 3px;"></div>

        <table style="width: 100%;">
            <tr>
                <td style="width: 30%;">TGL</td>
                <td style="width: 2%;">:</td>
                <td style="text-align: right;">{{ $transaction->created_at->format('d/m/y H:i') }}</td>
            </tr>
            <tr>
                <td>NO.TRX</td>
                <td>:</td>
                <td style="text-align: right;">{{ substr($transaction->transaction_number, -8) }}</td>
            </tr>
            <tr>
                <td>KASIR</td>
                <td>:</td>
                <td style="text-align: right;">{{ strtoupper(substr($transaction->cashier->name, 0, 10)) }}</td>
            </tr>
            <tr>
                <td>PLGN</td>
                <td>:</td>
                <td style="text-align: right;">{{ strtoupper(substr($transaction->order->customer_name ?? 'UMUM', 0, 10)) }}</td>
            </tr>
            @if($transaction->order->order_type === 'dine_in')
            <tr>
                <td>MEJA</td>
                <td>:</td>
                <td style="text-align: right;">NO.{{ $transaction->order->table->table_number }}</td>
            </tr>
            @endif
        </table>

        <div style="border-bottom: 1px dashed #000; margin: 3px 0;"></div>

        <table style="width: 100%;">
            @foreach($transaction->order->items as $item)
            <tr>
                <td colspan="2" style="padding-top: 2px;">{{ $item->menu->name }}</td>
            </tr>
            <tr>
                <td style="vertical-align: top; white-space: nowrap;">
                    {{ $item->quantity }} x {{ number_format($item->price, 0, ',', '.') }}
                </td>
                <td style="vertical-align: top; text-align: right;">
                    {{ number_format($item->subtotal, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </table>

        <div style="border-bottom: 1px dashed #000; margin: 3px 0;"></div>

        <table style="width: 100%;">
            <tr>
                <td style="width: 40%;">SUBTOTAL</td>
                <td style="width: 2%;">:</td>
                <td style="text-align: right;">{{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
            </tr>

            @if($transaction->discount > 0)
            <tr>
                <td>DISKON</td>
                <td>:</td>
                <td style="text-align: right;">({{ number_format($transaction->discount_amount, 0, ',', '.') }})</td>
            </tr>
            @endif

            @if($transaction->tax > 0)
            <tr>
                <td>PPN</td>
                <td>:</td>
                <td style="text-align: right;">{{ number_format($transaction->tax, 0, ',', '.') }}</td>
            </tr>
            @endif

            <tr style="font-size: 11px; font-weight: 900;">
                <td style="padding-top: 3px;">TOTAL</td>
                <td style="padding-top: 3px;">:</td>
                <td style="text-align: right; padding-top: 3px;">{{ number_format($transaction->total, 0, ',', '.') }}</td>
            </tr>

            <tr style="height: 3px;"><td colspan="3"></td></tr>

            @if($transaction->payment_method === 'cash')
            <tr>
                <td>TUNAI</td>
                <td>:</td>
                <td style="text-align: right;">{{ number_format($transaction->paid_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>KEMBALI</td>
                <td>:</td>
                <td style="text-align: right;">{{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
            </tr>
            @else
            <tr>
                <td>METODE</td>
                <td>:</td>
                <td style="text-align: right;">{{ strtoupper($transaction->payment_method_label) }}</td>
            </tr>
            @endif
        </table>

        <div style="border-bottom: 1px dashed #000; margin: 5px 0;"></div>

        <div style="text-align: center; margin-top: 5px;">
            <p style="margin: 0; font-size: 9px;">*** TERIMA KASIH ***</p>
        </div>

        <div style="height: 5mm;"></div>
    </div>
</div>

<style>
@media print {
    @page { size: 58mm auto; margin: 0; }
    body { margin: 0; padding: 0; background-color: #fff; }

    /* Sembunyikan semua elemen kecuali #printTemplate */
    body > :not(#printTemplate) { display: none !important; }

    /* Tampilkan struk */
    #printTemplate {
        display: block !important;
        position: absolute;
        left: 0; top: 0;
        width: 100%;
        margin: 0; padding: 0;
    }

    * { -webkit-print-color-adjust: exact; print-color-adjust: exact; color: #000 !important; }
}
</style>
@endsection

@push('scripts')
<script src="/js/printReceipt.js"></script>
<script>
// Auto print on page load if flag is set
@if(session('auto_print'))
    window.addEventListener('DOMContentLoaded', function() {
        // Delay untuk memberikan waktu user melihat success message
        setTimeout(function() {
            if (confirm('Cetak struk sekarang?')) {
                printReceipt();
            }
        }, 1000);
    });
@endif
</script>
@endpush
