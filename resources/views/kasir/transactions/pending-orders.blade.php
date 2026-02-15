@extends('layouts.app-dashboard')

@section('title', 'Pesanan Siap Bayar')
@section('page-title', 'Pesanan Siap Dibayar')

@section('sidebar')
    <x-sidebar.kasir-sidebar />
@endsection

@section('content')
    <div class="mb-6">
        <p class="text-gray-600">Pilih pesanan yang akan diproses pembayaran</p>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Pesanan</h3>
            <p class="text-gray-600">Tidak ada pesanan yang siap untuk dibayar saat ini.</p>
        </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($orders as $order)
            @php
                $isPaid = $order->transaction && $order->transaction->status === 'paid';
            @endphp
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition {{ $isPaid ? 'border-2 border-green-500' : '' }}">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Meja {{ $order->table->table_number }}</h3>
                            <p class="text-sm text-gray-600">{{ $order->order_number }}</p>
                        </div>
                        <div class="text-right">
                            @php
                                $statusColor = $order->status_label['color'];
                                $statusText = $order->status_label['text'];
                            @endphp
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800">
                                {{ $statusText }}
                            </span>

                            {{-- Payment Badge --}}
                            @if($isPaid)
                                <span class="block mt-2 px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    ✓ Sudah Bayar
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="border-t border-b py-3 mb-4">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">Pelanggan</span>
                            <span class="font-medium">{{ $order->customer_name ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">Jumlah Tamu</span>
                            <span class="font-medium">{{ $order->customer_count }} Orang</span>
                        </div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">{{ $isPaid ? 'Dibuat oleh' : 'Waiter' }}</span>
                            <span class="font-medium">{{ $order->waiter->name }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Total Item</span>
                            <span class="font-medium">{{ $order->items->count() }} Item</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-900">Total Tagihan</span>
                            <span class="text-2xl font-bold text-indigo-600">{{ $order->formatted_total }}</span>
                        </div>
                    </div>

                    @if($isPaid)
                        <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-3">
                            <p class="text-xs text-green-700 text-center">
                                <strong>Sudah dibayar</strong><br>
                                {{ $order->transaction->payment_method_label }} • {{ $order->transaction->paid_at->format('H:i') }}
                            </p>
                        </div>
                        <a href="{{ route('kasir.transactions.show', $order->transaction) }}"
                            class="block w-full bg-gray-600 hover:bg-gray-700 text-white text-center py-3 rounded-lg font-medium transition">
                            📄 Lihat Struk
                        </a>
                    @else
                        <a href="{{ route('kasir.transactions.create', $order) }}"
                            class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white text-center py-3 rounded-lg font-medium transition">
                            💳 Proses Pembayaran
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
