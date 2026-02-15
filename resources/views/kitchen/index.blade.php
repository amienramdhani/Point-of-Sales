@extends('layouts.app-dashboard')

@section('title', 'Kitchen Display System')
@section('page-title', 'Kitchen Display System')

@section('sidebar')
    <x-sidebar.kitchen-sidebar />
@endsection

@section('content')
<div x-data="kitchenDisplay()" x-init="init()">
    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Pesanan Baru</p>
                    <p class="text-3xl font-bold text-red-600 mt-2" x-text="counts.pending">{{ $pendingOrders->count() }}</p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Sedang Dimasak</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2" x-text="counts.cooking">{{ $cookingOrders->count() }}</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Siap Disajikan</p>
                    <p class="text-3xl font-bold text-green-600 mt-2" x-text="counts.ready">{{ $readyOrders->count() }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Auto Refresh Toggle -->
    <div class="mb-6 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <label class="flex items-center cursor-pointer">
                <input type="checkbox" x-model="autoRefresh" class="sr-only peer">
                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                <span class="ml-3 text-sm font-medium text-gray-900">Auto Refresh</span>
            </label>
            <span class="text-xs text-gray-500" x-text="timerText"></span>
        </div>

        <div class="flex items-center space-x-2">
            <label class="flex items-center cursor-pointer">
                <input type="checkbox" x-model="soundEnabled" class="sr-only peer">
                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                <span class="ml-3 text-sm font-medium text-gray-900">🔔 Sound</span>
            </label>

            <button @click="fetchOrders()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                🔄 Refresh Manual
            </button>
        </div>
    </div>

    <!-- Kitchen Display Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Pesanan Baru -->
        <div>
            <h3 class="text-lg font-semibold mb-4 text-red-600 flex items-center">
                <span class="bg-red-100 rounded-full p-2 mr-2">🔔</span>
                Pesanan Baru (<span x-text="counts.pending"></span>)
            </h3>
            <div class="space-y-4" id="pending-orders">
                @forelse($pendingOrders as $order)
                    <div class="bg-red-50 border-2 border-red-200 rounded-lg p-4 shadow-lg animate-pulse-slow">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="font-bold text-lg text-gray-900">Meja {{ $order->table->table_number }}</h4>
                                <p class="text-sm text-gray-600">{{ $order->order_number }}</p>
                                <p class="text-xs text-gray-500">{{ $order->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="text-right">
                                <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">BARU</span>
                                <p class="text-xs text-gray-600 mt-1">{{ $order->customer_count }} Orang</p>
                                @if($order->transaction && $order->transaction->status === 'paid')
                                    <span class="inline-block mt-1 bg-green-500 text-white px-2 py-1 rounded text-xs font-bold">
                                        ✓ SUDAH BAYAR
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3 border-t pt-3">
                            @foreach($order->items as $item)
                                <div class="flex justify-between items-center mb-2 p-2 bg-white rounded">
                                    <div class="flex-1">
                                        <p class="font-semibold text-sm">{{ $item->quantity }}x {{ $item->menu->name }}</p>
                                        @if($item->notes)
                                            <p class="text-xs text-yellow-700 mt-1">📝 {{ $item->notes }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($order->notes)
                            <div class="mb-3 p-2 bg-yellow-100 rounded text-xs">
                                <strong>Catatan:</strong> {{ $order->notes }}
                            </div>
                        @endif

                        <button onclick="updateOrderStatus({{ $order->id }}, 'cooking')" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 rounded-lg transition">
                            🍳 Mulai Masak
                        </button>
                    </div>
                @empty
                    <div class="text-center py-8 bg-gray-50 rounded-lg">
                        <p class="text-gray-500">Tidak ada pesanan baru</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Sedang Dimasak -->
        <div>
            <h3 class="text-lg font-semibold mb-4 text-yellow-600 flex items-center">
                <span class="bg-yellow-100 rounded-full p-2 mr-2">🍳</span>
                Sedang Dimasak (<span x-text="counts.cooking"></span>)
            </h3>
            <div class="space-y-4" id="cooking-orders">
                @forelse($cookingOrders as $order)
                    <div class="bg-yellow-50 border-2 border-yellow-200 rounded-lg p-4 shadow-lg">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="font-bold text-lg text-gray-900">Meja {{ $order->table->table_number }}</h4>
                                <p class="text-sm text-gray-600">{{ $order->order_number }}</p>
                                <p class="text-xs text-gray-500">{{ $order->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="text-right">
                                <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                    ⏱️ MEMASAK
                                </span>
                                <p class="text-xs text-gray-600 mt-1">{{ $order->customer_count }} Orang</p>
                                @if($order->transaction && $order->transaction->status === 'paid')
                                    <span class="inline-block mt-1 bg-green-500 text-white px-2 py-1 rounded text-xs font-bold">
                                        ✓ BAYAR
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3 border-t pt-3">
                            @foreach($order->items as $item)
                                <div class="flex justify-between items-center mb-2 p-2 bg-white rounded">
                                    <div class="flex-1">
                                        <p class="font-semibold text-sm">{{ $item->quantity }}x {{ $item->menu->name }}</p>
                                        @if($item->notes)
                                            <p class="text-xs text-yellow-700 mt-1">📝 {{ $item->notes }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($order->notes)
                            <div class="mb-3 p-2 bg-yellow-100 rounded text-xs">
                                <strong>Catatan:</strong> {{ $order->notes }}
                            </div>
                        @endif

                        <button onclick="updateOrderStatus({{ $order->id }}, 'ready')" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 rounded-lg transition">
                            ✓ Selesai Masak
                        </button>
                    </div>
                @empty
                    <div class="text-center py-8 bg-gray-50 rounded-lg">
                        <p class="text-gray-500">Tidak ada pesanan sedang dimasak</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Siap Disajikan -->
        <div>
            <h3 class="text-lg font-semibold mb-4 text-green-600 flex items-center">
                <span class="bg-green-100 rounded-full p-2 mr-2">✅</span>
                Siap Disajikan (<span x-text="counts.ready"></span>)
            </h3>
            <div class="space-y-4" id="ready-orders">
                @forelse($readyOrders as $order)
                    <div class="bg-green-50 border-2 border-green-200 rounded-lg p-4 shadow-lg">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="font-bold text-lg text-gray-900">Meja {{ $order->table->table_number }}</h4>
                                <p class="text-sm text-gray-600">{{ $order->order_number }}</p>
                                <p class="text-xs text-gray-500">Siap sejak {{ $order->updated_at->diffForHumans() }}</p>
                            </div>
                            <div class="text-right">
                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold">SIAP</span>
                                <p class="text-xs text-gray-600 mt-1">{{ $order->customer_count }} Orang</p>
                                @if($order->transaction && $order->transaction->status === 'paid')
                                    <span class="inline-block mt-1 bg-green-500 text-white px-2 py-1 rounded text-xs font-bold">
                                        ✓ BAYAR
                                    </span>
                                @else
                                    <span class="inline-block mt-1 bg-orange-500 text-white px-2 py-1 rounded text-xs font-bold">
                                        BELUM BAYAR
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3 border-t pt-3">
                            @foreach($order->items as $item)
                                <div class="flex justify-between items-center mb-2 p-2 bg-white rounded">
                                    <div class="flex-1">
                                        <p class="font-semibold text-sm">{{ $item->quantity }}x {{ $item->menu->name }}</p>
                                        @if($item->notes)
                                            <p class="text-xs text-yellow-700 mt-1">📝 {{ $item->notes }}</p>
                                        @endif
                                    </div>
                                    <span class="text-xs text-green-600">✓ Siap</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="text-center text-sm text-gray-600 bg-white rounded p-2">
                            Menunggu waiter mengambil
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 bg-gray-50 rounded-lg">
                        <p class="text-gray-500">Tidak ada pesanan siap disajikan</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function kitchenDisplay() {
    return {
        autoRefresh: true,
        soundEnabled: true,
        countdown: 10,
        timerText: 'Refresh dalam 10 detik',
        interval: null,
        counts: {
            pending: {{ $pendingOrders->count() }},
            cooking: {{ $cookingOrders->count() }},
            ready: {{ $readyOrders->count() }}
        },
        previousPendingCount: {{ $pendingOrders->count() }},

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
            this.countdown = 10;

            this.interval = setInterval(() => {
                this.countdown--;

                if (this.countdown <= 0) {
                    this.fetchOrders();
                    this.countdown = 10;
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

        async fetchOrders() {
            try {
                const response = await fetch('{{ route("kitchen.orders.data") }}', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) throw new Error('Network response was not ok');

                const data = await response.json();

                // Check for new orders and play sound
                if (this.soundEnabled && data.counts.pending > this.previousPendingCount) {
                    this.playNotificationSound();
                }

                this.previousPendingCount = data.counts.pending;
                this.counts = data.counts;

                // Update DOM
                this.updateOrderCards('pending', data.pending);
                this.updateOrderCards('cooking', data.cooking);
                this.updateOrderCards('ready', data.ready);

            } catch (error) {
                console.error('Error fetching orders:', error);
            }
        },

        updateOrderCards(type, orders) {
            const container = document.getElementById(`${type}-orders`);

            if (orders.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-8 bg-gray-50 rounded-lg">
                        <p class="text-gray-500">Tidak ada pesanan ${this.getTypeText(type)}</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = orders.map(order => this.renderOrderCard(order, type)).join('');
        },

        getTypeText(type) {
            const texts = {
                'pending': 'baru',
                'cooking': 'sedang dimasak',
                'ready': 'siap disajikan'
            };
            return texts[type] || '';
        },

        renderOrderCard(order, type) {
            const colors = {
                'pending': { bg: 'red', badge: 'BARU', badgeColor: 'red' },
                'cooking': { bg: 'yellow', badge: '⏱️ MEMASAK', badgeColor: 'yellow' },
                'ready': { bg: 'green', badge: 'SIAP', badgeColor: 'green' }
            };

            const color = colors[type];
            const isPaid = order.transaction && order.transaction.status === 'paid';
            const animateClass = type === 'pending' ? 'animate-pulse-slow' : '';

            const itemsHtml = order.items.map(item => `
                <div class="flex justify-between items-center mb-2 p-2 bg-white rounded">
                    <div class="flex-1">
                        <p class="font-semibold text-sm">${item.quantity}x ${item.menu.name}</p>
                        ${item.notes ? `<p class="text-xs text-yellow-700 mt-1">📝 ${item.notes}</p>` : ''}
                    </div>
                    ${type === 'ready' ? '<span class="text-xs text-green-600">✓ Siap</span>' : ''}
                </div>
            `).join('');

            const actionButton = this.getActionButton(order.id, type);

            return `
                <div class="bg-${color.bg}-50 border-2 border-${color.bg}-200 rounded-lg p-4 shadow-lg ${animateClass}">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h4 class="font-bold text-lg text-gray-900">Meja ${order.table.table_number}</h4>
                            <p class="text-sm text-gray-600">${order.order_number}</p>
                            <p class="text-xs text-gray-500">${this.formatTime(order.created_at)}</p>
                        </div>
                        <div class="text-right">
                            <span class="bg-${color.badgeColor}-500 text-white px-3 py-1 rounded-full text-xs font-bold">${color.badge}</span>
                            <p class="text-xs text-gray-600 mt-1">${order.customer_count} Orang</p>
                            ${isPaid ? '<span class="inline-block mt-1 bg-green-500 text-white px-2 py-1 rounded text-xs font-bold">✓ BAYAR</span>' :
                                      (type === 'ready' ? '<span class="inline-block mt-1 bg-orange-500 text-white px-2 py-1 rounded text-xs font-bold">BELUM BAYAR</span>' : '')}
                        </div>
                    </div>

                    <div class="mb-3 border-t pt-3">
                        ${itemsHtml}
                    </div>

                    ${order.notes ? `<div class="mb-3 p-2 bg-yellow-100 rounded text-xs"><strong>Catatan:</strong> ${order.notes}</div>` : ''}

                    ${actionButton}
                </div>
            `;
        },

        getActionButton(orderId, type) {
            if (type === 'pending') {
                return `<button onclick="updateOrderStatus(${orderId}, 'cooking')" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 rounded-lg transition">🍳 Mulai Masak</button>`;
            } else if (type === 'cooking') {
                return `<button onclick="updateOrderStatus(${orderId}, 'ready')" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 rounded-lg transition">✓ Selesai Masak</button>`;
            } else {
                return `<div class="text-center text-sm text-gray-600 bg-white rounded p-2">Menunggu waiter mengambil</div>`;
            }
        },

        formatTime(timestamp) {
            const date = new Date(timestamp);
            const now = new Date();
            const diff = Math.floor((now - date) / 1000 / 60);

            if (diff < 1) return 'Baru saja';
            if (diff < 60) return `${diff} menit yang lalu`;
            if (diff < 1440) return `${Math.floor(diff / 60)} jam yang lalu`;
            return date.toLocaleDateString('id-ID');
        },

        playNotificationSound() {
            // Create beep sound using Web Audio API
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);

            oscillator.frequency.value = 800;
            oscillator.type = 'sine';

            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);

            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.5);

            // Second beep
            setTimeout(() => {
                const oscillator2 = audioContext.createOscillator();
                const gainNode2 = audioContext.createGain();

                oscillator2.connect(gainNode2);
                gainNode2.connect(audioContext.destination);

                oscillator2.frequency.value = 1000;
                oscillator2.type = 'sine';

                gainNode2.gain.setValueAtTime(0.3, audioContext.currentTime);
                gainNode2.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);

                oscillator2.start(audioContext.currentTime);
                oscillator2.stop(audioContext.currentTime + 0.5);
            }, 200);
        }
    }
}

// PERBAIKAN UTAMA: Global function untuk update order status
async function updateOrderStatus(orderId, status) {
    // Disable button untuk prevent double click
    const button = event.target;
    button.disabled = true;
    button.classList.add('opacity-50', 'cursor-not-allowed');
    const originalText = button.innerHTML;
    button.innerHTML = '⏳ Memproses...';

    try {
        const response = await fetch(`/kitchen/orders/${orderId}/update-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ status })
        });

        // PERBAIKAN: Check response status terlebih dahulu
        if (!response.ok) {
            const errorData = await response.json().catch(() => ({ message: 'Server error' }));
            throw new Error(errorData.message || 'Gagal update status');
        }

        const data = await response.json();

        // PERBAIKAN: Check data.success
        if (data.success) {
            // Show success notification
            showNotification('success', data.message || 'Status berhasil diupdate');

            // Trigger immediate refresh dengan delay kecil
            setTimeout(() => {
                const alpineComponent = document.querySelector('[x-data]');
                if (alpineComponent && alpineComponent.__x) {
                    const alpineData = alpineComponent.__x.$data;
                    if (alpineData && alpineData.fetchOrders) {
                        alpineData.fetchOrders();
                    }
                }
            }, 300);
        } else {
            throw new Error(data.message || 'Update gagal');
        }

    } catch (error) {
        console.error('Error updating order:', error);
        showNotification('error', error.message || 'Gagal update status order');

        // Re-enable button on error
        button.disabled = false;
        button.classList.remove('opacity-50', 'cursor-not-allowed');
        button.innerHTML = originalText;
    }
}

// TAMBAHAN: Helper function untuk show notification
function showNotification(type, message) {
    const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
    const icon = type === 'success' ? '✓' : '✕';

    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50 flex items-center space-x-2 animate-fade-in`;
    notification.innerHTML = `
        <span class="text-xl">${icon}</span>
        <span>${message}</span>
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.classList.add('animate-fade-out');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}
</script>

<style>
@keyframes pulse-slow {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: .8;
    }
}

.animate-pulse-slow {
    animation: pulse-slow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fade-out {
    from {
        opacity: 1;
        transform: translateY(0);
    }
    to {
        opacity: 0;
        transform: translateY(-10px);
    }
}

.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}

.animate-fade-out {
    animation: fade-out 0.3s ease-out;
}
</style>
@endpush
