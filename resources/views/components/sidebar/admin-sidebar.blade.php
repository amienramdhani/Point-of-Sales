<div>
    <a href="{{ route('admin.dashboard') }}"
    class="flex items-center px-4 py-3 rounded-lg mb-2 transition {{ $isActive('admin.dashboard') ? 'text-white bg-indigo-600' : 'text-gray-300 hover:bg-gray-700' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
    </svg>
    Dashboard
</a>

<a href="{{ route('admin.categories.index') }}"
    class="flex items-center px-4 py-3 rounded-lg mb-2 transition {{ $isActive('admin.categories') ? 'text-white bg-indigo-600' : 'text-gray-300 hover:bg-gray-700' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
    </svg>
    Kategori Menu
</a>

<a href="{{ route('admin.menus.index') }}"
    class="flex items-center px-4 py-3 rounded-lg mb-2 transition {{ $isActive('admin.menus') ? 'text-white bg-indigo-600' : 'text-gray-300 hover:bg-gray-700' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
    </svg>
    Menu Makanan
</a>

<a href="{{ route('admin.tables.index') }}"
    class="flex items-center px-4 py-3 rounded-lg mb-2 transition {{ $isActive('admin.tables') ? 'text-white bg-indigo-600' : 'text-gray-300 hover:bg-gray-700' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
    </svg>
    Manajemen Meja
</a>

<a href="{{ route('admin.reports.index') }}"
    class="flex items-center px-4 py-3 rounded-lg mb-2 transition {{ $isActive('admin.reports') ? 'text-white bg-indigo-600' : 'text-gray-300 hover:bg-gray-700' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
    </svg>
    Laporan
</a>

<a href="{{ route('admin.users.index') }}"
    class="flex items-center px-4 py-3 rounded-lg mb-2 transition {{ $isActive('admin.users') ? 'text-white bg-indigo-600' : 'text-gray-300 hover:bg-gray-700' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
    </svg>
    Manajemen User
</a>

</div>
