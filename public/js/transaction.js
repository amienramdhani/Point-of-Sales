const subtotal = parseFloat(document.getElementById("subtotal").value);
const tax = parseFloat(document.getElementById("tax").value);

function getDiscountAmount() {
    const discountType = document.getElementById("discount_type").value;
    const discountValue =
        parseFloat(document.getElementById("discount").value) || 0;

    if (discountType === "percentage") {
        return (subtotal * discountValue) / 100;
    } else {
        return discountValue;
    }
}

function calculateTotal() {
    const discountType = document.getElementById("discount_type").value;
    const discountValue =
        parseFloat(document.getElementById("discount").value) || 0;
    const serviceCharge =
        parseFloat(document.getElementById("service_charge").value) || 0;

    // Calculate discount amount
    const discountAmount = getDiscountAmount();

    if (discountType === "percentage") {
        document.getElementById("discount_display").textContent =
            discountValue + "% (Rp " + formatNumber(discountAmount) + ")";
    } else {
        document.getElementById("discount_display").textContent =
            "Rp " + formatNumber(discountAmount);
    }

    const total = subtotal + tax + serviceCharge - discountAmount;

    document.getElementById("displayDiscount").textContent =
        "Rp " + formatNumber(discountAmount);
    document.getElementById("displayServiceCharge").textContent =
        "Rp " + formatNumber(serviceCharge);
    document.getElementById("displayTotal").textContent =
        "Rp " + formatNumber(total);

    // Update paid amount for non-cash methods
    const paymentMethod = document.getElementById("payment_method").value;
    if (paymentMethod !== "cash") {
        document.getElementById("paid_amount").value = total;
    }

    calculateChange();
}

function calculateChange() {
    const discountAmount = getDiscountAmount(); // PERBAIKAN: Gunakan fungsi helper
    const serviceCharge =
        parseFloat(document.getElementById("service_charge").value) || 0;
    const total = subtotal + tax + serviceCharge - discountAmount;
    const paidAmount =
        parseFloat(document.getElementById("paid_amount").value) || 0;
    const change = paidAmount - total;

    const changeDiv = document.getElementById("changeDiv");
    const displayChange = document.getElementById("displayChange");

    if (change < 0) {
        changeDiv.className =
            "mb-4 p-4 bg-red-50 border-2 border-red-200 rounded-lg";
        displayChange.className = "text-2xl font-bold text-red-600";
        displayChange.textContent =
            "Kurang Rp " + formatNumber(Math.abs(change));
    } else {
        changeDiv.className =
            "mb-4 p-4 bg-green-50 border-2 border-green-200 rounded-lg";
        displayChange.className = "text-2xl font-bold text-green-600";
        displayChange.textContent = "Rp " + formatNumber(change);
    }
}

function handlePaymentMethod() {
    const paymentMethod = document.getElementById("payment_method").value;
    const paidAmountDiv = document.getElementById("paidAmountDiv");
    const paidAmountInput = document.getElementById("paid_amount");
    const changeDiv = document.getElementById("changeDiv");
    const qrisDiv = document.getElementById("qrisDiv");
    const transferDiv = document.getElementById("transferDiv");

    // Hide all payment-specific divs
    qrisDiv.classList.add("hidden");
    transferDiv.classList.add("hidden");

    // Calculate total dengan discount amount yang benar
    const discountAmount = getDiscountAmount();
    const serviceCharge =
        parseFloat(document.getElementById("service_charge").value) || 0;
    const total = subtotal + tax + serviceCharge - discountAmount;

    if (paymentMethod === "cash") {
        paidAmountDiv.style.display = "block";
        changeDiv.style.display = "block";
        paidAmountInput.required = true; // Set required untuk cash
    } else if (paymentMethod === "qris") {
        paidAmountDiv.style.display = "none";
        changeDiv.style.display = "none";
        qrisDiv.classList.remove("hidden");
        paidAmountInput.value = total;
        paidAmountInput.required = false; // Remove required
    } else if (paymentMethod === "transfer") {
        paidAmountDiv.style.display = "none";
        changeDiv.style.display = "none";
        transferDiv.classList.remove("hidden");
        paidAmountInput.value = total;
        paidAmountInput.required = false; // Remove required
    } else {
        paidAmountDiv.style.display = "none";
        changeDiv.style.display = "none";
        paidAmountInput.value = total;
        paidAmountInput.required = false; // Remove required
    }
}

function setAmount(type) {
    const discountAmount = getDiscountAmount(); // PERBAIKAN: Gunakan fungsi helper
    const serviceCharge =
        parseFloat(document.getElementById("service_charge").value) || 0;
    const total = subtotal + tax + serviceCharge - discountAmount;

    if (type === "exact") {
        document.getElementById("paid_amount").value = total;
    } else {
        const currentAmount =
            parseFloat(document.getElementById("paid_amount").value) || total;
        document.getElementById("paid_amount").value = currentAmount + type;
    }

    calculateChange();
}

// Tambahkan hidden input untuk payment proof saat submit
document.getElementById("paymentForm").addEventListener("submit", function (e) {
    const paymentMethod = document.getElementById("payment_method").value;
    let paymentProof = "";

    if (paymentMethod === "qris") {
        const sender = document.getElementById("qris_sender").value;
        paymentProof = sender ? "QRIS - " + sender : "QRIS";
    } else if (paymentMethod === "transfer") {
        const sender = document.getElementById("transfer_sender").value;
        paymentProof = sender ? "Transfer - " + sender : "Transfer";
    }

    // Add hidden input
    if (paymentProof) {
        const input = document.createElement("input");
        input.type = "hidden";
        input.name = "payment_proof";
        input.value = paymentProof;
        this.appendChild(input);
    }
});

function formatNumber(num) {
    return Math.round(num)
        .toString()
        .replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Initialize
calculateTotal();
handlePaymentMethod();

document
    .getElementById("discount_type")
    .addEventListener("change", calculateTotal);
document.getElementById("discount").addEventListener("input", calculateTotal);
document
    .getElementById("service_charge")
    .addEventListener("input", calculateTotal);
document
    .getElementById("paid_amount")
    .addEventListener("input", calculateChange);
document
    .getElementById("payment_method")
    .addEventListener("change", handlePaymentMethod);
