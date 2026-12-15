<?php
$pageTitle = "Reserve a Table | BITEORA";
$activePage = "reservation";
require_once __DIR__ . "/header.php";

$settings = getStoreSettings($conn);
$phone = $settings["store_phone"] ?: "+92 300 1234567";
$address = $settings["store_address"] ?: "Plot 42, Block B, Commercial Area, Gulberg III, Lahore, Pakistan";
?>

<style>
.res-hero {
    position: relative;
    min-height: 380px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    background: linear-gradient(180deg, rgba(23,23,22,0.8), rgba(23,23,22,0.92)),
                url("https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1800&q=85") center/cover no-repeat;
    color: white;
    padding: 60px 20px;
}
.res-hero-content {
    max-width: 650px;
}
.res-eyebrow {
    color: var(--gold-light);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 12px;
    display: inline-block;
}
.res-hero h1 {
    font-family: var(--serif);
    font-size: clamp(38px, 5vw, 56px);
    font-weight: 600;
    line-height: 1.15;
    margin-bottom: 15px;
}
.res-hero p {
    color: #e2dfd7;
    font-size: 15px;
    line-height: 1.8;
}

.res-wrapper {
    padding: 70px 0 90px;
}
.res-grid {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 45px;
    align-items: start;
}

.res-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 40px;
    box-shadow: var(--shadow-md);
}
.res-card h2 {
    font-family: var(--serif);
    font-size: 28px;
    margin-bottom: 8px;
}
.res-card p {
    color: var(--muted);
    font-size: 13px;
    margin-bottom: 25px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}
.form-group {
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--soft);
    margin-bottom: 8px;
}
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 13px 15px;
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
.form-group textarea {
    min-height: 110px;
    resize: vertical;
}

.res-btn {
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
    gap: 8px;
}
.res-btn:hover {
    background: var(--gold);
    border-color: var(--gold);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(168,137,82,0.25);
}

.res-info-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 30px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 25px;
}
.res-info-card h3 {
    font-family: var(--serif);
    font-size: 20px;
    margin-bottom: 15px;
}
.res-info-card ul {
    list-style: none;
}
.res-info-card li {
    font-size: 13px;
    color: var(--muted);
    padding: 8px 0;
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
}
.res-info-card li:last-child {
    border-bottom: 0;
}
.res-info-card strong {
    color: var(--text);
}

@media (max-width: 900px) {
    .res-grid { grid-template-columns: 1fr; }
    .res-card { padding: 25px 20px; }
}
@media (max-width: 550px) {
    .form-row { grid-template-columns: 1fr; }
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

<section class="res-hero">
    <div class="res-hero-content">
        <span class="res-eyebrow">FINE DINING RESERVATIONS</span>
        <h1>Book Your Table at BITEORA</h1>
        <p>Whether an intimate candlelit dinner, a family gathering, or a corporate celebration, allow us to prepare a warm welcome and an unforgettable feast.</p>
    </div>
</section>

<main class="res-wrapper">
    <div class="container">
        <div class="res-grid">

            <div class="res-card">
                <h2>Reservation Details</h2>
                <p>Complete the details below. We will confirm your table shortly.</p>

                <form id="reservationForm" onsubmit="handleReservationSubmit(event)">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="resName">Full Name *</label>
                            <input type="text" id="resName" name="name" required placeholder="Mariam Khan" maxlength="100">
                        </div>
                        <div class="form-group">
                            <label for="resPhone">Phone Number *</label>
                            <input type="tel" id="resPhone" name="phone" required placeholder="+92 300 0000000" maxlength="30">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="resDate">Reservation Date *</label>
                            <input type="date" id="resDate" name="date" required min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="resTime">Preferred Time *</label>
                            <select id="resTime" name="time" required>
                                <option value="12:00">12:00 PM (Lunch)</option>
                                <option value="13:00">01:00 PM (Lunch)</option>
                                <option value="14:00">02:00 PM (Lunch)</option>
                                <option value="15:00">03:00 PM (Afternoon)</option>
                                <option value="18:00">06:00 PM (Early Dinner)</option>
                                <option value="19:00">07:00 PM (Dinner)</option>
                                <option value="20:00" selected>08:00 PM (Dinner)</option>
                                <option value="21:00">09:00 PM (Late Dinner)</option>
                                <option value="22:00">10:00 PM (Late Dinner)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="resGuests">Number of Guests *</label>
                        <select id="resGuests" name="guests" required>
                            <option value="1">1 Person (Solo Dining)</option>
                            <option value="2" selected>2 Persons (Couple)</option>
                            <option value="3">3 Persons</option>
                            <option value="4">4 Persons</option>
                            <option value="5">5 Persons</option>
                            <option value="6">6 Persons (Family Table)</option>
                            <option value="8">8 Persons (Large Party)</option>
                            <option value="10">10+ Persons (Private Hall Request)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="resMessage">Special Requests (Optional)</label>
                        <textarea id="resMessage" name="message" placeholder="Anniversary, birthday cake request, quiet corner table, high chair, or dietary allergies..."></textarea>
                    </div>

                    <button type="submit" class="res-btn" id="resSubmitBtn">
                        <span>Confirm Reservation</span>
                        <span>→</span>
                    </button>
                </form>
            </div>

            <div>
                <div class="res-info-card">
                    <h3>Dining Guidelines</h3>
                    <ul>
                        <li><span>Seating Grace Period:</span> <strong>15 Minutes</strong></li>
                        <li><span>Dress Code:</span> <strong>Smart Casual</strong></li>
                        <li><span>Private Dining:</span> <strong>Available on request</strong></li>
                        <li><span>Direct Reservations:</span> <strong><a href="tel:<?php echo htmlspecialchars($phone); ?>" style="color:var(--gold);"><?php echo htmlspecialchars($phone); ?></a></strong></li>
                    </ul>
                </div>

                <div class="res-info-card" style="background:var(--cream2); border-color:var(--gold-light);">
                    <h3 style="color:var(--gold);">📍 Restaurant Address</h3>
                    <p style="font-size:13px; color:var(--soft); line-height:1.7;"><?php echo htmlspecialchars($address); ?></p>
                    <a href="contact.php" style="display:inline-block; margin-top:12px; font-size:12px; font-weight:700; color:var(--gold);">View on Map & Get Directions →</a>
                </div>
            </div>

        </div>
    </div>
</main>

<script>
async function handleReservationSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const btn = document.getElementById("resSubmitBtn");
    const original = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = '<span>Saving Reservation...</span>';

    const formData = new FormData(form);

    try {
        const res = await fetch("backend.php?action=submit_reservation", {
            method: "POST",
            body: formData
        });
        const data = await res.json();
        if (data.success) {
            showBiteoraToast(data.message, "success");
            form.reset();
        } else {
            showBiteoraToast(data.message || "Failed to submit reservation.", "error");
        }
    } catch (e) {
        console.error(e);
        showBiteoraToast("Network error. Please try again.", "error");
    } finally {
        btn.disabled = false;
        btn.innerHTML = original;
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