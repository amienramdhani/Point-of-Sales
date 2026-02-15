@extends('layouts.app-dashboard')

@section('title', 'Buat Pesanan Baru')
@section('page-title', 'Buat Pesanan Baru')

@section('sidebar')
    <x-sidebar.waiter-sidebar />
@endsection


@section('content')
    <div class="mb-6">
        <a href="{{ route('waiter.orders.index') }}" class="text-indigo-600 hover:text-indigo-900 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Pesanan
        </a>
    </div>

    <!-- Step Indicator -->
    <div class="mb-8">
        <div class="flex items-center">
            <div class="flex items-center text-indigo-600 relative">
                <div class="rounded-full h-12 w-12 flex items-center justify-center bg-indigo-600 text-white font-bold">
                    1
                </div>
                <div class="absolute top-0 -ml-10 text-center mt-16 w-32 text-xs font-medium uppercase text-indigo-600">
                    Pilih Meja
                </div>
            </div>
            <div class="flex-auto border-t-2 transition duration-500 ease-in-out border-gray-300"></div>
            <div class="flex items-center text-gray-500 relative">
                <div class="rounded-full h-12 w-12 flex items-center justify-center bg-gray-300 text-white font-bold">
                    2
                </div>
                <div class="absolute top-0 -ml-10 text-center mt-16 w-32 text-xs font-medium uppercase text-gray-500">
                    Pilih Menu
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold mb-4">Pilih Meja & Info Pelanggan</h3>

        <form action="{{ route('waiter.orders.select-menu') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Nama Pelanggan -->
                <div>
                    <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Pelanggan (Opsional)</label>
                    <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        placeholder="Nama pelanggan">
                </div>

                <!-- Jumlah Pelanggan -->
                <div>
                    <label for="customer_count" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Tamu *</label>
                    <input type="number" name="customer_count" id="customer_count" value="{{ old('customer_count', 1) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('customer_count') border-red-500 @enderror"
                        min="1" required>
                    @error('customer_count')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Pilih Meja -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-3">Pilih Meja *</label>

                @if($tables->isEmpty())
                    <div class="text-center py-8 bg-gray-50 rounded-lg">
                        <p class="text-gray-600">Tidak ada meja yang tersedia saat ini.</p>
                    </div>
                @else
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                        @foreach($tables as $table)
                            <label class="cursor-pointer">
                                <input type="radio" name="table_id" value="{{ $table->id }}"
                                    class="peer sr-only" required {{ old('table_id') == $table->id ? 'checked' : '' }}>
                                <div class="border-2 border-gray-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 rounded-lg p-4 text-center hover:border-indigo-400 transition">
                                    <p class="text-xl font-bold text-gray-800">Meja {{ $table->table_number }}</p>
                                    <p class="text-sm text-gray-600">
                                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                        {{ $table->capacity }} Orang
                                    </p>
                                    @if($table->location)
                                        <p class="text-xs text-gray-500">{{ $table->location }}</p>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                @endif

                @error('table_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('waiter.orders.index') }}"
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Lanjut ke Pilih Menu
                </button>
            </div>
        </form>
    </div>
@endsection
