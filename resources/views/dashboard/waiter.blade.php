@extends('layouts.app-dashboard')

@section('title', 'Waiter Dashboard')
@section('page-title', 'Waiter Dashboard')

@section('sidebar')
    <x-sidebar.waiter-sidebar />
@endsection

@section('content')
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <!-- Available Tables -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Meja Tersedia</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $availableTables }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Occupied Tables -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Meja Terisi</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $occupiedTables }}</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Active Orders -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Pesanan Aktif</p>
                    <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $activeOrders }}</p>
                </div>
                <div class="bg-indigo-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Ready to Serve -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Siap Disajikan</p>
                    <p class="text-3xl font-bold text-purple-600 mt-2">{{ $readyOrders }}</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Status Grid -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4">Status Meja</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($tables as $table)
                @php
                    $statusColors = [
                        'available' => 'border-green-500 bg-green-50',
                        'occupied' => 'border-yellow-500 bg-yellow-50',
                        'reserved' => 'border-blue-500 bg-blue-50',
                        'cleaning' => 'border-gray-500 bg-gray-50',
                    ];
                    $statusIcons = [
                        'available' => '✓',
                        'occupied' => '👥',
                        'reserved' => '🔒',
                        'cleaning' => '🧹',
                    ];
                    $color = $statusColors[$table->status] ?? 'border-gray-300 bg-white';
                    $icon = $statusIcons[$table->status] ?? '';
                @endphp
                <div class="border-2 {{ $color }} rounded-lg p-4 text-center">
                    <div class="text-2xl mb-1">{{ $icon }}</div>
                    <p class="text-xl font-bold text-gray-800">{{ $table->table_number }}</p>
                    <p class="text-xs text-gray-600">
                        <svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        {{ $table->capacity }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">{{ $table->status_label['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- My Recent Orders -->
    <div class="bg-white rounded-lg shadow-md mb-6">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold">Pesanan Saya Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Meja</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($myOrders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $order->order_number }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                Meja {{ $order->table->table_number }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $order->items->count() }} Item
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                {{ $order->formatted_total }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColor = $order->status_label['color'];
                                    $statusText = $order->status_label['text'];
                                @endphp
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800">
                                    {{ $statusText }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $order->created_at->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <a href="{{ route('waiter.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-900">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                Belum ada pesanan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="{{ route('waiter.orders.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg shadow-md p-8 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Buat</p>
                    <p class="text-2xl font-bold mt-1">Pesanan Baru</p>
                </div>
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </div>
        </a>

        <a href="{{ route('waiter.orders.index') }}" class="bg-green-600 hover:bg-green-700 text-white rounded-lg shadow-md p-8 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Lihat</p>
                    <p class="text-2xl font-bold mt-1">Semua Pesanan</p>
                </div>
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </a>
    </div>
    <!-- Request Notification Permission -->
    <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4" id="notificationPrompt">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <div>
                    <p class="text-sm font-medium text-yellow-800">Aktifkan Notifikasi</p>
                    <p class="text-xs text-yellow-600">Dapatkan pemberitahuan saat pesanan siap disajikan</p>
                </div>
            </div>
            <button onclick="enableNotifications()" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg text-sm">
                Aktifkan
            </button>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function enableNotifications() {
    if ("Notification" in window) {
        Notification.requestPermission().then(function(permission) {
            if (permission === "granted") {
                document.getElementById('notificationPrompt').style.display = 'none';
                new Notification("✓ Notifikasi Aktif", {
                    body: "Anda akan menerima pemberitahuan saat pesanan siap",
                });
            }
        });
    }
}

// Hide prompt if already granted
if ("Notification" in window && Notification.permission === "granted") {
    const prompt = document.getElementById('notificationPrompt');
    if (prompt) prompt.style.display = 'none';
}

// Check for ready orders on this dashboard
const readyCount = {{ $readyOrders }};
if (readyCount > 0 && "Notification" in window && Notification.permission === "granted") {
    new Notification("🔔 Pesanan Siap Disajikan!", {
        body: `Ada ${readyCount} pesanan siap untuk Anda sajikan`,
    });
}
</script>
@endpush
