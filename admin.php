<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/backend.php";

// Server-side security check: Only authorized admins can access!
requireAdmin();

$adminUser = getCurrentUser();

// Fetch live database records
$stats = getDashboardStats($conn);
$salesChart = getSalesChartData($conn);
$allOrders = getAllOrders($conn);
$allProducts = getAdminProducts($conn);
$allCategories = getCategories($conn, false);
$allCustomers = getAllCustomers($conn);
$allMessages = getContactMessages($conn);
$allReservations = getReservations($conn);
$allCoupons = getCoupons($conn);
$storeSettings = getStoreSettings($conn);

// Prepare order items map for instant modal viewing
$ordersWithItems = [];
foreach ($allOrders as $o) {
    $items = getOrderItems($conn, (int)$o["id"]);
    $formattedItems = [];
    foreach ($items as $it) {
        $customs = [];
        if (!empty($it["customizations"])) {
            $decoded = json_decode($it["customizations"], true);
            if (is_array($decoded)) {
                $customs = $decoded;
            }
        }
        $formattedItems[] = [
            "id" => $it["id"],
            "name" => $it["product_name"],
            "quantity" => (int)$it["quantity"],
            "price" => (float)$it["price"],
            "item_total" => (float)($it["item_total"] ?? ($it["price"] * $it["quantity"])),
            "customizations" => $customs
        ];
    }
    $o["items"] = $formattedItems;
    $ordersWithItems[] = $o;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BITEORA | Administrator Dashboard</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --black: #171713;
    --gold: #b89562;
    --gold-dark: #8c6d3d;
    --gold-light: #e8d7be;
    --cream: #f8f6f0;
    --white: #ffffff;
    --muted: #81766a;
    --border: #e8dfd2;
    --border-subtle: #f0eae1;
    --green: #26845b;
    --green-bg: #e2f4e9;
    --red: #c74747;
    --red-bg: #fbe5e2;
    --blue: #385c9c;
    --blue-bg: #e5edff;
    --amber: #b37419;
    --amber-bg: #fff1d7;
    --shadow: 0 8px 28px rgba(35, 30, 15, 0.06);
    --shadow-lg: 0 16px 40px rgba(35, 30, 15, 0.12);
}

* { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: "DM Sans", Arial, sans-serif;
    background: var(--cream);
    color: #4a4036;
    line-height: 1.6;
}
button, input, select, textarea { font-family: inherit; }
button { cursor: pointer; }
a { text-decoration: none; color: inherit; }

.layout { min-height: 100vh; }

/* SIDEBAR WITH PRESERVED BITEORA COLORS */
.sidebar {
    position: fixed;
    inset: 0 auto 0 0;
    width: 250px;
    background: #ffffff;
    color: #4a4036;
    border-right: 1px solid #e8dfd2;
    padding: 25px 16px;
    overflow-y: auto;
    z-index: 100;
    transition: transform .25s ease;
}
.sidebar .brand {
    font-family: "Playfair Display", Georgia, serif;
    font-size: 26px;
    letter-spacing: 3px;
    color: #b89562;
    font-weight: 700;
    padding: 0 12px 2px;
}
.sidebar .brand span { color: #171713; }
.sidebar .brand-sub {
    font-size: 9px;
    letter-spacing: 2px;
    color: #81766a;
    padding: 0 12px 24px;
    font-weight: 600;
}
.side-label {
    font-size: 10px;
    letter-spacing: 1.8px;
    color: #81766a;
    font-weight: 700;
    margin: 18px 12px 8px;
    text-transform: uppercase;
}
.nav-item {
    width: 100%;
    border: 0;
    background: transparent;
    color: #4a4036;
    text-align: left;
    padding: 11px 14px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 3px 0;
    font-size: 13px;
    font-weight: 500;
    transition: .2s ease;
}
.nav-item:hover {
    background: #f3e9da;
    color: #3d332b;
}
.nav-item.active {
    background: #e8d7be;
    color: #3d332b;
    font-weight: 700;
}
.nav-icon {
    width: 20px;
    text-align: center;
    font-size: 15px;
}
.nav-badge {
    margin-left: auto;
    background: var(--red);
    color: white;
    font-size: 10px;
    padding: 2px 7px;
    border-radius: 10px;
    font-weight: 700;
}
.sidebar-bottom {
    margin-top: 35px;
    padding: 16px 12px;
    border-top: 1px solid #e8dfd2;
    color: #81766a;
    font-size: 11px;
    line-height: 1.8;
}
.sidebar-bottom strong {
    color: #b89562;
}

/* MAIN CONTENT */
.main {
    margin-left: 250px;
    min-height: 100vh;
}
.topbar {
    height: 75px;
    padding: 0 32px;
    background: white;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    position: sticky;
    top: 0;
    z-index: 90;
}
.topbar h1 {
    font-family: "Playfair Display", Georgia, serif;
    font-size: 24px;
    font-weight: 600;
    color: #3d332b;
}
.top-actions {
    display: flex;
    align-items: center;
    gap: 14px;
}
.admin-badge {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 14px;
    background: var(--cream);
    border: 1px solid var(--border);
    border-radius: 30px;
}
.admin-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #b89562;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 13px;
}
.admin-meta {
    font-size: 12px;
    line-height: 1.4;
}
.admin-meta small {
    display: block;
    color: var(--muted);
    font-size: 10px;
}
.mobile-toggle {
    display: none;
    border: 1px solid var(--border);
    background: white;
    border-radius: 6px;
    width: 38px;
    height: 38px;
    font-size: 18px;
}

.content {
    padding: 30px;
    max-width: 1600px;
    margin: auto;
}
.section {
    display: none;
}
.section.active {
    display: block;
    animation: fade .2s ease;
}
@keyframes fade {
    from { opacity: 0; transform: translateY(4px); }
    to { opacity: 1; transform: translateY(0); }
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}
.section-header h2 {
    font-family: "Playfair Display", Georgia, serif;
    font-size: 25px;
    font-weight: 600;
    color: #3d332b;
}
.section-header p {
    color: var(--muted);
    font-size: 12px;
    margin-top: 4px;
}

/* BUTTONS */
.primary-btn, .secondary-btn, .danger-btn {
    border: none;
    border-radius: 6px;
    padding: 10px 18px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .3px;
    transition: .2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.primary-btn {
    background: #171713;
    color: white;
}
.primary-btn:hover {
    background: #b89562;
    transform: translateY(-1px);
}
.secondary-btn {
    background: #eeeae0;
    color: #4a4036;
}
.secondary-btn:hover {
    background: #e2d9ca;
}
.danger-btn {
    background: var(--red-bg);
    color: var(--red);
}
.danger-btn:hover {
    background: #f8cfcb;
}

/* METRICS CARDS */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 25px;
}
.stat-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 20px 22px;
    box-shadow: var(--shadow);
}
.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: var(--muted);
    font-size: 12px;
    font-weight: 600;
}
.stat-icon {
    width: 38px;
    height: 38px;
    border-radius: 8px;
    background: #fdf7ec;
    border: 1px solid #f2e3c8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}
.stat-number {
    font-family: "Playfair Display", Georgia, serif;
    font-size: 27px;
    font-weight: 700;
    margin-top: 14px;
    color: #171713;
}
.stat-note {
    font-size: 11px;
    color: var(--muted);
    margin-top: 6px;
}

/* CHARTS & RECENT ORDERS SPLIT */
.dashboard-grid {
    display: grid;
    grid-template-columns: 1.35fr 1fr;
    gap: 20px;
    margin-bottom: 25px;
}
.panel {
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--shadow);
}
.panel-header {
    padding: 18px 22px;
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.panel-header h3 {
    font-family: "Playfair Display", Georgia, serif;
    font-size: 18px;
    font-weight: 600;
}
.panel-body {
    padding: 20px 22px;
}

/* CHART BARS */
.chart-bars-wrap {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    height: 180px;
    padding: 20px 10px 10px;
    gap: 12px;
}
.chart-col {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    height: 100%;
    justify-content: flex-end;
}
.chart-bar-fill {
    width: 100%;
    max-width: 36px;
    background: #b89562;
    border-radius: 5px 5px 0 0;
    transition: height .4s ease;
    min-height: 4px;
}
.chart-label {
    font-size: 10px;
    color: var(--muted);
    margin-top: 8px;
    text-align: center;
}
.chart-val {
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 5px;
    color: #4a4036;
}

/* DATA TABLES */
.table-wrap {
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow-x: auto;
    box-shadow: var(--shadow);
}
table {
    border-collapse: collapse;
    width: 100%;
    min-width: 720px;
}
th {
    text-align: left;
    background: #fcfbf8;
    color: var(--muted);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
    padding: 14px 18px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}
td {
    padding: 14px 18px;
    border-top: 1px solid var(--border-subtle);
    font-size: 12px;
    vertical-align: middle;
}
tbody tr:hover {
    background: #fbf9f4;
}

/* STATUS BADGES */
.status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}
.status-badge.Pending { background: var(--amber-bg); color: var(--amber); }
.status-badge.Confirmed, .status-badge.Preparing { background: var(--blue-bg); color: var(--blue); }
.status-badge.Ready, .status-badge.Dispatched { background: #f3ecdc; color: #8c6d3d; }
.status-badge.Delivered, .status-badge.Completed, .status-badge.resolved, .status-badge.Active { background: var(--green-bg); color: var(--green); }
.status-badge.Cancelled, .status-badge.Inactive { background: var(--red-bg); color: var(--red); }
.status-badge.new { background: #ffe9d6; color: #b85414; }
.status-badge.read { background: #eef1f6; color: #475a75; }

/* TOOLBAR */
.toolbar {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}
.toolbar input, .toolbar select {
    border: 1px solid var(--border);
    background: white;
    border-radius: 6px;
    padding: 9px 14px;
    font-size: 12px;
    color: #4a4036;
    outline: none;
}
.toolbar input { min-width: 260px; }
.toolbar select { min-width: 140px; }

/* PRODUCT THUMBNAIL */
.td-product {
    display: flex;
    align-items: center;
    gap: 12px;
}
.td-img {
    width: 44px;
    height: 44px;
    border-radius: 6px;
    object-fit: cover;
    background: #f0eae1;
    border: 1px solid var(--border);
}
.td-name {
    font-weight: 700;
    font-size: 13px;
    color: #171713;
}
.td-sub {
    font-size: 11px;
    color: var(--muted);
}

/* ACTION BUTTONS */
.action-btns {
    display: flex;
    gap: 6px;
}
.btn-sm {
    border: 1px solid var(--border);
    background: white;
    border-radius: 4px;
    padding: 6px 10px;
    font-size: 11px;
    font-weight: 600;
    transition: .15s;
}
.btn-sm:hover {
    background: #f4efdf;
    border-color: #b89562;
}
.btn-sm.delete {
    color: var(--red);
}
.btn-sm.delete:hover {
    background: var(--red-bg);
}

/* SETTINGS FORM */
.settings-grid {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 25px;
}
.settings-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 30px;
    box-shadow: var(--shadow);
}
.settings-card h3 {
    font-family: "Playfair Display", Georgia, serif;
    font-size: 19px;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--border);
}
.form-group {
    margin-bottom: 18px;
}
.form-group label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    color: #4a4036;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.form-group input, .form-group textarea, .form-group select {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 13px;
    background: white;
    color: #171713;
}
.form-group input:focus, .form-group textarea:focus, .form-group select:focus {
    outline: none;
    border-color: var(--gold);
}
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

/* MODAL OVERLAY */
.admin-modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(23, 23, 19, 0.65);
    backdrop-filter: blur(3px);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.admin-modal-overlay.open {
    display: flex;
    animation: fade .2s ease;
}
.admin-modal {
    background: white;
    width: min(680px, 100%);
    max-height: 90vh;
    border-radius: 12px;
    overflow-y: auto;
    box-shadow: var(--shadow-lg);
}
.modal-header {
    padding: 18px 24px;
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.modal-header h3 {
    font-family: "Playfair Display", Georgia, serif;
    font-size: 20px;
}
.modal-close {
    border: none;
    background: #f0eae1;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    font-size: 18px;
}
.modal-body {
    padding: 24px;
}
.modal-footer {
    padding: 16px 24px;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

/* TOAST */
.admin-toast-container {
    position: fixed;
    right: 25px;
    bottom: 25px;
    z-index: 2000;
    display: grid;
    gap: 10px;
}
.admin-toast {
    background: #171713;
    color: white;
    padding: 14px 20px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    box-shadow: var(--shadow-lg);
    border-left: 4px solid var(--gold);
    animation: fade .2s ease;
    display: flex;
    align-items: center;
    gap: 10px;
}
.admin-toast.success { border-left-color: var(--green); }
.admin-toast.error { border-left-color: var(--red); }

@media (max-width: 1100px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .dashboard-grid { grid-template-columns: 1fr; }
    .settings-grid { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
    .sidebar { transform: translateX(-100%); }
    .sidebar.open { transform: translateX(0); }
    .main { margin-left: 0; }
    .mobile-toggle { display: block; }
    .stats-grid { grid-template-columns: 1fr; }
    .content { padding: 18px 15px; }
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












/* ===== BITEORA COMPLETE THEME SYSTEM ===== */

#biteoraThemeWidget {
    position: fixed !important;
    right: 22px !important;
    bottom: 24px !important;
    z-index: 999999 !important;
    font-family: inherit;
}

#biteoraThemeToggle {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #e7c39e;
    border-radius: 50%;
    background: #d8b18a;
    color: #171717;
    font-size: 23px;
    cursor: pointer;
    box-shadow: 0 5px 22px #0004;
    transition: .25s ease;
}

#biteoraThemeToggle:hover {
    transform: scale(1.08);
}

#biteoraThemeIcon {
    display: inline-block;
    color: #171717;
    font-size: 23px;
}

.biteora-theme-panel {
    position: absolute;
    right: 0;
    bottom: 60px;
    width: 172px;
    padding: 10px;
    border: 1px solid #51463b;
    border-radius: 15px;
    background: #202020;
    box-shadow: 0 12px 35px #0006;
    opacity: 0;
    visibility: hidden;
    transform: translateY(8px) scale(.96);
    transform-origin: bottom right;
    transition: .22s ease;
}

#biteoraThemeWidget.open .biteora-theme-panel {
    opacity: 1;
    visibility: visible;
    transform: translateY(0) scale(1);
}

.theme-panel-title {
    padding: 7px 9px 10px;
    color: #e7c39e;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 1px;
}

.theme-option {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 10px;
    margin-top: 3px;
    border: none;
    border-radius: 9px;
    background: transparent;
    color: #fff;
    font-size: 13px;
    text-align: left;
    cursor: pointer;
}

.theme-option:hover,
.theme-option.active {
    background: #40372f;
    color: #f0c69e;
}

.theme-check {
    margin-left: auto;
    opacity: 0;
}

.theme-option.active .theme-check {
    opacity: 1;
}

/* DEFAULT THEME */
body[data-biteora-theme="default"] {
    color-scheme: light;
}

/* LIGHT THEME */
body[data-biteora-theme="light"] {
    background: #f7f4ef !important;
    color: #26221e !important;
    color-scheme: light;
}

/* DARK THEME: ALL BOXES AND TEXT */
body[data-biteora-theme="dark"] {
    background: #080808 !important;
    color: #fff !important;
    color-scheme: dark;
}

body[data-biteora-theme="dark"] * {
    border-color: #303030;
}

body[data-biteora-theme="dark"] main,
body[data-biteora-theme="dark"] section,
body[data-biteora-theme="dark"] article,
body[data-biteora-theme="dark"] aside,
body[data-biteora-theme="dark"] header,
body[data-biteora-theme="dark"] footer,
body[data-biteora-theme="dark"] nav,
body[data-biteora-theme="dark"] div,
body[data-biteora-theme="dark"] .card,
body[data-biteora-theme="dark"] .stat-card,
body[data-biteora-theme="dark"] .dashboard-card,
body[data-biteora-theme="dark"] .admin-content,
body[data-biteora-theme="dark"] .main-content,
body[data-biteora-theme="dark"] .dashboard-content,
body[data-biteora-theme="dark"] .container,
body[data-biteora-theme="dark"] .panel,
body[data-biteora-theme="dark"] .widget,
body[data-biteora-theme="dark"] .table-container {
    background-color: #101010 !important;
    color: #fff !important;
}

body[data-biteora-theme="dark"] h1,
body[data-biteora-theme="dark"] h2,
body[data-biteora-theme="dark"] h3,
body[data-biteora-theme="dark"] h4,
body[data-biteora-theme="dark"] h5,
body[data-biteora-theme="dark"] h6,
body[data-biteora-theme="dark"] p,
body[data-biteora-theme="dark"] label,
body[data-biteora-theme="dark"] span,
body[data-biteora-theme="dark"] td,
body[data-biteora-theme="dark"] th,
body[data-biteora-theme="dark"] li,
body[data-biteora-theme="dark"] strong,
body[data-biteora-theme="dark"] small {
    color: #fff;
}

body[data-biteora-theme="dark"] table,
body[data-biteora-theme="dark"] tbody,
body[data-biteora-theme="dark"] tr,
body[data-biteora-theme="dark"] td {
    background-color: #101010 !important;
    color: #fff !important;
}

body[data-biteora-theme="dark"] input,
body[data-biteora-theme="dark"] textarea,
body[data-biteora-theme="dark"] select {
    background: #181818 !important;
    color: #fff !important;
    border: 1px solid #444 !important;
}

body[data-biteora-theme="dark"] input::placeholder,
body[data-biteora-theme="dark"] textarea::placeholder {
    color: #aaa !important;
}

body[data-biteora-theme="dark"] a {
    color: #e7c39e;
}

/* KEEP THE THEME ICON AND PANEL VISIBLE */
body[data-biteora-theme="dark"] #biteoraThemeWidget,
body[data-biteora-theme="dark"] #biteoraThemeWidget .biteora-theme-panel {
    background-color: #202020 !important;
}

body[data-biteora-theme="dark"] #biteoraThemeToggle {
    background: #d8b18a !important;
    color: #171717 !important;
}

body[data-biteora-theme="dark"] #biteoraThemeIcon {
    color: #171717 !important;
}

body[data-biteora-theme="dark"] .theme-option {
    background-color: transparent;
    color: #fff !important;
}

body[data-biteora-theme="dark"] .theme-option.active,
body[data-biteora-theme="dark"] .theme-option:hover {
    background: #40372f !important;
    color: #f0c69e !important;
}




/* Fix faded coupon codes in Dark Theme */
body[data-biteora-theme="dark"] td,
body[data-biteora-theme="dark"] td *,
body[data-biteora-theme="dark"] .coupon-code,
body[data-biteora-theme="dark"] .coupon-code span {
    color: #ffffff !important;
    opacity: 1 !important;
    -webkit-text-fill-color: #ffffff !important;
    text-shadow: none !important;
}






/* Dark Theme: Black text on white column headings */
body[data-biteora-theme="dark"] thead th,
body[data-biteora-theme="dark"] .table thead th {
    color: #000000 !important;
    -webkit-text-fill-color: #000000 !important;
    opacity: 1 !important;
}




/* Dark Theme: Black text on white action buttons */
body[data-biteora-theme="dark"] td button,
body[data-biteora-theme="dark"] td .btn,
body[data-biteora-theme="dark"] td a.btn,
body[data-biteora-theme="dark"] td .badge,
body[data-biteora-theme="dark"] td .status,
body[data-biteora-theme="dark"] td .action-btn {
    color: #000000 !important;
    -webkit-text-fill-color: #000000 !important;
    opacity: 1 !important;
}













 


</style>
</head>

<body>
<div class="layout">

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">View & Update Pending Orders (<?php echo $stats["pending_orders"]; ?>)
    <div class="brand">BITE<span>ORA</span></div>
    <div class="brand-sub">ADMIN DASHBOARD</div>

    <div class="side-label">MAIN OPERATIONS</div>
    <button class="nav-item active" data-tab="dashboard" onclick="showTab('dashboard', this)">
        <span class="nav-icon">📊</span> Dashboard
    </button>
    <button class="nav-item" data-tab="orders" onclick="showTab('orders', this)">
        <span class="nav-icon">🛍️</span> Orders
        <?php if ($stats["pending_orders"] > 0): ?>
            <span class="nav-badge" id="sidebarPendingOrdersCount"><?php echo $stats["pending_orders"]; ?></span>
        <?php endif; ?>
    </button>
    <button class="nav-item" data-tab="products" onclick="showTab('products', this)">
        <span class="nav-icon">🍽️</span> Menu Products
    </button>
    <button class="nav-item" data-tab="categories" onclick="showTab('categories', this)">
        <span class="nav-icon">📁</span> Categories
    </button>
    <button class="nav-item" data-tab="customers" onclick="showTab('customers', this)">
        <span class="nav-icon">👥</span> Customers
    </button>

    <div class="side-label">COMMUNICATION</div>
    <button class="nav-item" data-tab="messages" onclick="showTab('messages', this)">
        <span class="nav-icon">✉️</span> Inquiries
        <?php if ($stats["unread_messages"] > 0): ?>
            <span class="nav-badge"><?php echo $stats["unread_messages"]; ?></span>
        <?php endif; ?>
    </button>
    <button class="nav-item" data-tab="reservations" onclick="showTab('reservations', this)">
        <span class="nav-icon">📅</span> Table Bookings
    </button>

    <div class="side-label">STORE CONFIG</div>
    <button class="nav-item" data-tab="coupons" onclick="showTab('coupons', this)">
        <span class="nav-icon">🎟️</span> Coupons & Discounts
    </button>
    <button class="nav-item" data-tab="settings" onclick="showTab('settings', this)">
        <span class="nav-icon">⚙️</span> Store Settings
    </button>

    <div class="sidebar-bottom">
        <strong>BITEORA Restaurant</strong><br>
        Role: <span><?php echo htmlspecialchars($adminUser['role']); ?></span><br>
        <a href="index.php" style="display:inline-block; margin-top:10px; color:#b89562; font-weight:700;">↗ Visit Public Site</a><br>
        <a href="login.php?action=logout" style="display:inline-block; margin-top:4px; color:var(--red);">⇥ Sign Out</a>
    </div>
</aside>

<!-- MAIN APP -->
<main class="main">
    <header class="topbar">
        <div style="display:flex; align-items:center; gap:12px;">
            <button class="mobile-toggle" onclick="toggleSidebar()" aria-label="Toggle Menu">☰</button>
            <h1 id="topbarTitle">Dashboard Overview</h1>
        </div>

        <div class="top-actions">
            <a href="products.php" target="_blank" class="secondary-btn" style="padding:7px 14px;">↗ View Public Menu</a>
            <div class="admin-badge">
                <div class="admin-avatar"><?php echo strtoupper(substr($adminUser['name'], 0, 1)); ?></div>
                <div class="admin-meta">
                    <strong><?php echo htmlspecialchars($adminUser['name']); ?></strong>
                    <small>Administrator</small>
                </div>
            </div>
        </div>
    </header>

    <div class="content">

        <!-- =========================================================
             TAB 1: DASHBOARD
        ========================================================= -->
        <section class="section active" id="sec-dashboard">
            <div class="section-header">
                <div>
                    <h2>Welcome to BITEORA Operations</h2>
                    <p>Live metrics and performance calculated from your real MySQL database records.</p>
                </div>


















                <button class="primary-btn" onclick="openAddProductModal()">＋ Add New Product</button>
            </div>

            <!-- METRICS CARDS -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-top"><span>Total Revenue</span><span class="stat-icon">₨</span></div>
                    <div class="stat-number">Rs <?php echo number_format($stats["total_revenue"], 0); ?></div>
                    <div class="stat-note">From verified completed/active orders</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top"><span>Total Orders</span><span class="stat-icon">🛍️</span></div>
                    <div class="stat-number" id="totalOrdersCount"><?php echo $stats["total_orders"]; ?></div>
                    <div class="stat-note"><span id="pendingOrdersCount"><?php echo $stats["pending_orders"]; ?></span> pending fulfillment</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top"><span>Average Order Value</span><span class="stat-icon">📈</span></div>
                    <div class="stat-number">Rs <?php echo number_format($stats["average_order"], 0); ?></div>
                    <div class="stat-note">Per successful transaction</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top"><span>Menu Products</span><span class="stat-icon">🍽️</span></div>
                    <div class="stat-number"><?php echo $stats["active_products"]; ?> / <?php echo $stats["total_products"]; ?></div>
                    <div class="stat-note"><?php echo $stats["low_stock"]; ?> items low on stock</div>
                </div>
            </div>

            <!-- SPLIT: REAL SALES BARS + RECENT ORDERS -->
            <div class="dashboard-grid">
                <!-- CHART -->
                <div class="panel">
                    <div class="panel-header">
                        <h3>Recent Daily Sales Performance</h3>
                        <span style="font-size:11px; color:var(--muted);">Last 7 Days (Live DB)</span>
                    </div>
                    <div class="panel-body">
                        <?php if (!empty($salesChart)): 
                            $maxRev = 1;
                            foreach ($salesChart as $sc) {
                                if ($sc["revenue"] > $maxRev) $maxRev = $sc["revenue"];
                            }
                        ?>
                            <div class="chart-bars-wrap">
                                <?php foreach ($salesChart as $sc): 
                                    $pct = max(6, round(($sc["revenue"] / $maxRev) * 100));
                                ?>
                                    <div class="chart-col">
                                        <span class="chart-val">Rs <?php echo number_format($sc["revenue"], 0); ?></span>
                                        <div class="chart-bar-fill" style="height:<?php echo $pct; ?>%;" title="<?php echo $sc['orders']; ?> orders"></div>
                                        <span class="chart-label"><?php echo $sc["date"]; ?><br><small>(<?php echo $sc["orders"]; ?> ord)</small></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div style="text-align:center; padding:45px 15px; color:var(--muted); font-size:13px;">
                                No recent sales records in database. Place a test order on the website to see live sales charts!
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- QUICK ACTIONS & ALERTS -->
                <div class="panel">
                    <div class="panel-header">
                        <h3>Quick Operational Actions</h3>
                        <span style="font-size:11px; color:var(--muted);">Shortcuts</span>
                    </div>
                    <div class="panel-body" style="display:flex; flex-direction:column; gap:12px;">
                        <button class="secondary-btn" style="justify-content:flex-start; padding:14px;" onclick="showTab('orders')">
                            <span>🛍️</span> View & Update Pending Orders (<span id="pendingShortcutCount"><?php echo $stats["pending_orders"]; ?></span>)
                        </button>
                        <button class="secondary-btn" style="justify-content:flex-start; padding:14px;" onclick="openAddProductModal()">
                            <span>🍽️</span> Add New Menu Dish or Special
                        </button>
                        <button class="secondary-btn" style="justify-content:flex-start; padding:14px;" onclick="showTab('messages')">
                            <span>✉️</span> View Customer Contact Inquiries (<?php echo $stats["unread_messages"]; ?> Unread)
                        </button>
                        <button class="secondary-btn" style="justify-content:flex-start; padding:14px;" onclick="showTab('settings')">
                            <span>⚙️</span> Update Store Address, Map Pin & Delivery Fees
                        </button>
                    </div>
                </div>
            </div>

            <!-- RECENT ORDERS TABLE -->
            <div class="panel">
                <div class="panel-header">
                    <h3>Recent Submitted Orders</h3>
                    <button class="secondary-btn" onclick="showTab('orders')">View All Orders (<?php echo count($allOrders); ?>) →</button>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Preference</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Placed At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $recentTen = array_slice($ordersWithItems, 0, 7);
                            if (empty($recentTen)): 
                            ?>
                                <tr><td colspan="7" style="text-align:center; padding:35px; color:var(--muted);">No orders recorded yet. Place an order on the public site!</td></tr>
                            <?php else: 
                                foreach ($recentTen as $ord):
                            ?>
                                <tr>
                                    <td><strong>#<?php echo htmlspecialchars($ord["order_number"] ?: ("BO-" . $ord["id"])); ?></strong></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($ord["customer_name"]); ?></strong><br>
                                        <small style="color:var(--muted);"><?php echo htmlspecialchars($ord["phone"]); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($ord["delivery_preference"] ?? "Delivery"); ?></td>
                                    <td><strong>Rs <?php echo number_format($ord["total_amount"], 0); ?></strong></td>
                                    <td>
                                        <span class="status-badge <?php echo htmlspecialchars($ord["status"]); ?>">
                                            <?php echo htmlspecialchars($ord["status"]); ?>
                                        </span>
                                    </td>
                                    <td style="color:var(--muted);"><?php echo date("M j, Y h:i A", strtotime($ord["created_at"])); ?></td>
                                    <td>
                                        <button class="btn-sm" onclick="openOrderModal(<?php echo $ord['id']; ?>)">View Details 👁️</button>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- =========================================================
             TAB 2: ORDER MANAGEMENT
        ========================================================= -->
        <section class="section" id="sec-orders">
            <div class="section-header">
                <div>
                    <h2>Order Management</h2>
                    <p>Review customer orders, customizations, update fulfillment status, and inspect items.</p>
                </div>
            </div>

            <div class="toolbar">
                <input type="search" id="orderSearchInput" placeholder="Search order #, customer, phone, city..." oninput="filterOrdersTable()">
                <select id="orderStatusFilter" onchange="filterOrdersTable()">
                    <option value="">All Statuses</option>
                    <option value="Pending">Pending</option>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Preparing">Preparing</option>
                    <option value="Ready">Ready</option>
                    <option value="Dispatched">Dispatched</option>
                    <option value="Delivered">Delivered</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer & Phone</th>
                            <th>Fulfillment</th>
                            <th>Items Summary</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTableBody">
                        <?php if (empty($ordersWithItems)): ?>
                            <tr><td colspan="8" style="text-align:center; padding:45px; color:var(--muted);">No orders found.</td></tr>
                        <?php else:
                            foreach ($ordersWithItems as $ord):
                                $itemSummary = "";
                                foreach ($ord["items"] as $it) {
                                    $itemSummary .= $it["quantity"] . "x " . $it["name"] . "; ";
                                }
                        ?>
                            <tr data-order-id="<?php echo $ord['id']; ?>"
                                data-status="<?php echo htmlspecialchars($ord['status']); ?>"
                                data-search="<?php echo htmlspecialchars(strtolower($ord['order_number'] . ' ' . $ord['customer_name'] . ' ' . $ord['phone'] . ' ' . $ord['city'])); ?>">
                                <td><strong>#<?php echo htmlspecialchars($ord["order_number"] ?: ("BO-" . $ord["id"])); ?></strong></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($ord["customer_name"]); ?></strong><br>
                                    <small style="color:var(--muted);"><?php echo htmlspecialchars($ord["phone"]); ?> • <?php echo htmlspecialchars($ord["city"]); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($ord["delivery_preference"] ?? "Delivery"); ?></td>
                                <td style="max-width:220px; font-size:11px; color:var(--muted);"><?php echo htmlspecialchars(rtrim($itemSummary, "; ")); ?></td>
                                <td><strong>Rs <?php echo number_format($ord["total_amount"], 0); ?></strong></td>
                                <td>
                                    <select onchange="updateOrderStatusAjax(<?php echo $ord['id']; ?>, this.value)" 
                                            style="padding:4px 8px; border-radius:4px; font-size:11px; font-weight:700; border:1px solid var(--border);">
                                        <?php 
                                        $statuses = ["Pending", "Confirmed", "Preparing", "Ready", "Dispatched", "Delivered", "Completed", "Cancelled"];
                                        foreach ($statuses as $st):
                                        ?>
                                            <option value="<?php echo $st; ?>" <?php echo $ord["status"] === $st ? "selected" : ""; ?>>
                                                <?php echo $st; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td style="color:var(--muted); font-size:11px;"><?php echo date("M j, h:i A", strtotime($ord["created_at"])); ?></td>
                                <td>
                                    <div class="action-btns">
                                        <button class="btn-sm" onclick="openOrderModal(<?php echo $ord['id']; ?>)">Details 👁️</button>
                                        <button class="btn-sm delete" onclick="confirmDeleteOrder(<?php echo $ord['id']; ?>)">Delete ✕</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- =========================================================
             TAB 3: PRODUCT MANAGEMENT (REAL CRUD)
        ========================================================= -->
        <section class="section" id="sec-products">
            <div class="section-header">
                <div>
                    <h2>Menu Products Management</h2>
                    <p>Add, edit, upload image, organize categories, and toggle item availability in MySQL.</p>
                </div>
                <button class="primary-btn" onclick="openAddProductModal()">＋ Add New Product</button>
            </div>

            <div class="toolbar">
                <input type="search" id="productSearchInput" placeholder="Search menu dishes..." oninput="filterProductsTable()">
                <select id="productCatFilter" onchange="filterProductsTable()">
                    <option value="">All Categories</option>
                    <?php foreach ($allCategories as $c): ?>
                        <option value="<?php echo htmlspecialchars($c['name']); ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="productCuisineFilter" onchange="filterProductsTable()">
                    <option value="">All Cuisines</option>
                    <option value="Pakistani">Pakistani</option>
                    <option value="Italian">Italian</option>
                    <option value="Turkish">Turkish</option>
                    <option value="Chinese">Chinese</option>
                    <option value="Mexican">Mexican</option>
                    <option value="Japanese">Japanese</option>
                    <option value="Indian">Indian</option>
                    <option value="French">French</option>
                </select>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Dish & Image</th>
                            <th>Cuisine</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="productsTableBody">
                        <?php foreach ($allProducts as $p): ?>
                            <tr data-prod-id="<?php echo $p['id']; ?>"
                                data-cat="<?php echo htmlspecialchars($p['category']); ?>"
                                data-cuisine="<?php echo htmlspecialchars($p['country']); ?>"
                                data-search="<?php echo htmlspecialchars(strtolower($p['name'] . ' ' . $p['category'] . ' ' . $p['country'])); ?>">
                                <td>
                                    <div class="td-product">
                                        <img src="<?php echo htmlspecialchars($p['image'] ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=100&q=80'); ?>" 
                                             class="td-img" alt="">
                                        <div>
                                            <div class="td-name"><?php echo htmlspecialchars($p['name']); ?></div>
                                            <div class="td-sub"><?php echo htmlspecialchars(substr($p['description'] ?: '', 0, 45)); ?>...</div>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($p['country']); ?></td>
                                <td><span class="custom-pill"><?php echo htmlspecialchars($p['category'] ?: 'Special'); ?></span></td>
                                <td><strong>Rs <?php echo number_format($p['price'], 0); ?></strong></td>
                                <td><?php echo $p['stock']; ?></td>
                                <td>
                                    <button class="btn-sm" 
                                            style="background:<?php echo $p['is_available'] ? 'var(--green-bg)' : 'var(--red-bg)'; ?>; color:<?php echo $p['is_available'] ? 'var(--green)' : 'var(--red)'; ?>;"
                                            onclick="toggleProductAjax(<?php echo $p['id']; ?>)">
                                        <?php echo $p['is_available'] ? '✓ Active' : '✕ Hidden'; ?>
                                    </button>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <button class="btn-sm" onclick='openEditProductModal(<?php echo json_encode($p); ?>)'>Edit ✏️</button>
                                        <button class="btn-sm delete" onclick="confirmDeleteProduct(<?php echo $p['id']; ?>)">Delete ✕</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- =========================================================
             TAB 4: CATEGORY MANAGEMENT (REAL CRUD)
        ========================================================= -->
        <section class="section" id="sec-categories">
            <div class="section-header">
                <div>
                    <h2>Categories Management</h2>
                    <p>Organize menu categories and their icons for the customer discovery experience.</p>
                </div>
                <button class="primary-btn" onclick="openAddCategoryModal()">＋ Add Category</button>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Emoji Icon</th>
                            <th>Display Order</th>
                            <th>Active Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allCategories as $cat): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($cat["name"]); ?></strong></td>
                                <td style="font-size:22px;"><?php echo htmlspecialchars($cat["emoji"]); ?></td>
                                <td><?php echo $cat["display_order"]; ?></td>
                                <td>
                                    <span class="status-badge <?php echo $cat['is_active'] ? 'Active' : 'Inactive'; ?>">
                                        <?php echo $cat['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <button class="btn-sm" onclick='openEditCategoryModal(<?php echo json_encode($cat); ?>)'>Edit ✏️</button>
                                        <button class="btn-sm delete" onclick="confirmDeleteCategory(<?php echo $cat['id']; ?>)">Delete ✕</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- =========================================================
             TAB 5: CUSTOMER MANAGEMENT
        ========================================================= -->
        <section class="section" id="sec-customers">
            <div class="section-header">
                <div>
                    <h2>Customer Accounts & History</h2>
                    <p>Legitimate customer accounts registered on BITEORA with their order summaries.</p>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Total Orders</th>
                            <th>Total Spent</th>
                            <th>Role</th>
                            <th>Joined Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allCustomers as $c): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($c["name"]); ?></strong></td>
                                <td><?php echo htmlspecialchars($c["email"]); ?></td>
                                <td><?php echo htmlspecialchars($c["phone"] ?: '—'); ?></td>
                                <td><strong><?php echo $c["order_count"]; ?></strong></td>
                                <td><strong>Rs <?php echo number_format($c["total_spent"], 0); ?></strong></td>
                                <td><span class="custom-pill"><?php echo htmlspecialchars($c["role"]); ?></span></td>
                                <td style="color:var(--muted); font-size:11px;"><?php echo date("M j, Y", strtotime($c["created_at"])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- =========================================================
             TAB 6: INQUIRIES & CONTACT MESSAGES
        ========================================================= -->
        <section class="section" id="sec-messages">
            <div class="section-header">
                <div>
                    <h2>Contact Messages & Feedback</h2>
                    <p>Customer inquiries submitted directly through your Contact Us page.</p>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>From</th>
                            <th>Contact</th>
                            <th>Subject</th>
                            <th>Message Preview</th>
                            <th>Status</th>
                            <th>Received At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($allMessages)): ?>
                            <tr><td colspan="7" style="text-align:center; padding:45px; color:var(--muted);">No contact messages yet.</td></tr>
                        <?php else:
                            foreach ($allMessages as $msg):
                        ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($msg["name"]); ?></strong></td>
                                <td>
                                    <?php echo htmlspecialchars($msg["email"]); ?><br>
                                    <small style="color:var(--muted);"><?php echo htmlspecialchars($msg["phone"] ?: '—'); ?></small>
                                </td>
                                <td><strong><?php echo htmlspecialchars($msg["subject"]); ?></strong></td>
                                <td style="max-width:240px; font-size:11px; color:var(--muted);"><?php echo htmlspecialchars(substr($msg["message"], 0, 70)); ?>...</td>
                                <td>
                                    <select onchange="updateMessageStatusAjax(<?php echo $msg['id']; ?>, this.value)"
                                            style="padding:3px 6px; font-size:11px; border-radius:4px; border:1px solid var(--border);">
                                        <option value="new" <?php echo $msg["status"] === "new" ? "selected" : ""; ?>>New</option>
                                        <option value="read" <?php echo $msg["status"] === "read" ? "selected" : ""; ?>>Read</option>
                                        <option value="resolved" <?php echo $msg["status"] === "resolved" ? "selected" : ""; ?>>Resolved</option>
                                    </select>
                                </td>
                                <td style="color:var(--muted); font-size:11px;"><?php echo date("M j, h:i A", strtotime($msg["created_at"])); ?></td>
                                <td>
                                    <div class="action-btns">
                                        <button class="btn-sm" onclick='viewMessageModal(<?php echo json_encode($msg); ?>)'>Read 👁️</button>
                                        <button class="btn-sm delete" onclick="confirmDeleteMessage(<?php echo $msg['id']; ?>)">Delete ✕</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- =========================================================
             TAB 7: TABLE RESERVATIONS
        ========================================================= -->
        <section class="section" id="sec-reservations">
            <div class="section-header">
                <div>
                    <h2>Table Reservations</h2>
                    <p>Manage dine-in bookings submitted from the Reservations page.</p>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Guest Name</th>
                            <th>Phone</th>
                            <th>Date & Time</th>
                            <th>Guests</th>
                            <th>Special Notes</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($allReservations)): ?>
                            <tr><td colspan="6" style="text-align:center; padding:45px; color:var(--muted);">No table bookings yet.</td></tr>
                        <?php else:
                            foreach ($allReservations as $resv):
                        ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($resv["customer_name"]); ?></strong></td>
                                <td><?php echo htmlspecialchars($resv["phone"]); ?></td>
                                <td>
                                    <strong><?php echo date("D, M j, Y", strtotime($resv["reservation_date"])); ?></strong><br>
                                    <small style="color:var(--muted);"><?php echo htmlspecialchars($resv["reservation_time"]); ?></small>
                                </td>
                                <td><?php echo $resv["guests"]; ?> Persons</td>
                                <td style="max-width:200px; font-size:11px; color:var(--muted);"><?php echo htmlspecialchars($resv["message"] ?: 'None'); ?></td>
                                <td>
                                    <select onchange="updateReservationStatusAjax(<?php echo $resv['id']; ?>, this.value)"
                                            style="padding:3px 6px; font-size:11px; border-radius:4px; border:1px solid var(--border);">
                                        <option value="Pending" <?php echo $resv["status"] === "Pending" ? "selected" : ""; ?>>Pending</option>
                                        <option value="Confirmed" <?php echo $resv["status"] === "Confirmed" ? "selected" : ""; ?>>Confirmed</option>
                                        <option value="Cancelled" <?php echo $resv["status"] === "Cancelled" ? "selected" : ""; ?>>Cancelled</option>
                                    </select>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- =========================================================
             TAB 8: COUPONS & DISCOUNTS
        ========================================================= -->
        <section class="section" id="sec-coupons">
            <div class="section-header">
                <div>
                    <h2>Coupons & Promotions</h2>
                    <p>Manage active discount vouchers verified server-side at checkout.</p>
                </div>
                <button class="primary-btn" onclick="openAddCouponModal()">＋ Add New Coupon</button>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Coupon Code</th>
                            <th>Discount</th>
                            <th>Min. Spend</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allCoupons as $cp): ?>
                            <tr>
                                <td><code style="font-size:13px; font-weight:700; color:#171713;"><?php echo htmlspecialchars($cp["code"]); ?></code></td>
                                <td>
                                    <strong>
                                        <?php echo $cp["discount_type"] === "percent" ? ($cp["discount_value"] . "% OFF") : ("Rs " . number_format($cp["discount_value"], 0) . " OFF"); ?>
                                    </strong>
                                </td>
                                <td>Rs <?php echo number_format($cp["min_spend"], 0); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $cp['is_active'] ? 'Active' : 'Inactive'; ?>">
                                        <?php echo $cp['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <button class="btn-sm delete" onclick="confirmDeleteCoupon(<?php echo $cp['id']; ?>)">Delete ✕</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- =========================================================
             TAB 9: STORE SETTINGS
        ========================================================= -->
        <section class="section" id="sec-settings">
            <div class="section-header">
                <div>
                    <h2>Store Settings & Location</h2>
                    <p>Configure delivery fees, contact information, operating hours, and interactive map coordinates.</p>
                </div>
            </div>

            <div class="settings-grid">
                <div class="settings-card">
                    <h3>Restaurant Profile</h3>
                    <form id="settingsForm" onsubmit="handleSaveSettings(event)">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Restaurant Name</label>
                                <input type="text" name="store_name" value="<?php echo htmlspecialchars($storeSettings['store_name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Brand Tagline</label>
                                <input type="text" name="store_tagline" value="<?php echo htmlspecialchars($storeSettings['store_tagline']); ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Phone / WhatsApp</label>
                                <input type="text" name="store_phone" value="<?php echo htmlspecialchars($storeSettings['store_phone']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Inquiry Email</label>
                                <input type="email" name="store_email" value="<?php echo htmlspecialchars($storeSettings['store_email']); ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Physical Address (Displayed on Site & Footer)</label>
                            <textarea name="store_address" rows="2" required><?php echo htmlspecialchars($storeSettings['store_address']); ?></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Map Latitude</label>
                                <input type="text" name="store_latitude" value="<?php echo htmlspecialchars($storeSettings['store_latitude']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Map Longitude</label>
                                <input type="text" name="store_longitude" value="<?php echo htmlspecialchars($storeSettings['store_longitude']); ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Delivery Fee (Rs)</label>
                                <input type="number" name="delivery_fee" value="<?php echo (float)$storeSettings['delivery_fee']; ?>" min="0">
                            </div>
                            <div class="form-group">
                                <label>Free Delivery Threshold (Rs)</label>
                                <input type="number" name="free_delivery_min" value="<?php echo (float)$storeSettings['free_delivery_min']; ?>" min="0">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Opening Hours</label>
                            <input type="text" name="opening_hours" value="<?php echo htmlspecialchars($storeSettings['opening_hours']); ?>">
                        </div>

                        <button type="submit" class="primary-btn" id="btnSaveSettings">Save All Settings →</button>
                    </form>
                </div>

                <div class="settings-card">
                    <h3>Administrative Security</h3>
                    <p style="font-size:13px; color:var(--muted); line-height:1.8; margin-bottom:20px;">
                        Administrator session is protected via secure server-side session checks. Unauthorized visitors without administrator privileges are strictly redirected to login.
                    </p>
                    <div style="background:var(--cream); padding:16px; border-radius:8px; border:1px solid var(--border); font-size:12px; line-height:1.7;">
                        <strong>Current Admin:</strong> <?php echo htmlspecialchars($adminUser['name']); ?><br>
                        <strong>Email:</strong> <?php echo htmlspecialchars($adminUser['email']); ?><br>
                        <strong>Privilege:</strong> Full Restaurant Administration
                    </div>
                </div>
            </div>
        </section>

    </div>
</main>
</div>

<!-- =========================================================
     MODAL 1: ORDER DETAILS VIEW
========================================================= -->
<div class="admin-modal-overlay" id="orderModal" onclick="if(event.target===this)closeOrderModal()">
    <div class="admin-modal">
        <div class="modal-header">
            <h3 id="modalOrderHeading">Order Details</h3>
            <button class="modal-close" onclick="closeOrderModal()">×</button>
        </div>
        <div class="modal-body" id="orderModalBody"></div>
        <div class="modal-footer">
            <button class="secondary-btn" onclick="closeOrderModal()">Close</button>
        </div>
    </div>
</div>

<!-- =========================================================
     MODAL 2: ADD / EDIT PRODUCT
========================================================= -->
<div class="admin-modal-overlay" id="productModal" onclick="if(event.target===this)closeProductModal()">
    <div class="admin-modal">
        <div class="modal-header">
            <h3 id="productModalTitle">Add Product</h3>
            <button class="modal-close" onclick="closeProductModal()">×</button>
        </div>
        <form id="productForm" onsubmit="handleProductSubmit(event)">
            <input type="hidden" id="prodId" name="id">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Dish Name *</label>
                        <input type="text" id="prodName" name="name" required placeholder="Royal Mutton Biryani">
                    </div>
                    <div class="form-group">
                        <label>Price (Rs) *</label>
                        <input type="number" id="prodPrice" name="price" required min="0" step="10" placeholder="950">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Cuisine *</label>
                        <select id="prodCountry" name="country" required>
                            <option value="Pakistani">Pakistani</option>
                            <option value="Italian">Italian</option>
                            <option value="Turkish">Turkish</option>
                            <option value="Chinese">Chinese</option>
                            <option value="Mexican">Mexican</option>
                            <option value="Japanese">Japanese</option>
                            <option value="Indian">Indian</option>
                            <option value="French">French</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select id="prodCategory" name="category" required>
                            <?php foreach ($allCategories as $c): ?>
                                <option value="<?php echo htmlspecialchars($c['name']); ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea id="prodDesc" name="description" rows="2" placeholder="Fragrant basmati cooked with aromatic spices and tender cuts..."></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Image URL</label>
                        <input type="url" id="prodImage" name="image" placeholder="https://images.unsplash.com/...">
                    </div>
                    <div class="form-group">
                        <label>Stock Count</label>
                        <input type="number" id="prodStock" name="stock" value="100" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label>Availability</label>
                    <select id="prodAvailable" name="is_available">
                        <option value="1">Available to Customers (Published)</option>
                        <option value="0">Hidden / Out of Stock</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="secondary-btn" onclick="closeProductModal()">Cancel</button>
                <button type="submit" class="primary-btn">Save Product</button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================
     MODAL 3: ADD / EDIT CATEGORY
========================================================= -->
<div class="admin-modal-overlay" id="categoryModal" onclick="if(event.target===this)closeCategoryModal()">
    <div class="admin-modal" style="max-width:480px;">
        <div class="modal-header">
            <h3 id="categoryModalTitle">Add Category</h3>
            <button class="modal-close" onclick="closeCategoryModal()">×</button>
        </div>
        <form id="categoryForm" onsubmit="handleCategorySubmit(event)">
            <input type="hidden" id="catId" name="id">
            <div class="modal-body">
                <div class="form-group">
                    <label>Category Name *</label>
                    <input type="text" id="catName" name="name" required placeholder="Burgers">
                </div>
                <div class="form-group">
                    <label>Emoji Icon</label>
                    <input type="text" id="catEmoji" name="emoji" placeholder="🍔">
                </div>
                <div class="form-group">
                    <label>Display Order</label>
                    <input type="number" id="catOrder" name="display_order" value="0">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select id="catActive" name="is_active">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="secondary-btn" onclick="closeCategoryModal()">Cancel</button>
                <button type="submit" class="primary-btn">Save Category</button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================
     MODAL 4: VIEW INQUIRY MESSAGE
========================================================= -->
<div class="admin-modal-overlay" id="messageModal" onclick="if(event.target===this)closeMessageModal()">
    <div class="admin-modal" style="max-width:550px;">
        <div class="modal-header">
            <h3>Customer Inquiry</h3>
            <button class="modal-close" onclick="closeMessageModal()">×</button>
        </div>
        <div class="modal-body" id="messageModalBody"></div>
        <div class="modal-footer">
            <button class="secondary-btn" onclick="closeMessageModal()">Close</button>
        </div>
    </div>
</div>

<!-- =========================================================
     MODAL 5: ADD COUPON
========================================================= -->
<div class="admin-modal-overlay" id="couponModal" onclick="if(event.target===this)closeCouponModal()">
    <div class="admin-modal" style="max-width:480px;">
        <div class="modal-header">
            <h3>Add Coupon Voucher</h3>
            <button class="modal-close" onclick="closeCouponModal()">×</button>
        </div>
        <form id="couponForm" onsubmit="handleCouponSubmit(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label>Coupon Code *</label>
                    <input type="text" name="code" required placeholder="FESTIVE20" style="text-transform:uppercase;">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Discount Type</label>
                        <select name="discount_type">
                            <option value="percent">Percentage (%)</option>
                            <option value="fixed">Fixed Amount (Rs)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Discount Value *</label>
                        <input type="number" name="discount_value" required min="1" step="1" placeholder="20">
                    </div>
                </div>
                <div class="form-group">
                    <label>Minimum Order Spend (Rs)</label>
                    <input type="number" name="min_spend" value="500" min="0">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="secondary-btn" onclick="closeCouponModal()">Cancel</button>
                <button type="submit" class="primary-btn">Save Coupon</button>
            </div>
        </form>
    </div>
</div>

<!-- TOAST CONTAINER -->
<div class="admin-toast-container" id="adminToastContainer"></div>

<script>
"use strict";

const allDbOrders = <?php echo json_encode($ordersWithItems, JSON_UNESCAPED_UNICODE); ?>;
function updateOrderCounts() {
    const rows = document.querySelectorAll("#ordersTableBody tr[data-order-id]");

    const total = rows.length;
    const pending = Array.from(rows).filter(
        row => row.dataset.status === "Pending"
    ).length;

    document.getElementById("totalOrdersCount").textContent = total;
    document.getElementById("pendingOrdersCount").textContent = pending;
    document.getElementById("pendingShortcutCount").textContent = pending;

    const sidebarBadge = document.getElementById("sidebarPendingOrdersCount");

    if (sidebarBadge) {
        sidebarBadge.textContent = pending;
        sidebarBadge.style.display = pending > 0 ? "" : "none";
    }
}






/* 1. Toast Notification */
function showAdminToast(msg, type = "success") {
    const container = document.getElementById("adminToastContainer");
    const toast = document.createElement("div");
    toast.className = "admin-toast " + type;
    toast.innerHTML = (type === "error" ? "⚠️ " : "✓ ") + msg;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 3600);
}

/* 2. Tab Navigation */
const tabTitles = {
    dashboard: "Dashboard Overview",
    orders: "Order Management",
    products: "Menu Products",
    categories: "Categories Management",
    customers: "Customers",
    messages: "Contact Inquiries",
    reservations: "Table Bookings",
    coupons: "Coupons & Discounts",
    settings: "Store Settings"
};

function showTab(tabId, btn) {
    document.querySelectorAll(".section").forEach(s => s.classList.remove("active"));
    const sec = document.getElementById("sec-" + tabId);
    if (sec) sec.classList.add("active");

    document.querySelectorAll(".nav-item[data-tab]").forEach(b => b.classList.remove("active"));
    if (btn) {
        btn.classList.add("active");
    } else {
        const matchingBtn = document.querySelector(`.nav-item[data-tab="${tabId}"]`);
        if (matchingBtn) matchingBtn.classList.add("active");
    }

    document.getElementById("topbarTitle").textContent = tabTitles[tabId] || "Dashboard";
    document.getElementById("sidebar").classList.remove("open");
}

function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("open");
}

/* 3. Orders Filtering & Modal */
function filterOrdersTable() {
    const q = document.getElementById("orderSearchInput").value.toLowerCase().trim();
    const st = document.getElementById("orderStatusFilter").value;

    document.querySelectorAll("#ordersTableBody tr").forEach(row => {
        const rowSearch = row.dataset.search || "";
        const rowStatus = row.dataset.status || "";

        const matchQ = !q || rowSearch.includes(q);
        const matchSt = !st || rowStatus === st;

        row.style.display = (matchQ && matchSt) ? "" : "none";
    });
}

function openOrderModal(orderId) {
    const ord = allDbOrders.find(o => parseInt(o.id, 10) === parseInt(orderId, 10));
    if (!ord) return;

    document.getElementById("modalOrderHeading").textContent = "Order #" + (ord.order_number || ("BO-" + ord.id));

    let itemsHtml = (ord.items || []).map(it => {
        let custDetails = "";
        if (it.customizations && typeof it.customizations === "object") {
            const parts = [];
            if (it.customizations.spice) parts.push("Spice: " + it.customizations.spice);
            if (it.customizations.size) parts.push("Size: " + it.customizations.size);
            if (it.customizations.extras && it.customizations.extras.length) parts.push("Extras: " + it.customizations.extras.join(", "));
            if (it.customizations.special_instructions) parts.push("Note: " + it.customizations.special_instructions);
            custDetails = parts.join(" • ");
        }

        return `
            <div style="display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #f1eee7; font-size:12px;">
                <div>
                    <strong>${it.quantity}x ${escapeHtml(it.name)}</strong>
                    ${custDetails ? `<div style="font-size:11px; color:#888; margin-top:2px;">${escapeHtml(custDetails)}</div>` : ''}
                </div>
                <strong>Rs ${Number(it.item_total).toLocaleString("en-PK")}</strong>
            </div>
        `;
    }).join("");

    document.getElementById("orderModalBody").innerHTML = `
        <div style="background:#fcfbf8; border:1px solid #e8dfd2; border-radius:8px; padding:16px; margin-bottom:20px; font-size:12px; line-height:1.8;">
            <div style="display:flex; justify-content:space-between;">
                <strong>Customer:</strong> <span>${escapeHtml(ord.customer_name)}</span>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <strong>Phone:</strong> <span>${escapeHtml(ord.phone)}</span>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <strong>Email:</strong> <span>${escapeHtml(ord.customer_email || '—')}</span>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <strong>Delivery Mode:</strong> <span>${escapeHtml(ord.delivery_preference || 'Delivery')}</span>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <strong>Address:</strong> <span>${escapeHtml(ord.address)} (${escapeHtml(ord.city || '')})</span>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <strong>Payment:</strong> <span>${escapeHtml(ord.payment_method)}</span>
            </div>
            ${ord.order_notes ? `<div style="margin-top:6px; color:#8c6d3d;"><strong>Special Note:</strong> ${escapeHtml(ord.order_notes)}</div>` : ''}
        </div>

        <h4 style="font-family:'Playfair Display',serif; font-size:16px; margin-bottom:10px;">Ordered Dishes</h4>
        <div style="margin-bottom:20px;">${itemsHtml}</div>

        <div style="border-top:2px solid #e8dfd2; padding-top:12px; font-size:13px; line-height:1.8;">
            <div style="display:flex; justify-content:space-between;">
                <span>Subtotal:</span> <strong>Rs ${Number(ord.subtotal || ord.total_amount).toLocaleString("en-PK")}</strong>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <span>Delivery Fee:</span> <strong>Rs ${Number(ord.delivery_fee || 0).toLocaleString("en-PK")}</strong>
            </div>
            ${ord.discount_amount > 0 ? `
                <div style="display:flex; justify-content:space-between; color:#26845b;">
                    <span>Discount:</span> <strong>-Rs ${Number(ord.discount_amount).toLocaleString("en-PK")}</strong>
                </div>
            ` : ''}
            <div style="display:flex; justify-content:space-between; font-size:17px; font-weight:700; margin-top:8px; color:#171713;">
                <span>Final Total:</span> <span style="color:#b89562;">Rs ${Number(ord.total_amount).toLocaleString("en-PK")}</span>
            </div>
        </div>

        <div style="margin-top:20px; padding:15px; background:#f4efdf; border-radius:8px; display:flex; align-items:center; justify-content:space-between;">
            <span style="font-size:12px; font-weight:700;">Update Status:</span>
            <select onchange="updateOrderStatusAjax(${ord.id}, this.value)" style="padding:6px 12px; border-radius:4px; font-weight:700;">
                ${["Pending", "Confirmed", "Preparing", "Ready", "Dispatched", "Delivered", "Completed", "Cancelled"].map(s => 
                    `<option value="${s}" ${ord.status === s ? 'selected' : ''}>${s}</option>`
                ).join("")}
            </select>
        </div>
    `;

    document.getElementById("orderModal").classList.add("open");
}

function closeOrderModal() {
    document.getElementById("orderModal").classList.remove("open");
}

async function updateOrderStatusAjax(orderId, newStatus) {
    try {
        const res = await fetch("backend.php?action=admin_update_order_status", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: orderId, status: newStatus })
        });
        const data = await res.json();
        if (data.success) {
            showAdminToast(data.message, "success");
            const ord = allDbOrders.find(o => o.id == orderId);
            if (ord) ord.status = newStatus;
        } else {
            showAdminToast(data.message || "Failed to update status", "error");
        }
    } catch(e) {
        showAdminToast("Connection error", "error");
    }
}

async function confirmDeleteOrder(orderId) {
    if (!confirm("Are you sure you want to permanently delete Order #" + orderId + "? This action cannot be undone.")) return;

    try {
        const res = await fetch("backend.php?action=admin_delete_order", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: orderId })
        });
        const data = await res.json();
        if (data.success) {
            showAdminToast(data.message, "success");
           const row = document.querySelector(`tr[data-order-id="${orderId}"]`);

    if (row) {
    row.remove();
}

updateOrderCounts();
        } else {
            showAdminToast(data.message || "Could not delete order.", "error");
        }
    } catch(e) {
        showAdminToast("Server error", "error");
    }
}

/* 4. Products CRUD */
function filterProductsTable() {
    const q = document.getElementById("productSearchInput").value.toLowerCase().trim();
    const cat = document.getElementById("productCatFilter").value;
    const cuisine = document.getElementById("productCuisineFilter").value;

    document.querySelectorAll("#productsTableBody tr").forEach(row => {
        const rowSearch = row.dataset.search || "";
        const rowCat = row.dataset.cat || "";
        const rowCuisine = row.dataset.cuisine || "";

        const matchQ = !q || rowSearch.includes(q);
        const matchCat = !cat || rowCat === cat;
        const matchCuisine = !cuisine || rowCuisine === cuisine;

        row.style.display = (matchQ && matchCat && matchCuisine) ? "" : "none";
    });
}

function openAddProductModal() {
    document.getElementById("productModalTitle").textContent = "Add Menu Dish";
    document.getElementById("prodId").value = "";
    document.getElementById("productForm").reset();
    document.getElementById("productModal").classList.add("open");
}

function openEditProductModal(p) {
    document.getElementById("productModalTitle").textContent = "Edit Menu Dish";
    document.getElementById("prodId").value = p.id;
    document.getElementById("prodName").value = p.name;
    document.getElementById("prodPrice").value = p.price;
    document.getElementById("prodCountry").value = p.country;
    document.getElementById("prodCategory").value = p.category;
    document.getElementById("prodDesc").value = p.description || "";
    document.getElementById("prodImage").value = p.image || "";
    document.getElementById("prodStock").value = p.stock || 100;
    document.getElementById("prodAvailable").value = p.is_available ? "1" : "0";
    document.getElementById("productModal").classList.add("open");
}

function closeProductModal() {
    document.getElementById("productModal").classList.remove("open");
}

async function handleProductSubmit(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const payload = Object.fromEntries(formData.entries());

    try {
        const res = await fetch("backend.php?action=admin_save_product", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            showAdminToast(data.message, "success");
            closeProductModal();
            setTimeout(() => location.reload(), 600);
        } else {
            showAdminToast(data.message || "Failed to save product", "error");
        }
    } catch(e) {
        showAdminToast("Server error", "error");
    }
}

async function toggleProductAjax(id) {
    try {
        const res = await fetch("backend.php?action=admin_toggle_product", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        });
        const data = await res.json();
        if (data.success) {
            showAdminToast("Product visibility updated.", "success");
            setTimeout(() => location.reload(), 400);
        }
    } catch(e) {
        showAdminToast("Error toggling product", "error");
    }
}

async function confirmDeleteProduct(id) {
    if (!confirm("Are you sure you want to delete this menu dish?")) return;
    try {
        const res = await fetch("backend.php?action=admin_delete_product", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        });
        const data = await res.json();
        if (data.success) {
            showAdminToast(data.message, "success");
            const row = document.querySelector(`tr[data-prod-id="${id}"]`);
            if (row) row.remove();
        } else {
            showAdminToast(data.message || "Failed to delete product", "error");
        }
    } catch(e) {
        showAdminToast("Server error", "error");
    }
}

/* 5. Categories CRUD */
function openAddCategoryModal() {
    document.getElementById("categoryModalTitle").textContent = "Add Category";
    document.getElementById("catId").value = "";
    document.getElementById("categoryForm").reset();
    document.getElementById("categoryModal").classList.add("open");
}

function openEditCategoryModal(c) {
    document.getElementById("categoryModalTitle").textContent = "Edit Category";
    document.getElementById("catId").value = c.id;
    document.getElementById("catName").value = c.name;
    document.getElementById("catEmoji").value = c.emoji || "🍽";
    document.getElementById("catOrder").value = c.display_order || 0;
    document.getElementById("catActive").value = c.is_active ? "1" : "0";
    document.getElementById("categoryModal").classList.add("open");
}

function closeCategoryModal() {
    document.getElementById("categoryModal").classList.remove("open");
}

async function handleCategorySubmit(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const payload = Object.fromEntries(formData.entries());

    try {
        const res = await fetch("backend.php?action=admin_save_category", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            showAdminToast(data.message, "success");
            closeCategoryModal();
            setTimeout(() => location.reload(), 500);
        } else {
            showAdminToast(data.message || "Failed to save category", "error");
        }
    } catch(e) {
        showAdminToast("Server error", "error");
    }
}

async function confirmDeleteCategory(id) {
    if (!confirm("Are you sure you want to delete this category?")) return;
    try {
        const res = await fetch("backend.php?action=admin_delete_category", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        });
        const data = await res.json();
        if (data.success) {
            showAdminToast(data.message, "success");
            setTimeout(() => location.reload(), 400);
        } else {
            showAdminToast(data.message || "Failed to delete category", "error");
        }
    } catch(e) {
        showAdminToast("Server error", "error");
    }
}

/* 6. Messages & Inquiries */
function viewMessageModal(msg) {
    document.getElementById("messageModalBody").innerHTML = `
        <div style="font-size:13px; line-height:1.8; margin-bottom:15px;">
            <p><strong>From:</strong> ${escapeHtml(msg.name)} &lt;${escapeHtml(msg.email)}&gt;</p>
            <p><strong>Phone:</strong> ${escapeHtml(msg.phone || '—')}</p>
            <p><strong>Subject:</strong> ${escapeHtml(msg.subject)}</p>
            <p><strong>Date:</strong> ${escapeHtml(msg.created_at)}</p>
        </div>
        <div style="background:#fcfbf8; border:1px solid #e8dfd2; border-radius:8px; padding:18px; font-size:13px; line-height:1.7;">
            ${escapeHtml(msg.message)}
        </div>
        <div style="margin-top:20px; display:flex; gap:10px;">
            <button class="primary-btn" onclick="updateMessageStatusAjax(${msg.id}, 'resolved'); closeMessageModal();">Mark as Resolved ✓</button>
            <a href="mailto:${encodeURIComponent(msg.email)}?subject=Re:%20${encodeURIComponent(msg.subject)}" class="secondary-btn">Reply via Email ✉️</a>
        </div>
    `;
    document.getElementById("messageModal").classList.add("open");
    if (msg.status === "new") {
        updateMessageStatusAjax(msg.id, "read");
    }
}

function closeMessageModal() {
    document.getElementById("messageModal").classList.remove("open");
}

async function updateMessageStatusAjax(id, status) {
    try {
        const res = await fetch("backend.php?action=admin_update_message_status", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id, status: status })
        });
        const data = await res.json();
        if (data.success) showAdminToast(data.message, "success");
    } catch(e) {
        showAdminToast("Error updating message", "error");
    }
}

async function confirmDeleteMessage(id) {
    if (!confirm("Are you sure you want to delete this customer inquiry?")) return;
    try {
        const res = await fetch("backend.php?action=admin_delete_message", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        });
        const data = await res.json();
        if (data.success) {
            showAdminToast(data.message, "success");
            setTimeout(() => location.reload(), 400);
        }
    } catch(e) {
        showAdminToast("Server error", "error");
    }
}

/* 7. Reservations Update */
async function updateReservationStatusAjax(id, status) {
    try {
        const res = await fetch("backend.php?action=admin_update_reservation_status", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id, status: status })
        });
        const data = await res.json();
        if (data.success) showAdminToast(data.message, "success");
    } catch(e) {
        showAdminToast("Error updating reservation", "error");
    }
}

/* 8. Coupons CRUD */
function openAddCouponModal() {
    document.getElementById("couponForm").reset();
    document.getElementById("couponModal").classList.add("open");
}

function closeCouponModal() {
    document.getElementById("couponModal").classList.remove("open");
}

async function handleCouponSubmit(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const payload = Object.fromEntries(formData.entries());

    try {
        const res = await fetch("backend.php?action=admin_save_coupon", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            showAdminToast(data.message, "success");
            closeCouponModal();
            setTimeout(() => location.reload(), 400);
        } else {
            showAdminToast(data.message || "Failed to save coupon", "error");
        }
    } catch(e) {
        showAdminToast("Server error", "error");
    }
}

async function confirmDeleteCoupon(id) {
    if (!confirm("Delete this coupon code?")) return;
    try {
        const res = await fetch("backend.php?action=admin_delete_coupon", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        });
        const data = await res.json();
        if (data.success) {
            showAdminToast(data.message, "success");
            setTimeout(() => location.reload(), 400);
        }
    } catch(e) {
        showAdminToast("Server error", "error");
    }
}

/* 9. Save Settings */
async function handleSaveSettings(e) {
    e.preventDefault();
    const btn = document.getElementById("btnSaveSettings");
    btn.disabled = true;
    btn.textContent = "Saving Settings...";

    const formData = new FormData(e.target);
    const payload = Object.fromEntries(formData.entries());

    try {
        const res = await fetch("backend.php?action=admin_save_settings", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ settings: payload })
        });
        const data = await res.json();
        if (data.success) {
            showAdminToast(data.message, "success");
        } else {
            showAdminToast(data.message || "Failed to save settings", "error");
        }
    } catch(e) {
        showAdminToast("Error saving store settings", "error");
    } finally {
        btn.disabled = false;
        btn.textContent = "Save All Settings →";
    }
}

function escapeHtml(text) {
    return String(text || '').replace(/[&<>"']/g, function(m) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
    });
}
</script>

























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


























<!-- BITEORA Floating Theme Switcher -->
<div class="biteora-theme-widget" id="biteoraThemeWidget">

    <div class="biteora-theme-panel" id="biteoraThemePanel">
        <div class="theme-panel-title">CHANGE THEME</div>

        <button class="theme-option active" data-theme="default">
            <span class="theme-option-icon">🎨</span>
            <span>Default</span>
            <span class="theme-check">✓</span>
        </button>

        <button class="theme-option" data-theme="light">
            <span class="theme-option-icon">☀️</span>
            <span>Light</span>
            <span class="theme-check">✓</span>
        </button>

        <button class="theme-option" data-theme="dark">
            <span class="theme-option-icon">🌙</span>
            <span>Dark</span>
            <span class="theme-check">✓</span>
        </button>
    </div>

    <button class="biteora-theme-toggle" id="biteoraThemeToggle"
            aria-label="Change website theme"
            aria-expanded="false">
        <span id="biteoraThemeIcon">🎨</span>
    </button>

</div>






<script>
(function () {
    const widget = document.getElementById('biteoraThemeWidget');
    const toggle = document.getElementById('biteoraThemeToggle');
    const icon = document.getElementById('biteoraThemeIcon');
    const options = document.querySelectorAll(
        '#biteoraThemePanel .theme-option'
    );

    if (!widget || !toggle) return;

    const icons = {
        default: '🎨',
        light: '☀️',
        dark: '🌙'
    };

    function applyTheme(theme) {
        if (!icons[theme]) theme = 'default';

        document.body.setAttribute('data-biteora-theme', theme);
        icon.textContent = icons[theme];

        options.forEach(function (option) {
            const selected = option.dataset.theme === theme;
            option.classList.toggle('active', selected);
            option.setAttribute('aria-pressed', selected ? 'true' : 'false');
        });

        try {
            localStorage.setItem('biteora-admin-theme', theme);
        } catch (error) {
            // Theme still works if browser storage is unavailable.
        }
    }

    toggle.addEventListener('click', function () {
        const isOpen = widget.classList.toggle('open');
        toggle.setAttribute('aria-expanded', String(isOpen));
    });

    options.forEach(function (option) {
        option.addEventListener('click', function () {
            applyTheme(option.dataset.theme);
            widget.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        });
    });

    document.addEventListener('click', function (event) {
        if (!widget.contains(event.target)) {
            widget.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });

    let savedTheme = 'default';

    try {
        savedTheme = localStorage.getItem('biteora-admin-theme') || 'default';
    } catch (error) {
        // Use the default theme.
    }

    applyTheme(savedTheme);
})();
</script>


</body>
</html>
