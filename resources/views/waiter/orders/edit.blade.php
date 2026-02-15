@extends('layouts.app-dashboard')

@section('title', 'Edit Pesanan')
@section('page-title', 'Edit Pesanan #' . $order->order_number)

@section('sidebar')
    <x-sidebar.waiter-sidebar />
@endsection


@section('content')
    <div class="mb-6">
        <a href="{{ route('waiter.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-900 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Detail Pesanan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Menu List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-4 mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $order->order_number }}</h3>
                        <p class="text-sm text-gray-600">Meja {{ $order->table->table_number }} - {{ $order->customer_count }} Tamu</p>
                    </div>
                    @php
                        $statusColor = $order->status_label['color'];
                        $statusText = $order->status_label['text'];
                    @endphp
                    <span class="px-3 py-1 text-sm font-medium rounded-full
                        bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800">
                        {{ $statusText }}
                    </span>
                </div>
            </div>

            <!-- Category Tabs -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="border-b">
                    <nav class="flex overflow-x-auto">
                        @foreach($categories as $index => $category)
                            <button type="button"
                                onclick="window.orderApp && window.orderApp.showCategory('category-{{ $category->id }}')"
                                class="category-tab px-6 py-3 text-sm font-medium whitespace-nowrap {{ $index === 0 ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-500 hover:text-gray-700' }}"
                                data-category="category-{{ $category->id }}">
                                {{ $category->icon }} {{ $category->name }}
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
                                        <div class="border rounded-lg p-4 hover:shadow-md transition cursor-pointer menu-item"
                                            data-menu-id="{{ $menu->id }}"
                                            data-menu-name="{{ $menu->name }}"
                                            data-menu-price="{{ $menu->price }}"
                                            data-menu-image="{{ $menu->image_url }}">
                                            <div class="flex gap-4">
                                                <div class="w-20 h-20 flex-shrink-0">
                                                    @if($menu->image)
                                                        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="w-full h-full object-cover rounded">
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
                                                        <span class="text-indigo-600 font-bold">{{ $menu->formatted_price }}</span>
                                                        @if($menu->is_recommended)
                                                            <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">⭐ Rekomendasi</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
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

                    <form id="order-form" action="{{ route('waiter.orders.update', $order) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="customer_name" value="{{ $order->customer_name }}">
                        <input type="hidden" name="customer_count" value="{{ $order->customer_count }}">
                        <div id="cart-items-input"></div>

                        <textarea name="notes" rows="2" class="w-full px-3 py-2 border rounded-lg text-sm mb-3" placeholder="Catatan pesanan (opsional)">{{ $order->notes }}</textarea>

                        <div class="flex gap-2">
                            <a href="{{ route('waiter.orders.show', $order) }}"
                                class="flex-1 bg-gray-300 text-gray-700 py-3 rounded-lg font-medium hover:bg-gray-400 text-center">
                                Batal
                            </a>
                            <button type="submit" id="submit-btn" disabled
                                class="flex-1 bg-indigo-600 text-white py-3 rounded-lg font-medium hover:bg-indigo-700 disabled:bg-gray-300 disabled:cursor-not-allowed">
                                Update Pesanan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function() {
    'use strict';

    // Order Management App
    const OrderApp = {
        cart: [],
        elements: {},

        init: function() {
            console.log('Initializing OrderApp...');

            // Get all required elements
            this.elements = {
                cartItemsDiv: document.getElementById('cart-items'),
                emptyCart: document.getElementById('empty-cart'),
                cartCount: document.getElementById('cart-count'),
                submitBtn: document.getElementById('submit-btn'),
                cartItemsInput: document.getElementById('cart-items-input'),
                subtotal: document.getElementById('subtotal'),
                tax: document.getElementById('tax'),
                total: document.getElementById('total')
            };

            // Validate elements
            for (let key in this.elements) {
                if (!this.elements[key]) {
                    console.error('Element not found:', key);
                    return;
                }
            }

            // Load existing items
            this.loadExistingItems();

            // Setup event listeners
            this.setupEventListeners();

            // Initial render
            this.updateCart();

            console.log('OrderApp initialized with', this.cart.length, 'items');
        },

        loadExistingItems: function() {
            @foreach($order->items as $item)
                this.cart.push({
                    menuId: {{ $item->menu_id }},
                    menuName: {!! json_encode($item->menu->name) !!},
                    price: {{ $item->price }},
                    image: "{{ $item->menu->image_url }}",
                    quantity: {{ $item->quantity }},
                    notes: {!! json_encode($item->notes ?? '') !!}
                });
            @endforeach
        },

        setupEventListeners: function() {
            const self = this;

            // Event delegation for menu items
            document.addEventListener('click', function(e) {
                const menuItem = e.target.closest('.menu-item');
                if (menuItem) {
                    const menuId = parseInt(menuItem.dataset.menuId);
                    const menuName = menuItem.dataset.menuName;
                    const price = parseFloat(menuItem.dataset.menuPrice);
                    const image = menuItem.dataset.menuImage;

                    self.addToCart(menuId, menuName, price, image);
                }
            });

            // Event delegation for cart actions (handled dynamically in updateCart)
        },

        showCategory: function(categoryId) {
            // Hide all categories
            document.querySelectorAll('.category-content').forEach(el => {
                el.classList.add('hidden');
            });

            // Remove active state from all tabs
            document.querySelectorAll('.category-tab').forEach(el => {
                el.classList.remove('border-b-2', 'border-indigo-600', 'text-indigo-600');
                el.classList.add('text-gray-500');
            });

            // Show selected category
            const categoryEl = document.getElementById(categoryId);
            if (categoryEl) {
                categoryEl.classList.remove('hidden');
            }

            // Add active state to clicked tab
            const activeTab = document.querySelector(`[data-category="${categoryId}"]`);
            if (activeTab) {
                activeTab.classList.add('border-b-2', 'border-indigo-600', 'text-indigo-600');
                activeTab.classList.remove('text-gray-500');
            }
        },

        addToCart: function(menuId, menuName, price, image) {
            console.log('Adding to cart:', menuId, menuName, price);

            const existingItem = this.cart.find(item => item.menuId === menuId);

            if (existingItem) {
                existingItem.quantity++;
                console.log('Item exists, increased quantity to:', existingItem.quantity);
            } else {
                this.cart.push({
                    menuId: menuId,
                    menuName: menuName,
                    price: price,
                    image: image,
                    quantity: 1,
                    notes: ''
                });
                console.log('New item added to cart');
            }

            this.updateCart();
        },

        removeFromCart: function(menuId) {
            console.log('Removing from cart:', menuId);
            this.cart = this.cart.filter(item => item.menuId !== menuId);
            this.updateCart();
        },

        updateQuantity: function(menuId, change) {
            console.log('Updating quantity for:', menuId, 'change:', change);
            const item = this.cart.find(item => item.menuId === menuId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    this.removeFromCart(menuId);
                } else {
                    this.updateCart();
                }
            }
        },

        updateNotes: function(menuId, notes) {
            const item = this.cart.find(item => item.menuId === menuId);
            if (item) {
                item.notes = notes;
                console.log('Notes updated for item:', menuId);
            }
        },

        updateCart: function() {
            console.log('Updating cart display, items:', this.cart.length);

            if (this.cart.length === 0) {
                this.elements.emptyCart.classList.remove('hidden');
                this.elements.cartCount.textContent = '0 Item';
                this.elements.submitBtn.disabled = true;
                this.elements.cartItemsInput.innerHTML = '';
                this.updateTotals();
                console.log('Cart is empty');
                return;
            }

            this.elements.emptyCart.classList.add('hidden');
            this.elements.submitBtn.disabled = false;

            const totalItems = this.cart.reduce((sum, item) => sum + item.quantity, 0);
            this.elements.cartCount.textContent = `${totalItems} Item${totalItems > 1 ? 's' : ''}`;

            let html = '<div class="space-y-3">';
            let inputHtml = '';
            const self = this;

            this.cart.forEach((item, index) => {
                const subtotal = item.price * item.quantity;
                const escapedName = this.escapeHtml(item.menuName);
                const escapedNotes = this.escapeHtml(item.notes || '');

                html += `
                    <div class="border rounded-lg p-3">
                        <div class="flex gap-3 mb-2">
                            <img src="${this.escapeHtml(item.image)}" alt="${escapedName}" class="w-12 h-12 object-cover rounded">
                            <div class="flex-1">
                                <h4 class="font-medium text-sm">${escapedName}</h4>
                                <p class="text-indigo-600 text-sm font-bold">Rp ${this.formatNumber(item.price)}</p>
                            </div>
                            <button type="button" onclick="window.orderApp.removeFromCart(${item.menuId})" class="text-red-500 hover:text-red-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center border rounded">
                                <button type="button" onclick="window.orderApp.updateQuantity(${item.menuId}, -1)" class="px-2 py-1 hover:bg-gray-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                    </svg>
                                </button>
                                <span class="px-3 py-1 text-sm font-medium">${item.quantity}</span>
                                <button type="button" onclick="window.orderApp.updateQuantity(${item.menuId}, 1)" class="px-2 py-1 hover:bg-gray-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </button>
                            </div>
                            <span class="text-sm font-bold">Rp ${this.formatNumber(subtotal)}</span>
                        </div>
                        <input type="text" placeholder="Catatan (opsional)" value="${escapedNotes}"
                            onchange="window.orderApp.updateNotes(${item.menuId}, this.value)"
                            class="w-full mt-2 px-2 py-1 text-xs border rounded" />
                    </div>
                `;

                inputHtml += `
                    <input type="hidden" name="items[${index}][menu_id]" value="${item.menuId}">
                    <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
                    <input type="hidden" name="items[${index}][notes]" value="${escapedNotes}">
                `;
            });

            html += '</div>';

            this.elements.cartItemsDiv.innerHTML = html;
            this.elements.cartItemsInput.innerHTML = inputHtml;

            this.updateTotals();
            console.log('Cart updated successfully');
        },

        updateTotals: function() {
            const subtotal = this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = subtotal * 0;
            const total = subtotal + tax;

            this.elements.subtotal.textContent = 'Rp ' + this.formatNumber(subtotal);
            this.elements.tax.textContent = 'Rp ' + this.formatNumber(tax);
            this.elements.total.textContent = 'Rp ' + this.formatNumber(total);
        },

        formatNumber: function(num) {
            return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        },

        escapeHtml: function(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    };

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            OrderApp.init();
            window.orderApp = OrderApp;
        });
    } else {
        OrderApp.init();
        window.orderApp = OrderApp;
    }
})();
</script>
@endpush
