<?php
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/backend.php";

$productId = (int)($_GET["id"] ?? 0);
$product = null;

if ($productId > 0) {
    $product = getProductById($conn, $productId);
}

if (!$product) {
    // If not found, redirect to menu
    header("Location: products.php");
    exit;
}

$pageTitle = htmlspecialchars($product["name"]) . " | BITEORA Menu";
$productName = strtolower($product["name"] ?? "");
$productCategory = strtolower($product["category"] ?? "");

$isSweetProduct =
    preg_match('/dessert|sweet|ice cream|milkshake|cake|brownie|kheer|halwa|gulab jamun|ras malai|custard|pudding|donut|donut|cookie|waffle|pancake|falooda|kulfi/', $productName . " " . $productCategory);

$activePage = "menu";
require_once __DIR__ . "/header.php";

// Fetch related items from the same country or category
$related = getProducts($conn, [
    "country" => $product["country"],
    "is_available" => 1,
    "limit" => 4
]);
// Filter out current product
$related = array_filter($related, fn($p) => (int)$p["id"] !== (int)$product["id"]);
$related = array_slice($related, 0, 3);
?>

<style>
.product-page-wrap {
    padding: 40px 0 90px;
}
.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: var(--muted);
    margin-bottom: 30px;
}
.breadcrumb a:hover {
    color: var(--gold);
}

.product-detail-grid {
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    gap: 55px;
    align-items: start;
    background: white;
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 45px;
    box-shadow: var(--shadow-sm);
}

.detail-img-box {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    height: 480px;
    background: var(--cream2);
    border: 1px solid var(--border);
}
.detail-img-box img {
    height: 100%;
    object-fit: cover;
}
.detail-badges {
    position: absolute;
    top: 20px;
    left: 20px;
    display: flex;
    gap: 8px;
}

.detail-info {
    display: flex;
    flex-direction: column;
}
.detail-cuisine {
    color: var(--gold);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    margin-bottom: 8px;
}
.detail-title {
    font-family: var(--serif);
    font-size: clamp(32px, 3.5vw, 44px);
    line-height: 1.15;
    margin-bottom: 15px;
    color: var(--black);
}
.detail-price-box {
    display: flex;
    align-items: baseline;
    gap: 15px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border);
}
.detail-price {
    font-family: var(--serif);
    font-size: 32px;
    font-weight: 700;
    color: var(--gold);
}
.detail-stock-badge {
    padding: 4px 10px;
    border-radius: 20px;
    background: #eaf6ed;
    color: #276d3e;
    font-size: 11px;
    font-weight: 700;
}
.detail-desc {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 28px;
}

/* CUSTOMIZATIONS */
.custom-block {
    margin-bottom: 24px;
}
.custom-label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
}
.chip-group {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
}
.detail-chip {
    padding: 10px 12px;
    border: 1px solid var(--border-dark);
    border-radius: 6px;
    background: var(--cream);
    font-size: 12px;
    font-weight: 600;
    text-align: center;
    cursor: pointer;
    transition: var(--transition);
}
.detail-chip:hover {
    border-color: var(--gold);
}
.detail-chip.active {
    background: var(--black);
    color: white;
    border-color: var(--black);
}

.extras-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}
.extra-choice {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 14px;
    border: 1px solid var(--border);
    border-radius: 6px;
    background: var(--cream);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}
.extra-choice.selected {
    background: #fbf7ee;
    border-color: var(--gold);
}

.action-row {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-top: 25px;
}
.qty-stepper-lg {
    display: flex;
    align-items: center;
    border: 1px solid var(--border-dark);
    border-radius: 6px;
    background: var(--cream);
    height: 50px;
}
.qty-stepper-lg button {
    width: 44px;
    height: 100%;
    border: none;
    background: transparent;
    font-size: 20px;
    font-weight: 700;
}
.qty-stepper-lg span {
    width: 40px;
    text-align: center;
    font-weight: 700;
    font-size: 15px;
}
.btn-add-main {
    flex: 1;
    height: 50px;
    background: var(--black);
    color: white;
    border: 1px solid var(--black);
    border-radius: 6px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 25px;
    transition: var(--transition);
}
.btn-add-main:hover {
    background: var(--gold);
    border-color: var(--gold);
    transform: translateY(-2px);
}

/* RELATED SECTION */
.related-section {
    margin-top: 70px;
}
.related-header {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin-bottom: 25px;
}
.related-header h2 {
    font-family: var(--serif);
    font-size: 28px;
}

@media (max-width: 960px) {
    .product-detail-grid { grid-template-columns: 1fr; padding: 25px; gap: 30px; }
    .detail-img-box { height: 320px; }
}
@media (max-width: 550px) {
    .chip-group { grid-template-columns: 1fr; }
    .extras-grid { grid-template-columns: 1fr; }
}
</style>

<div class="product-page-wrap">
    <div class="container">
        <!-- BREADCRUMB -->
        <nav class="breadcrumb">
            <a href="index.php">Home</a>
            <span>›</span>
            <a href="products.php">Menu</a>
            <span>›</span>
            <a href="products.php?cuisine=<?php echo urlencode(strtolower($product['country'])); ?>"><?php echo htmlspecialchars($product['country']); ?></a>
            <span>›</span>
            <span style="color:var(--text);"><?php echo htmlspecialchars($product['name']); ?></span>
        </nav>

        <div class="product-detail-grid">
            <!-- IMAGE PREVIEW -->
            <div class="detail-img-box">
                <img src="<?php echo htmlspecialchars($product['image'] ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80'); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>">
                <div class="detail-badges">
                    <span style="background:var(--black); color:white; font-size:11px; font-weight:700; padding:5px 12px; border-radius:4px; text-transform:uppercase;">
                        <?php echo htmlspecialchars($product['country']); ?> Cuisine
                    </span>
                    <span style="background:var(--gold); color:white; font-size:11px; font-weight:700; padding:5px 12px; border-radius:4px;">
                        <?php echo htmlspecialchars($product['category'] ?: 'Special'); ?>
                    </span>
                </div>
            </div>

            <!-- PRODUCT INFORMATION & CUSTOMIZATION FORM -->
            <div class="detail-info">
                <span class="detail-cuisine"><?php echo htmlspecialchars($product['country']); ?> CUISINE</span>
                <h1 class="detail-title"><?php echo htmlspecialchars($product['name']); ?></h1>

                <div class="detail-price-box">
                    <div class="detail-price" id="detailUnitPrice">Rs <?php echo number_format($product['price'], 0); ?></div>
                    <span class="detail-stock-badge">✓ In Stock (Freshly Prepared)</span>
                </div>

                <p class="detail-desc">
                    <?php echo htmlspecialchars($product['description'] ?: 'Prepared with authentic spices, premium seasonal ingredients, and perfected with traditional culinary craftsmanship.'); ?>
                </p>

               <?php if (!$isSweetProduct): ?>
<!-- SPICE LEVEL -->
<div class="custom-block">
    <div class="custom-label">
        <span>1. Select Spice Level</span>
        <span style="color:var(--gold);">Included</span>
    </div>
    <div class="chip-group">
        <div class="detail-chip" data-spice="Mild" onclick="chooseSpice('Mild', this)">Mild 🟢</div>
        <div class="detail-chip active" data-spice="Normal" onclick="chooseSpice('Normal', this)">Normal 🟡</div>
        <div class="detail-chip" data-spice="Spicy" onclick="chooseSpice('Spicy', this)">Spicy 🌶️</div>
    </div>
</div>
<?php endif; ?>

                <!-- PORTION SIZE -->
                <div class="custom-block">
                    <div class="custom-label">
                        <span>2. Portion Size</span>
                        <span style="color:var(--muted); font-size:11px;">Select One</span>
                    </div>
                    <div class="chip-group">
                        <div class="detail-chip active" data-addon="0" onclick="chooseSize('Regular', 0, this)">
                            Regular<br><small style="color:#888;">Standard</small>
                        </div>
                        <div class="detail-chip" data-addon="200" onclick="chooseSize('Large', 200, this)">
                            Large (+Rs 200)<br><small style="color:#888;">Hearty</small>
                        </div>
                        <div class="detail-chip" data-addon="500" onclick="chooseSize('Family', 500, this)">
                            Family (+Rs 500)<br><small style="color:#888;">Feast</small>
                        </div>
                    </div>
                </div>

                <!-- DELICIOUS EXTRAS -->
                <div class="custom-block">
                    <div class="custom-label">
                        <span>3. Optional Add-ons</span>
                        <span style="color:var(--muted); font-size:11px;">Select Multiple</span>
                    </div>
                    <div class="extras-grid">
                        <label class="extra-choice" onclick="toggleDetailExtra(this, 'Extra Cheese', 120)">
                            <span><input type="checkbox"> Extra Cheese</span>
                            <span style="color:var(--gold);">+Rs 120</span>
                        </label>
                        <label class="extra-choice" onclick="toggleDetailExtra(this, 'Garlic Sauce', 80)">
                            <span><input type="checkbox"> Garlic Dip</span>
                            <span style="color:var(--gold);">+Rs 80</span>
                        </label>
                        <label class="extra-choice" onclick="toggleDetailExtra(this, 'Extra Meat', 250)">
                            <span><input type="checkbox"> Extra Meat / Patty</span>
                            <span style="color:var(--gold);">+Rs 250</span>
                        </label>
                        <label class="extra-choice" onclick="toggleDetailExtra(this, 'Chilled Drink', 150)">
                            <span><input type="checkbox"> Chilled Drink</span>
                            <span style="color:var(--gold);">+Rs 150</span>
                        </label>
                    </div>
                </div>

                <!-- SPECIAL INSTRUCTIONS -->
                <div class="custom-block">
                    <div class="custom-label"><span>Special Instructions</span></div>
                    <input type="text" id="specialNotes" placeholder="e.g. Less spicy, dressing on the side..." 
                           style="width:100%; padding:11px 14px; border:1px solid var(--border-dark); border-radius:6px; font-size:13px;">
                </div>

                <!-- QUANTITY & ADD TO CART ACTION -->
                <div class="action-row">
                    <div class="qty-stepper-lg">
                        <button type="button" onclick="adjustQty(-1)">−</button>
                        <span id="qtyVal">1</span>
                        <button type="button" onclick="adjustQty(1)">＋</button>
                    </div>

                    <button type="button" class="btn-add-main" onclick="addToCartDetailPage()">
                        <span>Add to Cart</span>
                        <span id="finalBtnPrice">Rs <?php echo number_format($product['price'], 0); ?></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- RELATED DISHES -->
        <?php if (!empty($related)): ?>
            <section class="related-section">
                <div class="related-header">
                    <h2>More from <?php echo htmlspecialchars($product['country']); ?> Cuisine</h2>
                    <a href="products.php?cuisine=<?php echo urlencode(strtolower($product['country'])); ?>" style="color:var(--gold); font-size:12px; font-weight:700;">View All Dishes →</a>
                </div>

                <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:25px;">
                    <?php foreach ($related as $r): ?>
                        <div style="background:white; border:1px solid var(--border); border-radius:8px; overflow:hidden; box-shadow:var(--shadow-sm);">
                            <div style="height:190px; overflow:hidden;">
                                <img src="<?php echo htmlspecialchars($r['image'] ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80'); ?>" 
                                     alt="<?php echo htmlspecialchars($r['name']); ?>" 
                                     style="height:100%; object-fit:cover;">
                            </div>
                            <div style="padding:18px;">
                                <h3 style="font-family:var(--serif); font-size:18px; margin-bottom:6px;"><?php echo htmlspecialchars($r['name']); ?></h3>
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:12px;">
                                    <strong style="font-family:var(--serif); font-size:17px; color:var(--gold);">Rs <?php echo number_format($r['price'], 0); ?></strong>
                                    <a href="product.php?id=<?php echo $r['id']; ?>" style="padding:7px 14px; background:var(--black); color:white; border-radius:4px; font-size:11px; font-weight:700;">View Dish →</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

    </div>
</div>

<script>
const basePrice = <?php echo (float)$product['price']; ?>;
let curSpice = <?php echo $isSweetProduct ? '"N/A"' : '"Normal"'; ?>;
let curSize = "Regular";
let sizeAddon = 0;
let curExtras = [];
let quantity = 1;

function chooseSpice(spice, el) {
    curSpice = spice;
    document.querySelectorAll("[data-spice]").forEach(c => c.classList.remove("active"));
    el.classList.add("active");
}

function chooseSize(size, addon, el) {
    curSize = size;
    sizeAddon = parseFloat(addon);
    document.querySelectorAll("[data-addon]").forEach(c => c.classList.remove("active"));
    el.classList.add("active");
    calcTotals();
}

function toggleDetailExtra(el, name, price) {
    const cb = el.querySelector("input[type=checkbox]");
    setTimeout(() => {
        const checked = cb.checked;
        el.classList.toggle("selected", checked);
        if (checked) {
            if (!curExtras.some(e => e.name === name)) curExtras.push({ name: name, price: price });
        } else {
            curExtras = curExtras.filter(e => e.name !== name);
        }
        calcTotals();
    }, 10);
}

function adjustQty(delta) {
    quantity = Math.max(1, Math.min(25, quantity + delta));
    document.getElementById("qtyVal").textContent = quantity;
    calcTotals();
}

function calcTotals() {
    const extrasTotal = curExtras.reduce((sum, e) => sum + e.price, 0);
    const unitPrice = basePrice + sizeAddon + extrasTotal;
    const finalAmt = unitPrice * quantity;

    document.getElementById("detailUnitPrice").textContent = "Rs " + unitPrice.toLocaleString("en-PK");
    document.getElementById("finalBtnPrice").textContent = "Rs " + finalAmt.toLocaleString("en-PK");
}

function addToCartDetailPage() {
    const extrasTotal = curExtras.reduce((sum, e) => sum + e.price, 0);
    const unitPrice = basePrice + sizeAddon + extrasTotal;
    const notes = document.getElementById("specialNotes").value.trim();

    const item = {
        id: <?php echo (int)$product['id']; ?>,
        name: <?php echo json_encode($product['name']); ?>,
        image: <?php echo json_encode($product['image']); ?>,
        category: <?php echo json_encode($product['category']); ?>,
        country: <?php echo json_encode($product['country']); ?>,
        base_price: basePrice,
        unit_price: unitPrice,
        quantity: quantity,
        spice: curSpice,
        size: curSize,
        extras: curExtras.map(e => e.name),
        instructions: notes
    };

    let cart = [];
    try {
        const raw = localStorage.getItem("biteora_cart_items");
        cart = raw ? JSON.parse(raw) : [];
        if (!Array.isArray(cart)) cart = [];
    } catch(e) {
        cart = [];
    }

    const matchIdx = cart.findIndex(i => 
        i.id === item.id &&
        i.spice === item.spice &&
        i.size === item.size &&
        JSON.stringify(i.extras) === JSON.stringify(item.extras)
    );

    if (matchIdx > -1) {
        cart[matchIdx].quantity += item.quantity;
    } else {
        cart.push(item);
    }

    localStorage.setItem("biteora_cart_items", JSON.stringify(cart));
    syncCartCount();
    showBiteoraToast(`Added ${quantity}x ${item.name} to your cart!`, "success");
}
</script>

<?php require_once __DIR__ . "/footer.php"; ?>
