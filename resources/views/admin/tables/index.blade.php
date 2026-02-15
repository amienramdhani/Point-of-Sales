@extends('layouts.app-dashboard')

@section('title', 'Kelola Meja')
@section('page-title', 'Kelola Meja Restoran')

@section('sidebar')
    <x-sidebar.admin-sidebar />
@endsection

@section('content')
    <!-- Header -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <p class="text-gray-600">Kelola meja dan ketersediaan restoran</p>
        </div>
        <a href="{{ route('admin.tables.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Tambah Meja
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-green-50 border-2 border-green-200 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-green-600 font-medium">Tersedia</p>
                    <p class="text-2xl font-bold text-green-700">{{ $tables->where('status', 'available')->count() }}</p>
                </div>
                <div class="bg-green-200 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-yellow-50 border-2 border-yellow-200 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-yellow-600 font-medium">Terisi</p>
                    <p class="text-2xl font-bold text-yellow-700">{{ $tables->where('status', 'occupied')->count() }}</p>
                </div>
                <div class="bg-yellow-200 rounded-full p-3">
                    <svg class="w-6 h-6 text-yellow-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-blue-600 font-medium">Reservasi</p>
                    <p class="text-2xl font-bold text-blue-700">{{ $tables->where('status', 'reserved')->count() }}</p>
                </div>
                <div class="bg-blue-200 rounded-full p-3">
                    <svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 border-2 border-gray-200 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-medium">Total Meja</p>
                    <p class="text-2xl font-bold text-gray-700">{{ $tables->count() }}</p>
                </div>
                <div class="bg-gray-200 rounded-full p-3">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="mb-6 bg-white rounded-lg shadow-md p-4">
        <form method="GET" action="{{ route('admin.tables.index') }}" class="flex gap-4">
            <div class="flex-1">
                <select name="location" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Lokasi</option>
                    @foreach($locations as $location)
                        <option value="{{ $location }}" {{ request('location') == $location ? 'selected' : '' }}>
                            {{ $location }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1">
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="occupied" {{ request('status') == 'occupied' ? 'selected' : '' }}>Terisi</option>
                    <option value="reserved" {{ request('status') == 'reserved' ? 'selected' : '' }}>Reservasi</option>
                    <option value="cleaning" {{ request('status') == 'cleaning' ? 'selected' : '' }}>Dibersihkan</option>
                </select>
            </div>
            <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg">
                Filter
            </button>
            @if(request('location') || request('status'))
                <a href="{{ route('admin.tables.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tables Grid -->
    @php
        $groupedTables = $tables->groupBy('location');
    @endphp

    @foreach($groupedTables as $location => $locationTables)
        <div class="mb-8">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">
                📍 {{ $location ?? 'Tanpa Lokasi' }}
            </h3>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($locationTables as $table)
                    @php
                        $statusColors = [
                            'available' => 'border-green-500 bg-green-50',
                            'occupied' => 'border-yellow-500 bg-yellow-50',
                            'reserved' => 'border-blue-500 bg-blue-50',
                            'cleaning' => 'border-gray-500 bg-gray-50',
                        ];
                        $statusColor = $statusColors[$table->status] ?? 'border-gray-300 bg-gray-50';
                    @endphp

                    <div class="border-2 {{ $statusColor }} rounded-lg p-4 hover:shadow-lg transition group relative">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-gray-800 mb-1">Meja {{ $table->table_number }}</p>
                            <p class="text-sm text-gray-600 mb-2">
                                <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                {{ $table->capacity }} Orang
                            </p>
                            <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                                {{ $table->status == 'available' ? 'bg-green-200 text-green-800' : '' }}
                                {{ $table->status == 'occupied' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                {{ $table->status == 'reserved' ? 'bg-blue-200 text-blue-800' : '' }}
                                {{ $table->status == 'cleaning' ? 'bg-gray-200 text-gray-800' : '' }}">
                                {{ $table->status_label['text'] }}
                            </span>
                        </div>

                        <!-- Actions: selalu terlihat di mobile/tablet, overlay di desktop -->
                        <!-- Mobile & Tablet: tombol di bawah -->
                        <div class="flex justify-center gap-2 mt-3 lg:hidden">
                            <a href="{{ route('admin.tables.edit', $table) }}"
                                class="bg-indigo-600 text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-indigo-700 active:bg-indigo-800">
                                Edit
                            </a>
                            <button type="button"
                                class="bg-red-600 text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-red-700 active:bg-red-800"
                                onclick="confirmDelete('{{ route('admin.tables.destroy', $table) }}', {{ $table->table_number }})">
                                Hapus
                            </button>
                        </div>

                        <!-- Desktop: overlay on hover -->
                        <div class="hidden lg:flex absolute inset-0 bg-black bg-opacity-75 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity items-center justify-center">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.tables.edit', $table) }}"
                                    class="bg-white text-indigo-600 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-100">
                                    Edit
                                </a>
                                <button type="button"
                                    class="bg-red-600 text-white px-3 py-2 rounded-lg text-sm font-medium hover:bg-red-700"
                                    onclick="confirmDelete('{{ route('admin.tables.destroy', $table) }}', {{ $table->table_number }})">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    @if($tables->isEmpty())
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada meja</h3>
            <p class="mt-1 text-sm text-gray-500">Mulai dengan menambahkan meja baru.</p>
            <div class="mt-6">
                <a href="{{ route('admin.tables.create') }}"
                    class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Tambah Meja
                </a>
            </div>
        </div>
    @endif
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="/js/alertTable.js"></script>
@endpush


