let cart = [];

// Event delegation untuk klik menu
document.addEventListener("DOMContentLoaded", function () {
    console.log("Page loaded, initializing cart...");

    document.addEventListener("click", function (e) {
        const menuItem = e.target.closest(".menu-item");
        if (menuItem) {
            e.preventDefault();
            e.stopPropagation();

            const menu = {
                id: parseInt(menuItem.dataset.menuId),
                name: menuItem.dataset.menuName,
                price: parseFloat(menuItem.dataset.menuPrice),
                image: menuItem.dataset.menuImage || "",
            };

            console.log("Menu clicked:", menu);
            addToCart(menu);
        }
    });

    updateCart();
});

function showCategory(categoryId) {
    console.log("Switching to category:", categoryId);

    document.querySelectorAll(".category-content").forEach((el) => {
        el.classList.add("hidden");
    });

    document.querySelectorAll(".category-tab").forEach((el) => {
        el.classList.remove(
            "border-b-2",
            "border-indigo-600",
            "text-indigo-600",
        );
        el.classList.add("text-gray-500");
    });

    const categoryEl = document.getElementById(categoryId);
    if (categoryEl) {
        categoryEl.classList.remove("hidden");
    }

    const activeTab = document.querySelector(`[data-category="${categoryId}"]`);
    if (activeTab) {
        activeTab.classList.add(
            "border-b-2",
            "border-indigo-600",
            "text-indigo-600",
        );
        activeTab.classList.remove("text-gray-500");
    }
}

function addToCart(menu) {
    console.log("Adding to cart:", menu);

    const existingItem = cart.find((item) => item.menuId === menu.id);

    if (existingItem) {
        existingItem.quantity++;
        console.log("Item quantity increased:", existingItem);
    } else {
        const newItem = {
            menuId: menu.id,
            menuName: menu.name,
            price: menu.price,
            image: menu.image,
            quantity: 1,
            notes: "",
        };
        cart.push(newItem);
        console.log("New item added:", newItem);
    }

    updateCart();
    showToast("✓ " + menu.name + " ditambahkan ke keranjang");
}

function removeFromCart(menuId) {
    console.log("Removing from cart:", menuId);
    cart = cart.filter((item) => item.menuId !== menuId);
    updateCart();
}

function updateQuantity(menuId, change) {
    console.log("Updating quantity:", { menuId, change });
    const item = cart.find((item) => item.menuId === menuId);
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
    const item = cart.find((item) => item.menuId === menuId);
    if (item) {
        item.notes = notes;
        console.log("Notes updated for item:", menuId);
    }
}

function updateCart() {
    console.log("Updating cart display, current cart:", cart);

    const cartItemsDiv = document.getElementById("cart-items");
    const cartCount = document.getElementById("cart-count");
    const submitBtn = document.getElementById("submit-btn");
    const cartItemsInput = document.getElementById("cart-items-input");

    if (cart.length === 0) {
        cartItemsDiv.innerHTML = `
            <div id="empty-cart" class="text-center py-8 text-gray-500">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <p class="text-sm">Keranjang masih kosong</p>
            </div>
        `;
        if (cartCount) cartCount.textContent = "0 Item";
        if (submitBtn) submitBtn.disabled = true;
        if (cartItemsInput) cartItemsInput.innerHTML = "";
        updateTotals();
        return;
    }

    if (submitBtn) submitBtn.disabled = false;

    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    if (cartCount)
        cartCount.textContent = `${totalItems} Item${totalItems > 1 ? "s" : ""}`;

    let html = '<div class="space-y-3">';
    let inputHtml = "";

    cart.forEach((item, index) => {
        const subtotal = item.price * item.quantity;

        let imageHtml = "";
        if (item.image && item.image !== "") {
            imageHtml = `<img src="${item.image}" alt="${escapeHtml(item.menuName)}" class="w-12 h-12 object-cover rounded" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2248%22 height=%2248%22%3E%3Crect fill=%22%23e5e7eb%22 width=%2248%22 height=%2248%22/%3E%3C/svg%3E'">`;
        } else {
            imageHtml = `
                <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            `;
        }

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

    html += "</div>";

    if (cartItemsDiv) cartItemsDiv.innerHTML = html;
    if (cartItemsInput) cartItemsInput.innerHTML = inputHtml;

    updateTotals();
}

function updateTotals() {
    const subtotal = cart.reduce(
        (sum, item) => sum + item.price * item.quantity,
        0,
    );
    // const tax = subtotal * 0.1;
    const tax = subtotal * 0;
    const total = subtotal + tax;

    const subtotalEl = document.getElementById("subtotal");
    const taxEl = document.getElementById("tax");
    const totalEl = document.getElementById("total");

    if (subtotalEl) subtotalEl.textContent = "Rp " + formatNumber(subtotal);
    if (taxEl) taxEl.textContent = "Rp " + formatNumber(tax);
    if (totalEl) totalEl.textContent = "Rp " + formatNumber(total);
}

function formatNumber(num) {
    return Math.round(num)
        .toString()
        .replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function escapeHtml(text) {
    if (!text) return "";
    const map = {
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;",
    };
    return String(text).replace(/[&<>"']/g, (m) => map[m]);
}

function showToast(message) {
    const existingToast = document.querySelector(".toast-notification");
    if (existingToast) {
        existingToast.remove();
    }

    const toast = document.createElement("div");
    toast.className =
        "toast-notification fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-opacity duration-300";
    toast.textContent = message;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = "0";
        setTimeout(() => toast.remove(), 300);
    }, 2000);
}
