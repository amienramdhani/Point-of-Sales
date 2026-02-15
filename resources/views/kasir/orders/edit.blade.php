@extends('layouts.app-dashboard')

@section('title', 'Edit Pesanan')
@section('page-title', 'Edit Pesanan #' . $order->order_number)

@section('sidebar')
    <x-sidebar.kasir-sidebar />
@endsection

@section('content')
    <div class="mb-6">
        <a href="{{ route('kasir.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-900 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Detail Pesanan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Menu List -->
        <div class="lg:col-span-2">
            <!-- Info Order -->
            <div class="bg-white rounded-lg shadow-md p-4 mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        @if($order->order_type === 'take_away')
                            <h3 class="text-lg font-semibold">🥡 Take Away - {{ $order->order_number }}</h3>
                        @else
                            <h3 class="text-lg font-semibold">🍽️ Meja {{ $order->table->table_number }} - {{ $order->order_number }}</h3>
                        @endif
                        <p class="text-sm text-gray-600">
                            {{ $order->customer_count }} Tamu
                            @if($order->customer_name) - {{ $order->customer_name }} @endif
                        </p>
                    </div>
                    <div class="flex gap-2">
                        {!! $order->status_badge !!}
                        {!! $order->payment_status_badge !!}
                    </div>
                </div>
            </div>

            <!-- Update Customer Info -->
            <div class="bg-white rounded-lg shadow-md p-4 mb-4">
                <h3 class="text-lg font-semibold mb-4">Informasi Pelanggan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Pelanggan <span class="text-gray-400">(Opsional)</span>
                        </label>
                        <input type="text" id="customer_name" value="{{ $order->customer_name }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                            placeholder="Nama pelanggan">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jumlah Tamu <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="customer_count" value="{{ $order->customer_count }}" min="1" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                            placeholder="Jumlah tamu">
                    </div>
                </div>
            </div>

            <!-- Category Tabs -->
            <div class="bg-white rounded-lg shadow-md">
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
                                                data-menu-image="{{ $menu->image ? asset('storage/' . $menu->image) : '' }}">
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
                                                        <div class="mt-2">
                                                            <span class="text-indigo-600 font-bold">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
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
                        <p class="text-sm">Keranjang kosong</p>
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

                    <form id="order-form" action="{{ route('kasir.orders.update', $order) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div id="cart-items-input"></div>
                        <input type="hidden" name="customer_name" id="form-customer-name" value="{{ $order->customer_name }}">
                        <input type="hidden" name="customer_count" id="form-customer-count" value="{{ $order->customer_count }}">

                        <textarea name="notes" rows="2" class="w-full px-3 py-2 border rounded-lg text-sm mb-3" placeholder="Catatan pesanan (opsional)">{{ $order->notes }}</textarea>

                        <button type="submit" id="submit-btn" disabled
                            class="w-full bg-indigo-600 text-white py-3 rounded-lg font-medium hover:bg-indigo-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let cart = [];

// Load existing order items
document.addEventListener('DOMContentLoaded', function() {
    // PERBAIKAN: Load existing items dengan cara yang aman
    const existingItems = {!! json_encode($order->items->map(function($item) {
        return [
            'menuId' => $item->menu_id,
            'menuName' => $item->menu->name,
            'price' => (float) $item->price,
            'image' => $item->menu->image ? asset('storage/' . $item->menu->image) : '',
            'quantity' => $item->quantity,
            'notes' => $item->notes ?? ''
        ];
    })->values()) !!};

    cart = existingItems;
    console.log('Page loaded, cart:', cart);

    // Event delegation untuk klik menu
    document.addEventListener('click', function(e) {
        const menuItem = e.target.closest('.menu-item');
        if (menuItem) {
            e.preventDefault();
            e.stopPropagation();

            const menu = {
                id: parseInt(menuItem.dataset.menuId),
                name: menuItem.dataset.menuName,
                price: parseFloat(menuItem.dataset.menuPrice),
                image: menuItem.dataset.menuImage || ''
            };

            addToCart(menu);
        }
    });

    // Update form inputs when customer info changes
    const customerNameInput = document.getElementById('customer_name');
    const customerCountInput = document.getElementById('customer_count');

    if (customerNameInput) {
        customerNameInput.addEventListener('input', function() {
            document.getElementById('form-customer-name').value = this.value;
        });
    }

    if (customerCountInput) {
        customerCountInput.addEventListener('input', function() {
            document.getElementById('form-customer-count').value = this.value;
        });
    }

    updateCart();
});

function showCategory(categoryId) {
    document.querySelectorAll('.category-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.category-tab').forEach(el => {
        el.classList.remove('border-b-2', 'border-indigo-600', 'text-indigo-600');
        el.classList.add('text-gray-500');
    });

    const categoryEl = document.getElementById(categoryId);
    if (categoryEl) {
        categoryEl.classList.remove('hidden');
    }

    const activeTab = document.querySelector(`[data-category="${categoryId}"]`);
    if (activeTab) {
        activeTab.classList.add('border-b-2', 'border-indigo-600', 'text-indigo-600');
        activeTab.classList.remove('text-gray-500');
    }
}

function addToCart(menu) {
    console.log('Adding to cart:', menu);

    const existingItem = cart.find(item => item.menuId === menu.id);

    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({
            menuId: menu.id,
            menuName: menu.name,
            price: menu.price,
            image: menu.image,
            quantity: 1,
            notes: ''
        });
    }

    updateCart();
    showToast('✓ ' + menu.name + ' ditambahkan');
}

function removeFromCart(menuId) {
    cart = cart.filter(item => item.menuId !== menuId);
    updateCart();
    showToast('Item dihapus dari keranjang');
}

function updateQuantity(menuId, change) {
    const item = cart.find(item => item.menuId === menuId);
    if (item) {
        item.quantity += change;
        if (item.quantity <= 0) {
            removeFromCart(menuId);
        } else {
            updateCart();
        }
    }
}

function updateNotes(menuId, notes) {
    const item = cart.find(item => item.menuId === menuId);
    if (item) {
        item.notes = notes;
    }
}

function updateCart() {
    const cartItemsDiv = document.getElementById('cart-items');
    const cartCount = document.getElementById('cart-count');
    const submitBtn = document.getElementById('submit-btn');
    const cartItemsInput = document.getElementById('cart-items-input');

    if (cart.length === 0) {
        if (cartItemsDiv) {
            cartItemsDiv.innerHTML = `
                <div id="empty-cart" class="text-center py-8 text-gray-500">
                    <p class="text-sm">Keranjang kosong</p>
                </div>
            `;
        }
        if (cartCount) cartCount.textContent = '0 Item';
        if (submitBtn) submitBtn.disabled = true;
        if (cartItemsInput) cartItemsInput.innerHTML = '';
        updateTotals();
        return;
    }

    if (submitBtn) submitBtn.disabled = false;

    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    if (cartCount) cartCount.textContent = `${totalItems} Item${totalItems > 1 ? 's' : ''}`;

    let html = '<div class="space-y-3">';
    let inputHtml = '';

    cart.forEach((item, index) => {
        const subtotal = item.price * item.quantity;

        let imageHtml = item.image && item.image !== ''
            ? `<img src="${item.image}" alt="${escapeHtml(item.menuName)}" class="w-12 h-12 object-cover rounded" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2248%22 height=%2248%22%3E%3Crect fill=%22%23e5e7eb%22 width=%2248%22 height=%2248%22/%3E%3C/svg%3E'">`
            : `<div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>`;

        html += `
            <div class="border rounded-lg p-3">
                <div class="flex gap-3 mb-2">
                    ${imageHtml}
                    <div class="flex-1">
                        <div class="flex justify-between">
                            <h4 class="font-medium text-sm">${escapeHtml(item.menuName)}</h4>
                            <button type="button" onclick="removeFromCart(${item.menuId})" class="text-red-500 hover:text-red-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        <p class="text-indigo-600 text-xs font-bold">Rp ${formatNumber(item.price)}</p>
                    </div>
                </div>
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center border rounded">
                        <button type="button" onclick="updateQuantity(${item.menuId}, -1)" class="px-2 py-1 hover:bg-gray-100">-</button>
                        <span class="px-3 py-1 text-sm font-medium">${item.quantity}</span>
                        <button type="button" onclick="updateQuantity(${item.menuId}, 1)" class="px-2 py-1 hover:bg-gray-100">+</button>
                    </div>
                    <span class="text-sm font-bold">Rp ${formatNumber(subtotal)}</span>
                </div>
                <input type="text" placeholder="Catatan (opsional)" value="${escapeHtml(item.notes)}"
                    onchange="updateNotes(${item.menuId}, this.value)"
                    class="w-full px-2 py-1 text-xs border rounded" />
            </div>
        `;

        inputHtml += `
            <input type="hidden" name="items[${index}][menu_id]" value="${item.menuId}">
            <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
            <input type="hidden" name="items[${index}][notes]" value="${escapeHtml(item.notes)}">
        `;
    });

    html += '</div>';

    if (cartItemsDiv) cartItemsDiv.innerHTML = html;
    if (cartItemsInput) cartItemsInput.innerHTML = inputHtml;

    updateTotals();
}

function updateTotals() {
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const tax = subtotal * 0;
    const total = subtotal + tax;

    const subtotalEl = document.getElementById('subtotal');
    const taxEl = document.getElementById('tax');
    const totalEl = document.getElementById('total');

    if (subtotalEl) subtotalEl.textContent = 'Rp ' + formatNumber(subtotal);
    if (taxEl) taxEl.textContent = 'Rp ' + formatNumber(tax);
    if (totalEl) totalEl.textContent = 'Rp ' + formatNumber(total);
}

function formatNumber(num) {
    return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function escapeHtml(text) {
    if (!text) return '';
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}

function showToast(message) {
    const existingToast = document.querySelector('.toast-notification');
    if (existingToast) {
        existingToast.remove();
    }

    const toast = document.createElement('div');
    toast.className = 'toast-notification fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-opacity';
    toast.textContent = message;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 2000);
}
</script>
@endpush
