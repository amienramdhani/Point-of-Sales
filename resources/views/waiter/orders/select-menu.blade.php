@extends('layouts.app-dashboard')

@section('title', 'Pilih Menu')
@section('page-title', 'Pilih Menu Pesanan')

@section('sidebar')
    <x-sidebar.waiter-sidebar />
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
                    Pilih Meja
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
            <div class="bg-white rounded-lg shadow-md p-4 mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">Meja {{ $table->table_number }}</h3>
                        <p class="text-sm text-gray-600">{{ $request->customer_count }} Tamu @if($request->customer_name) - {{ $request->customer_name }} @endif</p>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                        {{ $table->location }}
                    </span>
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
                                                <div class="border rounded-lg p-4 hover:shadow-md transition cursor-pointer"
                                                    onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }}, '{{ $menu->image_url ?? asset('images/no-image.png') }}')">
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
                            <span class="text-gray-600">PPN (10%)</span>
                            <span class="font-medium" id="tax">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold border-t pt-2">
                            <span>Total</span>
                            <span class="text-indigo-600" id="total">Rp 0</span>
                        </div>
                    </div>

                    <form id="order-form" action="{{ route('waiter.orders.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="table_id" value="{{ $table->id }}">
                        <input type="hidden" name="customer_name" value="{{ $request->customer_name }}">
                        <input type="hidden" name="customer_count" value="{{ $request->customer_count }}">
                        <div id="cart-items-input"></div>

                        <textarea name="notes" rows="2" class="w-full px-3 py-2 border rounded-lg text-sm mb-3" placeholder="Catatan pesanan (opsional)"></textarea>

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
<script>
let cart = [];

// Update cart display on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded, initializing cart...');
    updateCart();
});

function showCategory(categoryId) {
    console.log('Switching to category:', categoryId);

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
    } else {
        console.error('Category element not found:', categoryId);
    }

    // Add active state to clicked tab
    const activeTab = document.querySelector(`[data-category="${categoryId}"]`);
    if (activeTab) {
        activeTab.classList.add('border-b-2', 'border-indigo-600', 'text-indigo-600');
        activeTab.classList.remove('text-gray-500');
    }
}

function addToCart(menuId, menuName, price, image) {
    console.log('Adding to cart:', { menuId, menuName, price, image });

    const existingItem = cart.find(item => item.menuId === menuId);

    if (existingItem) {
        existingItem.quantity++;
        console.log('Item quantity increased:', existingItem);
    } else {
        const newItem = {
            menuId: menuId,
            menuName: menuName,
            price: price,
            image: image,
            quantity: 1,
            notes: ''
        };
        cart.push(newItem);
        console.log('New item added:', newItem);
    }

    updateCart();

    // Visual feedback
    showToast('✓ ' + menuName + ' ditambahkan ke keranjang');
}

function removeFromCart(menuId) {
    console.log('Removing from cart:', menuId);
    cart = cart.filter(item => item.menuId !== menuId);
    updateCart();
}

function updateQuantity(menuId, change) {
    console.log('Updating quantity:', { menuId, change });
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
        console.log('Notes updated for item:', menuId);
    }
}

function updateCart() {
    console.log('Updating cart display, current cart:', cart);

    const cartItemsDiv = document.getElementById('cart-items');
    const emptyCart = document.getElementById('empty-cart');
    const cartCount = document.getElementById('cart-count');
    const submitBtn = document.getElementById('submit-btn');
    const cartItemsInput = document.getElementById('cart-items-input');

    if (cart.length === 0) {
        cartItemsDiv.innerHTML = '';
        if (emptyCart) emptyCart.classList.remove('hidden');
        if (cartCount) cartCount.textContent = '0 Item';
        if (submitBtn) submitBtn.disabled = true;
        if (cartItemsInput) cartItemsInput.innerHTML = '';
        updateTotals();
        return;
    }

    if (emptyCart) emptyCart.classList.add('hidden');
    if (submitBtn) submitBtn.disabled = false;

    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    if (cartCount) cartCount.textContent = `${totalItems} Item${totalItems > 1 ? 's' : ''}`;

    let html = '<div class="space-y-3">';
    let inputHtml = '';

    cart.forEach((item, index) => {
        const subtotal = item.price * item.quantity;

        html += `
            <div class="border rounded-lg p-3">
                <div class="flex gap-3 mb-2">
                    <img src="${item.image}" alt="${escapeHtml(item.menuName)}" class="w-12 h-12 object-cover rounded" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2248%22 height=%2248%22%3E%3Crect fill=%22%23e5e7eb%22 width=%2248%22 height=%2248%22/%3E%3C/svg%3E'">
                    <div class="flex-1">
                        <h4 class="font-medium text-sm">${escapeHtml(item.menuName)}</h4>
                        <p class="text-indigo-600 text-sm font-bold">Rp ${formatNumber(item.price)}</p>
                    </div>
                    <button type="button" onclick="removeFromCart(${item.menuId})" class="text-red-500 hover:text-red-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center border rounded">
                        <button type="button" onclick="updateQuantity(${item.menuId}, -1)" class="px-2 py-1 hover:bg-gray-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                            </svg>
                        </button>
                        <span class="px-3 py-1 text-sm font-medium">${item.quantity}</span>
                        <button type="button" onclick="updateQuantity(${item.menuId}, 1)" class="px-2 py-1 hover:bg-gray-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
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
    // const tax = subtotal * 0.1;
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
    // Create toast element
    const toast = document.createElement('div');
    toast.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-opacity duration-300';
    toast.textContent = message;
    document.body.appendChild(toast);

    // Remove after 2 seconds
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 2000);
}

// Add error handling for clicks
window.addEventListener('error', function(e) {
    console.error('JavaScript error:', e.error);
});
</script>
@endpush
