<?php
$pageTitle = "About BITEORA | Exceptional Food, Beautifully Served";
$activePage = "about";
require_once __DIR__ . "/header.php";
?>

<style>
/* ABOUT HERO */
.about-hero {
    position: relative;
    min-height: 480px;
    display: flex;
    align-items: center;
    background: linear-gradient(90deg, rgba(23,23,22,0.92) 0%, rgba(23,23,22,0.65) 60%, rgba(23,23,22,0.2) 100%),
                url("https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?auto=format&fit=crop&w=1800&q=85") center/cover no-repeat;
    color: white;
    padding: 80px 0;
}
.about-hero-content {
    max-width: 650px;
}
.about-eyebrow {
    color: var(--gold-light);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 15px;
    display: inline-block;
}
.about-hero h1 {
    font-family: var(--serif);
    font-size: clamp(40px, 6vw, 68px);
    font-weight: 600;
    line-height: 1.1;
    margin-bottom: 20px;
}
.about-hero h1 span {
    color: var(--gold);
    font-style: italic;
}
.about-hero p {
    color: #e2dfd7;
    font-size: 16px;
    line-height: 1.8;
    margin-bottom: 30px;
}

/* STORY SECTION */
.about-section {
    padding: 90px 0;
}
.story-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}
.story-images {
    position: relative;
}
.story-img-main {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--border);
    height: 440px;
}
.story-img-main img {
    height: 100%;
    object-fit: cover;
}
.story-img-accent {
    position: absolute;
    bottom: -35px;
    right: -25px;
    width: 240px;
    height: 200px;
    border-radius: 10px;
    overflow: hidden;
    border: 6px solid white;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}
.story-img-accent img {
    height: 100%;
    object-fit: cover;
}
.story-badge {
    position: absolute;
    top: 25px;
    left: -20px;
    background: var(--gold);
    color: white;
    padding: 14px 22px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    box-shadow: 0 8px 25px rgba(168,137,82,.4);
    text-align: center;
}
.story-badge span {
    display: block;
    font-family: var(--serif);
    font-size: 26px;
    line-height: 1;
}

.story-text .section-label {
    color: var(--gold);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 12px;
    display: block;
}
.story-text h2 {
    font-family: var(--serif);
    font-size: clamp(32px, 4vw, 46px);
    line-height: 1.2;
    margin-bottom: 22px;
}
.story-text p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.9;
    margin-bottom: 18px;
}

/* PILLARS / VALUES */
.pillars-section {
    background: white;
    padding: 85px 0;
    border-block: 1px solid var(--border);
}
.pillars-header {
    text-align: center;
    max-width: 600px;
    margin: 0 auto 55px;
}
.pillars-header h2 {
    font-family: var(--serif);
    font-size: 40px;
    margin-bottom: 12px;
}
.pillars-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}
.pillar-card {
    padding: 35px 25px;
    background: var(--cream);
    border: 1px solid var(--border);
    border-radius: 10px;
    text-align: center;
    transition: var(--transition);
}
.pillar-card:hover {
    border-color: var(--gold);
    transform: translateY(-5px);
    box-shadow: var(--shadow-md);
}
.pillar-icon {
    width: 60px;
    height: 60px;
    margin: 0 auto 20px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: var(--gold);
}
.pillar-card h3 {
    font-family: var(--serif);
    font-size: 20px;
    margin-bottom: 10px;
}
.pillar-card p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.7;
}

/* CHEF TEAM */
.chefs-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    margin-top: 45px;
}
.chef-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 10px;
    overflow: hidden;
    transition: var(--transition);
}
.chef-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-md);
    border-color: var(--gold);
}
.chef-img {
    height: 290px;
    overflow: hidden;
    background: var(--cream2);
}
.chef-img img {
    height: 100%;
    object-fit: cover;
    transition: transform .5s ease;
}
.chef-card:hover .chef-img img {
    transform: scale(1.05);
}
.chef-body {
    padding: 24px;
    text-align: center;
}
.chef-role {
    color: var(--gold);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 6px;
    display: block;
}
.chef-body h3 {
    font-family: var(--serif);
    font-size: 22px;
    margin-bottom: 10px;
}
.chef-body p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.7;
}

/* CTA BANNER */
.about-cta {
    background: linear-gradient(180deg, var(--black), #22221e);
    color: white;
    padding: 80px 0;
    text-align: center;
}
.about-cta h2 {
    font-family: var(--serif);
    font-size: clamp(34px, 5vw, 54px);
    margin-bottom: 15px;
}
.about-cta h2 span {
    color: var(--gold-light);
    font-style: italic;
}
.about-cta p {
    max-width: 580px;
    margin: 0 auto 30px;
    color: #c7c5bd;
    font-size: 15px;
    line-height: 1.8;
}
.about-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 36px;
    background: var(--gold);
    color: white;
    font-weight: 700;
    font-size: 13px;
    letter-spacing: 1px;
    text-transform: uppercase;
    border-radius: 4px;
    transition: var(--transition);
}
.about-cta-btn:hover {
    background: white;
    color: var(--black);
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

@media (max-width: 960px) {
    .story-grid { grid-template-columns: 1fr; }
    .story-img-accent { display: none; }
    .pillars-grid { grid-template-columns: repeat(2, 1fr); }
    .chefs-grid { grid-template-columns: 1fr; max-width: 450px; margin: 40px auto 0; }
}
@media (max-width: 550px) {
    .pillars-grid { grid-template-columns: 1fr; }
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

<section class="about-hero">
    <div class="container">
        <div class="about-hero-content">
            <span class="about-eyebrow">OUR CULINARY HERITAGE</span>
            <h1>Crafted with Passion, <span>Served with Grace</span></h1>
            <p>At BITEORA, we believe great food transcends borders. We bring you authentic recipes from the great culinary capitals of the world, prepared by devoted master chefs using uncompromised ingredients.</p>
        </div>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <div class="story-grid">
            <div class="story-images">
                <div class="story-img-main">
                    <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1000&q=85" alt="BITEORA Dining Ambiance">
                </div>
                <div class="story-img-accent">
                    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=600&q=80" alt="Exquisite Dishes">
                </div>
                <div class="story-badge">
                    <span>10+</span>
                    Years of Taste
                </div>
            </div>

            <div class="story-text">
                <span class="section-label">THE STORY OF BITEORA</span>
                <h2>One Destination, A World of Extraordinary Flavors</h2>
                <p>Founded on the simple premise that no food lover should ever have to settle for ordinary, BITEORA was born. We gathered master chefs from across the globe—artisans skilled in the timeless art of clay-oven tandoors, slow-simmered Lahori karahis, Italian stone-baked sourdough pizzas, hand-rolled pastas, and rich Turkish shish kebabs.</p>
                <p>Every dish on our menu is a tribute to its origin: aromatic saffron and long-grain basmati for our signature biryanis; San Marzano tomatoes and whole milk mozzarella for our pizzas; fresh aromatic herbs and tender cuts of meat for our charcoal grills.</p>
                <div style="display:flex; gap:30px; margin-top:25px;">
                    <div>
                        <strong style="font-family:var(--serif); font-size:32px; color:var(--gold); display:block;">40+</strong>
                        <span style="font-size:12px; color:var(--muted); text-transform:uppercase; letter-spacing:1px;">Signature Dishes</span>
                    </div>
                    <div>
                        <strong style="font-family:var(--serif); font-size:32px; color:var(--gold); display:block;">8</strong>
                        <span style="font-size:12px; color:var(--muted); text-transform:uppercase; letter-spacing:1px;">World Cuisines</span>
                    </div>
                    <div>
                        <strong style="font-family:var(--serif); font-size:32px; color:var(--gold); display:block;">15k+</strong>
                        <span style="font-size:12px; color:var(--muted); text-transform:uppercase; letter-spacing:1px;">Delighted Guests</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pillars-section">
    <div class="container">
        <div class="pillars-header">
            <span style="color:var(--gold); font-size:11px; font-weight:700; letter-spacing:3px; text-transform:uppercase;">OUR CORE PILLARS</span>
            <h2>Why Dine With BITEORA</h2>
            <p style="color:var(--muted); font-size:14px;">Every plate that leaves our kitchen is a testament to four unwavering values.</p>
        </div>

        <div class="pillars-grid">
            <div class="pillar-card">
                <div class="pillar-icon">🌿</div>
                <h3>Pristine Ingredients</h3>
                <p>Farm-fresh produce, authentic imported spices, and prime cuts delivered daily to our kitchens.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon">👨‍🍳</div>
                <h3>Master Artisans</h3>
                <p>Dedicated chefs trained in the true heritage and nuances of their respective regional cuisines.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon">⚡</div>
                <h3>Speed & Freshness</h3>
                <p>Cooked fresh to order. Whether dining in or ordering online, temperature and crispness are preserved.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon">✨</div>
                <h3>Hospitality First</h3>
                <p>A welcoming ambiance and attentive service that make every meal feel like a special celebration.</p>
            </div>
        </div>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <div style="text-align:center; max-width:600px; margin:0 auto 40px;">
            <span style="color:var(--gold); font-size:11px; font-weight:700; letter-spacing:3px; text-transform:uppercase;">THE MINDS BEHIND THE MENU</span>
            <h2 style="font-family:var(--serif); font-size:40px; margin-top:8px;">Meet Our Executive Chefs</h2>
        </div>

        <div class="chefs-grid">
            <div class="chef-card">
                <div class="chef-img">
                    <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=700&q=80" alt="Executive Chef Tariq">
                </div>
                <div class="chef-body">
                    <span class="chef-role">HEAD OF SOUTH ASIAN CUISINE</span>
                    <h3>Chef Tariq Mahmood</h3>
                    <p>Over 18 years mastering the delicate balance of spices, dum cooking, and open-flame grills.</p>
                </div>
            </div>

            <div class="chef-card">
                <div class="chef-img">
                    <img src="https://images.unsplash.com/photo-1583394293214-28ded15ee548?auto=format&fit=crop&w=700&q=80" alt="Chef Marco">
                </div>
                <div class="chef-body">
                    <span class="chef-role">HEAD OF MEDITERRANEAN & ITALIAN</span>
                    <h3>Chef Marco Rossi</h3>
                    <p>Born in Florence, bringing generational pasta crafts and traditional wood-fired pizza mastery.</p>
                </div>
            </div>

            <div class="chef-card">
                <div class="chef-img">
                    <img src="https://images.unsplash.com/photo-1607631568010-a87245c0daf8?auto=format&fit=crop&w=700&q=80" alt="Chef Ayla">
                </div>
                <div class="chef-body">
                    <span class="chef-role">HEAD OF PASTRY & DESSERTS</span>
                    <h3>Chef Ayla Demir</h3>
                    <p>Specialist in delicate baklavas, artisanal molten chocolate creations, and refreshing seasonal infusions.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="about-cta">
    <div class="container">
        <h2>Experience the Flavors of <span>BITEORA</span> Today</h2>
        <p>Explore our carefully curated menu and have your favorite dishes delivered hot and fresh to your doorstep, or book a table with us.</p>
        <div style="display:flex; justify-content:center; gap:15px; flex-wrap:wrap;">
            <a href="products.php" class="about-cta-btn">Explore Menu & Order Online →</a>
            <a href="reservation.php" style="display:inline-flex; align-items:center; padding:16px 30px; border:1px solid #ffffff55; color:white; font-size:13px; font-weight:700; letter-spacing:1px; text-transform:uppercase; border-radius:4px;">Book a Table</a>
        </div>
    </div>
</section>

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