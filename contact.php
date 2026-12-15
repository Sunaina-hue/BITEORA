<?php
$pageTitle = "Contact Us | BITEORA";
$activePage = "contact";
require_once __DIR__ . "/header.php";

$settings = getStoreSettings($conn);
$lat = $settings["store_latitude"] ?: "31.5204";
$lng = $settings["store_longitude"] ?: "74.3587";
$address = $settings["store_address"] ?: "Plot 42, Block B, Commercial Area, Gulberg III, Lahore, Pakistan";
$phone = $settings["store_phone"] ?: "+92 300 1234567";
$email = $settings["store_email"] ?: "info@biteora.com";
$hours = $settings["store_opening_hours"] ?? $settings["opening_hours"] ?? "Mon - Sun: 11:00 AM - 12:00 AM";
?>

<!-- Leaflet CSS for Interactive Map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<style>
/* CONTACT HERO */
.contact-hero {
    position: relative;
    min-height: 380px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    background: linear-gradient(180deg, rgba(23,23,22,0.78), rgba(23,23,22,0.92)),
                url("https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1800&q=85") center/cover no-repeat;
    color: white;
    padding: 60px 20px;
}
.contact-hero-content {
    max-width: 680px;
    position: relative;
    z-index: 2;
}
.contact-eyebrow {
    color: var(--gold-light);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 15px;
    display: inline-block;
}
.contact-hero h1 {
    font-family: var(--serif);
    font-size: clamp(38px, 5vw, 60px);
    font-weight: 600;
    line-height: 1.15;
    margin-bottom: 15px;
}
.contact-hero p {
    color: #e2dfd7;
    font-size: 15px;
    line-height: 1.8;
}

/* CONTACT CONTAINER */
.contact-wrapper {
    padding: 70px 0 90px;
}
.contact-grid {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 45px;
    align-items: start;
}

/* FORM CARD WITH LUXURY BACKGROUND OVERLAY */
.contact-form-card {
    position: relative;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(23, 23, 22, 0.12);
    border: 1px solid var(--border);
    background: white;
}
.contact-form-bg {
    position: absolute;
    inset: 0;
    background: url("https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80") center/cover no-repeat;
    filter: brightness(0.9);
}
.contact-form-overlay {
    position: absolute;
    inset: 0;
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(8px);
}
.contact-form-inner {
    position: relative;
    z-index: 2;
    padding: 45px;
}
.contact-form-header {
    margin-bottom: 30px;
}
.contact-form-header h2 {
    font-family: var(--serif);
    font-size: 30px;
    color: var(--black);
    font-weight: 600;
}
.contact-form-header p {
    color: var(--muted);
    font-size: 13px;
    margin-top: 6px;
}

.form-group {
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .5px;
    color: var(--soft);
    margin-bottom: 8px;
}
.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 13px 16px;
    background: white;
    border: 1px solid var(--border-dark);
    border-radius: 6px;
    font-size: 13px;
    color: var(--black);
    transition: var(--transition);
}
.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(168, 137, 82, 0.15);
}
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}
.form-group textarea {
    min-height: 130px;
    resize: vertical;
}

.submit-btn {
    width: 100%;
    padding: 15px 25px;
    background: var(--black);
    color: white;
    border: 1px solid var(--black);
    border-radius: 6px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}
.submit-btn:hover {
    background: var(--gold);
    border-color: var(--gold);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(168, 137, 82, 0.25);
}
.submit-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

/* INFO & MAP SIDE */
.contact-info-side {
    display: flex;
    flex-direction: column;
    gap: 28px;
}
.info-cards-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
.info-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 22px;
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
}
.info-card:hover {
    border-color: var(--gold);
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
}
.info-icon {
    font-size: 24px;
    margin-bottom: 10px;
    display: inline-block;
}
.info-card h3 {
    font-family: var(--serif);
    font-size: 17px;
    margin-bottom: 6px;
}
.info-card p, .info-card a {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.6;
}
.info-card a:hover {
    color: var(--gold);
}

/* MAP CONTAINER */
.map-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--shadow-md);
}
.map-card-header {
    padding: 18px 22px;
    background: white;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.map-card-header h3 {
    font-family: var(--serif);
    font-size: 18px;
    font-weight: 600;
}
.directions-link {
    font-size: 12px;
    color: var(--gold);
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.directions-link:hover {
    color: var(--black);
}
#interactiveMap {
    height: 320px;
    width: 100%;
    z-index: 10;
}

@media (max-width: 960px) {
    .contact-grid { grid-template-columns: 1fr; }
    .contact-form-inner { padding: 30px 20px; }
}
@media (max-width: 600px) {
    .form-row { grid-template-columns: 1fr; }
    .info-cards-grid { grid-template-columns: 1fr; }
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

<section class="contact-hero">
    <div class="contact-hero-content">
        <span class="contact-eyebrow">GET IN TOUCH</span>
        <h1>We Would Love to Hear From You</h1>
        <p>Have a question about our menu, special dietary requests, reservations, or catering? Send us a message and our hospitable team will assist you.</p>
    </div>
</section>

<main class="contact-wrapper">
    <div class="container">
        <div class="contact-grid">

            <!-- CONTACT FORM WITH BACKGROUND IMAGE & OVERLAY -->
            <div class="contact-form-card">
                <div class="contact-form-bg"></div>
                <div class="contact-form-overlay"></div>
                <div class="contact-form-inner">
                    <div class="contact-form-header">
                        <h2>Send Us a Message</h2>
                        <p>Fill out the form below. We typically respond within a few hours.</p>
                    </div>

                    <form id="contactForm" onsubmit="handleContactSubmit(event)">
                        <!-- Honeypot anti-spam -->
                        <div style="display:none;">
                            <input type="text" name="website_url" autocomplete="off">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="contactName">Your Name *</label>
                                <input type="text" id="contactName" name="name" required placeholder="Mariam Khan" maxlength="100">
                            </div>
                            <div class="form-group">
                                <label for="contactEmail">Email Address *</label>
                                <input type="email" id="contactEmail" name="email" required placeholder="mariam@example.com" maxlength="150">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="contactPhone">Phone Number</label>
                                <input type="tel" id="contactPhone" name="phone" placeholder="+92 300 0000000" maxlength="30">
                            </div>
                            <div class="form-group">
                                <label for="contactSubject">Subject *</label>
                                <select id="contactSubject" name="subject" required>
                                    <option value="General Inquiry">General Inquiry</option>
                                    <option value="Menu & Dietary Question">Menu & Dietary Question</option>
                                    <option value="Private Dining & Events">Private Dining & Events</option>
                                    <option value="Feedback & Experience">Feedback & Experience</option>
                                    <option value="Order Support">Order Support</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="contactMessage">Your Message *</label>
                            <textarea id="contactMessage" name="message" required placeholder="How can we assist your dining experience today?" maxlength="2000"></textarea>
                        </div>

                        <button type="submit" class="submit-btn" id="submitBtn">
                            <span>Send Message</span>
                            <span>→</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- CONTACT INFO & INTERACTIVE MAP -->
            <div class="contact-info-side">
                <div class="info-cards-grid">
                    <div class="info-card">
                        <span class="info-icon">📍</span>
                        <h3>Our Location</h3>
                        <p><?php echo htmlspecialchars($address); ?></p>
                    </div>
                    <div class="info-card">
                        <span class="info-icon">📞</span>
                        <h3>Call & WhatsApp</h3>
                        <p><a href="tel:<?php echo htmlspecialchars($phone); ?>"><?php echo htmlspecialchars($phone); ?></a></p>
                    </div>
                    <div class="info-card">
                        <span class="info-icon">✉️</span>
                        <h3>Email Inquiries</h3>
                        <p><a href="mailto:<?php echo htmlspecialchars($email); ?>"><?php echo htmlspecialchars($email); ?></a></p>
                    </div>
                    <div class="info-card">
                        <span class="info-icon">⏰</span>
                        <h3>Opening Hours</h3>
                        <p><?php echo htmlspecialchars($hours); ?></p>
                    </div>
                </div>

                <!-- POLISHED INTERACTIVE MAP -->
                <div class="map-card">
                    <div class="map-card-header">
                        <div>
                            <h3>Restaurant Location</h3>
                            <span style="font-size:11px; color:var(--muted);">Gulberg III, Lahore</span>
                        </div>
                        <a href="https://maps.google.com/?q=<?php echo urlencode($address); ?>" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="directions-link">
                            Get Directions ↗
                        </a>
                    </div>
                    <div id="interactiveMap"></div>
                </div>

            </div>

        </div>
    </div>
</main>

<script>
// 1. Interactive Map Setup via Leaflet + OpenStreetMap
document.addEventListener("DOMContentLoaded", function() {
    const lat = <?php echo json_encode((float)$lat); ?>;
    const lng = <?php echo json_encode((float)$lng); ?>;
    const storeName = <?php echo json_encode($settings['store_name']); ?>;
    const address = <?php echo json_encode($address); ?>;

    try {
        const map = L.map('interactiveMap', {
            center: [lat, lng],
            zoom: 15,
            scrollWheelZoom: false
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const customIcon = L.divIcon({
            className: 'custom-map-pin',
            html: '<div style="background:#a88952; width:34px; height:34px; border-radius:50%; border:3px solid white; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 15px rgba(0,0,0,0.3); font-size:16px; color:white;">🍽</div>',
            iconSize: [34, 34],
            iconAnchor: [17, 17]
        });

        const marker = L.marker([lat, lng], { icon: customIcon }).addTo(map);
        marker.bindPopup(`
            <div style="font-family:'DM Sans',sans-serif; padding:5px;">
                <strong style="color:#171716; font-size:14px;">${storeName}</strong><br>
                <span style="font-size:11px; color:#777;">${address}</span><br>
                <a href="https://maps.google.com/?q=${encodeURIComponent(address)}" target="_blank" style="color:#a88952; font-weight:700; font-size:11px; text-decoration:none; display:inline-block; margin-top:6px;">Directions ↗</a>
            </div>
        `).openPopup();
    } catch (e) {
        console.error("Map initialization error:", e);
    }
});

// 2. Real Backend Contact Form Submission
async function handleContactSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const btn = document.getElementById("submitBtn");
    const originalText = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = '<span>Sending Message...</span>';

    const formData = new FormData(form);

    try {
        const res = await fetch("backend.php?action=submit_contact", {
            method: "POST",
            body: formData
        });

        const data = await res.json();

        if (data.success) {
            showBiteoraToast(data.message, "success");
            form.reset();
        } else {
            showBiteoraToast(data.message || "Failed to submit message.", "error");
        }
    } catch (err) {
        console.error("Contact error:", err);
        showBiteoraToast("Network error. Please try again.", "error");
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}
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