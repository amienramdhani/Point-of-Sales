@extends('layouts.app-dashboard')

@section('title', 'Daftar Pesanan')
@section('page-title', 'Daftar Pesanan')

@section('sidebar')
    <x-sidebar.waiter-sidebar />
@endsection


@section('content')
    <!-- Header Section - Mobile Responsive -->
    <div class="mb-6 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <p class="text-gray-600">Semua pesanan di sistem</p>
            <p class="text-sm text-gray-500 mt-1">
                Pesanan Saya: <strong class="text-indigo-600">{{ $myActiveOrders }}</strong> |
                Total Aktif: <strong class="text-yellow-600">{{ $totalActiveOrders }}</strong>
            </p>
        </div>
        <a href="{{ route('waiter.orders.create') }}"
           class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center justify-center whitespace-nowrap">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            <span class="hidden sm:inline">Buat Pesanan Baru</span>
            <span class="sm:hidden">Buat Pesanan</span>
        </a>
    </div>

    <!-- Filter Tabs - Scrollable on Mobile -->
    <div class="mb-6 bg-white rounded-lg shadow-md p-4">
        <div class="flex gap-2 overflow-x-auto scrollbar-hide">
            <button onclick="window.orderFilter && window.orderFilter.filter('all', this)"
                    class="filter-btn px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium whitespace-nowrap flex-shrink-0">
                Semua
            </button>
            <button onclick="window.orderFilter && window.orderFilter.filter('mine', this)"
                    class="filter-btn px-4 py-2 rounded-lg bg-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-300 whitespace-nowrap flex-shrink-0">
                Pesanan Saya ({{ $myActiveOrders }})
            </button>
            <button onclick="window.orderFilter && window.orderFilter.filter('ready', this)"
                    class="filter-btn px-4 py-2 rounded-lg bg-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-300 whitespace-nowrap flex-shrink-0">
                🔔 Siap Disajikan
            </button>
            <button onclick="window.orderFilter && window.orderFilter.filter('active', this)"
                    class="filter-btn px-4 py-2 rounded-lg bg-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-300 whitespace-nowrap flex-shrink-0">
                Aktif ({{ $totalActiveOrders }})
            </button>
        </div>
    </div>


    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Desktop View -->
        <div class="hidden lg:block overflow-x-auto desktop-table">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Pesanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Meja</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waiter</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($orders as $order)
                        @php
                            $isMine = $order->waiter_id === auth()->id();
                            $isReady = $order->status === 'ready';
                            $isActive = !in_array($order->status, ['completed', 'cancelled']);
                            $rowClass = '';
                            if ($isReady) {
                                $rowClass = 'bg-green-50 animate-pulse-subtle';
                            } elseif ($isMine && $isActive) {
                                $rowClass = 'bg-blue-50';
                            }
                        @endphp
                        <tr class="hover:bg-gray-50 {{ $rowClass }}"
                            data-mine="{{ $isMine ? 'true' : 'false' }}"
                            data-ready="{{ $isReady ? 'true' : 'false' }}"
                            data-active="{{ $isActive ? 'true' : 'false' }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    @if($isReady)
                                        <span class="mr-2 text-green-600">🔔</span>
                                    @endif
                                    <div class="text-sm font-medium text-gray-900">{{ $order->order_number }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">Meja {{ $order->table->table_number }}</div>
                                <div class="text-sm text-gray-500">{{ $order->table->location }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $order->customer_name ?? '-' }}</div>
                                <div class="text-sm text-gray-500">{{ $order->customer_count }} Orang</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $order->items->count() }} Item</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $order->formatted_total }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColor = $order->status_label['color'];
                                    $statusText = $order->status_label['text'];
                                @endphp
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800">
                                    {{ $statusText }}
                                </span>
                                @if($order->transaction && $order->transaction->status === 'paid')
                                    <span class="block mt-1 px-2 text-xs font-semibold text-green-600">✓ Bayar</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ $order->waiter->name }}
                                    @if($isMine)
                                        <span class="ml-1 text-indigo-600 font-semibold">(Saya)</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('waiter.orders.show', $order) }}"
                                        class="text-indigo-600 hover:text-indigo-900" title="Lihat Detail">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    @if($isMine && !in_array($order->status, ['completed', 'cancelled']) && !$order->isPaid())
                                        <a href="{{ route('waiter.orders.edit', $order) }}"
                                            class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                    @endif

                                    @if($isMine && $order->status === 'pending')
                                        <form action="{{ route('waiter.orders.destroy', $order) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada pesanan</h3>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile View - Card Layout -->
        <div class="lg:hidden mobile-cards">
            @forelse($orders as $order)
                @php
                    $isMine = $order->waiter_id === auth()->id();
                    $isReady = $order->status === 'ready';
                    $isActive = !in_array($order->status, ['completed', 'cancelled']);
                    $cardClass = 'border-l-4 ';
                    if ($isReady) {
                        $cardClass .= 'border-green-500 bg-green-50';
                    } elseif ($isMine && $isActive) {
                        $cardClass .= 'border-blue-500 bg-blue-50';
                    } else {
                        $cardClass .= 'border-gray-300';
                    }
                @endphp
                <div class="p-4 border-b {{ $cardClass }}"
                     data-mine="{{ $isMine ? 'true' : 'false' }}"
                     data-ready="{{ $isReady ? 'true' : 'false' }}"
                     data-active="{{ $isActive ? 'true' : 'false' }}">

                    <!-- Header -->
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex items-center">
                            @if($isReady)
                                <span class="mr-2 text-green-600 text-xl">🔔</span>
                            @endif
                            <div>
                                <div class="text-sm font-bold text-gray-900">{{ $order->order_number }}</div>
                                <div class="text-xs text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                        @php
                            $statusColor = $order->status_label['color'];
                            $statusText = $order->status_label['text'];
                        @endphp
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800">
                            {{ $statusText }}
                        </span>
                    </div>

                    <!-- Info Grid -->
                    <div class="grid grid-cols-2 gap-3 mb-3">
                        <div>
                            <div class="text-xs text-gray-500">Meja</div>
                            <div class="text-sm font-medium text-gray-900">Meja {{ $order->table->table_number }}</div>
                            <div class="text-xs text-gray-500">{{ $order->table->location }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Pelanggan</div>
                            <div class="text-sm text-gray-900">{{ $order->customer_name ?? '-' }}</div>
                            <div class="text-xs text-gray-500">{{ $order->customer_count }} Orang</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Items</div>
                            <div class="text-sm font-medium text-gray-900">{{ $order->items->count() }} Item</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Total</div>
                            <div class="text-sm font-bold text-gray-900">{{ $order->formatted_total }}</div>
                        </div>
                    </div>

                    <!-- Waiter & Payment -->
                    <div class="flex items-center justify-between mb-3 pb-3 border-b">
                        <div class="text-sm text-gray-900">
                            {{ $order->waiter->name }}
                            @if($isMine)
                                <span class="ml-1 text-indigo-600 font-semibold">(Saya)</span>
                            @endif
                        </div>
                        @if($order->transaction && $order->transaction->status === 'paid')
                            <span class="px-2 py-1 text-xs font-semibold text-green-600 bg-green-100 rounded">✓ Bayar</span>
                        @endif
                    </div>

                    <!-- Actions - Mobile Optimized -->
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('waiter.orders.show', $order) }}"
                            class="flex-1 min-w-[120px] text-center px-3 py-2 bg-indigo-600 text-white text-sm font-medium rounded hover:bg-indigo-700">
                            Lihat
                        </a>

                        @if($isMine && !in_array($order->status, ['completed', 'cancelled']))
                            <a href="{{ route('waiter.orders.edit', $order) }}"
                                class="px-4 py-2 bg-yellow-100 text-yellow-700 text-sm font-medium rounded hover:bg-yellow-200">
                                Edit
                            </a>
                        @endif

                        @if($isMine && $order->status === 'pending')
                            <form action="{{ route('waiter.orders.destroy', $order) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-100 text-red-700 text-sm font-medium rounded hover:bg-red-200">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada pesanan</h3>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif

    <!-- Auto Refresh Notice -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-blue-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            <div class="flex-1">
                <p class="text-sm font-medium text-blue-800">Halaman akan otomatis refresh setiap 30 detik</p>
                <p class="text-xs text-blue-600 mt-1">Countdown: <span id="countdown">30</span> detik</p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function() {
    'use strict';

    // Filter Management
    const OrderFilter = {
        filter: function(type, buttonElement) {
            // Filter untuk Desktop Table Rows
            const desktopRows = document.querySelectorAll('.desktop-table tbody tr[data-mine]');
            // Filter untuk Mobile Cards
            const mobileCards = document.querySelectorAll('.mobile-cards > div[data-mine]');
            const buttons = document.querySelectorAll('.filter-btn');

            // Update button styles
            buttons.forEach(btn => {
                btn.classList.remove('bg-indigo-600', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700');
            });
            buttonElement.classList.remove('bg-gray-200', 'text-gray-700');
            buttonElement.classList.add('bg-indigo-600', 'text-white');

            // Function to check if should show
            const shouldShow = (element) => {
                const isMine = element.dataset.mine === 'true';
                const isReady = element.dataset.ready === 'true';
                const isActive = element.dataset.active === 'true';

                switch(type) {
                    case 'all':
                        return true;
                    case 'mine':
                        return isMine;
                    case 'ready':
                        return isReady;
                    case 'active':
                        return isActive;
                    default:
                        return true;
                }
            };

            // Filter desktop rows
            desktopRows.forEach(row => {
                row.style.display = shouldShow(row) ? '' : 'none';
            });

            // Filter mobile cards
            mobileCards.forEach(card => {
                card.style.display = shouldShow(card) ? '' : 'none';
            });
        }
    };

    // PERBAIKAN: Auto Refresh Manager dengan countdown yang benar
    const AutoRefresh = {
        countdown: 30,
        intervalId: null,
        countdownElement: null,

        init: function() {
            this.countdownElement = document.getElementById('countdown');

            if (!this.countdownElement) {
                console.warn('Countdown element not found');
                return;
            }

            // Start countdown
            this.startCountdown();
        },

        startCountdown: function() {
            const self = this;

            // PERBAIKAN: Clear existing interval jika ada
            if (this.intervalId) {
                clearInterval(this.intervalId);
            }

            // Update setiap detik
            this.intervalId = setInterval(function() {
                self.countdown--;

                // Update display
                if (self.countdownElement) {
                    self.countdownElement.textContent = self.countdown;
                }

                // PERBAIKAN: Reload HANYA saat countdown mencapai 0
                if (self.countdown <= 0) {
                    console.log('Auto-refreshing page...');
                    location.reload();
                }
            }, 1000); // Update setiap 1 detik
        },

        stop: function() {
            if (this.intervalId) {
                clearInterval(this.intervalId);
            }
        }
    };

    // Notification Manager
    const NotificationManager = {
        init: function() {
            this.checkReadyOrders();
            this.requestNotificationPermission();
        },

        checkReadyOrders: function() {
            const readyOrders = document.querySelectorAll('[data-ready="true"]');

            if (readyOrders.length > 0) {
                // Try to play notification sound (optional - akan fail gracefully jika file tidak ada)
                try {
                    const audio = new Audio('/sounds/notification.mp3');
                    audio.volume = 0.5;
                    audio.play().catch(err => {
                        console.log('Audio notification skipped:', err.message);
                    });
                } catch (e) {
                    console.log('Audio not available');
                }

                // Show browser notification
                if ("Notification" in window && Notification.permission === "granted") {
                    new Notification("🔔 Pesanan Siap!", {
                        body: `Ada ${readyOrders.length} pesanan siap untuk disajikan`,
                        icon: '/images/logo.png',
                        badge: '/images/logo.png'
                    });
                }
            }
        },

        requestNotificationPermission: function() {
            // Request permission if not granted or denied
            if ("Notification" in window && Notification.permission === "default") {
                Notification.requestPermission().then(function(permission) {
                    console.log('Notification permission:', permission);
                });
            }
        }
    };

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            AutoRefresh.init();
            NotificationManager.init();

            // Expose to window for button onclick
            window.orderFilter = OrderFilter;

            console.log('Order list initialized');
        });
    } else {
        AutoRefresh.init();
        NotificationManager.init();
        window.orderFilter = OrderFilter;
        console.log('Order list initialized');
    }

    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        AutoRefresh.stop();
    });
})();
</script>

<style>
/* Smooth scrolling for filter tabs */
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

/* Pulse animation for ready orders */
@keyframes pulse-subtle {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.85;
    }
}

.animate-pulse-subtle {
    animation: pulse-subtle 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Mobile button improvements */
@media (max-width: 640px) {
    .mobile-cards > div {
        margin-bottom: 0;
    }
}
</style>
@endpush
