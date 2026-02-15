@extends('layouts.app-dashboard')

@section('title', 'Buat Pesanan')
@section('page-title', 'Buat Pesanan Baru')

@section('sidebar')
    <x-sidebar.kasir-sidebar />
@endsection

@push('styles')
<style>
    /* Remove focus styles that cause gray overlay */
    input[type="radio"]:focus {
        outline: none;
    }

    input[type="radio"]:focus-visible {
        outline: none;
    }

    /* Smooth transitions for cards */
    .order-card {
        transition: all 0.2s ease-in-out;
    }

    .order-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    /* Selected card animation */
    .peer:checked ~ .order-card {
        transform: scale(1.02);
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Step Indicator -->
    <div class="mb-8">
        <div class="flex items-center justify-center">
            <!-- Step 1: Active -->
            <div class="flex items-center text-indigo-600 relative">
                <div class="rounded-full h-12 w-12 flex items-center justify-center bg-indigo-600 text-white font-bold shadow-lg">
                    1
                </div>
                <div class="absolute top-0 -ml-10 text-center mt-16 w-32 text-xs font-medium uppercase text-indigo-600">
                    Pilih Meja
                </div>
            </div>

            <!-- Connector Line -->
            <div class="flex-auto border-t-2 transition duration-500 ease-in-out border-gray-300 mx-4"></div>

            <!-- Step 2: Inactive -->
            <div class="flex items-center text-gray-500 relative">
                <div class="rounded-full h-12 w-12 flex items-center justify-center bg-white border-2 border-gray-300 font-bold">
                    2
                </div>
                <div class="absolute top-0 -ml-10 text-center mt-16 w-32 text-xs font-medium uppercase text-gray-500">
                    Pilih Menu
                </div>
            </div>
        </div>
    </div>

    <!-- Main Form Card -->
    <div class="bg-white rounded-lg shadow-md p-6 lg:p-8">
        <form action="{{ route('kasir.orders.select-menu') }}" method="POST" id="createOrderForm">
            @csrf

            <!-- Section 1: Customer Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Informasi Pelanggan
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Customer Name -->
                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Pelanggan
                            <span class="text-gray-400 font-normal">(Opsional)</span>
                        </label>
                        <input
                            type="text"
                            id="customer_name"
                            name="customer_name"
                            value="{{ old('customer_name') }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                            placeholder="Contoh: Budi Santoso">
                    </div>

                    <!-- Guest Count -->
                    <div>
                        <label for="customer_count" class="block text-sm font-medium text-gray-700 mb-2">
                            Jumlah Tamu
                            <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="number"
                            id="customer_count"
                            name="customer_count"
                            value="{{ old('customer_count', 1) }}"
                            min="1"
                            max="20"
                            required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                            placeholder="Masukkan jumlah tamu">
                        @error('customer_count')
                            <p class="mt-1.5 text-sm text-red-600 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 2: Order Type -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Tipe Pesanan
                    <span class="text-red-500 ml-1">*</span>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Dine In -->
                    <label class="cursor-pointer group" onclick="event.preventDefault();">
                        <input
                            type="radio"
                            name="order_type"
                            value="dine_in"
                            class="peer sr-only"
                            checked
                            required>
                        <div class="order-card border-2 border-gray-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 rounded-lg p-6 text-center">
                            <div class="text-5xl mb-3">🍽️</div>
                            <p class="font-bold text-lg text-gray-800 mb-1">Dine In</p>
                            <p class="text-sm text-gray-600">Makan di tempat</p>
                        </div>
                    </label>

                    <!-- Take Away -->
                    <label class="cursor-pointer group" onclick="event.preventDefault();">
                        <input
                            type="radio"
                            name="order_type"
                            value="take_away"
                            class="peer sr-only"
                            required>
                        <div class="order-card border-2 border-gray-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 rounded-lg p-6 text-center">
                            <div class="text-5xl mb-3">🥡</div>
                            <p class="font-bold text-lg text-gray-800 mb-1">Take Away</p>
                            <p class="text-sm text-gray-600">Dibungkus</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Section 3: Table Selection -->
            <div class="mb-8" id="tableSection">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                    Pilih Meja
                    <span class="text-red-500 ml-1">*</span>
                </h3>

                @if($tables->isEmpty())
                    <!-- Empty State -->
                    <div class="text-center py-16 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                        <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                        <p class="text-gray-600 font-semibold text-lg mb-2">Tidak Ada Meja Tersedia</p>
                        <p class="text-sm text-gray-500">Semua meja sedang terisi. Silakan tunggu atau gunakan Take Away.</p>
                    </div>
                @else
                    <!-- Table Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        @foreach($tables as $table)
                            <label class="cursor-pointer group" onclick="event.preventDefault();">
                                <input
                                    type="radio"
                                    name="table_id"
                                    value="{{ $table->id }}"
                                    class="peer sr-only table-radio"
                                    required>
                                <div class="order-card border-2 border-gray-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 rounded-lg p-4 text-center">
                                    <div class="text-4xl mb-2">🪑</div>
                                    <p class="font-bold text-lg text-gray-800 mb-1">Meja {{ $table->table_number }}</p>
                                    <p class="text-xs text-gray-600 mb-2">{{ $table->capacity }} Orang</p>
                                    <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                        {{ $table->location }}
                                    </span>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    @error('table_id')
                        <p class="mt-3 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-6 border-t border-gray-200">
                <a href="{{ route('kasir.orders.index') }}"
                    class="w-full sm:w-auto px-6 py-3 border-2 border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 hover:border-gray-400 transition flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Batal
                </a>

                <button
                    type="submit"
                    class="w-full sm:w-auto px-8 py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition disabled:bg-gray-300 disabled:cursor-not-allowed disabled:text-gray-500 flex items-center justify-center shadow-lg hover:shadow-xl"
                    {{ $tables->isEmpty() ? 'disabled' : '' }}>
                    Lanjut ke Pilih Menu
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle order type change
    const orderTypeRadios = document.querySelectorAll('input[name="order_type"]');
    const tableSection = document.getElementById('tableSection');
    const tableRadios = document.querySelectorAll('.table-radio');

    // Handle klik pada label untuk radio button
    document.querySelectorAll('label.cursor-pointer').forEach(function(label) {
        label.addEventListener('click', function(e) {
            // Simpan posisi scroll
            const scrollPos = window.pageYOffset;

            // Cari radio button di dalam label
            const radio = this.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;

                // Trigger change event
                const event = new Event('change', { bubbles: true });
                radio.dispatchEvent(event);
            }

            // Restore posisi scroll
            setTimeout(function() {
                window.scrollTo(0, scrollPos);
            }, 0);
        });
    });

    // Handle perubahan order type
    orderTypeRadios.forEach(function(radio) {
        radio.addEventListener('change', function() {
            const scrollPos = window.pageYOffset;

            if (this.value === 'take_away') {
                tableSection.style.display = 'none';
                tableRadios.forEach(function(tableRadio) {
                    tableRadio.required = false;
                    tableRadio.checked = false;
                });
            } else {
                tableSection.style.display = 'block';
                tableRadios.forEach(function(tableRadio) {
                    tableRadio.required = true;
                });
            }

            // Restore scroll position
            setTimeout(function() {
                window.scrollTo(0, scrollPos);
            }, 0);
        });
    });
});
</script>
@endsection
