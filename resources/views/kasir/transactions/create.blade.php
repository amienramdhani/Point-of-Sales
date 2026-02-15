@extends('layouts.app-dashboard')

@section('title', 'Proses Pembayaran')
@section('page-title', 'Proses Pembayaran')

@section('sidebar')
    <x-sidebar.kasir-sidebar />
@endsection

@section('content')
    <div class="mb-6">
        <a href="{{ route('kasir.transactions.pending-orders') }}" class="text-indigo-600 hover:text-indigo-900 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Details -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Detail Pesanan</h3>

                <div class="grid grid-cols-2 gap-4 mb-4 p-4 bg-gray-50 rounded-lg">
                    <div>
                        <p class="text-sm text-gray-600">Nomor Order</p>
                        <p class="font-semibold">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Meja</p>
                        <p class="font-semibold">Meja {{ $order->table->table_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Pelanggan</p>
                        <p class="font-semibold">{{ $order->customer_name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Waiter</p>
                        <p class="font-semibold">{{ $order->waiter->name }}</p>
                    </div>
                </div>

                <div class="border-t pt-4">
                    <h4 class="font-semibold mb-3">Item Pesanan</h4>
                    <div class="space-y-2">
                        @foreach($order->items as $item)
                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                                <div class="flex-1">
                                    <p class="font-medium">{{ $item->menu->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $item->formatted_price }} x {{ $item->quantity }}</p>
                                </div>
                                <p class="font-bold text-indigo-600">{{ $item->formatted_subtotal }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Form -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <h3 class="text-lg font-semibold mb-4">Pembayaran</h3>

                <form action="{{ route('kasir.transactions.store', $order) }}" method="POST" id="paymentForm">
                    @csrf

                    <!-- Summary -->
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                        <div class="flex justify-between text-sm mb-2">
                            <span>Subtotal</span>
                            <span id="displaySubtotal">{{ $order->formatted_subtotal }}</span>
                        </div>
                        <div class="flex justify-between text-sm mb-2">
                            <span>PPN (0%)</span>
                            <span id="displayTax">Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm mb-2">
                            <span>Biaya Layanan</span>
                            <span id="displayServiceCharge">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-sm mb-2">
                            <span>Diskon</span>
                            <span id="displayDiscount" class="text-red-600">Rp 0</span>
                        </div>
                        <div class="border-t pt-2 mt-2 flex justify-between font-bold text-lg">
                            <span>Total</span>
                            <span id="displayTotal" class="text-indigo-600">{{ $order->formatted_total }}</span>
                        </div>
                    </div>

                    <!-- Discount -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Diskon</label>
                        <div class="flex gap-2">
                            <select id="discount_type" name="discount_type"
                                class="w-24 px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                onchange="window.paymentCalc && window.paymentCalc.calculateTotal()">
                                <option value="amount">Rp</option>
                                <option value="percentage">%</option>
                            </select>
                            <input type="number" name="discount" id="discount" value="0" min="0" step="0.01"
                                class="flex-1 px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                oninput="window.paymentCalc && window.paymentCalc.calculateTotal()"
                                placeholder="0">
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Potongan harga: <span id="discount_display">Rp 0</span></p>
                    </div>

                    <!-- Service Charge -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Biaya Layanan (Rp)</label>
                        <input type="number" name="service_charge" id="service_charge" value="0" min="0"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            oninput="window.paymentCalc && window.paymentCalc.calculateTotal()">
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran *</label>
                        <select name="payment_method" id="payment_method" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            onchange="window.paymentCalc && window.paymentCalc.handlePaymentMethod()">
                            <option value="cash">💵 Tunai</option>
                            <option value="debit">💳 Debit Card</option>
                            <option value="credit">💳 Credit Card</option>
                            <option value="qris">📱 QRIS</option>
                            <option value="transfer">🏦 Transfer Bank</option>
                        </select>
                    </div>

                    <!-- QRIS Display (hidden by default) -->
                    <div class="mb-4 hidden" id="qrisDiv">
                        <div class="border-2 border-indigo-200 rounded-lg p-4 bg-indigo-50">
                            <p class="text-sm font-medium text-gray-700 mb-3 text-center">Scan QRIS untuk Pembayaran</p>
                            <div class="bg-white rounded p-4 mx-auto max-w-xs">
                                <img src="{{ asset('images/qris-code.png') }}" alt="QRIS Code" class="w-full">
                            </div>
                            <p class="text-xs text-gray-600 text-center mt-2">Scan kode QR di atas untuk melakukan pembayaran</p>
                            <div class="mt-3">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Konfirmasi Nama Pengirim (Opsional)</label>
                                <input type="text" id="qris_sender" class="w-full px-3 py-2 border rounded text-sm" placeholder="Nama pengirim">
                            </div>
                        </div>
                    </div>

                    <!-- Transfer Display (hidden by default) -->
                    <div class="mb-4 hidden" id="transferDiv">
                        <div class="border-2 border-blue-200 rounded-lg p-4 bg-blue-50">
                            <p class="text-sm font-medium text-gray-700 mb-3">Transfer ke Rekening:</p>
                            <div class="bg-white rounded p-3 mb-2">
                                <p class="text-xs text-gray-600">Bank BCA</p>
                                <p class="font-bold text-lg">1234567890</p>
                                <p class="text-sm">a.n. Restaurant POS</p>
                            </div>
                            <div class="bg-white rounded p-3">
                                <p class="text-xs text-gray-600">Bank Mandiri</p>
                                <p class="font-bold text-lg">0987654321</p>
                                <p class="text-sm">a.n. Restaurant POS</p>
                            </div>
                            <div class="mt-3">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Konfirmasi Nama Pengirim (Opsional)</label>
                                <input type="text" id="transfer_sender" class="w-full px-3 py-2 border rounded text-sm" placeholder="Nama pengirim">
                            </div>
                        </div>
                    </div>

                    <!-- Paid Amount (only for cash) -->
                    <div class="mb-4" id="paidAmountDiv">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Bayar *</label>
                        <input type="number" name="paid_amount" id="paid_amount" value="{{ $order->total }}" min="0" step="1000"
                            class="w-full px-4 py-2 border rounded-lg text-lg font-bold focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            oninput="window.paymentCalc && window.paymentCalc.calculateChange()" required>

                        <!-- Quick Amount Buttons -->
                        {{-- <div class="grid grid-cols-3 gap-2 mt-2">
                            <button type="button" onclick="window.paymentCalc && window.paymentCalc.setAmount('exact')"
                                class="bg-gray-200 hover:bg-gray-300 py-2 rounded text-sm transition">Pas</button>
                            <button type="button" onclick="window.paymentCalc && window.paymentCalc.setAmount(50000)"
                                class="bg-gray-200 hover:bg-gray-300 py-2 rounded text-sm transition">+50rb</button>
                            <button type="button" onclick="window.paymentCalc && window.paymentCalc.setAmount(100000)"
                                class="bg-gray-200 hover:bg-gray-300 py-2 rounded text-sm transition">+100rb</button>
                        </div> --}}
                    </div>

                    <!-- Change Amount -->
                    <div class="mb-4 p-4 bg-green-50 border-2 border-green-200 rounded-lg" id="changeDiv">
                        <div class="flex justify-between items-center">
                            <span class="font-medium text-gray-700">Kembalian</span>
                            <span id="displayChange" class="text-2xl font-bold text-green-600">Rp 0</span>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                        <textarea name="notes" rows="2" class="w-full px-4 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="Catatan transaksi (opsional)"></textarea>
                    </div>

                    <!-- Hidden inputs -->
                    <input type="hidden" id="subtotal" value="{{ $order->subtotal }}">
                    <input type="hidden" id="tax" value="{{ $order->tax }}">

                    <!-- Submit Button -->
                    <button type="submit" id="submitBtn"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-bold text-lg transition">
                        💰 Proses Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="/js/transaction.js"></script>
@endpush
