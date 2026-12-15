

<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/backend.php";
$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BITEORA | Exceptional Food, Beautifully Served</title>
<meta name="description" content="Discover exceptional dishes from cuisines around the world at BITEORA.">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --white:#fff;
    --cream:#f8f7f4;
    --cream2:#f2f0eb;
    --text:#171716;
    --soft:#363632;
    --muted:#77766f;
    --gold:#a88952;
    --gold-light:#c2a875;
    --border:#e6e3dc;
    --border-dark:#d5d1c8;
    --black:#171716;
    --serif:"Playfair Display",Georgia,serif;
    --sans:"DM Sans",Arial,sans-serif;
    --container:1240px;
    --transition:.3s ease;
}

*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:90px}
body{font-family:var(--sans);background:var(--cream);color:var(--text);line-height:1.6;overflow-x:hidden}
::selection{background:var(--gold);color:white}
a{text-decoration:none;color:inherit}
button,input{font:inherit}
button{cursor:pointer}






<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/backend.php";
$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BITEORA | Exceptional Food, Beautifully Served</title>
<meta name="description" content="Discover exceptional dishes from cuisines around the world at BITEORA.">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --white:#fff;
    --cream:#f8f7f4;
    --cream2:#f2f0eb;
    --text:#171716;
    --soft:#363632;
    --muted:#77766f;
    --gold:#a88952;
    --gold-light:#c2a875;
    --border:#e6e3dc;
    --border-dark:#d5d1c8;
    --black:#171716;
    --serif:"Playfair Display",Georgia,serif;
    --sans:"DM Sans",Arial,sans-serif;
    --container:1240px;
    --transition:.3s ease;
}

*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:90px}
body{font-family:var(--sans);background:var(--cream);color:var(--text);line-height:1.6;overflow-x:hidden}
::selection{background:var(--gold);color:white}
a{text-decoration:none;color:inherit}
button,input{font:inherit}
button{cursor:pointer}
img{display:block;width:100%}
.container{width:min(calc(100% - 48px),var(--container));margin:auto}

/* NAVBAR */
.navbar{position:fixed;top:0;left:0;width:100%;height:82px;z-index:1000;background:rgba(255,255,255,.94);backdrop-filter:blur(16px);border-bottom:1px solid transparent;transition:var(--transition)}
.navbar.scrolled{height:72px;background:rgba(255,255,255,.98);border-color:var(--border);box-shadow:0 5px 25px #0000000a}
.nav-container{width:min(calc(100% - 48px),var(--container));height:100%;margin:auto;display:flex;align-items:center;justify-content:space-between;gap:25px}
.logo{font-family:var(--serif);font-size:25px;font-weight:700;letter-spacing:4px;white-space:nowrap}
.logo span{color:var(--gold)}
.nav-links{display:flex;align-items:center;gap:28px}
.nav-links a{position:relative;color:var(--muted);font-size:13px;font-weight:500;transition:var(--transition)}
.nav-links a:after{content:"";position:absolute;left:0;bottom:-8px;width:0;height:1px;background:var(--gold);transition:var(--transition)}
.nav-links a:hover,.nav-links a.active{color:var(--text)}
.nav-links a:hover:after,.nav-links a.active:after{width:100%}
.nav-actions{display:flex;align-items:center;gap:10px}
.icon-btn{width:40px;height:40px;display:flex;align-items:center;justify-content:center;border:1px solid var(--border);border-radius:50%;background:white;color:var(--text);font-size:20px;transition:var(--transition)}
.icon-btn:hover{border-color:var(--gold);color:var(--gold)}
.login-btn{padding:10px 18px;border:1px solid var(--border-dark);font-size:12px;font-weight:600;transition:var(--transition)}
.login-btn:hover{border-color:var(--gold);color:var(--gold)}
.cart-btn{position:relative;padding:10px 18px;background:var(--black);color:white;border:1px solid var(--black);font-size:12px;font-weight:600;transition:var(--transition)}
.cart-btn:hover{background:var(--gold);border-color:var(--gold)}
.cart-count{position:absolute;top:-7px;right:-7px;width:19px;height:19px;display:flex;align-items:center;justify-content:center;background:var(--gold);color:white;border-radius:50%;font-size:9px;font-weight:700}
.menu-toggle{display:none;width:40px;height:40px;background:white;border:1px solid var(--border);font-size:18px}

/* SEARCH */
.search-panel{position:fixed;top:82px;left:0;width:100%;padding:25px 0;z-index:999;background:#fffffff9;border-bottom:1px solid var(--border);box-shadow:0 15px 35px #0000000d;transform:translateY(-150%);opacity:0;transition:.35s}
.search-panel.active{transform:translateY(0);opacity:1}
.search-form{max-width:700px;margin:auto;display:flex}
.search-form input{flex:1;min-width:0;height:52px;padding:0 18px;border:1px solid var(--border-dark);outline:none;background:white}
.search-form input:focus{border-color:var(--gold)}
.search-form button{padding:0 28px;border:1px solid var(--black);background:var(--black);color:white;font-weight:600}

/* HERO */
.hero{position:relative;min-height:100vh;display:flex;align-items:center;padding-top:100px;overflow:hidden;background:var(--cream)}
.hero:before{content:"";position:absolute;right:0;top:0;width:58%;height:100%;background:linear-gradient(90deg,var(--cream),#f8f7f41f 55%,transparent),url("https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?auto=format&fit=crop&w=1800&q=90") center/cover}
.hero-content{position:relative;z-index:3;width:58%;padding:80px 0}
.eyebrow{display:flex;align-items:center;gap:12px;color:var(--gold);font-size:10px;font-weight:700;letter-spacing:3px;text-transform:uppercase}
.eyebrow:before{content:"";width:42px;height:1px;background:var(--gold)}
.hero h1{margin-top:22px;font-family:var(--serif);font-size:clamp(55px,7vw,100px);line-height:.98;letter-spacing:-3px;font-weight:600}
.hero h1 span{color:var(--gold);font-style:italic}
.hero-description{max-width:540px;margin-top:28px;color:var(--muted);font-size:15px;line-height:1.9}
.hero-buttons{display:flex;flex-wrap:wrap;gap:12px;margin-top:32px}
.primary-btn,.secondary-btn{min-height:50px;padding:0 25px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;transition:var(--transition)}
.primary-btn{background:var(--black);color:white;border:1px solid var(--black)}
.primary-btn:hover{background:var(--gold);border-color:var(--gold);transform:translateY(-2px)}
.secondary-btn{background:#ffffffb3;border:1px solid var(--border-dark)}
.secondary-btn:hover{border-color:var(--gold);color:var(--gold);transform:translateY(-2px)}
.chef-pick{position:absolute;right:7%;bottom:8%;z-index:5;width:275px;background:#fffffff5;border:1px solid var(--border);box-shadow:0 25px 70px #0000001f;transition:var(--transition)}
.chef-pick:hover{transform:translateY(-7px);border-color:var(--gold)}
.chef-pick-image{height:175px;overflow:hidden}
.chef-pick-image img{height:100%;object-fit:cover;transition:.6s}
.chef-pick:hover img{transform:scale(1.05)}
.chef-pick-content{padding:18px}
.chef-pick-label{color:var(--gold);font-size:9px;font-weight:700;letter-spacing:2px;text-transform:uppercase}
.chef-pick h3{margin-top:5px;font-family:var(--serif);font-size:20px}
.chef-pick-price{margin-top:7px;color:var(--muted);font-size:13px}

/* BITEORA — FULL, GAPLESS FOOD MARQUEE */

.food-marquee {
    width: 100%;
    overflow: hidden;
    padding: 25px 0;
    background: white;
    border-block: 1px solid var(--border);
}

.marquee-track {
    display: flex;
    align-items: center;
    width: max-content;
    gap: 25px;
    flex-wrap: nowrap;
    animation: marquee 15s linear infinite;
    will-change: transform;
}

.marquee-item {
    width: 72px;
    height: 72px;
    flex: 0 0 72px;
    overflow: hidden;
    border-radius: 50%;
    border: 1px solid var(--border);
}

.marquee-item img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

@keyframes marquee {
    from {
        transform: translateX(0);
    }
    to {
        transform: translateX(-50%);
    }
}

/* TRUST */
.trust-bar
{
padding:25px 0;
background:white;
border-bottom:1px solid var(--border)
}
.trust-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:30px}
.trust-item{display:flex;align-items:center;justify-content:center;gap:11px;color:var(--muted);font-size:11px;font-weight:600;letter-spacing:1.3px;text-transform:uppercase}
.trust-item span{color:var(--gold)}

/* COMMON SECTIONS */
.section{padding:110px 0}
.section-header{display:flex;align-items:flex-end;justify-content:space-between;gap:30px;margin-bottom:50px}
.section-label{margin-bottom:12px;color:var(--gold);font-size:10px;font-weight:700;letter-spacing:3px;text-transform:uppercase}
.section-title{font-family:var(--serif);font-size:clamp(38px,5vw,60px);line-height:1.05;font-weight:600}
.section-description{max-width:530px;margin-top:15px;color:var(--muted);font-size:14px;line-height:1.8}
.view-all{color:var(--text);font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;white-space:nowrap}
.view-all:hover{color:var(--gold)}

/* CUISINES */
.cuisine-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.cuisine-card{position:relative;min-height:380px;overflow:hidden;background:white;border:1px solid var(--border);transition:var(--transition)}
.cuisine-card:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 35%,#000c)}
.cuisine-card>img{position:absolute;inset:0;height:100%;object-fit:cover;transition:.7s}
.cuisine-card:hover{border-color:var(--gold);transform:translateY(-5px);box-shadow:0 20px 45px #00000014}
.cuisine-card:hover>img{transform:scale(1.06)}
.cuisine-content{position:absolute;left:22px;right:22px;bottom:22px;z-index:2;color:white}
.cuisine-flag{font-size:19px}
.cuisine-content h3{margin-top:7px;font-family:var(--serif);font-size:26px}
.cuisine-content p{margin-top:5px;color:#ffffffc7;font-size:11px;line-height:1.6}

/* EXPLORE BANNER */
.explore-banner{min-height:470px;display:flex;align-items:center;background:linear-gradient(90deg,#fffffff7,#ffffffd1 45%,#ffffff26),url("https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1800&q=90") center/cover;border-block:1px solid var(--border)}
.explore-content{max-width:580px}
.explore-content h2{font-family:var(--serif);font-size:clamp(42px,6vw,72px);line-height:1.04}
.explore-content p{max-width:500px;margin-top:18px;color:var(--muted);font-size:14px;line-height:1.8}

/* DISHES */
.dish-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.dish-card{background:white;border:1px solid var(--border);transition:var(--transition)}
.dish-card:hover{transform:translateY(-5px);border-color:var(--border-dark);box-shadow:0 20px 50px #00000012}
.dish-image{position:relative;height:280px;overflow:hidden}
.dish-image img{height:100%;object-fit:cover;transition:.6s}
.dish-card:hover .dish-image img{transform:scale(1.05)}
.wishlist{position:absolute;top:15px;right:15px;width:38px;height:38px;display:flex;align-items:center;justify-content:center;border:1px solid #ffffffcc;background:#fffffff0;color:var(--text);border-radius:50%;transition:var(--transition)}
.wishlist:hover,.wishlist.active{color:var(--gold);border-color:var(--gold)}
.dish-content{padding:22px}
.dish-category{color:var(--gold);font-size:9px;font-weight:700;letter-spacing:2px;text-transform:uppercase}
.dish-content h3{margin-top:7px;font-family:var(--serif);font-size:24px}
.dish-content p{margin-top:8px;color:var(--muted);font-size:12px;line-height:1.7}
.dish-bottom{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:18px}
.dish-price{font-size:14px;font-weight:700}
.dish-link{color:var(--gold);font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase}

/* OFFER */
.offer-section{padding:0 0 110px}
.offer-card{min-height:390px;display:flex;align-items:center;padding:60px;position:relative;overflow:hidden;background:linear-gradient(90deg,#fffffff7,#ffffffcc,#ffffff1a),url("https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1600&q=90") center/cover;border:1px solid var(--border)}
.offer-content{max-width:600px;position:relative;z-index:2}
.offer-content h2{font-family:var(--serif);font-size:clamp(40px,5vw,64px);line-height:1.05}
.offer-content p{max-width:500px;margin-top:16px;color:var(--muted)}
.offer-code{display:inline-block;margin-top:20px;padding:8px 14px;border:1px dashed var(--gold);color:var(--gold);font-size:10px;font-weight:700;letter-spacing:1.5px}

/* CHEF */
.chef-section{background:white;border-block:1px solid var(--border)}
.chef-grid{display:grid;grid-template-columns:1fr 1fr;min-height:600px}
.chef-image{overflow:hidden}
.chef-image img{height:100%;object-fit:cover}
.chef-info{display:flex;flex-direction:column;justify-content:center;padding:70px}
.chef-info h2{font-family:var(--serif);font-size:clamp(42px,5vw,68px);line-height:1.05}
.chef-info p{max-width:500px;margin-top:20px;color:var(--muted);line-height:1.9;font-size:14px}
.chef-details{display:flex;flex-wrap:wrap;gap:35px;margin-top:30px}
.chef-detail strong{display:block;font-family:var(--serif);color:var(--gold);font-size:25px}
.chef-detail span{color:var(--muted);font-size:9px;letter-spacing:1.4px;text-transform:uppercase}

/* HOW IT WORKS */
.steps-grid{display:grid;grid-template-columns:repeat(3,1fr)}
.step{padding:40px;background:white;border-block:1px solid var(--border);border-right:1px solid var(--border)}
.step:first-child{border-left:1px solid var(--border)}
.step-number{color:var(--gold);font-family:var(--serif)}
.step-icon{margin-top:45px;color:var(--gold);font-size:27px}
.step h3{margin-top:20px;font-family:var(--serif);font-size:27px}
.step p{margin-top:10px;color:var(--muted);font-size:13px;line-height:1.8}

/* DELIVERY */
.delivery-banner{padding:85px 0;background:var(--black);color:white}
.delivery-inner{display:flex;align-items:center;justify-content:space-between;gap:40px}
.delivery-inner h2{font-family:var(--serif);font-size:clamp(35px,5vw,55px);line-height:1.08}
.delivery-inner p{margin-top:10px;color:#aaa9a2}
.delivery-banner .section-label{color:var(--gold-light)}
.delivery-banner .primary-btn{background:white;color:var(--black);border-color:white}
.delivery-banner .primary-btn:hover{background:var(--gold);color:white;border-color:var(--gold)}

/* GALLERY */
.gallery-grid{display:grid;grid-template-columns:2fr 1fr 1fr;grid-template-rows:250px 250px;gap:12px}
.gallery-item{overflow:hidden;border:1px solid var(--border);background:white}
.gallery-item:first-child{grid-row:span 2}
.gallery-item img{height:100%;object-fit:cover;transition:.6s}
.gallery-item:hover img{transform:scale(1.05)}

/* REVIEWS */
.reviews-section{background:white;border-block:1px solid var(--border)}
.reviews-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.review-card{padding:35px;background:var(--cream);border:1px solid var(--border)}
.stars{color:var(--gold);letter-spacing:3px;font-size:12px}
.review-card p{margin-top:22px;font-family:var(--serif);color:var(--soft);font-size:17px;line-height:1.7}
.review-author{margin-top:25px;color:var(--muted);font-size:10px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase}

/* NEWSLETTER */
.newsletter{padding:100px 0;text-align:center;background:var(--cream)}
.newsletter h2{font-family:var(--serif);font-size:clamp(40px,5vw,65px)}
.newsletter p{max-width:550px;margin:15px auto 0;color:var(--muted)}
.newsletter-form{display:flex;max-width:580px;margin:30px auto 0}
.newsletter-form input{flex:1;min-width:0;min-height:52px;padding:0 18px;background:white;border:1px solid var(--border-dark);outline:none}
.newsletter-form input:focus{border-color:var(--gold)}
.newsletter-form button{padding:0 25px;background:var(--black);color:white;border:1px solid var(--black);font-weight:700}
.newsletter-form button:hover{background:var(--gold);border-color:var(--gold)}

/* FINAL CTA */
.final-cta{padding:120px 0;text-align:center;background:white;border-top:1px solid var(--border)}
.final-cta h2{font-family:var(--serif);font-size:clamp(45px,7vw,85px);line-height:1.02}
.final-cta h2 span{color:var(--gold);font-style:italic}
.final-cta p{max-width:560px;margin:20px auto 30px;color:var(--muted)}

/* FOOTER */
footer{background:#171716;color:white}
.footer-main{padding:75px 0 55px;display:grid;grid-template-columns:2fr repeat(3,1fr);gap:60px}
.footer-brand p{max-width:330px;margin-top:18px;color:#aaa9a2;font-size:13px;line-height:1.8}
.footer-column h4{margin-bottom:20px;font-size:10px;letter-spacing:1.8px;text-transform:uppercase}
.footer-column a{display:block;margin-bottom:11px;color:#aaa9a2;font-size:12px;transition:var(--transition)}
.footer-column a:hover{color:var(--gold-light);padding-left:3px}
.footer-bottom{padding:22px 0;display:flex;align-items:center;justify-content:space-between;gap:20px;border-top:1px solid #ffffff1a;color:#77766f;font-size:10px}

/* TOAST */
.toast{position:fixed;right:25px;bottom:25px;z-index:2000;min-width:280px;padding:15px 18px;background:var(--black);color:white;border-left:3px solid var(--gold);box-shadow:0 15px 40px #0003;transform:translateY(150px);opacity:0;transition:.35s}
.toast.show{transform:translateY(0);opacity:1}

/* TABLET */
@media(max-width:1100px){
    .nav-links{gap:18px}
    .hero-content{width:65%}
    .hero:before{width:65%}
    
    .cuisine-grid{grid-template-columns:repeat(2,1fr)}
    .dish-grid{grid-template-columns:repeat(2,1fr)}
    .footer-main{grid-template-columns:2fr 1fr 1fr}
}
@media(max-width:900px){
    .nav-links{position:fixed;top:72px;left:0;width:100%;padding:25px;display:flex;flex-direction:column;align-items:flex-start;gap:20px;background:white;border-bottom:1px solid var(--border);box-shadow:0 15px 30px #0000000f;transform:translateY(-150%);transition:var(--transition)}
    .nav-links.open{transform:translateY(0)}
    .nav-links a{font-size:14px}
    .menu-toggle{display:block}
    .hero{min-height:900px}
    .hero:before{width:100%;height:60%;top:auto;bottom:0;background:linear-gradient(180deg,var(--cream),#f8f7f44d 35%,transparent),url("https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?auto=format&fit=crop&w=1200&q=85") center/cover}
    .hero-content{width:100%;align-self:flex-start}

    .chef-grid{grid-template-columns:1fr}
    .chef-image{height:450px}
    .chef-info{padding:55px 30px}
    .steps-grid{grid-template-columns:1fr}
    .step{border-left:1px solid var(--border);border-bottom:0}
    .step:last-child{border-bottom:1px solid var(--border)}
    .delivery-inner{flex-direction:column;align-items:flex-start}
    .footer-main{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:650px){
    .container,.nav-container{width:calc(100% - 30px)}
    .navbar{height:70px}
    .nav-actions{gap:6px}
    .login-btn{display:none}
    .cart-btn{padding:10px 13px}
    .search-panel{top:70px;padding:15px}
    .search-form button{padding:0 15px}
    .hero{min-height:850px;padding-top:90px}
    .hero h1{font-size:52px;letter-spacing:-1.5px}
    .hero-description{font-size:13px}
    .hero-buttons{flex-direction:column;align-items:stretch}
    .primary-btn,.secondary-btn{width:100%}
    .chef-pick{left:15px;right:15px;width:auto}
    .trust-grid{grid-template-columns:1fr;gap:17px}
    .section{padding:80px 0}
    .section-header{display:block}
    .view-all{display:inline-block;margin-top:18px}
    .cuisine-grid,.dish-grid,.reviews-grid{grid-template-columns:1fr}
    .cuisine-card{min-height:360px}
    .dish-image{height:300px}
    .offer-card{padding:35px 25px;min-height:450px}
    .gallery-grid{grid-template-columns:1fr 1fr;grid-template-rows:220px 220px 220px}
    .gallery-item:first-child{grid-column:span 2;grid-row:span 1}
    .newsletter-form{flex-direction:column}
    .newsletter-form button{min-height:52px}
    .footer-main{grid-template-columns:1fr 1fr;gap:35px}
    .footer-brand{grid-column:span 2}
    .footer-bottom{flex-direction:column;text-align:center}
}
@media(max-width:420px){
    .logo{font-size:21px;letter-spacing:3px}
    .nav-actions .icon-btn{display:none}
    .hero h1{font-size:45px}
    .section-title{font-size:38px}
    .footer-main{grid-template-columns:1fr}
    .footer-brand{grid-column:auto}
}


/* ==========================================
   BITEORA — PREMIUM ANIMATION UPGRADE
   Original cream, white, black & gold palette
========================================== */

/* Smooth global motion */
:root {
    --motion-smooth: cubic-bezier(.22, 1, .36, 1);
    --motion-fast: .35s var(--motion-smooth);
}

html {
    scroll-behavior: smooth;
}

body {
    overflow-x: clip;
}

/* Premium navbar entrance */
.navbar {
    transition:
        height .4s var(--motion-smooth),
        background .4s ease,
        box-shadow .4s ease,
        border-color .4s ease;
}

.logo {
    transition: transform .4s var(--motion-smooth);
}

.logo:hover {
    transform: translateY(-2px);
}

.nav-links a {
    transition: color .3s ease;
}

.nav-links a::after {
    transition: width .4s var(--motion-smooth);
}

.nav-actions > * {
    transition:
        transform .3s var(--motion-smooth),
        color .3s ease,
        background .3s ease,
        border-color .3s ease;
}

.icon-btn:hover,
.login-btn:hover,
.cart-btn:hover {
    transform: translateY(-3px);
}

.cart-count {
    transition: transform .25s ease;
}

.cart-btn:hover .cart-count {
    transform: scale(1.16);
}

/* Cinematic hero entrance */
@keyframes biteoraFadeUp {
    from {
        opacity: 0;
        transform: translateY(32px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes biteoraFadeRight {
    from {
        opacity: 0;
        transform: translateX(35px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes biteoraSoftZoom {
    from {
        opacity: .65;
        transform: scale(1.07);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.hero-content > * {
    animation: biteoraFadeUp .85s var(--motion-smooth) both;
}

.hero-content .eyebrow {
    animation-delay: .08s;
}

.hero-content h1 {
    animation-delay: .18s;
}

.hero-content .hero-description {
    animation-delay: .3s;
}

.hero-content .hero-buttons {
    animation-delay: .42s;
}

.hero:before {
    animation: biteoraSoftZoom 1.4s var(--motion-smooth) both;
}

.chef-pick {
    animation: biteoraFadeRight .9s .4s var(--motion-smooth) both;
}

/* Elegant gold light sweep */
.primary-btn,
.secondary-btn,

.search-form button,
.newsletter-form button {
    position: relative;
    isolation: isolate;
    overflow: hidden;
}

.primary-btn::after,
.secondary-btn::after,
.cart-btn::after,
.search-form button::after,
.newsletter-form button::after {
    content: "";
    position: absolute;
    top: -60%;
    left: -80%;
    width: 45%;
    height: 220%;
    background: linear-gradient(
        90deg,
        transparent,
        #ffffff40,
        transparent
    );
    transform: rotate(20deg);
    transition: left .7s var(--motion-smooth);
    pointer-events: none;
}

.primary-btn:hover::after,
.secondary-btn:hover::after,
.cart-btn:hover::after,
.search-form button:hover::after,
.newsletter-form button:hover::after {
    left: 140%;
}

/* Premium button movement */
.primary-btn,
.secondary-btn,
.view-all,
.dish-link {
    transition:
        transform .35s var(--motion-smooth),
        color .3s ease,
        background .3s ease,
        border-color .3s ease,
        box-shadow .35s ease;
}

.primary-btn:hover,
.secondary-btn:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 26px #17171616;
}

.primary-btn:active,
.secondary-btn:active,
.cart-btn:active {
    transform: translateY(0) scale(.98);
}

/* Advanced 3D food cards */
.dish-card,
.cuisine-card,
.review-card,
.step,
.chef-pick {
    transform-style: preserve-3d;
    backface-visibility: hidden;
}

.dish-card {
    transition:
        transform .5s var(--motion-smooth),
        box-shadow .5s ease,
        border-color .4s ease;
}

.dish-card:hover {
    transform: translateY(-9px);
    box-shadow: 0 24px 55px #17171618;
    border-color: var(--gold-light);
}

.dish-image {
    overflow: hidden;
}

.dish-image img {
    transition:
        transform .8s var(--motion-smooth),
        filter .5s ease;
}

.dish-card:hover .dish-image img {
    transform: scale(1.075);
    filter: saturate(1.08);
}

.dish-content h3 {
    transition: color .3s ease;
}

.dish-card:hover .dish-content h3 {
    color: var(--gold);
}

/* Cuisine cards */
.cuisine-card {
    transition:
        transform .55s var(--motion-smooth),
        box-shadow .5s ease,
        border-color .4s ease;
}

.cuisine-card > img {
    transition: transform 1s var(--motion-smooth);
}

.cuisine-card:hover > img {
    transform: scale(1.09);
}

.cuisine-card::after {
    transition: opacity .5s ease;
}

.cuisine-card:hover::after {
    opacity: .88;
}

/* Wishlist micro-interaction */
.wishlist {
    transition:
        transform .3s var(--motion-smooth),
        color .3s ease,
        background .3s ease,
        border-color .3s ease;
}

.wishlist:hover {
    transform: scale(1.1) rotate(-6deg);
}

.wishlist:active {
    transform: scale(.9);
}

.wishlist.active {
    animation: biteoraHeart .4s ease;
}

@keyframes biteoraHeart {
    0%, 100% { transform: scale(1); }
    45% { transform: scale(1.22); }
}

/* Gallery cinematic zoom */
.gallery-item {
    position: relative;
}

.gallery-item img {
    transition:
        transform .9s var(--motion-smooth),
        filter .5s ease;
}

.gallery-item:hover img {
    transform: scale(1.075);
    filter: brightness(1.04);
}

/* Floating offer and chef images */
.chef-image img {
    transition: transform 1s var(--motion-smooth);
}

.chef-image:hover img {
    transform: scale(1.025);
}

.offer-card {
    background-position: center;
    transition: background-position .8s ease;
}

/* Elegant section typography */
.section-title,
.explore-content h2,
.offer-content h2,
.chef-info h2,
.delivery-inner h2,
.newsletter h2,
.final-cta h2 {
    text-wrap: balance;
}

.section-label,
.eyebrow,
.dish-category {
    transition: letter-spacing .4s ease;
}

.cuisine-card:hover .cuisine-content h3 {
    transform: translateY(-3px);
}

.cuisine-content h3 {
    transition: transform .4s var(--motion-smooth);
}

/* Marquee polish */
.marquee-track {
    will-change: transform;
}

.marquee-item {
    transition:
        transform .4s var(--motion-smooth),
        border-color .3s ease;
}

.marquee-item:hover {
    transform: translateY(-5px) scale(1.04);
    border-color: var(--gold);
}

/* Trust icons */
.trust-item span {
    display: inline-block;
    transition: transform .35s var(--motion-smooth);
}

.trust-item:hover span {
    transform: translateY(-3px) scale(1.12);
}

/* Review cards */
.review-card {
    transition:
        transform .45s var(--motion-smooth),
        box-shadow .45s ease,
        border-color .35s ease;
}

.review-card:hover {
    transform: translateY(-6px);
    border-color: var(--gold-light);
    box-shadow: 0 18px 40px #1717160d;
}

/* How-it-works cards */
.step {
    transition:
        background .4s ease,
        transform .4s var(--motion-smooth),
        border-color .4s ease;
}

.step:hover {
    background: #fffdf9;
    transform: translateY(-4px);
    border-color: var(--gold-light);
}

.step-number {
    display: inline-block;
    transition: transform .4s var(--motion-smooth);
}

.step:hover .step-number {
    transform: translateX(5px);
}

/* Footer links */
.footer-column a {
    transition:
        color .3s ease,
        padding-left .35s var(--motion-smooth);
}

.footer-column a:hover {
    padding-left: 7px;
}

/* Form focus animations */
.search-form input,
.newsletter-form input {
    transition:
        border-color .3s ease,
        box-shadow .3s ease;
}

.search-form input:focus,
.newsletter-form input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px #a889521a;
}

/* Toast entrance */
.toast {
    transition:
        transform .45s var(--motion-smooth),
        opacity .35s ease;
}

.toast.show {
    transform: translateY(0);
    opacity: 1;
}

/* Search panel */
.search-panel {
    transition:
        transform .5s var(--motion-smooth),
        opacity .35s ease;
}

/* Mobile menu */
.nav-links {
    transition: transform .45s var(--motion-smooth);
}

/* Accessible keyboard focus */
a:focus-visible,
button:focus-visible,
input:focus-visible {
    outline: 2px solid var(--gold);
    outline-offset: 4px;
}

/* Respect reduced-motion preferences */
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}

/* Mobile performance and usability */
@media (max-width: 900px) {
    .hero:before {
        animation-duration: 1s;
    }

    .dish-card:hover,
    .cuisine-card:hover,
    .review-card:hover,
    .step:hover {
        transform: translateY(-3px);
    }
}

@media (max-width: 650px) {
    .hero-content > * {
        animation-duration: .65s;
    }

    .dish-card:hover .dish-image img,
    .cuisine-card:hover > img,
    .gallery-item:hover img {
        transform: scale(1.025);
    }

    .primary-btn:hover,
    .secondary-btn:hover {
        transform: translateY(-2px);
    }
}


/* BITEORA — PREMIUM POP-UP SCROLL CARDS */

.dish-card,
.cuisine-card,
.review-card {
    opacity: 0;
    transform: translateY(65px) scale(.94);
    transition:
        opacity .8s cubic-bezier(.16, 1, .3, 1),
        transform .8s cubic-bezier(.16, 1, .3, 1),
        box-shadow .4s ease,
        border-color .4s ease;
    will-change: opacity, transform;
}

/* Card rises into view */
.dish-card.biteora-visible,
.cuisine-card.biteora-visible,
.review-card.biteora-visible {
    opacity: 1;
    transform: translateY(0) scale(1);
}

/* Staggered card entrance */
.dish-card.biteora-visible:nth-child(3n + 2),
.cuisine-card.biteora-visible:nth-child(3n + 2),
.review-card.biteora-visible:nth-child(3n + 2) {
    transition-delay: .12s;
}

.dish-card.biteora-visible:nth-child(3n + 3),
.cuisine-card.biteora-visible:nth-child(3n + 3),
.review-card.biteora-visible:nth-child(3n + 3) {
    transition-delay: .22s;
}

/* Premium hover after appearing */
.dish-card.biteora-visible:hover,
.cuisine-card.biteora-visible:hover,
.review-card.biteora-visible:hover {
    transform: translateY(-8px) scale(1.01);
    box-shadow: 0 24px 50px #17171618;
}

/* Mobile performance */
@media (max-width: 650px) {
    .dish-card,
    .cuisine-card,
    .review-card {
        transform: translateY(35px) scale(.97);
        transition-duration: .6s;
    }
}

/* Accessibility */
@media (prefers-reduced-motion: reduce) {
    .dish-card,
    .cuisine-card,
    .review-card {
        opacity: 1;
        transform: none;
        transition: none;
    }
}


/* BITEORA — PREMIUM SCROLL ANIMATIONS */

.biteora-reveal {
    opacity: 0;
    transform: translate3d(0, 38px, 0);
    transition:
        opacity 0.75s cubic-bezier(.22, 1, .36, 1),
        transform 0.75s cubic-bezier(.22, 1, .36, 1);
}

.biteora-reveal.biteora-visible {
    opacity: 1;
    transform: translate3d(0, 0, 0);
}

/* Premium card entrance */
.dish-card.biteora-reveal,
.cuisine-card.biteora-reveal,
.review-card.biteora-reveal {
    opacity: 0;
    transform: translate3d(0, 45px, 0) scale(.97);
}

.dish-card.biteora-visible,
.cuisine-card.biteora-visible,
.review-card.biteora-visible {
    opacity: 1;
    transform: translate3d(0, 0, 0) scale(1);
}

/* Stagger effect */
.dish-card.biteora-visible:nth-child(3n + 2),
.cuisine-card.biteora-visible:nth-child(3n + 2),
.review-card.biteora-visible:nth-child(3n + 2) {
    transition-delay: .12s;
}

.dish-card.biteora-visible:nth-child(3n + 3),
.cuisine-card.biteora-visible:nth-child(3n + 3),
.review-card.biteora-visible:nth-child(3n + 3) {
    transition-delay: .22s;
}

/* Keep content visible for reduced-motion users */
@media (prefers-reduced-motion: reduce) {
    .biteora-reveal,
    .dish-card,
    .cuisine-card,
    .review-card {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
    }
}






/* =====================================
   BITEORA PREMIUM INTRO SCREEN
===================================== */

#biteora-intro {
    position: fixed;
    inset: 0;
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #fff;
    opacity: 1;
    visibility: visible;
    transition: opacity 0.9s ease, visibility 0.9s ease;
}

#biteora-intro.intro-hidden {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
}

.intro-content {
    position: relative;
    z-index: 2;
    width: 100%;
    padding: 20px;
    text-align: center;
}

.intro-tagline {
    margin-bottom: 22px;
    color: #a77b35;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 7px;
    opacity: 0;
    animation: introFadeUp 0.7s ease 0.3s forwards;
}

.intro-word {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: clamp(1px, 0.7vw, 10px);
    white-space: nowrap;
}

.intro-letter {
    display: inline-block;
    color: #b18a4a;
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(48px, 12vw, 145px);
    font-weight: 900;
    line-height: 1;
    opacity: 0;
    transform: translateY(25px) scale(0.8);
    animation: introLetterReveal 0.55s cubic-bezier(.2,.8,.2,1) forwards;
    animation-delay: calc(0.65s + var(--letter-index) * 0.3s);
    background: linear-gradient(135deg, #8d6228, #e6c985, #9c7134);
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.intro-caption {
    margin-top: 25px;
    color: #555;
    font-family: Arial, sans-serif;
    font-size: clamp(10px, 2vw, 14px);
    letter-spacing: 2px;
    opacity: 0;
    animation: introFadeUp 0.7s ease 2.9s forwards;
}

.intro-progress {
    width: 150px;
    height: 2px;
    margin: 30px auto 0;
    overflow: hidden;
    background: #eee6d8;
    opacity: 0;
    animation: introFadeUp 0.4s ease 1s forwards;
}

.intro-progress span {
    display: block;
    width: 100%;
    height: 100%;
    background: #b18a4a;
    transform: scaleX(0);
    transform-origin: left;
    animation: introProgress 4.2s ease 0.6s forwards;
}

@keyframes introLetterReveal {
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes introFadeUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes introProgress {
    to {
        transform: scaleX(1);
    }
}

/* Falling food pictures */
.intro-food-rain {
    position: absolute;
    inset: 0;
    overflow: hidden;
    pointer-events: none;
}

.intro-food {
    position: absolute;
    top: -100px;
    width: clamp(42px, 6vw, 76px);
    height: clamp(42px, 6vw, 76px);
    object-fit: cover;
    border: 3px solid #fff;
    border-radius: 16px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
    opacity: 0;
    animation: introFoodFall var(--fall-duration, 4s) linear forwards;
    animation-delay: var(--fall-delay, 0s);
}

@keyframes introFoodFall {
    0% {
        opacity: 0;
        transform: translateY(-30px) rotate(-15deg);
    }
    12% {
        opacity: 0.95;
    }
    80% {
        opacity: 0.95;
    }
    100% {
        opacity: 0;
        transform: translateY(115vh) rotate(35deg);
    }
}

@media (max-width: 480px) {
    .intro-tagline {
        letter-spacing: 4px;
        font-size: 9px;
    }

    .intro-caption {
        letter-spacing: 1px;
    }

    .intro-word {
        gap: 0;
    }

    
.intro-letter {
    display: inline-block;
    position: relative;
    color: transparent;
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(48px, 12vw, 145px);
    font-weight: 900;
    line-height: 1;

    /* Food image will show inside the letters */
    background-image: url("https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=1200&q=90");
    background-size: cover;
    background-position: center;
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;

    opacity: 0;
    transform: translateY(25px) scale(0.8);
    animation: introLetterReveal 0.55s cubic-bezier(.2,.8,.2,1) forwards;
    animation-delay: calc(0.65s + var(--letter-index) * 0.3s);
}

}

@media (prefers-reduced-motion: reduce) {
    .intro-letter,
    .intro-tagline,
    .intro-caption,
    .intro-progress,
    .intro-progress span,
    .intro-food {
        animation-duration: 0.01ms !important;
        animation-delay: 0ms !important;
    }
}









/* BITEORA — DIFFERENT FOOD PHOTOS IN EACH LETTER */

#biteora-intro .intro-word {
    display: flex !important;
    align-items: center;
    justify-content: center;
    gap: 0 !important;
}

#biteora-intro .intro-letter {
    color: transparent !important;
    background-clip: text !important;
    -webkit-background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
    background-repeat: no-repeat !important;
    background-size: cover !important;
    text-shadow: none !important;
}

/* B — Burger */
#biteora-intro .intro-letter:nth-child(1) {
    background-image: url("https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=400&q=85") !important;
}

/* I — Fries */
#biteora-intro .intro-letter:nth-child(2) {
    background-image: url("https://images.unsplash.com/photo-1630384060421-cb20d0e0649d?auto=format&fit=crop&w=400&q=85") !important;
}

/* T — Pizza */
#biteora-intro .intro-letter:nth-child(3) {
    background-image: url("https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=400&q=85") !important;
}

/* E — Pasta */
#biteora-intro .intro-letter:nth-child(4) {
    background-image: url("https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=400&q=85") !important;
}

/* O — Donut */
#biteora-intro .intro-letter:nth-child(5) {
    background-image: url("https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=400&q=85") !important;
}

/* R — Sushi */
#biteora-intro .intro-letter:nth-child(6) {
    background-image: url("https://images.unsplash.com/photo-1579871494447-9811cf80d66c?auto=format&fit=crop&w=400&q=85") !important;
}

/* A — Sandwich */
#biteora-intro .intro-letter:nth-child(7) {
    background-image: url("https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=400&q=85") !important;
}

@media (max-width: 480px) {
    #biteora-intro .intro-letter {
        font-size: clamp(37px, 11.5vw, 55px) !important;
    }
}










/* BITEORA — BROWN & WHITE LOGO */

.navbar .biteora-logo {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 3px;
    flex-shrink: 0;
    white-space: nowrap;
    text-decoration: none;
    line-height: 1;
}

/* BITE — WHITE */
.navbar .biteora-logo .logo-text:first-child {
    color: #B58A60 !important;
 !important;
    font-family: Georgia, "Times New Roman", serif;
    font-size: 27px;
    font-weight: 700;
    letter-spacing: 1px;
    line-height: 1;
}

/* RA — WARM BROWN */
.navbar .biteora-logo .logo-text:last-child {
    color: #B58A60 !important;
    font-family: Georgia, "Times New Roman", serif;
    font-size: 27px;
    font-weight: 700;
    letter-spacing: 1px;
    line-height: 1;
}

/* BURGER */
.navbar .logo-burger {
    width: 26px;
    height: 27px;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    align-items: center;
    gap: 2px;
    margin: 0 1px;
    transition: transform .25s ease;
}

/* TOP BUN */
.navbar .burger-top {
    width: 24px;
    height: 11px;
    position: relative;
    border-radius: 14px 14px 4px 4px;
    background: #D8B58A;
    border-bottom: 2px solid #B58A60;
}

/* SESAME SEEDS */
.navbar .burger-top::after {
    content: "";
    position: absolute;
    width: 3px;
    height: 2px;
    top: 3px;
    left: 7px;
    border-radius: 50%;
    background: #FFFDF8;
    box-shadow: 6px -1px 0 #FFFDF8,
                12px 1px 0 #FFFDF8;
}

/* LIGHT BEIGE FILLING */
.navbar .burger-lettuce {
    width: 26px;
    height: 4px;
    border-radius: 3px;
    background: #F0DCC2;
}

/* CHOCOLATE BROWN PATTY */
.navbar .burger-patty {
    width: 24px;
    height: 5px;
    border-radius: 3px;
    background: #805638;
}

/* BOTTOM BUN */
.navbar .burger-bottom {
    width: 23px;
    height: 5px;
    border-radius: 2px 2px 8px 8px;
    background: #D8B58A;
}

/* HOVER EFFECT */
.navbar .biteora-logo:hover .logo-burger {
    transform: translateY(-2px) rotate(-4deg);
}

/* MOBILE */
@media (max-width: 480px) {
    .navbar .biteora-logo .logo-text {
        font-size: 22px;
    }

    .navbar .logo-burger {
        transform: scale(.9);important:  !important;
    }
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
</head>

<body>

<!-- BITEORA INTRO ANIMATION -->
<div id="biteora-intro" aria-label="Welcome to BITEORA">
    <div class="intro-food-rain" id="introFoodRain"></div>

    <div class="intro-content">
        <div class="intro-tagline">A WORLD OF TASTE</div>

        <div class="intro-word" aria-label="BITEORA">
            <span class="intro-letter" style="--letter-index:0">B</span>
            <span class="intro-letter" style="--letter-index:1">I</span>
            <span class="intro-letter" style="--letter-index:2">T</span>
            <span class="intro-letter" style="--letter-index:3">E</span>
            <span class="intro-letter" style="--letter-index:4">O</span>
            <span class="intro-letter" style="--letter-index:5">R</span>
            <span class="intro-letter" style="--letter-index:6">A</span>
        </div>

        <p class="intro-caption">Exceptional Food. Beautifully Served.</p>
        <div class="intro-progress"><span></span></div>
    </div>
</div>
<!-- END BITEORA INTRO -->











<header class="navbar" id="navbar">
    <div class="nav-container">

        <a href="index.php" class="biteora-logo">
            <span class="logo-text">BITE</span>
            <span class="logo-burger" aria-label="burger">
                <span class="burger-top"></span>
                <span class="burger-lettuce"></span>
                <span class="burger-patty"></span>
                <span class="burger-bottom"></span>
            </span>
            <span class="logo-text">RA</span>
        </a>

       

        <nav class="nav-links" id="navLinks">
            <a href="index.php" class="active">Home</a>
            <a href="products.php">Shop & Menu</a>
            <a href="#countries">Cuisines</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="reservation.php">Reservations</a>
        </nav>

        <div class="nav-actions">
            <button class="icon-btn" id="searchToggle" aria-label="Search">⌕</button>
            <?php if (!empty($currentUser)): ?>
                <a href="<?php echo $currentUser['role'] === 'admin' ? 'admin.php' : 'javascript:void(0);'; ?>" class="login-btn">
                    <span>👤</span> <?php echo htmlspecialchars($currentUser['name']); ?><?php echo $currentUser['role'] === 'admin' ? ' (Admin)' : ''; ?>
                </a>
                <a href="login.php?action=logout" class="login-btn" style="color:var(--gold);">Logout</a>
            <?php else: ?>
                <a href="login.php" class="login-btn">Login</a>
            <?php endif; ?>
            <a href="cart.php" class="cart-btn">Cart <span class="cart-count" id="headerCartCount">0</span></a>
            <button class="menu-toggle" id="menuToggle" aria-label="Open menu">☰</button>
        </div>
    </div>
</header>

<div class="search-panel" id="searchPanel">
    <div class="container">
        <form action="products.php" method="GET" class="search-form" id="searchForm">
            <input type="text" name="search" id="searchInput" placeholder="Search dishes, cuisines..." autocomplete="off">
            <button type="submit">Search</button>
        </form>
    </div>
</div>

<section class="hero" id="home">
    <div class="container">
        <div class="hero-content">
            <div class="eyebrow">A World of Taste</div>
            <h1>GOOD FOOD.<br><span>HAPPY MOOD.</span></h1>
            <p class="hero-description">Discover exceptional dishes inspired by the world's finest cuisines, prepared with care and delivered beautifully to your table.</p>
            <div class="hero-buttons">
                <a href="#countries" class="primary-btn">Explore Cuisines →</a>
                <a href="products.php" class="secondary-btn">View Full Menu</a>
            </div>
        </div>
    </div>

    
</section>

<div class="food-marquee">
    <div class="marquee-track">
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=300&q=80" alt="Pizza"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=300&q=80" alt="Pasta"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=300&q=80" alt="Chinese food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=300&q=80" alt="Fresh food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&w=300&q=80" alt="Indian food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1579871494447-9811cf80d66c?auto=format&fit=crop&w=300&q=80" alt="Japanese food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=300&q=80" alt="Mexican food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1528712306091-ed0763094c98?auto=format&fit=crop&w=300&q=80" alt="Turkish food"></div>

        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=300&q=80" alt="Pizza"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=300&q=80" alt="Pasta"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=300&q=80" alt="Chinese food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=300&q=80" alt="Fresh food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&w=300&q=80" alt="Indian food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1579871494447-9811cf80d66c?auto=format&fit=crop&w=300&q=80" alt="Japanese food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=300&q=80" alt="Mexican food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1528712306091-ed0763094c98?auto=format&fit=crop&w=300&q=80" alt="Turkish food"></div>

        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=300&q=80" alt="Pizza"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=300&q=80" alt="Pasta"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=300&q=80" alt="Chinese food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=300&q=80" alt="Fresh food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&w=300&q=80" alt="Indian food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1579871494447-9811cf80d66c?auto=format&fit=crop&w=300&q=80" alt="Japanese food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=300&q=80" alt="Mexican food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1528712306091-ed0763094c98?auto=format&fit=crop&w=300&q=80" alt="Turkish food"></div>

        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=300&q=80" alt="Pizza"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=300&q=80" alt="Pasta"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=300&q=80" alt="Chinese food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=300&q=80" alt="Fresh food"></div>
        <div class="marquee-item"><img src="https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&w=300&q=80" alt="Indian food"></div>
    </div>
</div>

<section class="trust-bar">
    <div class="container">
        <div class="trust-grid">
            <div class="trust-item"><span>✦</span> Freshly Prepared</div>
            <div class="trust-item"><span>◈</span> Multiple Cuisines</div>
            <div class="trust-item"><span>⌁</span> Easy Ordering</div>
        </div>
    </div>
</section>

<section class="section" id="countries">
    <div class="container">
        <div class="section-header">
            <div>
                <div class="section-label">Explore the World</div>
                <h2 class="section-title">Cuisines of Origin</h2>
                <p class="section-description">From comforting classics to sophisticated flavours, explore carefully selected cuisines from around the world.</p>
            </div>
            <a href="products.php" class="view-all">View Full Menu →</a>
        </div>

        <div class="cuisine-grid">
            <a href="products.php?cuisine=pakistani" class="cuisine-card">
                <img src="https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=1000&q=85" alt="Pakistani cuisine" loading="lazy">
                <div class="cuisine-content"><div class="cuisine-flag">🇵🇰</div><h3>Pakistani</h3><p>Traditional Pakistani flavors with a modern BITEORA experience.</p></div>
            </a>
            <a href="products.php?cuisine=italian" class="cuisine-card">
                <img src="https://images.unsplash.com/photo-1579684947550-22e945225d9a?auto=format&fit=crop&w=1000&q=85" alt="Italian cuisine" loading="lazy">
                <div class="cuisine-content"><div class="cuisine-flag">🇮🇹</div><h3>Italian</h3><p>Classic Italian comfort food crafted with refined simplicity.</p></div>
            </a>
            <a href="products.php?cuisine=chinese" class="cuisine-card">
                <img src="https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=1000&q=85" alt="Chinese cuisine" loading="lazy">
                <div class="cuisine-content"><div class="cuisine-flag">🇨🇳</div><h3>Chinese</h3><p>Bold Chinese flavors, aromatic spices and timeless recipes.</p></div>
            </a>
            <a href="products.php?cuisine=mexican" class="cuisine-card">
                <img src="https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=1000&q=85" alt="Mexican cuisine" loading="lazy">
                <div class="cuisine-content"><div class="cuisine-flag">🇲🇽</div><h3>Mexican</h3><p>Vibrant Mexican dishes layered with fresh, bold flavors.</p></div>
            </a>
            <a href="products.php?cuisine=turkish" class="cuisine-card">
                <img src="https://images.unsplash.com/photo-1528712306091-ed0763094c98?auto=format&fit=crop&w=1000&q=85" alt="Turkish cuisine" loading="lazy">
                <div class="cuisine-content"><div class="cuisine-flag">🇹🇷</div><h3>Turkish</h3><p>Rich Turkish cuisine inspired by centuries of tradition.</p></div>
            </a>
            <a href="products.php?cuisine=japanese" class="cuisine-card">
                <img src="https://images.unsplash.com/photo-1579871494447-9811cf80d66c?auto=format&fit=crop&w=1000&q=85" alt="Japanese cuisine" loading="lazy">
                <div class="cuisine-content"><div class="cuisine-flag">🇯🇵</div><h3>Japanese</h3><p>Minimal, delicate and beautifully balanced Japanese cuisine.</p></div>
            </a>
            <a href="products.php?cuisine=indian" class="cuisine-card">
                <img src="https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&w=1000&q=85" alt="Indian cuisine" loading="lazy">
                <div class="cuisine-content"><div class="cuisine-flag">🇮🇳</div><h3>Indian</h3><p>Aromatic spices and unforgettable Indian culinary traditions.</p></div>
            </a>
            <a href="products.php?cuisine=french" class="cuisine-card">
                <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1000&q=85" alt="French cuisine" loading="lazy">
                <div class="cuisine-content"><div class="cuisine-flag">🇫🇷</div><h3>French</h3><p>Elegant French-inspired dishes with refined presentation.</p></div>
            </a>
        </div>
    </div>
</section>

<section class="explore-banner">
    <div class="container">
        <div class="explore-content">
            <div class="section-label">Taste Without Borders</div>
            <h2>One Table.<br>Endless Stories.</h2>
            <p>Every cuisine has a story. Discover new flavours, traditional recipes and modern interpretations, all brought together by BITEORA.</p>
            <div class="hero-buttons"><a href="products.php" class="primary-btn">Discover the Menu</a></div>
        </div>
    </div>
</section>

<section class="section" id="featured">
    <div class="container">
        <div class="section-header">
            <div>
                <div class="section-label">The Favourites</div>
                <h2 class="section-title">Popular Dishes</h2>
                <p class="section-description">A selection of dishes our guests return to again and again.</p>
            </div>
            <a href="products.php" class="view-all">Explore Menu →</a>
        </div>

        <div class="dish-grid">
            <article class="dish-card">
                <div class="dish-image">
                    <img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=900&q=85" alt="Signature Pizza" loading="lazy">
                    <button class="wishlist" type="button" aria-label="Add pizza to favourites">♡</button>
                </div>
                <div class="dish-content">
                    <div class="dish-category">Italian</div>
                    <h3>Signature Pizza</h3>
                    <p>Hand-stretched dough, rich tomato, mozzarella and our signature finishing touch.</p>
                    <div class="dish-bottom"><span class="dish-price">Rs. 1,850</span><a href="products.php?search=pizza" class="dish-link">View Dish →</a></div>
                </div>
            </article>

            <article class="dish-card">
                <div class="dish-image">
                    <img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=900&q=85" alt="Truffle Pasta" loading="lazy">
                    <button class="wishlist" type="button" aria-label="Add pasta to favourites">♡</button>
                </div>
                <div class="dish-content">
                    <div class="dish-category">Italian</div>
                    <h3>Truffle Cream Pasta</h3>
                    <p>Silky pasta with parmesan cream, black truffle and freshly cracked pepper.</p>
                    <div class="dish-bottom"><span class="dish-price">Rs. 2,150</span><a href="products.php?search=pasta" class="dish-link">View Dish →</a></div>
                </div>
            </article>

            <article class="dish-card">
                <div class="dish-image">
                    <img src="https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=900&q=85" alt="Asian Special" loading="lazy">
                    <button class="wishlist" type="button" aria-label="Add Asian special to favourites">♡</button>
                </div>
                <div class="dish-content">
                    <div class="dish-category">Asian</div>
                    <h3>Wok-Tossed Special</h3>
                    <p>Fresh vegetables, tender protein and aromatic Asian flavours finished over a hot wok.</p>
                    <div class="dish-bottom"><span class="dish-price">Rs. 1,950</span><a href="products.php?search=noodles" class="dish-link">View Dish →</a></div>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="offer-section">
    <div class="container">
        <div class="offer-card">
            <div class="offer-content">
                <div class="section-label">A Little Something Extra</div>
                <h2>Enjoy 20% Off<br>Your First Order</h2>
                <p>Begin your BITEORA experience with a special welcome offer on your first online order.</p>
                <div class="offer-code">USE CODE: BITE20</div>
                <div class="hero-buttons"><a href="products.php" class="primary-btn">Order Now →</a></div>
            </div>
        </div>
    </div>
</section>

<section class="section chef-section">
    <div class="container">
        <div class="chef-grid">
            <div class="chef-image"><img src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1200&q=90" alt="Chef preparing food" loading="lazy"></div>
            <div class="chef-info">
                <div class="section-label">From Our Kitchen</div>
                <h2>Crafted With<br>Intention.</h2>
                <p>At BITEORA, every dish begins with quality ingredients, thoughtful preparation and a respect for the culinary traditions that inspire us.</p>
                <div class="chef-details">
                    <div class="chef-detail"><strong>8+</strong><span>Cuisines</span></div>
                    <div class="chef-detail"><strong>40+</strong><span>Signature Dishes</span></div>
                    <div class="chef-detail"><strong>4.9</strong><span>Guest Rating</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="how-it-works">
    <div class="container">
        <div class="section-header">
            <div><div class="section-label">Simple by Design</div><h2 class="section-title">How It Works</h2></div>
        </div>
        <div class="steps-grid">
            <div class="step"><div class="step-number">01</div><div class="step-icon">◉</div><h3>Choose</h3><p>Explore our menu and discover dishes from cuisines around the world.</p></div>
            <div class="step"><div class="step-number">02</div><div class="step-icon">◇</div><h3>Order</h3><p>Add your favourites to the cart and complete your order in just a few steps.</p></div>
            <div class="step"><div class="step-number">03</div><div class="step-icon">✓</div><h3>Enjoy</h3><p>Sit back, relax and enjoy beautifully prepared food delivered to your door.</p></div>
        </div>
    </div>
</section>

<section class="delivery-banner">
    <div class="container">
        <div class="delivery-inner">
            <div><div class="section-label">At Your Door</div><h2>Exceptional Food.<br>Wherever You Are.</h2><p>Freshly prepared and carefully packed for delivery.</p></div>
            <a href="products.php" class="primary-btn">Order for Delivery →</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header"><div><div class="section-label">A Feast for the Eyes</div><h2 class="section-title">From Our Table</h2></div></div>
        <div class="gallery-grid">
            <div class="gallery-item"><img src="https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?auto=format&fit=crop&w=1000&q=85" alt="Restaurant food" loading="lazy"></div>
            <div class="gallery-item"><img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=700&q=85" alt="Fine dining" loading="lazy"></div>
            <div class="gallery-item"><img src="https://images.unsplash.com/photo-1579684947550-22e945225d9a?auto=format&fit=crop&w=700&q=85" alt="Italian cuisine" loading="lazy"></div>
            <div class="gallery-item"><img src="https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&w=700&q=85" alt="Indian cuisine" loading="lazy"></div>
            <div class="gallery-item"><img src="https://images.unsplash.com/photo-1579871494447-9811cf80d66c?auto=format&fit=crop&w=700&q=85" alt="Japanese cuisine" loading="lazy"></div>
        </div>
    </div>
</section>

<section class="section reviews-section">
    <div class="container">
        <div class="section-header"><div><div class="section-label">Guest Notes</div><h2 class="section-title">What They Say</h2></div></div>
        <div class="reviews-grid">
            <article class="review-card"><div class="stars">★★★★★</div><p>“Beautiful presentation, wonderful flavours and honestly one of the best meals I've ordered online in a long time.”</p><div class="review-author">— Sarah M.</div></article>
            <article class="review-card"><div class="stars">★★★★★</div><p>“The variety is incredible. We ordered from three different cuisines and every dish arrived fresh and full of flavour.”</p><div class="review-author">— Daniel R.</div></article>
            <article class="review-card"><div class="stars">★★★★★</div><p>“BITEORA feels much more premium than a normal food delivery website. The food was excellent too.”</p><div class="review-author">— Emma K.</div></article>
        </div>
    </div>
</section>

<section class="newsletter">
    <div class="container">
        <div class="section-label">Stay in the Know</div>
        <h2>Good Things Are Coming.</h2>
        <p>Subscribe for new dishes, special offers and culinary stories from BITEORA.</p>
        <form class="newsletter-form" id="newsletterForm">
            <input type="email" id="newsletterEmail" placeholder="Your email address" aria-label="Your email address" required>
            <button type="submit">Subscribe</button>
        </form>
    </div>
</section>

<section class="final-cta">
    <div class="container">
        <div class="section-label">Your Table Awaits</div>
        <h2>Eat Well.<br><span>Live Beautifully.</span></h2>
        <p>Discover your next favourite dish and make every meal worth remembering.</p>
        <a href="products.php" class="primary-btn">Explore BITEORA →</a>
    </div>
</section>

<?php require_once __DIR__ . "/footer.php"; ?>

<div class="toast" id="toast" role="status" aria-live="polite"><span id="toastMessage">Done.</span></div>

<script>
"use strict";

/* Navbar scroll effect */
const navbar = document.getElementById("navbar");

window.addEventListener("scroll", () => {
    navbar.classList.toggle("scrolled", window.scrollY > 40);
});

/* Mobile navigation */
const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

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

/* Search panel */
const searchToggle = document.getElementById("searchToggle");
const searchPanel = document.getElementById("searchPanel");
const searchInput = document.getElementById("searchInput");

searchToggle.addEventListener("click", () => {
    const opened = searchPanel.classList.toggle("active");

    if (opened) {
        setTimeout(() => searchInput.focus(), 200);
    }
});

document.addEventListener("keydown", event => {
    if (event.key === "Escape") {
        searchPanel.classList.remove("active");
        navLinks.classList.remove("open");
        menuToggle.textContent = "☰";
    }
});

/* Active navigation section */
const sections = document.querySelectorAll("section[id]");
const navItems = document.querySelectorAll(".nav-links a[href^='#']");

function updateActiveNavigation() {
    let current = "home";

    sections.forEach(section => {
        if (window.scrollY >= section.offsetTop - 170) {
            current = section.id;
        }
    });

    navItems.forEach(link => {
        link.classList.toggle("active", link.getAttribute("href") === "#" + current);
    });
}

window.addEventListener("scroll", updateActiveNavigation);
updateActiveNavigation();

/* Toast message */
let toastTimer;

function showToast(message) {
    const toast = document.getElementById("toast");
    document.getElementById("toastMessage").textContent = message;

    toast.classList.add("show");
    clearTimeout(toastTimer);

    toastTimer = setTimeout(() => {
        toast.classList.remove("show");
    }, 3000);
}

/* Frontend-only wishlist interaction */
document.querySelectorAll(".wishlist").forEach(button => {
    button.addEventListener("click", event => {
        event.preventDefault();
        event.stopPropagation();

        const active = button.classList.toggle("active");
        button.textContent = active ? "♥" : "♡";
        showToast(active ? "Added to your favourites." : "Removed from your favourites.");
    });
});

/* Frontend-only newsletter demo */
document.getElementById("newsletterForm").addEventListener("submit", event => {
    event.preventDefault();

    const email = document.getElementById("newsletterEmail");

    if (!email.checkValidity()) {
        email.reportValidity();
        return;
    }

    showToast("Thank you! This demo form is not connected to a server yet.");
    email.value = "";
});

/* Display current year without server-side PHP */
const currentYearElement = document.getElementById("currentYear");

if (currentYearElement) {
    currentYearElement.textContent = new Date().getFullYear();
}



function updateCartCount() {
    const cartCount = document.getElementById("cartCount");

    if (!cartCount) return;

    let cart = [];

    try {
        cart = JSON.parse(localStorage.getItem("biteoraCart")) || [];
    } catch (error) {
        cart = [];
    }

    const totalItems = cart.reduce((total, item) => {
        return total + Number(item.quantity || 1);
    }, 0);

    cartCount.textContent = totalItems;
}

document.addEventListener("DOMContentLoaded", updateCartCount);

window.addEventListener("storage", updateCartCount);

window.addEventListener("pageshow", updateCartCount);



document.addEventListener("DOMContentLoaded", function () {

    // Respect users who prefer reduced motion
    const reduceMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    if (reduceMotion) return;

    // Select homepage sections and cards
    const revealElements = document.querySelectorAll(`
        .section-header,
        .cuisine-card,
        .dish-card,
        .trust-item,
        .explore-content,
        .offer-content,
        .chef-image,
        .chef-info,
        .step,
        .gallery-item,
        .review-card,
        .newsletter h2,
        .newsletter p,
        .newsletter-form,
        .final-cta h2,
        .final-cta p,
        .delivery-inner > *,
        .footer-main > *
    `);

    // Avoid duplicate initialization
    revealElements.forEach(function (element) {
        element.classList.add("biteora-reveal");
    });

    // Fallback for browsers without IntersectionObserver
    if (!("IntersectionObserver" in window)) {
        revealElements.forEach(function (element) {
            element.classList.add("biteora-visible");
        });
        return;
    }

    const observer = new IntersectionObserver(
        function (entries, currentObserver) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("biteora-visible");
                    currentObserver.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.12,
            rootMargin: "0px 0px -45px 0px"
        }
    );

    revealElements.forEach(function (element) {
        observer.observe(element);
    });

});













document.addEventListener("DOMContentLoaded", function () {
    // Homepage ke sections aur pictures select karein
    const items = document.querySelectorAll(
        "section, .dish-card, .cuisine-card, .review-card, .hero img, .chef img, .offer img"
    );

    if (!items.length) return;

    // Har doosra item opposite direction se aaye
    items.forEach(function (item, index) {
        if (item.closest("header, nav, footer")) return;

        item.dataset.slideDirection = index % 2 === 0 ? "right" : "left";

        item.style.opacity = "0";
        item.style.transition =
            "opacity 0.8s ease, transform 0.8s cubic-bezier(0.22, 1, 0.36, 1)";
        item.style.willChange = "opacity, transform";

        item.style.transform =
            index % 2 === 0
                ? "translateX(65px)"
                : "translateX(-65px)";
    });

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                const item = entry.target;

                item.style.opacity = "1";
                item.style.transform = "translateX(0)";

                observer.unobserve(item);
            }
        });
    }, {
        threshold: 0.12
    });

    items.forEach(function (item) {
        if (!item.closest("header, nav, footer")) {
            observer.observe(item);
        }
    });
});










/* =====================================
   BITEORA INTRO ANIMATION CONTROLLER
===================================== */
(function () {
    "use strict";

    function startBiteoraIntro() {
        const intro = document.getElementById("biteora-intro");
        const rain = document.getElementById("introFoodRain");

        if (!intro || !rain) return;

        const foodImages = [
            "https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=180&q=80",
            "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=180&q=80",
            "https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=180&q=80",
            "https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=180&q=80",
            "https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=180&q=80",
            "https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&w=180&q=80",
            "https://images.unsplash.com/photo-1579871494447-9811cf80d66c?auto=format&fit=crop&w=180&q=80",
            "https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=180&q=80"
        ];

        const reduceMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        document.body.style.overflow = "hidden";

        if (!reduceMotion) {
            for (let i = 0; i < 24; i++) {
                const food = document.createElement("img");

                food.className = "intro-food";
                food.src = foodImages[i % foodImages.length];
                food.alt = "";
                food.loading = "eager";
                food.draggable = false;

                food.style.left = Math.random() * 94 + "%";
                food.style.setProperty(
                    "--fall-duration",
                    (3.2 + Math.random() * 2) + "s"
                );
                food.style.setProperty(
                    "--fall-delay",
                    (Math.random() * 2.4) + "s"
                );

                rain.appendChild(food);
            }
        }

        const introDuration = 2000;

        window.setTimeout(function () {
            intro.classList.add("intro-hidden");
            document.body.style.overflow = "";

            // Trigger hero animation after the intro finishes
            document.body.classList.add("biteora-intro-finished");
           
            window.setTimeout(function () {
                intro.remove();
            }, 1000);
        }, introDuration);
    }

    if (document.readyState === "loading") {
        document.addEventListener(
            "DOMContentLoaded",
            startBiteoraIntro,
            { once: true }
        );
    } else {
        startBiteoraIntro();
    }
})();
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
</body>
</html>

