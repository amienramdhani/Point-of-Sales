<div>
  <a href="{{ route('kasir.dashboard') }}"
    class="flex items-center px-4 py-3 rounded-lg mb-2 transition {{ $isActive('kasir.dashboard') ? 'text-white bg-indigo-600' : 'text-gray-300 hover:bg-gray-700' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
    </svg>
    Dashboard
</a>

<a href="{{ route('kasir.orders.create') }}"
    class="flex items-center px-4 py-3 rounded-lg mb-2 transition {{ $isActive('kasir.orders.create') ? 'text-white bg-indigo-600' : 'text-gray-300 hover:bg-gray-700' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
    </svg>
    Buat Pesanan
</a>

<a href="{{ route('kasir.orders.index') }}"
    class="flex items-center px-4 py-3 rounded-lg mb-2 transition {{ $isActive('kasir.orders.index') ? 'text-white bg-indigo-600' : 'text-gray-300 hover:bg-gray-700' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
    </svg>
    Daftar Pesanan
</a>

<a href="{{ route('kasir.transactions.pending-orders') }}"
    class="flex items-center px-4 py-3 rounded-lg mb-2 transition {{ $isActive('kasir.transactions.pending') ? 'text-white bg-indigo-600' : 'text-gray-300 hover:bg-gray-700' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    Proses Pembayaran
</a>

<a href="{{ route('kasir.transactions.index') }}"
    class="flex items-center px-4 py-3 rounded-lg mb-2 transition {{ $isActive('kasir.transactions.index') ? 'text-white bg-indigo-600' : 'text-gray-300 hover:bg-gray-700' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
    </svg>
    Riwayat Transaksi
</a>
</div>
