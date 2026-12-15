<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/backend.php";

$currentUser = getCurrentUser();
$cartCount = 0;
$pageTitle = $pageTitle ?? "BITEORA | Exceptional Food, Beautifully Served";
$activePage = $activePage ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle); ?></title>
<meta name="description" content="Discover exceptional dishes from cuisines around the world at BITEORA.">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">

<style>
:root {
    --white: #ffffff;
    --cream: #f8f7f4;
    --cream2: #f2f0eb;
    --text: #171716;
    --soft: #363632;
    --muted: #77766f;
    --gold: #a88952;
    --gold-light: #c2a875;
    --gold-pale: #f5eedf;
    --border: #e6e3dc;
    --border-dark: #d5d1c8;
    --black: #171716;
    --red: #c74747;
    --green: #2e8b57;
    --serif: "Playfair Display", Georgia, serif;
    --sans: "DM Sans", Arial, sans-serif;
    --container: 1240px;
    --transition: .3s cubic-bezier(.25,.8,.25,1);
    --shadow-sm: 0 4px 15px rgba(23,23,22,.05);
    --shadow-md: 0 10px 30px rgba(23,23,22,.08);
    --shadow-lg: 0 20px 50px rgba(23,23,22,.12);
}

* { margin:0; padding:0; box-sizing:border-box; }
html { scroll-behavior: smooth; scroll-padding-top: 90px; }
body {
    font-family: var(--sans);
    background: var(--cream);
    color: var(--text);
    line-height: 1.6;
    overflow-x: hidden;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
::selection { background: var(--gold); color: white; }
a { text-decoration: none; color: inherit; }
button, input, select, textarea { font-family: inherit; }
button { cursor: pointer; }
img { display: block; width: 100%; }

.container { width: min(calc(100% - 48px), var(--container)); margin: auto; }

/* NAVBAR */
.navbar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 82px;
    z-index: 1000;
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-bottom: 1px solid var(--border);
    transition: height .3s ease, background .3s ease, box-shadow .3s ease;
}
.navbar.scrolled {
    height: 72px;
    background: rgba(255, 255, 255, 0.98);
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
}
.nav-container {
    width: min(calc(100% - 48px), var(--container));
    height: 100%;
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    overflow: visible;
}
.logo {
    font-family: var(--serif);
    font-size: 26px;
    font-weight: 700;
    letter-spacing: 4px;
    white-space: nowrap;
    color: var(--black);
    display: flex;
    align-items: center;
}
.logo span { color: var(--gold); }

.nav-links {
    display: flex;
    align-items: center;
    gap: 26px;
}
.nav-links a {
    position: relative;
    color: var(--muted);
    font-size: 13px;
    font-weight: 500;
    letter-spacing: .5px;
    transition: var(--transition);
}
.nav-links a:after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -6px;
    width: 0;
    height: 2px;
    background: var(--gold);
    transition: var(--transition);
}
.nav-links a:hover, .nav-links a.active {
    color: var(--text);
}
.nav-links a:hover:after, .nav-links a.active:after {
    width: 100%;
}

.nav-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    overflow: visible;
}
.nav-icon-btn {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid var(--border);
    border-radius: 50%;
    background: white;
    color: var(--text);
    font-size: 18px;
    transition: var(--transition);
}
.nav-icon-btn:hover {
    border-color: var(--gold);
    color: var(--gold);
    transform: translateY(-2px);
}
.login-btn {
    padding: 9px 18px;
    border: 1px solid var(--border-dark);
    background: white;
    color: var(--soft);
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .5px;
    border-radius: 3px;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.login-btn:hover {
    border-color: var(--gold);
    color: var(--gold);
    transform: translateY(-1px);
}
.user-menu-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border: 1px solid var(--border-dark);
    background: var(--cream2);
    font-size: 12px;
    font-weight: 600;
    border-radius: 20px;
    transition: var(--transition);
}
.user-menu-btn:hover {
    border-color: var(--gold);
    color: var(--gold);
}
.cart-btn {
    position: relative;
    padding: 10px 18px;
    background: var(--black);
    color: white !important;
    border: 1px solid var(--black);
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .5px;
    border-radius: 3px;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.cart-btn:hover {
    background: var(--gold);
    border-color: var(--gold);
    transform: translateY(-2px);
}
.cart-count {
    position: absolute;
    top: -9px;
    right: -9px;
    width: 22px;
    height: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--gold);
    color: white;
    border: 2px solid white;
    border-radius: 50%;
    font-size: 10px;
    font-weight: 700;
    line-height: 1;
    z-index: 10;
    box-shadow: 0 2px 6px rgba(0,0,0,.2);
}
.menu-toggle {
    display: none;
    width: 42px;
    height: 42px;
    background: white;
    border: 1px solid var(--border);
    font-size: 18px;
    border-radius: 4px;
    align-items: center;
    justify-content: center;
}

/* SEARCH OVERLAY */
.search-panel {
    position: fixed;
    top: 82px;
    left: 0;
    width: 100%;
    padding: 20px 0;
    z-index: 999;
    background: #fffffff8;
    border-bottom: 1px solid var(--border);
    box-shadow: 0 15px 35px rgba(0,0,0,.08);
    transform: translateY(-150%);
    opacity: 0;
    transition: .35s ease;
}
.search-panel.active {
    transform: translateY(0);
    opacity: 1;
}
.search-form {
    max-width: 700px;
    margin: auto;
    display: flex;
}
.search-form input {
    flex: 1;
    min-width: 0;
    height: 52px;
    padding: 0 18px;
    border: 1px solid var(--border-dark);
    outline: none;
    background: white;
    font-size: 14px;
}
.search-form input:focus { border-color: var(--gold); }
.search-form button {
    padding: 0 28px;
    border: 1px solid var(--black);
    background: var(--black);
    color: white;
    font-weight: 600;
    font-size: 13px;
    letter-spacing: .5px;
    transition: var(--transition);
}
.search-form button:hover {
    background: var(--gold);
    border-color: var(--gold);
}

/* NAVBAR RESPONSIVENESS */
@media (max-width: 960px) {
    .menu-toggle { display: flex; }
    .nav-links {
        position: fixed;
        top: 82px;
        left: 0;
        width: 100%;
        padding: 30px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
        background: white;
        border-bottom: 1px solid var(--border);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
        transform: translateY(-150%);
        transition: transform .35s ease;
        z-index: 998;
    }
    .nav-links.open {
        transform: translateY(0);
    }
    .nav-links a { font-size: 15px; }
}
@media (max-width: 600px) {
    .logo { font-size: 22px; letter-spacing: 2px; }
    .cart-btn span.btn-label { display: none; }
    .cart-btn { padding: 9px 12px; }
    .login-btn { padding: 8px 12px; font-size: 11px; }
}
</style>
</head>
<body>

<header class="navbar" id="navbar">
    <div class="nav-container">
        <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation menu" aria-expanded="false">☰</button>
        <a href="index.php" class="logo">BITE<span>ORA</span></a>

        <nav class="nav-links" id="navLinks">
            <a href="index.php" class="<?php echo $activePage === 'home' ? 'active' : ''; ?>">Home</a>
            <a href="products.php" class="<?php echo $activePage === 'menu' ? 'active' : ''; ?>">Shop & Menu</a>
            <a href="index.php#countries">Cuisines</a>
            <a href="about.php" class="<?php echo $activePage === 'about' ? 'active' : ''; ?>">About</a>
            <a href="contact.php" class="<?php echo $activePage === 'contact' ? 'active' : ''; ?>">Contact</a>
            <a href="reservation.php" class="<?php echo $activePage === 'reservation' ? 'active' : ''; ?>">Reservations</a>
        </nav>

        <div class="nav-actions">
            <button class="nav-icon-btn" id="searchToggle" aria-label="Search dishes" title="Search">🔍</button>

            <?php if ($currentUser): ?>
                <div style="position:relative; display:inline-block;">
                    <a href="<?php echo $currentUser['role'] === 'admin' ? 'admin.php' : 'javascript:void(0);'; ?>" 
                       class="user-menu-btn" 
                       id="userBtn"
                       title="<?php echo htmlspecialchars($currentUser['email']); ?>">
                        <span>👤</span>
                        <span><?php echo htmlspecialchars($currentUser['name']); ?></span>
                        <?php if ($currentUser['role'] === 'admin'): ?>
                            <span style="background:var(--gold); color:white; font-size:9px; padding:2px 5px; border-radius:3px;">ADMIN</span>
                        <?php endif; ?>
                    </a>
                </div>
                <a href="login.php?action=logout" class="login-btn" style="color:var(--red);" title="Sign out">Log Out</a>
            <?php else: ?>
                <a href="login.php" class="login-btn">Login</a>
            <?php endif; ?>

           <a href="cart.php" class="cart-btn" aria-label="Shopping Cart">
    <span>🛒</span>
    <span class="btn-label">Cart</span>
    <span class="cart-count" id="headerCartCount"><?php echo $cartCount; ?></span>
</a>
        </div>
    </div>
</header>

<!-- SEARCH BAR OVERLAY -->
<div class="search-panel" id="searchPanel">
    <div class="container">
        <form class="search-form" action="products.php" method="GET">
            <input type="search" name="search" id="searchInput" placeholder="Search by dish name, category, or cuisine (e.g. Biryani, Pasta, Karahi)..." autocomplete="off">
            <button type="submit">Search Dishes</button>
        </form>
    </div>
</div>

<div style="height: 82px;"></div>
