<?php
$pageTitle = "Explore Menu & Shop | BITEORA";
$activePage = "menu";
require_once __DIR__ . "/header.php";

// Fetch all available products from database
$allProducts = getProducts($conn, ["is_available" => 1, "sort" => "id_asc"]);
$allCategories = getCategories($conn, true);

// Extract distinct cuisines from existing products
$cuisinesList = [
    ["name" => "All Cuisines", "slug" => "all", "flag" => "🌍"],
    ["name" => "Pakistani", "slug" => "pakistani", "flag" => "🇵🇰"],
    ["name" => "Italian", "slug" => "italian", "flag" => "🇮🇹"],
    ["name" => "Chinese", "slug" => "chinese", "flag" => "🇨🇳"],
    ["name" => "Mexican", "slug" => "mexican", "flag" => "🇲🇽"],
    ["name" => "Turkish", "slug" => "turkish", "flag" => "🇹🇷"],
    ["name" => "Japanese", "slug" => "japanese", "flag" => "🇯🇵"],
    ["name" => "Indian", "slug" => "indian", "flag" => "🇮🇳"],
    ["name" => "French", "slug" => "french", "flag" => "🇫🇷"],
];

$preselectedCuisine = strtolower(trim($_GET["cuisine"] ?? "all"));
$preselectedCategory = trim($_GET["category"] ?? "all");
$searchQuery = trim($_GET["search"] ?? "");
?>

<style>
/* MENU HEADER */
.menu-hero {
    background: linear-gradient(180deg, #ffffff, #f8f7f4);
    padding: 40px 0 25px;
    border-bottom: 1px solid var(--border);
    text-align: center;
}
.menu-eyebrow {
    color: var(--gold);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 8px;
    display: inline-block;
}
.menu-hero h1 {
    font-family: var(--serif);
    font-size: clamp(34px, 4vw, 50px);
    font-weight: 600;
    line-height: 1.2;
    margin-bottom: 10px;
}
.menu-hero p {
    color: var(--muted);
    font-size: 14px;
    max-width: 600px;
    margin: 0 auto;
}

/* CUISINE FILTER BAR */
.cuisine-bar {
    background: white;
    padding: 16px 0;
    border-bottom: 1px solid var(--border);
    position: sticky;
    top: 82px;
    z-index: 100;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
}
.cuisine-scroll {
    display: flex;
    align-items: center;
    gap: 10px;
    overflow-x: auto;
    padding-bottom: 4px;
    scrollbar-width: thin;
}
.cuisine-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 18px;
    border-radius: 30px;
    border: 1px solid var(--border-dark);
    background: var(--cream);
    color: var(--soft);
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    transition: var(--transition);
}
.cuisine-btn:hover {
    border-color: var(--gold);
    background: white;
    color: var(--gold);
}
.cuisine-btn.active {
    background: var(--black);
    color: white;
    border-color: var(--black);
}

/* CATEGORY & SEARCH TOOLBAR */
.shop-toolbar {
    padding: 30px 0 20px;
}
.toolbar-flex {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
}
.category-pills {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.cat-pill {
    padding: 7px 15px;
    border-radius: 20px;
    background: white;
    border: 1px solid var(--border);
    color: var(--muted);
    font-size: 12px;
    font-weight: 600;
    transition: var(--transition);
}
.cat-pill:hover {
    border-color: var(--gold);
    color: var(--text);
}
.cat-pill.active {
    background: var(--gold-pale);
    color: #73571e;
    border-color: var(--gold);
}

.filter-controls {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.search-box {
    position: relative;
    width: 250px;
}
.search-box input {
    width: 100%;
    padding: 9px 14px 9px 34px;
    border: 1px solid var(--border-dark);
    border-radius: 6px;
    background: white;
    font-size: 13px;
    outline: none;
}
.search-box input:focus {
    border-color: var(--gold);
}
.search-box span {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 14px;
    color: var(--muted);
}
.sort-select {
    padding: 9px 14px;
    border: 1px solid var(--border-dark);
    border-radius: 6px;
    background: white;
    font-size: 12px;
    font-weight: 600;
    color: var(--soft);
    outline: none;
}
.sort-select:focus {
    border-color: var(--gold);
}

/* RESULTS GRID */
.products-container {
    padding-bottom: 90px;
}
.results-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    font-size: 13px;
    color: var(--muted);
}
.products-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}
.food-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 8px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: var(--transition);
    box-shadow: var(--shadow-sm);
    cursor: pointer;
}
.food-card:hover {
    transform: translateY(-6px);
    border-color: var(--gold-light);
    box-shadow: var(--shadow-lg);
}
.food-card-img {
    position: relative;
    height: 225px;
    background: var(--cream2);
    overflow: hidden;
}
.food-card-img img {
    height: 100%;
    object-fit: cover;
    transition: transform .6s ease;
}
.food-card:hover .food-card-img img {
    transform: scale(1.06);
}
.card-tags {
    position: absolute;
    top: 14px;
    left: 14px;
    display: flex;
    gap: 6px;
    z-index: 2;
}
.tag-cuisine {
    background: rgba(23, 23, 22, 0.85);
    color: white;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    padding: 4px 9px;
    border-radius: 4px;
}
.tag-category {
    background: rgba(168, 137, 82, 0.9);
    color: white;
    font-size: 10px;
    font-weight: 700;
    padding: 4px 9px;
    border-radius: 4px;
}
.food-card-body {
    padding: 22px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.food-card-body h3 {
    font-family: var(--serif);
    font-size: 21px;
    margin-bottom: 7px;
    color: var(--black);
    font-weight: 600;
}
.food-card-desc {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 18px;
    flex: 1;
}
.food-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 15px;
    border-top: 1px solid #f1eee7;
}
.food-card-price {
    font-family: var(--serif);
    font-size: 20px;
    font-weight: 700;
    color: var(--black);
}
.food-card-price span {
    font-size: 13px;
    font-family: var(--sans);
    color: var(--muted);
    font-weight: 500;
}
.quick-add-btn {
    padding: 9px 16px;
    background: var(--cream2);
    color: var(--black);
    border: 1px solid var(--border-dark);
    border-radius: 5px;
    font-size: 12px;
    font-weight: 700;
    transition: var(--transition);
}
.food-card:hover .quick-add-btn {
    background: var(--gold);
    color: white;
    border-color: var(--gold);
}

.empty-menu {
    grid-column: 1 / -1;
    text-align: center;
    padding: 80px 20px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
}
.empty-menu h3 {
    font-family: var(--serif);
    font-size: 24px;
    margin-bottom: 8px;
}

/* =========================================================
   CUSTOMIZATION MODAL
========================================================= */
.custom-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 2000;
    background: rgba(15, 15, 13, 0.75);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.custom-modal-overlay.open {
    display: flex;
    animation: modalFadeIn .25s ease;
}
@keyframes modalFadeIn {
    from { opacity: 0; transform: scale(0.97); }
    to { opacity: 1; transform: scale(1); }
}
.custom-modal {
    background: white;
    width: min(650px, 100%);
    max-height: 90vh;
    border-radius: 14px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 25px 80px rgba(0,0,0,0.3);
}
.modal-header-img {
    position: relative;
    height: 220px;
    background: var(--cream2);
}
.modal-header-img img {
    height: 100%;
    object-fit: cover;
}
.modal-close-btn {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.9);
    border: none;
    font-size: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
}
.modal-close-btn:hover {
    background: white;
    transform: rotate(90deg);
}
.modal-scroll-body {
    padding: 25px 30px;
    overflow-y: auto;
    flex: 1;
}
.modal-dish-title {
    font-family: var(--serif);
    font-size: 26px;
    margin-bottom: 6px;
}
.modal-dish-meta {
    display: flex;
    gap: 10px;
    margin-bottom: 12px;
}
.modal-dish-desc {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.7;
    margin-bottom: 22px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border);
}

.custom-section {
    margin-bottom: 22px;
}
.custom-section-title {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.custom-section-title span.badge {
    font-size: 10px;
    background: var(--cream2);
    padding: 3px 8px;
    border-radius: 12px;
    color: var(--muted);
    font-weight: 600;
}
.option-chips {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
}
.chip-btn {
    padding: 10px 12px;
    border: 1px solid var(--border-dark);
    border-radius: 6px;
    background: white;
    font-size: 12px;
    font-weight: 600;
    text-align: center;
    transition: var(--transition);
    cursor: pointer;
}
.chip-btn:hover {
    border-color: var(--gold);
}
.chip-btn.active {
    background: #171716;
    color: white;
    border-color: #171716;
}
.chip-btn small {
    display: block;
    font-size: 10px;
    color: #999;
    margin-top: 2px;
}
.chip-btn.active small {
    color: var(--gold-light);
}

.extras-list {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}
.extra-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 14px;
    border: 1px solid var(--border);
    border-radius: 6px;
    background: var(--cream);
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
    transition: var(--transition);
}
.extra-item:hover {
    border-color: var(--gold);
}
.extra-item.selected {
    background: #fbf7ee;
    border-color: var(--gold);
}
.extra-item input {
    margin-right: 8px;
}

.modal-footer-action {
    padding: 20px 30px;
    background: white;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}
.qty-stepper {
    display: flex;
    align-items: center;
    border: 1px solid var(--border-dark);
    border-radius: 6px;
    background: var(--cream);
}
.qty-stepper button {
    width: 38px;
    height: 38px;
    border: none;
    background: transparent;
    font-size: 18px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
}
.qty-stepper button:hover {
    color: var(--gold);
}
.qty-stepper span {
    width: 35px;
    text-align: center;
    font-weight: 700;
    font-size: 14px;
}
.modal-add-cart-btn {
    flex: 1;
    padding: 14px 20px;
    background: var(--black);
    color: white;
    border: 1px solid var(--black);
    border-radius: 6px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .5px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: var(--transition);
}
.modal-add-cart-btn:hover {
    background: var(--gold);
    border-color: var(--gold);
    transform: translateY(-2px);
}

@media (max-width: 900px) {
    .products-grid { grid-template-columns: repeat(2, 1fr); }
    .toolbar-flex { flex-direction: column; align-items: stretch; }
}
@media (max-width: 600px) {
    .products-grid { grid-template-columns: 1fr; }
    .option-chips { grid-template-columns: 1fr 1fr; }
    .extras-list { grid-template-columns: 1fr; }
    .modal-scroll-body { padding: 20px 15px; }
    .modal-footer-action { padding: 15px; }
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

<div class="menu-hero">
    <div class="container">
        <span class="menu-eyebrow">WORLD-CLASS DINING</span>
        <h1>Explore Our Menu</h1>
        <p>From aromatic royal biryanis and clay-oven karahis to Tuscan pastas and Turkish kebabs—customized just the way you like.</p>
    </div>
</div>

<!-- CUISINE TABS (PRESERVED COUNTRY FEATURE WITH 1-CLICK STREAMLINED FILTERING) -->
<div class="cuisine-bar">
    <div class="container">
        <div class="cuisine-scroll">
            <?php foreach ($cuisinesList as $c): 
                $isActive = ($preselectedCuisine === $c["slug"]) || ($preselectedCuisine === "" && $c["slug"] === "all");
            ?>
                <button class="cuisine-btn <?php echo $isActive ? 'active' : ''; ?>" 
                        data-cuisine="<?php echo htmlspecialchars($c['slug']); ?>"
                        onclick="selectCuisine('<?php echo htmlspecialchars($c['slug']); ?>', this)">
                    <span><?php echo $c["flag"]; ?></span>
                    <span><?php echo htmlspecialchars($c["name"]); ?></span>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<main class="products-container">
    <div class="container">
        <!-- TOOLBAR: CATEGORIES + SEARCH + SORT -->
        <div class="shop-toolbar">
            <div class="toolbar-flex">
                <div class="category-pills" id="categoryPills">
                    <button class="cat-pill active" data-cat="all" onclick="selectCategory('all', this)">All Categories</button>
                    <?php foreach ($allCategories as $cat): ?>
                        <button class="cat-pill" 
                                data-cat="<?php echo htmlspecialchars($cat['name']); ?>" 
                                onclick="selectCategory('<?php echo htmlspecialchars(addslashes($cat['name'])); ?>', this)">
                            <?php echo htmlspecialchars($cat['emoji'] . ' ' . $cat['name']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="filter-controls">
                    <div class="search-box">
                        <span>🔍</span>
                        <input type="search" id="menuSearch" placeholder="Search dishes..." value="<?php echo htmlspecialchars($searchQuery); ?>" oninput="applyFilters()">
                    </div>

                    <select class="sort-select" id="sortSelect" onchange="applyFilters()">
                        <option value="featured">Featured / Default</option>
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                        <option value="name_asc">Name: A to Z</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="results-info">
            <span id="resultsCount">Loading dishes...</span>
            <span style="color:var(--gold); font-size:12px;">★ Tap any dish to customize spice, sizes & toppings</span>
        </div>

        <!-- DISHES GRID -->
        <div class="products-grid" id="dishesGrid"></div>
    </div>
</main>

<!-- POLISHED PRODUCT CUSTOMIZATION MODAL (COMBINING SPICE, SIZES, TOPPINGS, EXTRAS) -->
<div class="custom-modal-overlay" id="customModal" onclick="if(event.target===this)closeCustomModal()">
    <div class="custom-modal">
        <div class="modal-header-img">
            <img id="modalDishImg" src="" alt="Dish preview">
            <button class="modal-close-btn" onclick="closeCustomModal()" aria-label="Close modal">×</button>
        </div>

        <div class="modal-scroll-body">
            <div class="modal-dish-meta">
                <span class="tag-cuisine" id="modalDishCuisine">Pakistani</span>
                <span class="tag-category" id="modalDishCategory">Biryani</span>
            </div>
            <h2 class="modal-dish-title" id="modalDishTitle">Classic Chicken Biryani</h2>
            <p class="modal-dish-desc" id="modalDishDesc">Aromatic basmati rice cooked with saffron, whole spices, and tender chicken.</p>

            <!-- CUSTOMIZATION 1: SPICE LEVEL -->
            <div class="custom-section">
                <div class="custom-section-title">
                    <span>1. Select Spice Level</span>
                    <span class="badge">Included</span>
                </div>
                <div class="option-chips" id="spiceOptions">
                    <div class="chip-btn" data-value="Mild" onclick="selectSpice('Mild', this)">
                        <span>Mild 🟢</span>
                        <small>Gentle & Fragrant</small>
                    </div>
                    <div class="chip-btn active" data-value="Normal" onclick="selectSpice('Normal', this)">
                        <span>Normal 🟡</span>
                        <small>Chef's Balance</small>
                    </div>
                    <div class="chip-btn" data-value="Spicy" onclick="selectSpice('Spicy', this)">
                        <span>Spicy 🌶️</span>
                        <small>Bold & Fiery</small>
                    </div>
                </div>
            </div>

            <!-- CUSTOMIZATION 2: PORTION / SIZE -->
            <div class="custom-section">
                <div class="custom-section-title">
                    <span>2. Choose Portion Size</span>
                    <span class="badge">Select One</span>
                </div>
                <div class="option-chips" id="sizeOptions">
                    <div class="chip-btn active" data-value="Regular" data-add="0" onclick="selectSize('Regular', 0, this)">
                        <span>Regular</span>
                        <small>Single Portion</small>
                    </div>
                    <div class="chip-btn" data-value="Large" data-add="200" onclick="selectSize('Large', 200, this)">
                        <span>Large (+Rs 200)</span>
                        <small>Hearty Serving</small>
                    </div>
                    <div class="chip-btn" data-value="Family" data-add="500" onclick="selectSize('Family', 500, this)">
                        <span>Family (+Rs 500)</span>
                        <small>Feast Platter</small>
                    </div>
                </div>
            </div>
<!-- CUSTOMIZATION 3: DELICIOUS EXTRAS & ADD-ONS -->
<div class="custom-section">
    <div class="custom-section-title">
        <span>3. Delicious Add-ons & Extras</span>
        <span class="badge">Optional</span>
    </div>

    <!-- NORMAL FOOD EXTRAS -->
    <div class="extras-list" id="normalExtras">
        <label class="extra-item" onclick="toggleExtra(this, 'Extra Cheese', 120)">
            <span><input type="checkbox"> Extra Cheese</span>
            <span style="color:var(--gold);">+Rs 120</span>
        </label>

        <label class="extra-item" onclick="toggleExtra(this, 'Garlic Sauce', 80)">
            <span><input type="checkbox"> Garlic Dip</span>
            <span style="color:var(--gold);">+Rs 80</span>
        </label>

        <label class="extra-item" onclick="toggleExtra(this, 'Extra Meat', 250)">
            <span><input type="checkbox"> Extra Meat / Patty</span>
            <span style="color:var(--gold);">+Rs 250</span>
        </label>

        <label class="extra-item" onclick="toggleExtra(this, 'Chilled Drink', 150)">
            <span><input type="checkbox"> Chilled Soft Drink</span>
            <span style="color:var(--gold);">+Rs 150</span>
        </label>
    </div>

    <!-- SWEET PRODUCT TOPPINGS -->
    <div class="extras-list" id="sweetExtras" style="display:none;">
        <label class="extra-item" onclick="toggleExtra(this, 'Extra Chocolate Sauce', 80)">
            <span><input type="checkbox"> Extra Chocolate Sauce</span>
            <span style="color:var(--gold);">+Rs 80</span>
        </label>

        <label class="extra-item" onclick="toggleExtra(this, 'Whipped Cream', 100)">
            <span><input type="checkbox"> Whipped Cream</span>
            <span style="color:var(--gold);">+Rs 100</span>
        </label>

        <label class="extra-item" onclick="toggleExtra(this, 'Extra Nuts', 120)">
            <span><input type="checkbox"> Extra Nuts</span>
            <span style="color:var(--gold);">+Rs 120</span>
        </label>

        <label class="extra-item" onclick="toggleExtra(this, 'Extra Strawberry Topping', 100)">
            <span><input type="checkbox"> Extra Strawberry Topping</span>
            <span style="color:var(--gold);">+Rs 100</span>
        </label>
    </div>
</div>

            <!-- CUSTOMIZATION 4: SPECIAL INSTRUCTIONS -->
            <div class="custom-section">
                <div class="custom-section-title">
                    <span>Special Instructions</span>
                    <span class="badge">Optional</span>
                </div>
                <input type="text" id="modalInstructions" placeholder="e.g. Less oil, extra raita, dressing on the side..." 
                       style="width:100%; padding:10px 14px; border:1px solid var(--border-dark); border-radius:6px; font-size:12px;">
            </div>
        </div>

        <div class="modal-footer-action">
            <div class="qty-stepper">
                <button type="button" onclick="changeModalQty(-1)">−</button>
                <span id="modalQtyDisplay">1</span>
                <button type="button" onclick="changeModalQty(1)">＋</button>
            </div>

            <button type="button" class="modal-add-cart-btn" onclick="commitAddToCart()">
                <span>Add to Cart</span>
                <span id="modalTotalDisplay">Rs 0</span>
            </button>
        </div>
    </div>
</div>

<script>
"use strict";

// Real database products loaded via PHP
const rawProducts = <?php echo json_encode($allProducts, JSON_UNESCAPED_UNICODE); ?>;

let currentCuisine = <?php echo json_encode($preselectedCuisine); ?> || "all";
let currentCategory = <?php echo json_encode($preselectedCategory); ?> || "all";

// Remember cuisine in localStorage if not specified in URL
if (currentCuisine === "all") {
    const savedCuisine = localStorage.getItem("biteora_preferred_cuisine");
    if (savedCuisine && savedCuisine !== "all") {
        currentCuisine = savedCuisine;
        document.querySelectorAll(".cuisine-btn").forEach(btn => {
            btn.classList.toggle("active", btn.dataset.cuisine === currentCuisine);
        });
    }
}

// Active modal state
let activeDish = null;
let selectedSpice = "Normal";
let selectedSize = "Regular";
let sizeAddonPrice = 0;
let selectedExtras = [];
let modalQuantity = 1;

function isSweetProduct(dish) {
    const category = String(dish.category || "").toLowerCase();
    const name = String(dish.name || "").toLowerCase();

    const sweetCategory =
        /dessert|sweet|mithai|ice\s*cream|milk\s*shake|milkshake|shake/.test(category);

    const sweetName =
        /\b(baklawa|baklava|ice\s*cream|milk\s*shake|milkshake|cake|brownie|kheer|halwa|gulab\s*jamun|ras\s*malai|custard|pudding|donut|doughnut|cookie|waffle|pancake|falooda|kulfi|cheesecake|pastry|tart|mousse|fudge|ladoo|laddu|barfi|jalebi|rasgulla|trifle|macaron|cupcake)\b/.test(name);

    return sweetCategory || sweetName;
}

function selectCuisine(cuisineSlug, btn) {
    currentCuisine = cuisineSlug;
    localStorage.setItem("biteora_preferred_cuisine", cuisineSlug);
    document.querySelectorAll(".cuisine-btn").forEach(b => b.classList.remove("active"));
    if (btn) btn.classList.add("active");
    applyFilters();
}

function selectCategory(catName, btn) {
    currentCategory = catName;
    document.querySelectorAll(".cat-pill").forEach(p => p.classList.remove("active"));
    if (btn) btn.classList.add("active");
    applyFilters();
}

function applyFilters() {
    const searchQuery = document.getElementById("menuSearch").value.toLowerCase().trim();
    const sortBy = document.getElementById("sortSelect").value;

    let filtered = rawProducts.filter(item => {
        // Cuisine filter
        if (currentCuisine !== "all" && item.country.toLowerCase() !== currentCuisine.toLowerCase()) {
            return false;
        }
        // Category filter
        if (currentCategory !== "all" && item.category.toLowerCase() !== currentCategory.toLowerCase()) {
            return false;
        }
        // Search filter
        if (searchQuery) {
            const matchName = item.name.toLowerCase().includes(searchQuery);
            const matchDesc = (item.description || "").toLowerCase().includes(searchQuery);
            const matchCat = (item.category || "").toLowerCase().includes(searchQuery);
            const matchCuisine = (item.country || "").toLowerCase().includes(searchQuery);
            if (!matchName && !matchDesc && !matchCat && !matchCuisine) return false;
        }
        return true;
    });

    // Sorting
    if (sortBy === "price_asc") {
        filtered.sort((a, b) => parseFloat(a.price) - parseFloat(b.price));
    } else if (sortBy === "price_desc") {
        filtered.sort((a, b) => parseFloat(b.price) - parseFloat(a.price));
    } else if (sortBy === "name_asc") {
        filtered.sort((a, b) => a.name.localeCompare(b.name));
    }

    renderDishes(filtered);
}

function renderDishes(dishes) {
    const grid = document.getElementById("dishesGrid");
    const countEl = document.getElementById("resultsCount");

    countEl.textContent = `Showing ${dishes.length} dish${dishes.length === 1 ? '' : 'es'}`;

    if (dishes.length === 0) {
        grid.innerHTML = `
            <div class="empty-menu">
                <span style="font-size:35px; display:inline-block; margin-bottom:12px;">🍽️</span>
                <h3>No dishes found</h3>
                <p style="color:var(--muted); font-size:14px; margin-bottom:20px;">We couldn't find any dish matching your selection.</p>
                <button class="cuisine-btn active" onclick="resetFilters()">View Full Menu</button>
            </div>
        `;
        return;
    }

    grid.innerHTML = dishes.map(dish => {
        const priceFmt = "Rs " + parseFloat(dish.price).toLocaleString("en-PK");
        const imgUrl = dish.image || "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=700&q=80";
        return `
            <article class="food-card" onclick="openCustomModal(${dish.id})">
                <div class="food-card-img">
                    <img src="${escapeHtml(imgUrl)}" alt="${escapeHtml(dish.name)}" loading="lazy">
                    <div class="card-tags">
                        <span class="tag-cuisine">${escapeHtml(dish.country)}</span>
                        <span class="tag-category">${escapeHtml(dish.category || 'Special')}</span>
                    </div>
                </div>
                <div class="food-card-body">
                    <h3>${escapeHtml(dish.name)}</h3>
                    <p class="food-card-desc">${escapeHtml(dish.description || dish.country + ' Cuisine')}</p>
                    <div class="food-card-footer">
                        <div class="food-card-price">${priceFmt}</div>
                        <button class="quick-add-btn" type="button">Customize & Add ＋</button>
                    </div>
                </div>
            </article>
        `;
    }).join("");
}

function resetFilters() {
    currentCuisine = "all";
    currentCategory = "all";
    document.getElementById("menuSearch").value = "";
    document.querySelectorAll(".cuisine-btn").forEach(b => b.classList.toggle("active", b.dataset.cuisine === "all"));
    document.querySelectorAll(".cat-pill").forEach(p => p.classList.toggle("active", p.dataset.cat === "all"));
    applyFilters();
}

function openCustomModal(dishId) {
    activeDish = rawProducts.find(p => parseInt(p.id, 10) === parseInt(dishId, 10));
    if (!activeDish) return;

   // Reset modal state
const sweetProduct = isSweetProduct(activeDish);

selectedSpice = sweetProduct ? "N/A" : "Normal";
selectedSize = "Regular";
    selectedExtras = [];
    modalQuantity = 1;
    document.getElementById("modalInstructions").value = "";

    document.getElementById("spiceOptions")
    .closest(".custom-section").style.display = sweetProduct ? "none" : "";

    // Show correct extras for selected product
document.getElementById("normalExtras").style.display =
    sweetProduct ? "none" : "grid";

document.getElementById("sweetExtras").style.display =
    sweetProduct ? "grid" : "none";

    // Reset chips
    document.querySelectorAll("#spiceOptions .chip-btn").forEach(c => c.classList.toggle("active", c.dataset.value === "Normal"));
    document.querySelectorAll("#sizeOptions .chip-btn").forEach(c => c.classList.toggle("active", c.dataset.value === "Regular"));
    document.querySelectorAll(".extra-item").forEach(item => {
        item.classList.remove("selected");
        const cb = item.querySelector("input[type=checkbox]");
        if (cb) cb.checked = false;
    });

    // Populate data
    document.getElementById("modalDishTitle").textContent = activeDish.name;
    document.getElementById("modalDishDesc").textContent = activeDish.description || (activeDish.country + " specialty dish.");
    document.getElementById("modalDishCuisine").textContent = activeDish.country;
    document.getElementById("modalDishCategory").textContent = activeDish.category || "Special";
    document.getElementById("modalDishImg").src = activeDish.image || "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=700&q=80";

    updateModalPrice();
    document.getElementById("customModal").classList.add("open");
}

function closeCustomModal() {
    document.getElementById("customModal").classList.remove("open");
    activeDish = null;
}

function selectSpice(spice, btn) {
    selectedSpice = spice;
    document.querySelectorAll("#spiceOptions .chip-btn").forEach(c => c.classList.remove("active"));
    if (btn) btn.classList.add("active");
}

function selectSize(size, addon, btn) {
    selectedSize = size;
    sizeAddonPrice = parseFloat(addon);
    document.querySelectorAll("#sizeOptions .chip-btn").forEach(c => c.classList.remove("active"));
    if (btn) btn.classList.add("active");
    updateModalPrice();
}

function toggleExtra(labelEl, extraName, price) {
    const cb = labelEl.querySelector("input[type=checkbox]");
    // Delay to let native click finish
    setTimeout(() => {
        const isChecked = cb.checked;
        labelEl.classList.toggle("selected", isChecked);

        if (isChecked) {
            if (!selectedExtras.some(e => e.name === extraName)) {
                selectedExtras.push({ name: extraName, price: price });
            }
        } else {
            selectedExtras = selectedExtras.filter(e => e.name !== extraName);
        }
        updateModalPrice();
    }, 10);
}

function changeModalQty(delta) {
    modalQuantity = Math.max(1, Math.min(25, modalQuantity + delta));
    document.getElementById("modalQtyDisplay").textContent = modalQuantity;
    updateModalPrice();
}

function updateModalPrice() {
    if (!activeDish) return;
    const base = parseFloat(activeDish.price);
    const extrasTotal = selectedExtras.reduce((sum, e) => sum + e.price, 0);
    const unitPrice = base + sizeAddonPrice + extrasTotal;
    const finalTotal = unitPrice * modalQuantity;

    document.getElementById("modalTotalDisplay").textContent = "Rs " + finalTotal.toLocaleString("en-PK");
}

function commitAddToCart() {
    if (!activeDish) return;

    const base = parseFloat(activeDish.price);
    const extrasTotal = selectedExtras.reduce((sum, e) => sum + e.price, 0);
    const unitPrice = base + sizeAddonPrice + extrasTotal;
    const instructions = document.getElementById("modalInstructions").value.trim();

    const cartItem = {
        id: activeDish.id,
        name: activeDish.name,
        image: activeDish.image,
        category: activeDish.category,
        country: activeDish.country,
        base_price: base,
        unit_price: unitPrice,
        quantity: modalQuantity,
        spice: selectedSpice,
        size: selectedSize,
        extras: selectedExtras.map(e => e.name),
        instructions: instructions
    };

    // Save to localStorage
    let stored = [];
    try {
        const raw = localStorage.getItem("biteora_cart_items");
        stored = raw ? JSON.parse(raw) : [];
        if (!Array.isArray(stored)) stored = [];
    } catch(e) {
        stored = [];
    }

    // Check if duplicate customization exists
    const matchIndex = stored.findIndex(i => 
        i.id === cartItem.id &&
        i.spice === cartItem.spice &&
        i.size === cartItem.size &&
        JSON.stringify(i.extras) === JSON.stringify(cartItem.extras)
    );

    if (matchIndex > -1) {
        stored[matchIndex].quantity += cartItem.quantity;
    } else {
        stored.push(cartItem);
    }

    localStorage.setItem("biteora_cart_items", JSON.stringify(stored));
    syncCartCount();

    showBiteoraToast(`Added ${modalQuantity}x ${activeDish.name} to cart!`, "success");
    closeCustomModal();
}

function escapeHtml(text) {
    return String(text || '').replace(/[&<>"']/g, function(m) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
    });
}

// Initial render
document.addEventListener("DOMContentLoaded", () => {
    applyFilters();
});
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