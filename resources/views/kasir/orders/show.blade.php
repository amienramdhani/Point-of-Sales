@extends('layouts.app-dashboard')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan #' . $order->order_number)

@section('sidebar')
    <x-sidebar.kasir-sidebar />
@endsection

@section('content')
    <div class="mb-6">
        <a href="{{ route('kasir.orders.index') }}" class="text-indigo-600 hover:text-indigo-900 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Details -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $order->order_number }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $order->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    @php
                        $statusColor = $order->status_label['color'];
                        $statusText = $order->status_label['text'];
                    @endphp
                    <span class="px-4 py-2 text-sm font-semibold rounded-full bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800">
                        {{ $statusText }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Meja</p>
                        <p class="font-semibold">Meja {{ $order->table->table_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Pelanggan</p>
                        <p class="font-semibold">{{ $order->customer_name ?? '-' }}</p>
                        <p class="text-sm text-gray-600">{{ $order->customer_count }} Orang</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Dibuat oleh</p>
                        <p class="font-semibold">{{ $order->waiter->name }}</p>
                    </div>
                </div>

                @if($order->notes)
                    <div class="mt-4 p-3 bg-yellow-50 border-l-4 border-yellow-400">
                        <p class="text-sm font-medium text-yellow-800">Catatan:</p>
                        <p class="text-sm text-yellow-700">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Item Pesanan</h3>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                        <div class="flex items-start gap-4 p-3 border rounded-lg">
                            <img src="{{ $item->menu->image_url }}" alt="{{ $item->menu->name }}" class="w-16 h-16 object-cover rounded">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">{{ $item->menu->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $item->menu->category->name }}</p>
                                @if($item->notes)
                                    <p class="text-xs text-yellow-700 mt-1">📝 {{ $item->notes }}</p>
                                @endif
                                <p class="text-sm text-gray-600 mt-1">{{ $item->formatted_price }} x {{ $item->quantity }}</p>
                            </div>
                            <p class="font-bold text-indigo-600">{{ $item->formatted_subtotal }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Summary & Actions -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Ringkasan</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span>Subtotal</span>
                        <span>{{ $order->formatted_subtotal }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>PPN (0%)</span>
                        <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t pt-3 flex justify-between">
                        <span class="font-bold">Total</span>
                        <span class="font-bold text-indigo-600">{{ $order->formatted_total }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Aksi</h3>
                <div class="space-y-3">
                    @if(!in_array($order->status, ['completed', 'cancelled']) && !$order->isPaid())
                        <a href="{{ route('kasir.orders.edit', $order) }}"
                            class="block w-full bg-yellow-600 hover:bg-yellow-700 text-white text-center py-3 rounded-lg font-medium">
                            <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit Pesanan
                        </a>

                        <form action="{{ route('kasir.orders.destroy', $order) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="block w-full bg-red-600 hover:bg-red-700 text-white text-center py-3 rounded-lg font-medium">
                                <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Batalkan
                            </button>
                        </form>
                    @endif

                    @if(!$order->transaction || $order->transaction->status !== 'paid')
                        <a href="{{ route('kasir.transactions.create', $order) }}"
                            class="block w-full bg-green-600 hover:bg-green-700 text-white text-center py-3 rounded-lg font-medium">
                            💰 Proses Pembayaran
                        </a>
                    @endif

                    @if(!in_array($order->status, ['completed', 'cancelled']))
                        <form action="{{ route('kasir.orders.update-status', $order) }}" method="POST">
                            @csrf
                            <select name="status" onchange="this.form.submit()" class="w-full px-4 py-2 border rounded-lg">
                                <option value="">Ubah Status</option>
                                <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                                <option value="cooking" {{ $order->status == 'cooking' ? 'selected' : '' }}>Sedang Dimasak</option>
                                <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Siap Disajikan</option>
                                <option value="served" {{ $order->status == 'served' ? 'selected' : '' }}>Disajikan</option>
                            </select>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
