@extends('layouts.app-dashboard')

@section('title', 'Daftar Pesanan')
@section('page-title', 'Daftar Pesanan')

@section('sidebar')
    <x-sidebar.kasir-sidebar />
@endsection

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <div>
            <p class="text-gray-600">Semua pesanan di sistem</p>
            <p class="text-sm text-gray-500 mt-1">Pesanan Aktif: <strong class="text-indigo-600">{{ $activeOrders }}</strong></p>
        </div>
        <a href="{{ route('kasir.orders.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Buat Pesanan Baru
        </a>
    </div>

    <!-- Filter Tabs -->
    <div class="mb-6 bg-white rounded-lg shadow-md p-4">
        <div class="flex gap-2 overflow-x-auto">
            <button onclick="filterOrders('all', this)" class="filter-btn px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium whitespace-nowrap">
                Semua
            </button>
            <button onclick="filterOrders('ready', this)" class="filter-btn px-4 py-2 rounded-lg bg-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-300 whitespace-nowrap">
                🍽️ Siap Disajikan
            </button>
            <button onclick="filterOrders('unpaid', this)" class="filter-btn px-4 py-2 rounded-lg bg-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-300 whitespace-nowrap">
                ⏳ Belum Bayar
            </button>
            <button onclick="filterOrders('paid', this)" class="filter-btn px-4 py-2 rounded-lg bg-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-300 whitespace-nowrap">
                ✅ Sudah Bayar
            </button>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
    <!-- Desktop View -->
    <div class="hidden lg:block overflow-x-auto desktop-table">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Pesanan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Meja</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelanggan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pembayaran</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($orders as $order)
                    @php
                        $isPaid = $order->transaction && $order->transaction->status === 'paid';
                        $isReady = $order->status === 'ready';
                    @endphp
                    <tr class="hover:bg-gray-50"
                        data-paid="{{ $isPaid ? 'true' : 'false' }}"
                        data-ready="{{ $isReady ? 'true' : 'false' }}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $order->order_number }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            Meja {{ $order->table->table_number }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $order->customer_name ?? '-' }}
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
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($isPaid)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    ✓ Lunas
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Belum Bayar
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <a href="{{ route('kasir.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-900">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                            Tidak ada pesanan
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
                $isPaid = $order->transaction && $order->transaction->status === 'paid';
                $isReady = $order->status === 'ready';
                $cardClass = 'border-l-4 ';
                if ($isPaid) {
                    $cardClass .= 'border-green-500 bg-green-50';
                } else {
                    $cardClass .= 'border-yellow-500 bg-yellow-50';
                }
            @endphp
            <div class="p-4 border-b {{ $cardClass }}"
                 data-paid="{{ $isPaid ? 'true' : 'false' }}"
                 data-ready="{{ $isReady ? 'true' : 'false' }}">

                <!-- Header -->
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <div class="text-sm font-bold text-gray-900">{{ $order->order_number }}</div>
                        <div class="text-xs text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="flex flex-col items-end space-y-1">
                        @php
                            $statusColor = $order->status_label['color'];
                            $statusText = $order->status_label['text'];
                        @endphp
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800">
                            {{ $statusText }}
                        </span>
                        @if($isPaid)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                ✓ Lunas
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                Belum Bayar
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <div class="text-xs text-gray-500">Meja</div>
                        <div class="text-sm font-medium text-gray-900">Meja {{ $order->table->table_number }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Pelanggan</div>
                        <div class="text-sm text-gray-900">{{ $order->customer_name ?? '-' }}</div>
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

                <!-- Action -->
                <div class="mt-3 pt-3 border-t">
                    <a href="{{ route('kasir.orders.show', $order) }}"
                        class="block text-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded hover:bg-indigo-700">
                        Lihat Detail
                    </a>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-gray-500">
                Tidak ada pesanan
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
        <div class="p-6 border-t">
            {{ $orders->links() }}
        </div>
    @endif
</div>

    <!-- Auto Refresh Notice -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
// Filter functionality
function filterOrders(type, buttonElement) {
    // Filter untuk Desktop Table Rows
    const desktopRows = document.querySelectorAll('.desktop-table tbody tr[data-paid]');

    // Filter untuk Mobile Cards
    const mobileCards = document.querySelectorAll('.mobile-cards > div[data-paid]');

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
        const isPaid = element.dataset.paid === 'true';
        const isReady = element.dataset.ready === 'true';

        switch(type) {
            case 'all':
                return true;
            case 'ready':
                return isReady;
            case 'unpaid':
                return !isPaid;
            case 'paid':
                return isPaid;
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

// Auto refresh every 30 seconds
let countdown = 30;
const countdownEl = document.getElementById('countdown');

setInterval(() => {
    countdown--;
    if (countdownEl) {
        countdownEl.textContent = countdown;
    }

    if (countdown <= 0) {
        location.reload();
    }
}, 1000);
</script>
@endpush


