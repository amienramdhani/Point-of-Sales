@extends('layouts.app-dashboard')

@section('title', 'Kelola Menu')
@section('page-title', 'Kelola Menu Makanan')

@section('sidebar')
    <x-sidebar.admin-sidebar />
@endsection

@section('content')
    <!-- Header dengan Search dan Filter -->
    <div class="mb-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <p class="text-gray-600">Kelola menu makanan dan minuman restoran</p>
            </div>
            <a href="{{ route('admin.menus.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Tambah Menu
            </a>
        </div>

 <!-- Filter & Search -->
        <div class="mt-4 flex flex-col md:flex-row gap-4">
            <form method="GET" action="{{ route('admin.menus.index') }}" class="flex-1 flex flex-col sm:flex-row gap-3">
                <div class="w-full">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari menu..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
                <div class="w-full sm:w-48 shrink-0">
                    <select name="category"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->icon }} {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-3 mb-3">
                    <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg w-full sm:w-auto">
                        Filter
                    </button>
                    @if(request('search') || request('category'))
                        <a href="{{ route('admin.menus.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg w-full sm:w-auto text-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

    <!-- Grid Menu -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($menus as $menu)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                <!-- Image -->
                <div class="relative h-48 bg-gray-200">
                    @if($menu->image)
                        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-300">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif

                    <!-- Badges -->
                    <div class="absolute top-2 right-2 flex flex-col gap-2">
                        @if($menu->is_recommended)
                            <span class="bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded">⭐ Rekomendasi</span>
                        @endif
                        @if(!$menu->is_available)
                            <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">Tidak Tersedia</span>
                        @endif
                    </div>
                </div>

                <!-- Content -->
                <div class="p-4">
                    <div class="flex items-start justify-between mb-2">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $menu->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $menu->category->icon }} {{ $menu->category->name }}</p>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $menu->description }}</p>

                    <div class="flex items-center justify-between mb-3">
                        <span class="text-lg font-bold text-indigo-600">{{ $menu->formatted_price }}</span>
                        <span class="text-sm text-gray-500">⏱️ {{ $menu->preparation_time }} menit</span>
                    </div>

                    @if($menu->stock !== null)
                        <div class="mb-3">
                            <span class="text-sm text-gray-600">Stok: <strong>{{ $menu->stock }}</strong></span>
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="flex gap-2">
                        <a href="{{ route('admin.menus.edit', $menu) }}"
                            class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-center py-2 rounded-lg text-sm font-medium">
                            Edit
                        </a>
                        <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus menu ini?');" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg text-sm font-medium">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada menu</h3>
                <p class="mt-1 text-sm text-gray-500">Mulai dengan menambahkan menu baru.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.menus.create') }}"
                        class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Tambah Menu
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($menus->hasPages())
        <div class="mt-6">
            {{ $menus->links() }}
        </div>
    @endif
@endsection
