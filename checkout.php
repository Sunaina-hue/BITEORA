<?php
$pageTitle = "Checkout | BITEORA";
$activePage = "";
require_once __DIR__ . "/header.php";

$settings = getStoreSettings($conn);
$baseDelivery = (float)($settings["delivery_fee"] ?? 150);
$freeDeliveryMin = (float)($settings["free_delivery_min"] ?? 3000);
$storeAddress = $settings["store_address"] ?? "Plot 42, Block B, Commercial Area, Gulberg III, Lahore, Pakistan";

// Pre-fill user data if logged in
$currUser = getCurrentUser();
$userName = $currUser["name"] ?? "";
$userEmail = $currUser["email"] ?? "";
?>

<style>
.checkout-wrapper {
    padding: 40px 0 90px;
}
.checkout-header {
    margin-bottom: 30px;
}
.checkout-header h1 {
    font-family: var(--serif);
    font-size: 38px;
    font-weight: 600;
}
.checkout-header p {
    color: var(--muted);
    font-size: 14px;
}

.checkout-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.4fr) minmax(320px, 420px);
    gap: 40px;
    align-items: start;
}

.checkout-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 35px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 25px;
}
.checkout-card:last-child {
    margin-bottom: 0;
}
.checkout-card-header {
    margin-bottom: 22px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 12px;
}
.step-number {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--black);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
}
.checkout-card-header h2 {
    font-family: var(--serif);
    font-size: 21px;
    font-weight: 600;
}

/* PREFERENCE TABS (DELIVERY VS PICKUP) */
.pref-tabs {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-bottom: 20px;
}
.pref-tab {
    padding: 12px;
    border: 1px solid var(--border-dark);
    border-radius: 8px;
    background: var(--cream);
    text-align: center;
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
    transition: var(--transition);
}
.pref-tab.active {
    background: var(--black);
    color: white;
    border-color: var(--black);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}
.form-group {
    margin-bottom: 18px;
}
.form-group label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--soft);
    margin-bottom: 7px;
}
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px 14px;
    background: white;
    border: 1px solid var(--border-dark);
    border-radius: 6px;
    font-size: 13px;
    color: var(--black);
    transition: var(--transition);
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(168, 137, 82, 0.15);
}

/* PAYMENT OPTIONS */
.payment-methods {
    display: grid;
    gap: 12px;
}
.payment-option {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 15px 18px;
    border: 1px solid var(--border);
    border-radius: 8px;
    background: var(--cream);
    cursor: pointer;
    transition: var(--transition);
}
.payment-option.active {
    background: #fbf7ee;
    border-color: var(--gold);
}
.payment-option input {
    accent-color: var(--gold);
}
.payment-option strong {
    font-size: 13px;
    display: block;
}
.payment-option small {
    font-size: 11px;
    color: var(--muted);
}

/* SIDEBAR SUMMARY */
.checkout-summary-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 30px;
    box-shadow: var(--shadow-sm);
    position: sticky;
    top: 105px;
}
.checkout-summary-card h2 {
    font-family: var(--serif);
    font-size: 24px;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border);
}
.summary-items-list {
    max-height: 280px;
    overflow-y: auto;
    margin-bottom: 20px;
    padding-right: 5px;
}
.summary-item-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 0;
    border-bottom: 1px solid #f1eee7;
    font-size: 12px;
}
.summary-item-row:last-child {
    border-bottom: 0;
}
.summary-item-name {
    font-weight: 600;
    color: var(--black);
}
.summary-item-meta {
    font-size: 11px;
    color: var(--muted);
}

.sum-line {
    display: flex;
    justify-content: space-between;
    font-size: 13px;
    color: var(--soft);
    margin-bottom: 10px;
}
.sum-line.total {
    margin-top: 18px;
    padding-top: 15px;
    border-top: 2px solid var(--border);
    font-size: 18px;
    font-weight: 700;
    color: var(--black);
}
.sum-line.total span:last-child {
    font-family: var(--serif);
    font-size: 24px;
    color: var(--gold);
}

.btn-place-order {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 16px 20px;
    background: var(--black);
    color: white;
    border: 1px solid var(--black);
    border-radius: 6px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: var(--transition);
    margin-top: 25px;
}
.btn-place-order:hover {
    background: var(--gold);
    border-color: var(--gold);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(168,137,82,.25);
}
.btn-place-order:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

/* SUCCESS / CONFIRMATION SCREEN */
.confirmation-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 60px 40px;
    text-align: center;
    max-width: 720px;
    margin: 30px auto;
    box-shadow: var(--shadow-md);
    display: none;
    animation: fadeIn .4s ease;
}
@keyframes fadeIn {
    from { opacity:0; transform:translateY(15px); }
    to { opacity:1; transform:translateY(0); }
}
.confirm-icon {
    width: 75px;
    height: 75px;
    border-radius: 50%;
    background: #eaf6ed;
    color: #276d3e;
    font-size: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    border: 2px solid #276d3e;
}
.order-num-pill {
    display: inline-block;
    padding: 8px 20px;
    background: var(--cream2);
    border: 1px solid var(--border);
    border-radius: 30px;
    font-family: var(--serif);
    font-size: 20px;
    font-weight: 700;
    color: var(--gold);
    margin: 15px 0 25px;
}
.confirm-details-box {
    background: var(--cream);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 25px;
    margin: 25px 0;
    text-align: left;
    font-size: 13px;
    line-height: 1.8;
}

@media (max-width: 960px) {
    .checkout-grid { grid-template-columns: 1fr; }
    .checkout-summary-card { position: static; }
}
@media (max-width: 550px) {
    .form-row { grid-template-columns: 1fr; }
    .checkout-card { padding: 25px 20px; }
}
</style>

<div class="checkout-wrapper">
    <div class="container">
        <!-- ORDER CONFIRMATION SCREEN (REVEALED ON SUCCESS) -->
        <div class="confirmation-card" id="confirmationScreen">
            <div class="confirm-icon">✓</div>
            <span style="color:var(--gold); font-size:11px; font-weight:700; letter-spacing:3px; text-transform:uppercase;">ORDER CONFIRMED</span>
            <h1 style="font-family:var(--serif); font-size:36px; margin-top:8px;">Thank You for Dining with BITEORA</h1>
            <p style="color:var(--muted); font-size:14px; max-width:500px; margin:10px auto;">Your order has been recorded in our restaurant system and dispatched to our executive chefs.</p>

            <div>
                <span class="order-num-pill" id="confirmOrderNum">#BO-20261028-XXXX</span>
            </div>

            <div class="confirm-details-box">
                <div style="display:flex; justify-content:space-between; border-bottom:1px solid var(--border); padding-bottom:10px; margin-bottom:10px;">
                    <strong>Customer:</strong> <span id="confirmCustomer">Mariam</span>
                </div>
                <div style="display:flex; justify-content:space-between; border-bottom:1px solid var(--border); padding-bottom:10px; margin-bottom:10px;">
                    <strong>Fulfillment:</strong> <span id="confirmFulfillment">Delivery</span>
                </div>
                <div style="display:flex; justify-content:space-between; border-bottom:1px solid var(--border); padding-bottom:10px; margin-bottom:10px;">
                    <strong>Estimated Time:</strong> <span>30 - 45 Minutes</span>
                </div>
                <div style="display:flex; justify-content:space-between; font-weight:700; font-size:15px; color:var(--black);">
                    <span>Total Amount:</span> <span id="confirmTotal" style="color:var(--gold);">Rs 0</span>
                </div>
            </div>

            <div style="display:flex; justify-content:center; gap:15px; flex-wrap:wrap;">
                <button type="button" onclick="window.print()" style="padding:13px 25px; border:1px solid var(--border-dark); background:white; border-radius:6px; font-size:12px; font-weight:700;">🖨️ Print Receipt</button>
                <a href="products.php" style="padding:13px 25px; background:var(--black); color:white; border-radius:6px; font-size:12px; font-weight:700;">Order More Dishes →</a>
            </div>
        </div>

        <!-- MAIN CHECKOUT VIEW -->
        <div id="checkoutMainView">
            <div class="checkout-header">
                <h1>Complete Your Order</h1>
                <p>Provide your delivery details and choose a convenient payment option.</p>
            </div>

            <form id="checkoutForm" onsubmit="submitRealOrder(event)">
                <div class="checkout-grid">
                    <!-- FORM SECTIONS -->
                    <div>
                        <!-- 1. FULFILLMENT PREFERENCE -->
                        <div class="checkout-card">
                            <div class="checkout-card-header">
                                <span class="step-number">1</span>
                                <h2>Delivery or Pickup</h2>
                            </div>

                            <div class="pref-tabs">
                                <div class="pref-tab active" id="tabDelivery" onclick="selectFulfillment('Delivery')">
                                    🛵 Doorstep Delivery
                                </div>
                                <div class="pref-tab" id="tabPickup" onclick="selectFulfillment('Pickup')">
                                    🛍️ Self Pickup / Takeaway
                                </div>
                            </div>

                            <div id="pickupNotice" style="display:none; padding:12px 16px; background:var(--cream); border:1px solid var(--border); border-radius:6px; font-size:12px; color:var(--soft); line-height:1.6;">
                                <strong>Pickup Location:</strong> <?php echo htmlspecialchars($storeAddress); ?><br>
                                Ready in 20-25 mins upon confirmation. No delivery fee will be charged.
                            </div>
                        </div>

                        <!-- 2. CUSTOMER & DELIVERY DETAILS -->
                        <div class="checkout-card">
                            <div class="checkout-card-header">
                                <span class="step-number">2</span>
                                <h2>Customer & Address</h2>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="orderName">Full Name *</label>
                                    <input type="text" id="orderName" required placeholder="Mariam Khan" value="<?php echo htmlspecialchars($userName); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="orderPhone">Phone Number *</label>
                                    <input type="tel" id="orderPhone" required placeholder="+92 300 0000000">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="orderEmail">Email Address (Optional for Receipt)</label>
                                <input type="email" id="orderEmail" placeholder="mariam@example.com" value="<?php echo htmlspecialchars($userEmail); ?>">
                            </div>

                            <div id="deliveryFields">
                                <div class="form-group">
                                    <label for="orderAddress">Street Address / House / Apartment *</label>
                                    <textarea id="orderAddress" rows="2" placeholder="House 12, Street 4, Sector Y, DHA Phase 5"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="orderCity">City *</label>
                                    <select id="orderCity">
                                        <option value="Lahore" selected>Lahore</option>
                                        <option value="Islamabad">Islamabad</option>
                                        <option value="Karachi">Karachi</option>
                                        <option value="Rawalpindi">Rawalpindi</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="orderNotes">Order Notes / Landmark (Optional)</label>
                                <input type="text" id="orderNotes" placeholder="e.g. Near Main Mosque, ring bell twice, extra cutlery...">
                            </div>
                        </div>

                        <!-- 3. PAYMENT METHOD -->
                        <div class="checkout-card">
                            <div class="checkout-card-header">
                                <span class="step-number">3</span>
                                <h2>Payment Method</h2>
                            </div>

                            <div class="payment-methods">
                                <label class="payment-option active" onclick="selectPayment(this)">
                                    <input type="radio" name="payment_method" value="Cash on Delivery" checked>
                                    <div>
                                        <strong>💵 Cash on Delivery (COD)</strong>
                                        <small>Pay with cash when your food is delivered</small>
                                    </div>
                                </label>

                                <label class="payment-option" onclick="selectPayment(this)">
                                    <input type="radio" name="payment_method" value="Card Payment">
                                    <div>
                                        <strong>💳 Card on Delivery (POS Machine)</strong>
                                        <small>Rider will bring a secure card swiping machine</small>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- SIDEBAR ORDER SUMMARY -->
                    <div>
                        <div class="checkout-summary-card">
                            <h2>Your Order Summary</h2>

                            <div class="summary-items-list" id="checkoutItemsList"></div>

                            <div class="sum-line">
                                <span>Subtotal</span>
                                <strong id="coSubtotal">Rs 0</strong>
                            </div>

                            <div class="sum-line">
                                <span>Delivery Fee</span>
                                <strong id="coDelivery">Rs <?php echo number_format($baseDelivery, 0); ?></strong>
                            </div>

                            <div class="sum-line" id="coDiscountRow" style="display:none; color:#2e8b57;">
                                <span>Promo Discount</span>
                                <strong id="coDiscount">-Rs 0</strong>
                            </div>

                            <div class="sum-line total">
                                <span>Final Total</span>
                                <span id="coFinalTotal">Rs 0</span>
                            </div>

                            <button type="submit" class="btn-place-order" id="btnPlaceOrder">
                                <span>Confirm & Place Order</span>
                                <span>→</span>
                            </button>

                            <p style="text-align:center; font-size:11px; color:var(--muted); margin-top:14px;">
                                🔒 Server-validated order calculation. No hidden charges.
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
"use strict";

const BASE_DELIVERY = <?php echo (float)$baseDelivery; ?>;
const FREE_MIN = <?php echo (float)$freeDeliveryMin; ?>;

let fulfillmentPreference = "Delivery";
let checkoutCart = [];
let activeCoupon = null;

function initCheckout() {
    try {
        const raw = localStorage.getItem("biteora_cart_items");
        checkoutCart = raw ? JSON.parse(raw) : [];
        if (!Array.isArray(checkoutCart)) checkoutCart = [];
    } catch(e) {
        checkoutCart = [];
    }

    if (checkoutCart.length === 0) {
        window.location.href = "products.php";
        return;
    }

    try {
        const cRaw = localStorage.getItem("biteora_active_coupon");
        activeCoupon = cRaw ? JSON.parse(cRaw) : null;
    } catch(e) {
        activeCoupon = null;
    }

    renderCheckoutSummary();
    restoreCheckoutForm();
}

function restoreCheckoutForm() {
    const saved = sessionStorage.getItem("biteora_checkout_form");

    if (!saved) return;

    try {
        const form = JSON.parse(saved);

        document.getElementById("orderName").value = form.name || "";
        document.getElementById("orderPhone").value = form.phone || "";
        document.getElementById("orderEmail").value = form.email || "";
        document.getElementById("orderNotes").value = form.notes || "";
        document.getElementById("orderCity").value = form.city || "Lahore";

        selectFulfillment(form.fulfillmentPreference || "Delivery");

        if (form.fulfillmentPreference === "Delivery") {
            document.getElementById("orderAddress").value = form.address || "";
        }

        const paymentRadio = document.querySelector(
            `input[name="payment_method"][value="${form.payment}"]`
        );

        if (paymentRadio) {
            paymentRadio.checked = true;
            selectPayment(paymentRadio.closest(".payment-option"));
        }

        sessionStorage.removeItem("biteora_checkout_form");

    } catch (error) {
        console.error("Checkout form restore error:", error);
    }
}

function selectFulfillment(pref) {
    fulfillmentPreference = pref;
    document.getElementById("tabDelivery").classList.toggle("active", pref === "Delivery");
    document.getElementById("tabPickup").classList.toggle("active", pref === "Pickup");

    const deliveryFields = document.getElementById("deliveryFields");
    const pickupNotice = document.getElementById("pickupNotice");
    const addressInput = document.getElementById("orderAddress");

    if (pref === "Pickup") {
        deliveryFields.style.display = "none";
        pickupNotice.style.display = "block";
        addressInput.removeAttribute("required");
    } else {
        deliveryFields.style.display = "block";
        pickupNotice.style.display = "none";
        addressInput.setAttribute("required", "required");
    }

    renderCheckoutSummary();
}

function selectPayment(el) {
    document.querySelectorAll(".payment-option").forEach(o => o.classList.remove("active"));
    el.classList.add("active");
    const radio = el.querySelector("input[type=radio]");
    if (radio) radio.checked = true;
}

function renderCheckoutSummary() {
    const listEl = document.getElementById("checkoutItemsList");
    let subtotal = 0;

    listEl.innerHTML = checkoutCart.map(item => {
        const lineTotal = item.unit_price * item.quantity;
        subtotal += lineTotal;
        const extrasStr = (item.extras && item.extras.length) ? item.extras.join(", ") : "";

        return `
            <div class="summary-item-row">
                <div>
                    <div class="summary-item-name">${item.quantity}x ${escapeHtml(item.name)}</div>
                    <div class="summary-item-meta">
                        ${escapeHtml(item.spice || 'Normal')} • ${escapeHtml(item.size || 'Regular')}
                        ${extrasStr ? ` • ${escapeHtml(extrasStr)}` : ''}
                    </div>
                </div>
                <strong>Rs ${lineTotal.toLocaleString("en-PK")}</strong>
            </div>
        `;
    }).join("");

    let delivery = 0;
    if (fulfillmentPreference === "Delivery") {
        delivery = subtotal >= FREE_MIN ? 0 : BASE_DELIVERY;
    }

    let discount = 0;
    if (activeCoupon && activeCoupon.valid) {
        if (activeCoupon.type === "percent") {
            discount = Math.round((subtotal * activeCoupon.value) / 100);
        } else {
            discount = Math.min(subtotal, activeCoupon.value);
        }
        document.getElementById("coDiscountRow").style.display = "flex";
        document.getElementById("coDiscount").textContent = "-Rs " + discount.toLocaleString("en-PK");
    } else {
        document.getElementById("coDiscountRow").style.display = "none";
    }

    const finalTotal = Math.max(0, subtotal + delivery - discount);

    document.getElementById("coSubtotal").textContent = "Rs " + subtotal.toLocaleString("en-PK");
    document.getElementById("coDelivery").textContent = delivery === 0 ? "FREE" : "Rs " + delivery.toLocaleString("en-PK");
    document.getElementById("coFinalTotal").textContent = "Rs " + finalTotal.toLocaleString("en-PK");
}

async function submitRealOrder(event) {
    event.preventDefault();

    const btn = document.getElementById("btnPlaceOrder");
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span>Verifying & Placing Order...</span>';

    const name = document.getElementById("orderName").value.trim();
    const phone = document.getElementById("orderPhone").value.trim();
    const email = document.getElementById("orderEmail").value.trim();
    const address = fulfillmentPreference === "Delivery" ? document.getElementById("orderAddress").value.trim() : "Self Pickup at Restaurant";
    const city = document.getElementById("orderCity").value;
    const notes = document.getElementById("orderNotes").value.trim();
    const payment = document.querySelector("input[name=payment_method]:checked")?.value || "Cash on Delivery";
    const coupon = activeCoupon?.code || "";

    if (!name || !phone) {
        showBiteoraToast("Please fill in your name and phone number.", "error");
        btn.disabled = false;
        btn.innerHTML = originalText;
        return;
    }

    if (fulfillmentPreference === "Delivery" && !address) {
        showBiteoraToast("Please enter your delivery address.", "error");
        btn.disabled = false;
        btn.innerHTML = originalText;
        return;
    }

    const payload = {
        customer_name: name,
        phone: phone,
        email: email,
        address: address,
        city: city,
        delivery_preference: fulfillmentPreference,
        payment_method: payment,
        notes: notes,
        coupon_code: coupon,
        items: checkoutCart.map(item => ({
            id: item.id,
            name: item.name,
            quantity: item.quantity,
            spice: item.spice,
            size: item.size,
            extras: item.extras,
            instructions: item.instructions
        }))
    };

    try {
        const res = await fetch("backend.php?action=place_order", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });

      const data = await res.json();

if (!data.success && data.login_required) {
    sessionStorage.setItem(
        "biteora_checkout_form",
        JSON.stringify({
            name,
            phone,
            email,
            address,
            city,
            notes,
            fulfillmentPreference,
            payment
        })
    );

    window.location.href = "login.php?redirect=checkout.php";
    return;
}

if (data.success) {
    localStorage.removeItem("biteora_cart_items");
    localStorage.removeItem("biteora_active_coupon");
    syncCartCount();

    document.getElementById("checkoutMainView").style.display = "none";

    const confirmScreen = document.getElementById("confirmationScreen");
    confirmScreen.style.display = "block";

    document.getElementById("confirmOrderNum").textContent =
        "#" + data.order_number;

    document.getElementById("confirmCustomer").textContent =
        data.customer_name;

    document.getElementById("confirmFulfillment").textContent =
        data.delivery_preference;

    document.getElementById("confirmTotal").textContent =
        "Rs " + Number(data.total).toLocaleString("en-PK");

    showBiteoraToast(data.message, "success");
    window.scrollTo({ top: 100, behavior: "smooth" });

} else {
    showBiteoraToast(data.message || "Failed to place order.", "error");
    btn.disabled = false;
    btn.innerHTML = originalText;
}

    } catch(err) {
        console.error("Order submission error:", err);
        showBiteoraToast("Network error. Please try again.", "error");
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}

function escapeHtml(text) {
    return String(text || '').replace(/[&<>"']/g, function(m) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
    });
}

document.addEventListener("DOMContentLoaded", initCheckout);
</script>

<?php require_once __DIR__ . "/footer.php"; ?>
