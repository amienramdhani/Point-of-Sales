@extends('layouts.app-dashboard')

@section('title', 'Pilih Menu')
@section('page-title', 'Pilih Menu Pesanan')

@section('sidebar')
    <x-sidebar.kasir-sidebar />
@endsection

@section('content')
    <!-- Step Indicator -->
    <div class="mb-8">
        <div class="flex items-center">
            <div class="flex items-center text-green-600 relative">
                <div class="rounded-full h-12 w-12 flex items-center justify-center bg-green-600 text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="absolute top-0 -ml-10 text-center mt-16 w-32 text-xs font-medium uppercase text-green-600">
                    Pilih {{ $request->order_type === 'take_away' ? 'Tipe' : 'Meja' }}
                </div>
            </div>
            <div class="flex-auto border-t-2 transition duration-500 ease-in-out border-indigo-600"></div>
            <div class="flex items-center text-indigo-600 relative">
                <div class="rounded-full h-12 w-12 flex items-center justify-center bg-indigo-600 text-white font-bold">
                    2
                </div>
                <div class="absolute top-0 -ml-10 text-center mt-16 w-32 text-xs font-medium uppercase text-indigo-600">
                    Pilih Menu
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Menu List -->
        <div class="lg:col-span-2">
            <!-- Info Meja & Pelanggan -->
            <div class="bg-white rounded-lg shadow-md p-4 mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        @if($request->order_type === 'take_away')
                            <h3 class="text-lg font-semibold">🥡 Take Away</h3>
                        @else
                            <h3 class="text-lg font-semibold">🍽️ Meja {{ $table->table_number }}</h3>
                        @endif
                        <p class="text-sm text-gray-600">
                            {{ $request->customer_count }} Tamu
                            @if($request->customer_name) - {{ $request->customer_name }} @endif
                        </p>
                    </div>
                    @if($request->order_type === 'dine_in' && $table)
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                            {{ $table->location }}
                        </span>
                    @else
                        <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full text-sm font-medium">
                            Dibungkus
                        </span>
                    @endif
                </div>
            </div>

            <!-- Category Tabs -->
            <div class="bg-white rounded-lg shadow-md">
                @if(isset($categories) && $categories->count() > 0)
                    <div class="border-b">
                        <nav class="flex overflow-x-auto">
                            @foreach($categories as $index => $category)
                                <button type="button"
                                    onclick="showCategory('category-{{ $category->id }}')"
                                    class="category-tab px-6 py-3 text-sm font-medium whitespace-nowrap {{ $index === 0 ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-500 hover:text-gray-700' }}"
                                    data-category="category-{{ $category->id }}">
                                    {{ $category->icon ?? '📋' }} {{ $category->name }}
                                </button>
                            @endforeach
                        </nav>
                    </div>

                    <div class="p-4">
                        @foreach($categories as $index => $category)
                            <div id="category-{{ $category->id }}" class="category-content {{ $index !== 0 ? 'hidden' : '' }}">
                                @if($category->menus->isEmpty())
                                    <p class="text-center text-gray-500 py-8">Tidak ada menu tersedia</p>
                                @else
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach($category->menus as $menu)
                                            @if($menu->is_available)
                                                <div class="border rounded-lg p-4 hover:shadow-md transition cursor-pointer menu-item"
                                                    data-menu-id="{{ $menu->id }}"
                                                    data-menu-name="{{ $menu->name }}"
                                                    data-menu-price="{{ $menu->price }}"
                                                    data-menu-image="{{ $menu->image ? asset('storage/' . $menu->image) : asset('images/no-image.png') }}">
                                                    <div class="flex gap-4 pointer-events-none">
                                                        <div class="w-20 h-20 flex-shrink-0">
                                                            @if($menu->image)
                                                                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover rounded">
                                                            @else
                                                                <div class="w-full h-full bg-gray-200 rounded flex items-center justify-center">
                                                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                                    </svg>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="flex-1">
                                                            <h4 class="font-semibold text-gray-900">{{ $menu->name }}</h4>
                                                            <p class="text-sm text-gray-600 line-clamp-2">{{ $menu->description }}</p>
                                                            <div class="mt-2 flex items-center justify-between">
                                                                <span class="text-indigo-600 font-bold">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                                                @if($menu->is_recommended)
                                                                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">⭐ Rekomendasi</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center text-gray-500">
                        <p>Tidak ada kategori menu yang tersedia.</p>
                        <p class="text-sm mt-2">Silakan hubungi administrator.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Cart -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md sticky top-4">
                <div class="p-4 border-b">
                    <h3 class="text-lg font-semibold">Keranjang Pesanan</h3>
                    <p class="text-sm text-gray-600" id="cart-count">0 Item</p>
                </div>

                <div id="cart-items" class="p-4 max-h-96 overflow-y-auto">
                    <div id="empty-cart" class="text-center py-8 text-gray-500">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-sm">Keranjang masih kosong</p>
                    </div>
                </div>

                <div class="p-4 border-t">
                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium" id="subtotal">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">PPN (0%)</span>
                            <span class="font-medium" id="tax">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold border-t pt-2">
                            <span>Total</span>
                            <span class="text-indigo-600" id="total">Rp 0</span>
                        </div>
                    </div>

                    <form id="order-form" action="{{ route('kasir.orders.store') }}" method="POST">
                        @csrf
                        {{-- Hidden inputs untuk order data --}}
                        <input type="hidden" name="order_type" value="{{ $request->order_type }}">
                        @if($request->order_type === 'dine_in' && $table)
                            <input type="hidden" name="table_id" value="{{ $table->id }}">
                        @endif
                        <input type="hidden" name="customer_name" value="{{ $request->customer_name }}">
                        <input type="hidden" name="customer_count" value="{{ $request->customer_count }}">
                        <div id="cart-items-input"></div>

                        <textarea name="notes" rows="2" class="w-full px-3 py-2 border rounded-lg text-sm mb-3" placeholder="Catatan pesanan (opsional)"></textarea>

                        <!-- Checkbox Langsung Bayar -->
                        <label class="flex items-center mb-3 cursor-pointer">
                            <input type="checkbox" name="pay_now" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Langsung proses pembayaran</span>
                        </label>

                        <button type="submit" id="submit-btn" disabled
                            class="w-full bg-indigo-600 text-white py-3 rounded-lg font-medium hover:bg-indigo-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition">
                            Buat Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="/js/selectMenuCashier.js"></script>
@endpush
