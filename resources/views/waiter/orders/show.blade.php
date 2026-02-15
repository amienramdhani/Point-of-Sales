@extends('layouts.app-dashboard')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan #' . $order->order_number)

@section('sidebar')
    <x-sidebar.waiter-sidebar />
@endsection

@section('content')
<div x-data="orderDetail()" x-init="init()">
    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('waiter.orders.index') }}" class="text-indigo-600 hover:text-indigo-900 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Pesanan
        </a>

        <div class="flex items-center space-x-3">
            <label class="flex items-center cursor-pointer">
                <input type="checkbox" x-model="autoRefresh" class="sr-only peer">
                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                <span class="ml-3 text-sm font-medium text-gray-900">Auto Refresh</span>
            </label>
            <span class="text-xs text-gray-500" x-text="timerText"></span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-3">
        <!-- Order Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Header Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900" x-text="orderData.order_number">{{ $order->order_number }}</h3>
                        <p class="text-sm text-gray-600 mt-1" x-text="orderData.created_at">{{ $order->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    <span :class="getStatusClass(orderData.status)" class="px-4 py-2 text-sm font-semibold rounded-full">
                        <span x-text="orderData.status_label?.text"></span>
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Status Pembayaran</p>
                        <template x-if="orderData.is_paid">
                            <div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                    ✓ Sudah Bayar
                                </span>
                                <p class="text-xs text-gray-600 mt-1" x-show="orderData.transaction">
                                    <span x-text="orderData.transaction?.payment_method"></span> •
                                    <span x-text="orderData.transaction?.paid_at"></span>
                                </p>
                            </div>
                        </template>
                        <template x-if="!orderData.is_paid">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                                Belum Bayar
                            </span>
                        </template>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Meja</p>
                        <p class="font-semibold">
                            Meja <span x-text="orderData.table?.table_number"></span>
                            (<span x-text="orderData.table?.location"></span>)
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Pelanggan</p>
                        <p class="font-semibold" x-text="orderData.customer_name">{{ $order->customer_name ?? '-' }}</p>
                        <p class="text-sm text-gray-600"><span x-text="orderData.customer_count"></span> Orang</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Waiter</p>
                        <p class="font-semibold" x-text="orderData.waiter?.name">{{ $order->waiter->name }}</p>
                    </div>
                </div>

                <div x-show="orderData.notes" class="mt-4 p-3 bg-yellow-50 border-l-4 border-yellow-400">
                    <p class="text-sm font-medium text-yellow-800">Catatan:</p>
                    <p class="text-sm text-yellow-700" x-text="orderData.notes"></p>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-4">
                <h3 class="text-lg font-semibold mb-4">Item Pesanan</h3>

                <div class="space-y-3">
                    <template x-for="item in orderData.items" :key="item.id">
                        <div class="flex items-start gap-4 p-3 border rounded-lg">
                            <img :src="item.menu_image" :alt="item.menu_name"
                                class="w-16 h-16 object-cover rounded">

                            <div class="flex-1">
                                <div class="flex justify-between">
                                    <div>
                                        <h4 class="font-medium text-gray-900" x-text="item.menu_name"></h4>
                                        <p class="text-sm text-gray-600" x-text="item.category_name"></p>
                                        <p x-show="item.notes" class="text-xs text-yellow-700 mt-1">
                                            📝 <span x-text="item.notes"></span>
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-medium">
                                            <span x-text="item.price"></span> x <span x-text="item.quantity"></span>
                                        </p>
                                        <p class="text-sm font-bold text-indigo-600" x-text="item.subtotal"></p>
                                    </div>
                                </div>

                                <span :class="getItemStatusClass(item.status)" class="mt-2 inline-block px-2 py-1 text-xs font-semibold rounded">
                                    <span x-text="getItemStatusText(item.status)"></span>
                                </span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Summary & Actions -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Summary -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Ringkasan</h3>

                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-medium" x-text="orderData.subtotal"></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">PPN (0%)</span>
                        <span class="font-medium">Rp <span x-text="orderData.tax"></span></span>
                    </div>
                    <div x-show="parseFloat(orderData.discount?.replace(/\./g, '') || 0) > 0" class="flex justify-between text-sm">
                        <span class="text-gray-600">Diskon</span>
                        <span class="font-medium text-red-600">- Rp <span x-text="orderData.discount"></span></span>
                    </div>
                    <div class="border-t pt-3 flex justify-between">
                        <span class="text-lg font-bold">Total</span>
                        <span class="text-lg font-bold text-indigo-600" x-text="orderData.total"></span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Aksi</h3>

                <div class="space-y-3">
                    <!-- Edit Order (hanya jika belum bayar dan belum selesai) -->
                    <template x-if="!['completed', 'cancelled'].includes(orderData.status) && !orderData.is_paid">
                        <a :href="`/waiter/orders/${orderData.id}/edit`"
                            class="w-full bg-yellow-500 hover:bg-yellow-600 text-white py-2 rounded-lg font-medium text-center block">
                            Edit Pesanan
                        </a>
                    </template>

                    <!-- Update Status Dropdown -->
                    <template x-if="!['completed', 'cancelled'].includes(orderData.status)">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Update Status</label>
                            <select x-model="selectedStatus" @change="updateStatus()"
                                class="w-full px-4 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Pilih Status --</option>
                                <template x-for="status in getAvailableStatuses()" :key="status.value">
                                    <option :value="status.value" x-text="status.label"></option>
                                </template>
                            </select>
                            <p class="text-xs text-gray-500 mt-1" x-show="orderData.status === 'ready'">
                                💡 Pesanan siap diambil dari kitchen
                            </p>
                        </div>
                    </template>

                    <!-- Delete Order (hanya pending) -->
                    <template x-if="orderData.status === 'pending'">
                        <form action="{{ route('waiter.orders.destroy', $order) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg font-medium">
                                Hapus Pesanan
                            </button>
                        </form>
                    </template>

                    <!-- Print -->
                    <a href="{{ route('waiter.orders.print', $order) }}" target="_blank"
                        class="w-full bg-gray-600 hover:bg-gray-700 text-white py-2 rounded-lg font-medium text-center block">
                        📄 Cetak PDF
                    </a>
                </div>
            </div>

            <!-- Status Flow Info -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-blue-800 mb-2">Alur Status Pesanan:</h4>
                <div class="text-xs text-blue-700 space-y-1">
                    <p>1. <strong>Pending</strong> → Menunggu konfirmasi</p>
                    <p>2. <strong>Confirmed</strong> → Sedang diproses kitchen</p>
                    <p>3. <strong>Cooking</strong> → Sedang dimasak</p>
                    <p>4. <strong>Ready</strong> → Siap diambil waiter</p>
                    <p>5. <strong>Served</strong> → Sudah disajikan ke pelanggan</p>
                    <p>6. <strong>Completed</strong> → Selesai (otomatis jika sudah bayar)</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function orderDetail() {
    return {
        autoRefresh: true,
        countdown: 5, // 5 detik refresh
        timerText: 'Refresh dalam 5 detik',
        interval: null,
        selectedStatus: '',
        orderData: {
            id: {{ $order->id }},
            order_number: '{{ $order->order_number }}',
            status: '{{ $order->status }}',
            status_label: {!! json_encode($order->status_label) !!},
            created_at: '{{ $order->created_at->format('d F Y, H:i') }}',
            table: {
                table_number: '{{ $order->table->table_number }}',
                location: '{{ $order->table->location }}'
            },
            customer_name: '{{ $order->customer_name ?? '-' }}',
            customer_count: {{ $order->customer_count }},
            waiter: {
                name: '{{ $order->waiter->name }}'
            },
            notes: '{{ $order->notes }}',
            items: {!! $order->items->map(function($item) {
                return [
                    'id' => $item->id,
                    'menu_name' => $item->menu->name,
                    'menu_image' => $item->menu->image_url,
                    'category_name' => $item->menu->category->name,
                    'quantity' => $item->quantity,
                    'price' => $item->formatted_price,
                    'subtotal' => $item->formatted_subtotal,
                    'notes' => $item->notes,
                    'status' => $item->status,
                ];
            }) !!},
            subtotal: '{{ $order->formatted_subtotal }}',
            tax: '{{ number_format($order->tax, 0, ',', '.') }}',
            discount: '{{ number_format($order->discount, 0, ',', '.') }}',
            total: '{{ $order->formatted_total }}',
            is_paid: {{ $order->isPaid() ? 'true' : 'false' }},
            transaction: {!! $order->transaction ? json_encode([
                'status' => $order->transaction->status,
                'payment_method' => $order->transaction->payment_method_label,
                'paid_at' => $order->transaction->paid_at ? $order->transaction->paid_at->format('d/m/Y H:i') : null,
            ]) : 'null' !!}
        },

        init() {
            this.startTimer();

            this.$watch('autoRefresh', value => {
                if (value) {
                    this.startTimer();
                } else {
                    this.stopTimer();
                    this.timerText = 'Auto refresh dimatikan';
                }
            });
        },

        startTimer() {
            this.stopTimer();
            this.countdown = 5;

            this.interval = setInterval(() => {
                this.countdown--;

                if (this.countdown <= 0) {
                    this.fetchOrderData();
                    this.countdown = 5;
                }

                this.timerText = `Refresh dalam ${this.countdown} detik`;
            }, 1000);
        },

        stopTimer() {
            if (this.interval) {
                clearInterval(this.interval);
                this.interval = null;
            }
        },

        async fetchOrderData() {
            try {
                const response = await fetch(`{{ route('waiter.orders.data', $order) }}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) throw new Error('Network response was not ok');

                const data = await response.json();
                this.orderData = data.order;

            } catch (error) {
                console.error('Error fetching order data:', error);
            }
        },

        getStatusClass(status) {
            const colors = {
                'pending': 'bg-gray-100 text-gray-800',
                'confirmed': 'bg-blue-100 text-blue-800',
                'cooking': 'bg-yellow-100 text-yellow-800',
                'ready': 'bg-green-100 text-green-800',
                'served': 'bg-indigo-100 text-indigo-800',
                'completed': 'bg-purple-100 text-purple-800',
                'cancelled': 'bg-red-100 text-red-800'
            };
            return colors[status] || 'bg-gray-100 text-gray-800';
        },

        getItemStatusClass(status) {
            const colors = {
                'pending': 'bg-gray-100 text-gray-800',
                'cooking': 'bg-yellow-100 text-yellow-800',
                'ready': 'bg-green-100 text-green-800',
                'served': 'bg-indigo-100 text-indigo-800'
            };
            return colors[status] || 'bg-gray-100 text-gray-800';
        },

        getItemStatusText(status) {
            const texts = {
                'pending': 'Menunggu',
                'cooking': 'Sedang Dimasak',
                'ready': 'Siap',
                'served': 'Disajikan'
            };
            return texts[status] || status;
        },

        getAvailableStatuses() {
            const allStatuses = {
                'pending': [
                    { value: 'confirmed', label: 'Konfirmasi Pesanan' },
                    { value: 'cancelled', label: 'Batalkan Pesanan' }
                ],
                'confirmed': [
                    { value: 'cooking', label: 'Mulai Masak (Kitchen)' }
                ],
                'cooking': [
                    { value: 'ready', label: 'Siap Disajikan (Kitchen)' }
                ],
                'ready': [
                    { value: 'served', label: '✓ Sudah Disajikan ke Pelanggan' }
                ],
                'served': [
                    { value: 'completed', label: 'Selesaikan Pesanan' }
                ]
            };

            return allStatuses[this.orderData.status] || [];
        },

        async updateStatus() {
            if (!this.selectedStatus) return;

            try {
                const response = await fetch(`/waiter/orders/${this.orderData.id}/update-status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        status: this.selectedStatus
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Show success message
                    this.showNotification('success', data.message);

                    // Refresh data
                    await this.fetchOrderData();

                    // Reset selected status
                    this.selectedStatus = '';

                    // If completed, redirect after 2 seconds
                    if (data.new_status === 'completed') {
                        setTimeout(() => {
                            window.location.href = '{{ route('waiter.orders.index') }}';
                        }, 2000);
                    }
                } else {
                    this.showNotification('error', data.message);
                }

            } catch (error) {
                console.error('Error updating status:', error);
                this.showNotification('error', 'Gagal update status');
            }
        },

        showNotification(type, message) {
            // Simple notification - you can replace with your notification system
            const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50`;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
    }
}
</script>
@endpush
