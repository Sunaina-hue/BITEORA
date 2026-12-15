<?php
$pageTitle = "Account Login & Sign Up | BITEORA";
$activePage = "";
require_once __DIR__ . "/header.php";

$redirect = $_GET["redirect"] ?? "index.php";

if (!in_array($redirect, ["checkout.php", "index.php"], true)) {
    $redirect = "index.php";
}
$errorMsg = $_GET["error"] ?? "";

// Handle logout action if requested via GET
if (($_GET["action"] ?? "") === "logout") {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    header("Location: login.php?msg=" . urlencode("You have been signed out successfully."));
    exit;
}

$noticeMsg = $_GET["msg"] ?? "";
?>

<style>
.auth-page-wrapper {
    min-height: calc(100vh - 160px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px 20px 80px;
    background: radial-gradient(circle at top left, rgba(168,137,82,.08), transparent 40%), var(--cream);
}
.auth-box-card {
    width: 100%;
    max-width: 480px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 40px;
    box-shadow: 0 25px 70px rgba(23,23,22,.08);
}
.auth-card-header {
    text-align: center;
    margin-bottom: 25px;
}
.auth-icon-circle {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: var(--cream2);
    border: 1px solid var(--border);
    color: var(--gold);
    font-size: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}
.auth-card-header h1 {
    font-family: var(--serif);
    font-size: 30px;
    font-weight: 600;
}
.auth-card-header p {
    color: var(--muted);
    font-size: 13px;
    margin-top: 5px;
}

.auth-nav-tabs {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4px;
    background: var(--cream);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 4px;
    margin-bottom: 25px;
}
.auth-tab-btn {
    padding: 10px;
    border: none;
    background: transparent;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    color: var(--muted);
    cursor: pointer;
    transition: var(--transition);
}
.auth-tab-btn.active {
    background: white;
    color: var(--black);
    box-shadow: var(--shadow-sm);
}

.auth-alert {
    padding: 12px 16px;
    border-radius: 6px;
    font-size: 13px;
    margin-bottom: 20px;
    display: none;
}
.auth-alert.show { display: block; }
.auth-alert.error {
    background: #fdf2f2;
    border: 1px solid #f8b4b4;
    color: #9b1c1c;
}
.auth-alert.success {
    background: #f3faf7;
    border: 1px solid #a4e3c8;
    color: #1e6b47;
}

.auth-form-group {
    margin-bottom: 18px;
}
.auth-form-group label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--soft);
    margin-bottom: 7px;
}
.auth-form-group input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid var(--border-dark);
    border-radius: 6px;
    font-size: 13px;
    background: white;
}
.auth-form-group input:focus {
    outline: none;
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(168,137,82,.15);
}

.btn-auth-submit {
    width: 100%;
    padding: 14px;
    background: var(--black);
    color: white;
    border: 1px solid var(--black);
    border-radius: 6px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
    transition: var(--transition);
    margin-top: 10px;
}
.btn-auth-submit:hover {
    background: var(--gold);
    border-color: var(--gold);
    transform: translateY(-1px);
}

.demo-credentials-box {
    margin-top: 25px;
    padding: 15px;
    background: var(--cream2);
    border: 1px dashed var(--gold);
    border-radius: 8px;
    font-size: 11px;
    line-height: 1.6;
    color: var(--soft);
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

<div class="auth-page-wrapper">
    <div class="auth-box-card">
        <div class="auth-card-header">
            <div class="auth-icon-circle">🍽️</div>
            <h1>Welcome to BITEORA</h1>
            <p>Access your orders, track dining, or manage restaurant settings.</p>
        </div>

        <div class="auth-nav-tabs">
            <button class="auth-tab-btn active" id="tabLogin" onclick="switchAuthTab('login')">Sign In</button>
            <button class="auth-tab-btn" id="tabSignup" onclick="switchAuthTab('signup')">Create Account</button>
        </div>

        <div class="auth-alert <?php echo $errorMsg ? 'error show' : ($noticeMsg ? 'success show' : ''); ?>" id="authAlert">
            <?php echo htmlspecialchars($errorMsg ?: $noticeMsg); ?>
        </div>

        <!-- LOGIN FORM -->
        <form id="formLogin" onsubmit="handleLoginSubmit(event)">
            <div class="auth-form-group">
                <label for="loginEmail">Email Address</label>
                <input type="email" id="loginEmail" name="email" required placeholder="admin@biteora.com or your email">
            </div>

            <div class="auth-form-group">
                <label for="loginPassword">Password</label>
                <input type="password" id="loginPassword" name="password" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn-auth-submit" id="btnLoginSubmit">Sign In →</button>
        </form>

        <!-- SIGNUP FORM -->
        <form id="formSignup" style="display:none;" onsubmit="handleSignupSubmit(event)">
            <div class="auth-form-group">
                <label for="signupName">Full Name *</label>
                <input type="text" id="signupName" name="name" required placeholder="Mariam Khan">
            </div>

            <div class="auth-form-group">
                <label for="signupEmail">Email Address *</label>
                <input type="email" id="signupEmail" name="email" required placeholder="mariam@example.com">
            </div>

            <div class="auth-form-group">
                <label for="signupPhone">Phone Number</label>
                <input type="tel" id="signupPhone" name="phone" placeholder="+92 300 0000000">
            </div>

            <div class="auth-form-group">
                <label for="signupPassword">Create Password * (min 6 chars)</label>
                <input type="password" id="signupPassword" name="password" required minlength="6" placeholder="••••••••">
            </div>

            <button type="submit" class="btn-auth-submit" id="btnSignupSubmit">Create Account →</button>
        </form>

        <!-- VERIFIED CREDENTIALS INFO -->
        <div class="demo-credentials-box">
            <strong>Administrator Access:</strong><br>
            Email: <code>admin@biteora.com</code><br>
            Password: <code>Admin@Biteora2026</code><br>
            <em>(Logs in directly to the protected Admin Dashboard)</em>
        </div>
    </div>
</div>

<script>
const redirectUrl = <?php echo json_encode($redirect); ?>;

function switchAuthTab(type) {
    document.getElementById("tabLogin").classList.toggle("active", type === "login");
    document.getElementById("tabSignup").classList.toggle("active", type === "signup");
    document.getElementById("formLogin").style.display = type === "login" ? "block" : "none";
    document.getElementById("formSignup").style.display = type === "signup" ? "block" : "none";
    hideAlert();
}

function showAlert(text, type = "error") {
    const alert = document.getElementById("authAlert");
    alert.textContent = text;
    alert.className = "auth-alert " + type + " show";
}

function hideAlert() {
    const alert = document.getElementById("authAlert");
    alert.className = "auth-alert";
}

async function handleLoginSubmit(e) {
    e.preventDefault();
    const btn = document.getElementById("btnLoginSubmit");
    btn.disabled = true;
    btn.textContent = "Signing In...";

    const formData = new FormData(e.target);
    formData.append("action", "login");

    try {
        const res = await fetch("backend.php?action=login", {
            method: "POST",
            body: formData
        });
        const data = await res.json();

        if (data.success) {
            showAlert(data.message, "success");
            localStorage.setItem("biteoraLoggedInUser", JSON.stringify(data.user));
            setTimeout(() => {
                if (data.user.role === "admin") {
                    window.location.href = "admin.php";
                } else if (redirectUrl && redirectUrl !== "admin.php") {
                    window.location.href = redirectUrl;
                } else {
                    window.location.href = "index.php";
                }
            }, 600);
        } else {
            showAlert(data.message || "Invalid credentials.", "error");
            btn.disabled = false;
            btn.textContent = "Sign In →";
        }
    } catch(err) {
        console.error(err);
        showAlert("Connection error. Please try again.", "error");
        btn.disabled = false;
        btn.textContent = "Sign In →";
    }
}

async function handleSignupSubmit(e) {
    e.preventDefault();
    const btn = document.getElementById("btnSignupSubmit");
    btn.disabled = true;
    btn.textContent = "Creating Account...";

    const formData = new FormData(e.target);
    formData.append("action", "signup");

    try {
        const res = await fetch("backend.php?action=signup", {
            method: "POST",
            body: formData
        });
        const data = await res.json();

        if (data.success) {
            showAlert(data.message, "success");
            localStorage.setItem("biteoraLoggedInUser", JSON.stringify(data.user));
            setTimeout(() => {
                window.location.href = redirectUrl && redirectUrl !== "admin.php" ? redirectUrl : "index.php";
            }, 800);
        } else {
            showAlert(data.message || "Signup failed.", "error");
            btn.disabled = false;
            btn.textContent = "Create Account →";
        }
    } catch(err) {
        console.error(err);
        showAlert("Connection error. Please try again.", "error");
        btn.disabled = false;
        btn.textContent = "Create Account →";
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