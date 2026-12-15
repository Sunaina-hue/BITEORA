<?php
$pageTitle = "Shopping Cart | BITEORA";
$activePage = "";
require_once __DIR__ . "/header.php";

$settings = getStoreSettings($conn);
$baseDelivery = (float)($settings["delivery_fee"] ?? 150);
$freeDeliveryMin = (float)($settings["free_delivery_min"] ?? 3000);
?>

<style>
.cart-page-wrapper {
    padding: 40px 0 90px;
}
.cart-header {
    margin-bottom: 30px;
}
.cart-header h1 {
    font-family: var(--serif);
    font-size: 38px;
    font-weight: 600;
}
.cart-header p {
    color: var(--muted);
    font-size: 14px;
}

.cart-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.4fr) minmax(320px, 400px);
    gap: 40px;
    align-items: start;
}

/* CART ITEMS LIST */
.cart-items-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}
.cart-item-row {
    display: grid;
    grid-template-columns: 100px 1fr auto;
    gap: 20px;
    align-items: center;
    padding: 24px;
    border-bottom: 1px solid var(--border);
    transition: var(--transition);
}
.cart-item-row:last-child {
    border-bottom: 0;
}
.cart-item-row:hover {
    background: #fdfcf9;
}
.cart-item-thumb {
    width: 100px;
    height: 95px;
    border-radius: 8px;
    overflow: hidden;
    background: var(--cream2);
    border: 1px solid var(--border);
}
.cart-item-thumb img {
    height: 100%;
    object-fit: cover;
}
.cart-item-details h3 {
    font-family: var(--serif);
    font-size: 19px;
    margin-bottom: 5px;
    color: var(--black);
}
.cart-item-custom-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 8px;
}
.custom-pill {
    font-size: 11px;
    padding: 2px 8px;
    border-radius: 12px;
    background: var(--cream2);
    color: var(--soft);
    font-weight: 600;
}
.custom-pill.spice {
    background: #fff3e0;
    color: #b75503;
}
.custom-pill.extras {
    background: #eef3fc;
    color: #2b5497;
}
.cart-item-note {
    font-size: 11px;
    color: var(--muted);
    font-style: italic;
    margin-top: 4px;
}
.cart-item-price-unit {
    font-size: 12px;
    color: var(--muted);
}

.cart-item-actions {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 12px;
}
.item-total-price {
    font-family: var(--serif);
    font-size: 19px;
    font-weight: 700;
    color: var(--gold);
}
.item-stepper {
    display: flex;
    align-items: center;
    border: 1px solid var(--border-dark);
    border-radius: 6px;
    background: var(--cream);
}
.item-stepper button {
    width: 32px;
    height: 32px;
    border: none;
    background: transparent;
    font-weight: 700;
    font-size: 16px;
}
.item-stepper span {
    width: 30px;
    text-align: center;
    font-size: 13px;
    font-weight: 700;
}
.btn-remove-item {
    border: none;
    background: transparent;
    color: var(--red);
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: underline;
}

/* ORDER SUMMARY SIDEBAR */
.cart-summary-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 30px;
    box-shadow: var(--shadow-sm);
    position: sticky;
    top: 105px;
}
.cart-summary-card h2 {
    font-family: var(--serif);
    font-size: 24px;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border);
}

/* PROMO INPUT */
.coupon-box {
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border);
}
.coupon-input-group {
    display: flex;
    gap: 8px;
}
.coupon-input-group input {
    flex: 1;
    padding: 10px 14px;
    border: 1px solid var(--border-dark);
    border-radius: 6px;
    font-size: 13px;
    text-transform: uppercase;
}
.coupon-input-group button {
    padding: 10px 18px;
    background: var(--black);
    color: white;
    border: 1px solid var(--black);
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
}
.coupon-input-group button:hover {
    background: var(--gold);
    border-color: var(--gold);
}
.coupon-msg {
    margin-top: 8px;
    font-size: 11px;
    display: none;
}

.summary-line {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    font-size: 13px;
    color: var(--soft);
}
.summary-line.total {
    margin-top: 18px;
    padding-top: 15px;
    border-top: 2px solid var(--border);
    font-size: 18px;
    font-weight: 700;
    color: var(--black);
}
.summary-line.total span:last-child {
    font-family: var(--serif);
    font-size: 24px;
    color: var(--gold);
}

.free-delivery-badge {
    background: #eef7f0;
    border: 1px dashed #3a8a51;
    border-radius: 6px;
    padding: 10px 12px;
    font-size: 11px;
    color: #2e7141;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.btn-checkout {
    display: block;
    width: 100%;
    padding: 15px 20px;
    background: var(--black);
    color: white;
    border: 1px solid var(--black);
    border-radius: 6px;
    text-align: center;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
    transition: var(--transition);
    margin-top: 22px;
}
.btn-checkout:hover {
    background: var(--gold);
    border-color: var(--gold);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(168,137,82,.25);
}

.btn-continue {
    display: block;
    text-align: center;
    margin-top: 14px;
    color: var(--muted);
    font-size: 12px;
    font-weight: 600;
}
.btn-continue:hover {
    color: var(--gold);
}

/* EMPTY CART */
.empty-cart-view {
    text-align: center;
    padding: 90px 20px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    display: none;
}
.empty-cart-view .icon {
    font-size: 48px;
    margin-bottom: 15px;
    display: inline-block;
}
.empty-cart-view h2 {
    font-family: var(--serif);
    font-size: 30px;
    margin-bottom: 10px;
}
.empty-cart-view p {
    color: var(--muted);
    font-size: 14px;
    margin-bottom: 25px;
}
.btn-browse {
    display: inline-flex;
    padding: 14px 32px;
    background: var(--black);
    color: white;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.btn-browse:hover {
    background: var(--gold);
    color: white;
}

@media (max-width: 960px) {
    .cart-layout { grid-template-columns: 1fr; }
    .cart-summary-card { position: static; }
}
@media (max-width: 600px) {
    .cart-item-row { grid-template-columns: 1fr; }
    .cart-item-thumb { width: 100%; height: 160px; }
    .cart-item-actions { align-items: flex-start; flex-direction: row; justify-content: space-between; width: 100%; }
}





















/* BITEORA FOOD CURSOR TRAIL */
.food-trail {
    position: fixed;
    left: 0;
    top: 0;
    pointer-events: none;
    z-index: 999999;
    font-size: 19px;
    line-height: 1;
    animation: foodFloat 900ms ease-out forwards;
    will-change: transform, opacity;
}

@keyframes foodFloat {
    0% {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1) rotate(0deg);
    }
    100% {
        opacity: 0;
        transform: translate(
            calc(-50% + var(--drift-x)),
            calc(-50% - 35px)
        ) scale(0.45) rotate(var(--spin));
    }
}


</style>

<div class="cart-page-wrapper">
    <div class="container">
        <div class="cart-header">
            <h1>Your Shopping Cart</h1>
            <p>Review your selected dishes, customize quantities, and proceed to checkout.</p>
        </div>

        <div class="cart-layout" id="cartLayout">
            <!-- ITEMS LIST -->
            <div>
                <div class="cart-items-card" id="cartItemsList"></div>
            </div>

            <!-- ORDER SUMMARY -->
            <div class="cart-summary-card">
                <h2>Order Summary</h2>

                <!-- FREE DELIVERY PROGRESS -->
                <div class="free-delivery-badge" id="freeDeliveryBadge">
                    <span>🛵</span>
                    <span id="freeDeliveryText">Free delivery on orders over Rs <?php echo number_format($freeDeliveryMin, 0); ?>!</span>
                </div>

                <!-- PROMO CODE -->
                <div class="coupon-box">
                    <label style="display:block; font-size:11px; font-weight:700; text-transform:uppercase; margin-bottom:8px; color:var(--soft);">Have a Promo Code?</label>
                    <div class="coupon-input-group">
                        <input type="text" id="couponCodeInput" placeholder="BITEORA10 / WELCOME200">
                        <button type="button" onclick="applyPromoCode()">Apply</button>
                    </div>
                    <div class="coupon-msg" id="couponMsg"></div>
                </div>

                <!-- PRICE BREAKDOWN -->
                <div class="summary-line">
                    <span>Subtotal</span>
                    <strong id="subtotalDisplay">Rs 0</strong>
                </div>

                <div class="summary-line">
                    <span>Estimated Delivery</span>
                    <strong id="deliveryDisplay">Rs <?php echo number_format($baseDelivery, 0); ?></strong>
                </div>

                <div class="summary-line" id="discountLine" style="display:none; color:#2e8b57;">
                    <span>Promo Discount</span>
                    <strong id="discountDisplay">-Rs 0</strong>
                </div>

                <div class="summary-line total">
                    <span>Total Amount</span>
                    <span id="finalTotalDisplay">Rs 0</span>
                </div>

                <a href="checkout.php" class="btn-checkout" onclick="prepareCheckout(event)">
                    Proceed to Checkout →
                </a>

                <a href="products.php" class="btn-continue">
                    ← Continue Adding Dishes
                </a>
            </div>
        </div>

        <!-- EMPTY STATE -->
        <div class="empty-cart-view" id="emptyCartView">
            <span class="icon">🛒</span>
            <h2>Your Cart is Empty</h2>
            <p>You haven't added any dishes yet. Discover our delicious royal biryanis, karahis, pastas, and grills!</p>
            <a href="products.php" class="btn-browse">Explore Our Menu →</a>
        </div>
    </div>
</div>

<script>
"use strict";

const BASE_DELIVERY = <?php echo (float)$baseDelivery; ?>;
const FREE_MIN = <?php echo (float)$freeDeliveryMin; ?>;

let cartItems = [];
let appliedCoupon = null;

function loadCart() {
    try {
        const raw = localStorage.getItem("biteora_cart_items");
        cartItems = raw ? JSON.parse(raw) : [];
        if (!Array.isArray(cartItems)) cartItems = [];
    } catch(e) {
        cartItems = [];
    }

    // Check if stored coupon
    try {
        const cRaw = localStorage.getItem("biteora_active_coupon");
        appliedCoupon = cRaw ? JSON.parse(cRaw) : null;
    } catch(e) {
        appliedCoupon = null;
    }

    renderCartUI();
}

function renderCartUI() {
    const layout = document.getElementById("cartLayout");
    const emptyView = document.getElementById("emptyCartView");
    const listEl = document.getElementById("cartItemsList");

    if (cartItems.length === 0) {
        layout.style.display = "none";
        emptyView.style.display = "block";
        syncCartCount();
        return;
    }

    layout.style.display = "grid";
    emptyView.style.display = "none";

    let subtotal = 0;

    listEl.innerHTML = cartItems.map((item, idx) => {
        const lineTotal = item.unit_price * item.quantity;
        subtotal += lineTotal;

        const extrasStr = (item.extras && item.extras.length) ? item.extras.join(", ") : "";

        return `
            <div class="cart-item-row">
                <div class="cart-item-thumb">
                    <img src="${escapeHtml(item.image || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=400&q=80')}" alt="${escapeHtml(item.name)}">
                </div>
                <div class="cart-item-details">
                    <h3>${escapeHtml(item.name)}</h3>
                    <div class="cart-item-custom-tags">
                        <span class="custom-pill spice">🌶️ ${escapeHtml(item.spice || 'Normal')}</span>
                        <span class="custom-pill">📏 ${escapeHtml(item.size || 'Regular')}</span>
                        ${extrasStr ? `<span class="custom-pill extras">＋ ${escapeHtml(extrasStr)}</span>` : ''}
                    </div>
                    ${item.instructions ? `<div class="cart-item-note">Note: "${escapeHtml(item.instructions)}"</div>` : ''}
                    <div class="cart-item-price-unit">Rs ${Number(item.unit_price).toLocaleString("en-PK")} each</div>
                </div>

                <div class="cart-item-actions">
                    <div class="item-total-price">Rs ${lineTotal.toLocaleString("en-PK")}</div>
                    <div class="item-stepper">
                        <button type="button" onclick="updateItemQty(${idx}, -1)">−</button>
                        <span>${item.quantity}</span>
                        <button type="button" onclick="updateItemQty(${idx}, 1)">＋</button>
                    </div>
                    <button type="button" class="btn-remove-item" onclick="removeItem(${idx})">Remove</button>
                </div>
            </div>
        `;
    }).join("");

    // Delivery calculation
    let delivery = BASE_DELIVERY;
    const freeBadge = document.getElementById("freeDeliveryBadge");
    const freeText = document.getElementById("freeDeliveryText");

    if (subtotal >= FREE_MIN) {
        delivery = 0;
        freeBadge.style.background = "#eef7f0";
        freeBadge.style.borderColor = "#3a8a51";
        freeBadge.style.color = "#2e7141";
        freeText.textContent = "🎉 Congratulations! You have unlocked FREE Delivery!";
    } else {
        const diff = FREE_MIN - subtotal;
        freeBadge.style.background = "#fff8e6";
        freeBadge.style.borderColor = "#e3b652";
        freeBadge.style.color = "#996b15";
        freeText.textContent = `Add Rs ${diff.toLocaleString("en-PK")} more to unlock FREE Delivery!`;
    }

    // Discount
    let discount = 0;
    if (appliedCoupon && appliedCoupon.valid) {
        if (appliedCoupon.type === "percent") {
            discount = Math.round((subtotal * appliedCoupon.value) / 100);
        } else {
            discount = Math.min(subtotal, appliedCoupon.value);
        }
        document.getElementById("discountLine").style.display = "flex";
        document.getElementById("discountDisplay").textContent = "-Rs " + discount.toLocaleString("en-PK");
    } else {
        document.getElementById("discountLine").style.display = "none";
    }

    const finalTotal = Math.max(0, subtotal + delivery - discount);

    document.getElementById("subtotalDisplay").textContent = "Rs " + subtotal.toLocaleString("en-PK");
    document.getElementById("deliveryDisplay").textContent = delivery === 0 ? "FREE" : "Rs " + delivery.toLocaleString("en-PK");
    document.getElementById("finalTotalDisplay").textContent = "Rs " + finalTotal.toLocaleString("en-PK");

    syncCartCount();
}

function updateItemQty(index, delta) {
    if (!cartItems[index]) return;
    cartItems[index].quantity += delta;
    if (cartItems[index].quantity <= 0) {
        cartItems.splice(index, 1);
    }
    saveCart();
}

function removeItem(index) {
    if (!cartItems[index]) return;
    const name = cartItems[index].name;
    cartItems.splice(index, 1);
    saveCart();
    showBiteoraToast(`Removed ${name} from cart.`, "info");
}

function saveCart() {
    localStorage.setItem("biteora_cart_items", JSON.stringify(cartItems));
    renderCartUI();
}

async function applyPromoCode() {
    const input = document.getElementById("couponCodeInput");
    const code = input.value.trim().toUpperCase();
    const msg = document.getElementById("couponMsg");

    if (!code) {
        msg.textContent = "Please enter a coupon code.";
        msg.style.display = "block";
        msg.style.color = "#c74747";
        return;
    }

    const subtotal = cartItems.reduce((sum, i) => sum + (i.unit_price * i.quantity), 0);

    try {
        const res = await fetch(`backend.php?action=validate_coupon&code=${encodeURIComponent(code)}&subtotal=${subtotal}`);
        const data = await res.json();

        msg.style.display = "block";
        if (data.success) {
            msg.textContent = data.message;
            msg.style.color = "#2e8b57";
            appliedCoupon = data;
            localStorage.setItem("biteora_active_coupon", JSON.stringify(data));
            renderCartUI();
            showBiteoraToast(data.message, "success");
        } else {
            msg.textContent = data.message;
            msg.style.color = "#c74747";
            appliedCoupon = null;
            localStorage.removeItem("biteora_active_coupon");
            renderCartUI();
        }
    } catch(e) {
        console.error(e);
        msg.textContent = "Could not validate coupon. Please try again.";
        msg.style.display = "block";
    }
}

function prepareCheckout(e) {
    if (cartItems.length === 0) {
        e.preventDefault();
        showBiteoraToast("Your cart is empty. Please add items to checkout.", "error");
    }
}

function escapeHtml(text) {
    return String(text || '').replace(/[&<>"']/g, function(m) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
    });
}

document.addEventListener("DOMContentLoaded", loadCart);
</script>

<?php require_once __DIR__ . "/footer.php"; ?>

























<script>

const foodItems = ["🍔", "🍕", "🍟", "🍩", "🌮", "🍿"];
let lastFoodTime = 0;

document.addEventListener("mousemove", function (e) {
    const now = Date.now();

    if (now - lastFoodTime < 90) return;
    lastFoodTime = now;

    const food = document.createElement("span");
    food.className = "food-trail";
    food.textContent =
        foodItems[Math.floor(Math.random() * foodItems.length)];

    food.style.left = e.clientX + "px";
    food.style.top = e.clientY + "px";
    food.style.setProperty(
        "--drift-x",
        (Math.random() * 70 - 35) + "px"
    );
    food.style.setProperty(
        "--spin",
        (Math.random() * 100 - 50) + "deg"
    );

    document.body.appendChild(food);

    setTimeout(() => food.remove(), 950);
});

</script>