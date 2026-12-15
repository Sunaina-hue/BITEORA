<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/backend.php";
$footerSettings = getStoreSettings($conn);
?>
<style>
/* =========================================================
   BITEORA SHARED LUXURY FOOTER
========================================================= */
footer {
    background: #171716;
    color: #ffffff;
    margin-top: auto;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}
.footer-container {
    width: min(calc(100% - 48px), 1240px);
    margin: auto;
}
.footer-main {
    padding: 75px 0 55px;
    display: grid;
    grid-template-columns: 2fr repeat(3, 1fr);
    gap: 50px;
}
.footer-brand .logo {
    color: #ffffff;
    font-size: 26px;
    font-family: "Playfair Display", Georgia, serif;
    letter-spacing: 4px;
    font-weight: 700;
    display: inline-block;
    margin-bottom: 12px;
}
.footer-brand .logo span {
    color: #a88952;
}
.footer-brand p {
    max-width: 320px;
    color: #aaa9a2;
    font-size: 13px;
    line-height: 1.8;
    margin-bottom: 20px;
}
.footer-contact-info {
    font-size: 12px;
    color: #8c8b82;
    line-height: 1.8;
}
.footer-contact-info strong {
    color: #c2a875;
}
.footer-column h4 {
    margin-bottom: 20px;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #ffffff;
    font-weight: 600;
}
.footer-column a {
    display: block;
    margin-bottom: 11px;
    color: #aaa9a2;
    font-size: 12px;
    transition: color .3s ease, padding-left .25s ease;
}
.footer-column a:hover {
    color: #c2a875;
    padding-left: 5px;
}
.footer-bottom {
    padding: 24px 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    color: #77766f;
    font-size: 11px;
}
.footer-bottom a {
    color: #aaa9a2;
    transition: color .2s;
}
.footer-bottom a:hover {
    color: #c2a875;
}

/* GLOBAL TOAST NOTIFICATION */
.biteora-toast {
    position: fixed;
    right: 25px;
    bottom: 25px;
    z-index: 9999;
    min-width: 300px;
    max-width: 90vw;
    padding: 16px 22px;
    background: #171716;
    color: #ffffff;
    border-left: 4px solid #a88952;
    box-shadow: 0 15px 45px rgba(0, 0, 0, 0.35);
    border-radius: 4px;
    transform: translateY(120px);
    opacity: 0;
    pointer-events: none;
    transition: transform .35s ease, opacity .35s ease;
    font-size: 13px;
    font-weight: 500;
    line-height: 1.5;
    display: flex;
    align-items: center;
    gap: 12px;
}
.biteora-toast.show {
    transform: translateY(0);
    opacity: 1;
    pointer-events: auto;
}
.biteora-toast.success { border-left-color: #2e8b57; }
.biteora-toast.error { border-left-color: #c74747; }
.biteora-toast.info { border-left-color: #a88952; }

@media (max-width: 1024px) {
    .footer-main { grid-template-columns: 2fr 1fr 1fr; }
}
@media (max-width: 768px) {
    .footer-main { grid-template-columns: 1fr 1fr; gap: 35px; }
    .footer-brand { grid-column: span 2; }
    .footer-bottom { flex-direction: column; text-align: center; gap: 10px; }
}
@media (max-width: 480px) {
    .footer-main { grid-template-columns: 1fr; }
    .footer-brand { grid-column: auto; }
}









/* BITEORA FOOTER — FOOD IMAGE BACKGROUND */

footer {
    display: block !important;
    width: 100%;
    min-height: 300px;
    position: relative;
    overflow: hidden;

    background-color: #171716 !important;

    background-image:
        linear-gradient(
            rgba(23, 23, 22, 0.38),
            rgba(23, 23, 22, 0.65)
        ),
       



url("https://media.cntraveler.com/photos/67d887650162251069fe6d92/master/w_1024%2Cc_limit/Summer%2520Flat%2520Lay%25201%2520_%2520Credit%2520Chris%2520Praetzel.jpg");


    background-size: cover !important;
    background-position: center !important;
    background-repeat: no-repeat !important;

    color: #ffffff;
}




</style>

<footer>
    <div class="footer-container">
        <div class="footer-main">
            <div class="footer-brand">
                <a href="index.php" class="logo">BITE<span>ORA</span></a>
                <p>A world of exceptional food, brought together in one beautifully simple dining experience.</p>
                <div class="footer-contact-info">
                    <p>📍 <?php echo htmlspecialchars($footerSettings['store_address']); ?></p>
                    <p>📞 <?php echo htmlspecialchars($footerSettings['store_phone']); ?> • ✉️ <?php echo htmlspecialchars($footerSettings['store_email']); ?></p>
                    <p>⏰ <?php echo htmlspecialchars($footerSettings['opening_hours']); ?></p>
                </div>
            </div>

            <div class="footer-column">
                <h4>Explore</h4>
                <a href="index.php">Home</a>
                <a href="products.php">Shop & Menu</a>
                <a href="index.php#countries">Global Cuisines</a>
                <a href="index.php#featured">Popular Dishes</a>
                <a href="reservation.php">Reservations</a>
            </div>

            <div class="footer-column">
                <h4>Account</h4>
                <a href="login.php">Login / Sign Up</a>
                <a href="cart.php">Shopping Cart</a>
                <a href="checkout.php">Checkout</a>
                <a href="admin.php">Admin Panel</a>
            </div>

            <div class="footer-column">
                <h4>Company</h4>
                <a href="about.php">About BITEORA</a>
                <a href="contact.php">Contact Us</a>
                <a href="reservation.php">Book a Table</a>
                <a href="privacy.php">Privacy & Terms</a>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© <?php echo date("Y"); ?> BITEORA. All rights reserved.</span>
            <span>Crafted for exceptional dining.</span>
        </div>
    </div>
</footer>

<div class="biteora-toast" id="biteoraToast" role="status" aria-live="polite">
    <span id="biteoraToastIcon">✓</span>
    <span id="biteoraToastMsg">Action completed.</span>
</div>

<script>
"use strict";

/* 1. Global Toast Function */
function showBiteoraToast(message, type = "success") {
    const toast = document.getElementById("biteoraToast");
    const msg = document.getElementById("biteoraToastMsg");
    const icon = document.getElementById("biteoraToastIcon");
    if (!toast) return;

    msg.textContent = message;
    toast.className = "biteora-toast " + type;
    icon.textContent = type === "error" ? "⚠️" : (type === "info" ? "ℹ️" : "✓");

    toast.classList.add("show");
    clearTimeout(window._biteoraToastTimeout);
    window._biteoraToastTimeout = setTimeout(() => {
        toast.classList.remove("show");
    }, 3800);
}

/* 2. Sync Cart Badge Everywhere */
function syncCartCount() {
    try {
        const raw = localStorage.getItem("biteora_cart_items");
        const items = raw ? JSON.parse(raw) : [];
        let count = 0;
        if (Array.isArray(items)) {
            items.forEach(item => {
                count += parseInt(item.quantity || 1, 10);
            });
        }
        const badge = document.getElementById("headerCartCount");
        if (badge) {
            badge.textContent = count;
        }
    } catch(e) {
        console.error("Cart sync error", e);
    }
}

document.addEventListener("DOMContentLoaded", () => {
    syncCartCount();

    // Scroll Navbar Effect
    const navbar = document.getElementById("navbar");
    if (navbar) {
        window.addEventListener("scroll", () => {
            navbar.classList.toggle("scrolled", window.scrollY > 40);
        });
    }

    // Mobile Hamburger
    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navLinks");
    if (menuToggle && navLinks) {
        menuToggle.addEventListener("click", () => {
            const opened = navLinks.classList.toggle("open");
            menuToggle.setAttribute("aria-expanded", String(opened));
            menuToggle.textContent = opened ? "✕" : "☰";
        });
        document.querySelectorAll(".nav-links a").forEach(link => {
            link.addEventListener("click", () => {
                navLinks.classList.remove("open");
                menuToggle.textContent = "☰";
                menuToggle.setAttribute("aria-expanded", "false");
            });
        });
    }

    // Search Toggle
    const searchToggle = document.getElementById("searchToggle");
    const searchPanel = document.getElementById("searchPanel");
    const searchInput = document.getElementById("searchInput");
    if (searchToggle && searchPanel) {
        searchToggle.addEventListener("click", () => {
            const active = searchPanel.classList.toggle("active");
            if (active && searchInput) {
                setTimeout(() => searchInput.focus(), 150);
            }
        });
        document.addEventListener("click", (e) => {
            if (!searchPanel.contains(e.target) && !searchToggle.contains(e.target)) {
                searchPanel.classList.remove("active");
            }
        });
    }
});
</script>
</body>
</html>
