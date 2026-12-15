<?php
/*
====================================================
BITEORA BACKEND
Database: biteora
Full-Stack E-Commerce Engine & Admin Management
====================================================
*/

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

require_once __DIR__ . "/db.php";

/*
====================================================
1. AUTHENTICATION & SESSION HELPERS
====================================================
*/

function getCurrentUser() {
    if (!isset($_SESSION["user_id"])) {
        return null;
    }
    return [
        "id" => $_SESSION["user_id"],
        "name" => $_SESSION["user_name"] ?? "Customer",
        "email" => $_SESSION["user_email"] ?? "",
        "role" => $_SESSION["user_role"] ?? "customer"
    ];
}

function isAdminLoggedIn() {
    return isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin";
}

function requireAdmin() {
    if (!isAdminLoggedIn()) {
        if (
            !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest' ||
            (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) ||
            isset($_GET['action'])
        ) {
            header("Content-Type: application/json; charset=UTF-8");
            http_response_code(403);
            echo json_encode([
                "success" => false,
                "message" => "Unauthorized. Administrator privileges required."
            ]);
            exit;
        } else {
            header("Location: login.php?error=" . urlencode("Administrator login required") . "&redirect=" . urlencode("admin.php"));
            exit;
        }
    }
}

/*
====================================================
2. STORE SETTINGS
====================================================
*/

function getStoreSettings($conn) {
    $settings = [];
    $sql = "SELECT setting_key, setting_value FROM store_settings";
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $settings[$row["setting_key"]] = $row["setting_value"];
        }
    }
    // Fallback defaults
    $defaults = [
        "store_name" => "BITEORA Restaurant",
        "store_tagline" => "Exceptional Food, Beautifully Served",
        "store_email" => "info@biteora.com",
        "store_phone" => "+92 300 1234567",
        "store_address" => "Plot 42, Block B, Commercial Area, Gulberg III, Lahore, Pakistan",
        "store_latitude" => "31.5204",
        "store_longitude" => "74.3587",
        "delivery_fee" => "150",
        "free_delivery_min" => "3000",
        "tax_percent" => "0",
        "currency_symbol" => "Rs ",
        "opening_hours" => "Mon - Sun: 11:00 AM - 12:00 AM"
    ];
    return array_merge($defaults, $settings);
}

function getStoreSetting($conn, $key, $default = "") {
    $stmt = $conn->prepare("SELECT setting_value FROM store_settings WHERE setting_key = ? LIMIT 1");
    if (!$stmt) return $default;
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $stmt->close();
        return $row["setting_value"];
    }
    $stmt->close();
    return $default;
}

function saveStoreSettings($conn, $settingsArray) {
    $stmt = $conn->prepare("INSERT INTO store_settings (setting_key, setting_value) 
        VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    if (!$stmt) return false;
    foreach ($settingsArray as $key => $val) {
        $keyStr = trim($key);
        $valStr = trim((string)$val);
        $stmt->bind_param("ss", $keyStr, $valStr);
        $stmt->execute();
    }
    $stmt->close();
    return true;
}

/*
====================================================
3. CATEGORIES MANAGEMENT
====================================================
*/

function getCategories($conn, $activeOnly = false) {
    $sql = "SELECT * FROM categories";
    if ($activeOnly) {
        $sql .= " WHERE is_active = 1";
    }
    $sql .= " ORDER BY display_order ASC, name ASC";
    $result = $conn->query($sql);
    $categories = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    return $categories;
}

function saveCategory($conn, $data, $id = null) {
    $name = trim($data["name"] ?? "");
    $emoji = trim($data["emoji"] ?? "🍽");
    $image = trim($data["image"] ?? "");
    $order = (int)($data["display_order"] ?? 0);
    $active = isset($data["is_active"]) ? (int)$data["is_active"] : 1;

    if ($name === "") return false;

    if ($id && (int)$id > 0) {
        $stmt = $conn->prepare("UPDATE categories SET name = ?, emoji = ?, image = ?, display_order = ?, is_active = ? WHERE id = ?");
        if (!$stmt) return false;
        $idInt = (int)$id;
        $stmt->bind_param("sssiii", $name, $emoji, $image, $order, $active, $idInt);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (name, emoji, image, display_order, is_active) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) return false;
        $stmt->bind_param("sssii", $name, $emoji, $image, $order, $active);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }
}

function deleteCategory($conn, $id) {
    $id = (int)$id;
    if ($id <= 0) return false;
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    if (!$stmt) return false;
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    return $res;
}

/*
====================================================
4. PRODUCTS MANAGEMENT
====================================================
*/

function getProducts($conn, $filters = []) {
    $sql = "SELECT * FROM products WHERE 1=1";
    $params = [];
    $types = "";

    if (!empty($filters["is_available"])) {
        $sql .= " AND is_available = 1";
    }

    if (!empty($filters["country"])) {
        $sql .= " AND LOWER(country) = LOWER(?)";
        $params[] = $filters["country"];
        $types .= "s";
    }

    if (!empty($filters["category"])) {
        $sql .= " AND LOWER(category) = LOWER(?)";
        $params[] = $filters["category"];
        $types .= "s";
    }

    if (!empty($filters["search"])) {
        $sql .= " AND (name LIKE ? OR description LIKE ? OR category LIKE ? OR country LIKE ?)";
        $searchTerm = "%" . trim($filters["search"]) . "%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $types .= "ssss";
    }

    // Sorting
    $sort = $filters["sort"] ?? "id_desc";
    switch ($sort) {
        case "price_asc":
            $sql .= " ORDER BY price ASC";
            break;
        case "price_desc":
            $sql .= " ORDER BY price DESC";
            break;
        case "name_asc":
            $sql .= " ORDER BY name ASC";
            break;
        default:
            $sql .= " ORDER BY id DESC";
            break;
    }

    if (!empty($filters["limit"])) {
        $limit = (int)$filters["limit"];
        $sql .= " LIMIT $limit";
    }

    if (!empty($params)) {
        $stmt = $conn->prepare($sql);
        if (!$stmt) return [];
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        $stmt->close();
        return $products;
    } else {
        $result = $conn->query($sql);
        $products = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }
        return $products;
    }
}

function getProductById($conn, $id) {
    $id = (int)$id;
    if ($id <= 0) return null;
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? LIMIT 1");
    if (!$stmt) return null;
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $product = $res->fetch_assoc();
    $stmt->close();
    return $product ?: null;
}

function saveProduct($conn, $data, $id = null) {
    $name = trim($data["name"] ?? "");
    $country = trim($data["country"] ?? "Pakistani");
    $category = trim($data["category"] ?? "Special");
    $description = trim($data["description"] ?? "");
    $price = (float)($data["price"] ?? 0);
    $image = trim($data["image"] ?? "");
    $stock = (int)($data["stock"] ?? 100);
    $available = isset($data["is_available"]) ? (int)$data["is_available"] : 1;

    if ($name === "" || $price <= 0) {
        return false;
    }

    if ($image === "") {
        $image = "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=700&q=80";
    }

    if ($id && (int)$id > 0) {
        $stmt = $conn->prepare("UPDATE products SET name=?, country=?, category=?, description=?, price=?, image=?, stock=?, is_available=? WHERE id=?");
        if (!$stmt) return false;
        $idInt = (int)$id;
        $stmt->bind_param("ssssdsiii", $name, $country, $category, $description, $price, $image, $stock, $available, $idInt);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    } else {
        $stmt = $conn->prepare("INSERT INTO products (name, country, category, description, price, image, stock, is_available) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) return false;
        $stmt->bind_param("ssssdsii", $name, $country, $category, $description, $price, $image, $stock, $available);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }
}

function deleteProduct($conn, $id) {
    $id = (int)$id;
    if ($id <= 0) return false;
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    if (!$stmt) return false;
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    return $res;
}

function toggleProductAvailability($conn, $id) {
    $id = (int)$id;
    if ($id <= 0) return false;
    $stmt = $conn->prepare("UPDATE products SET is_available = 1 - is_available WHERE id = ?");
    if (!$stmt) return false;
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    return $res;
}

function getAdminProducts($conn) {
    return getProducts($conn, ["sort" => "id_desc"]);
}

/*
====================================================
5. CART MANAGEMENT
====================================================
*/

function getCart() {
    if (!isset($_SESSION["biteora_cart"])) {
        $_SESSION["biteora_cart"] = [];
    }
    return $_SESSION["biteora_cart"];
}

function addToCartItem($item) {
    if (!isset($_SESSION["biteora_cart"])) {
        $_SESSION["biteora_cart"] = [];
    }
    // item: ['id' => 1, 'name' => '...', 'price' => 850, 'quantity' => 1, 'spice' => 'Normal', 'size' => 'Regular', 'extras' => []]
    $key = $item['id'] . '-' . ($item['spice'] ?? 'Normal') . '-' . ($item['size'] ?? 'Regular');
    if (isset($_SESSION["biteora_cart"][$key])) {
        $_SESSION["biteora_cart"][$key]['quantity'] += (int)($item['quantity'] ?? 1);
    } else {
        $_SESSION["biteora_cart"][$key] = $item;
    }
    return true;
}

function clearCart() {
    $_SESSION["biteora_cart"] = [];
    return true;
}

/*
====================================================
6. COUPONS & DISCOUNTS
====================================================
*/

function getCoupons($conn) {
    $res = $conn->query("SELECT * FROM coupons ORDER BY id DESC");
    $coupons = [];
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $coupons[] = $r;
        }
    }
    return $coupons;
}

function saveCoupon($conn, $code, $type, $val, $min, $active, $id = null) {
    $code = strtoupper(trim($code));
    $val = (float)$val;
    $min = (float)$min;
    $active = (int)$active;
    if ($code === "" || $val <= 0) return false;

    if ($id && (int)$id > 0) {
        $stmt = $conn->prepare("UPDATE coupons SET code=?, discount_type=?, discount_value=?, min_spend=?, is_active=? WHERE id=?");
        if (!$stmt) return false;
        $idInt = (int)$id;
        $stmt->bind_param("ssddii", $code, $type, $val, $min, $active, $idInt);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    } else {
        $stmt = $conn->prepare("INSERT INTO coupons (code, discount_type, discount_value, min_spend, is_active) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) return false;
        $stmt->bind_param("ssddi", $code, $type, $val, $min, $active);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }
}

function deleteCoupon($conn, $id) {
    $id = (int)$id;
    if ($id <= 0) return false;
    $stmt = $conn->prepare("DELETE FROM coupons WHERE id = ?");
    if (!$stmt) return false;
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    return $res;
}

function validateCoupon($conn, $code, $subtotal) {
    $code = strtoupper(trim($code));
    $subtotal = (float)$subtotal;
    if ($code === "") {
        return ["valid" => false, "message" => "Please enter a coupon code."];
    }
    $stmt = $conn->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1 LIMIT 1");
    if (!$stmt) {
        return ["valid" => false, "message" => "Database check failed."];
    }
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $res = $stmt->get_result();
    $coupon = $res->fetch_assoc();
    $stmt->close();

    if (!$coupon) {
        return ["valid" => false, "message" => "Invalid or expired promo code."];
    }

    if ($subtotal < (float)$coupon["min_spend"]) {
        return [
            "valid" => false,
            "message" => "Minimum order amount of Rs " . number_format($coupon["min_spend"], 0) . " required for this coupon."
        ];
    }

    $discount = 0;
    if ($coupon["discount_type"] === "percent") {
        $discount = round(($subtotal * (float)$coupon["discount_value"]) / 100, 2);
    } else {
        $discount = min($subtotal, (float)$coupon["discount_value"]);
    }

    return [
        "valid" => true,
        "code" => $coupon["code"],
        "discount" => $discount,
        "type" => $coupon["discount_type"],
        "value" => (float)$coupon["discount_value"],
        "message" => "Coupon applied! Discount: Rs " . number_format($discount, 0)
    ];
}

/*
====================================================
7. ORDER SYSTEM (FULL-STACK & SERVER VALIDATED)
====================================================
*/

function createFullOrder($conn, $orderData) {
    $customerName = trim($orderData["customer_name"] ?? "");
    $phone = trim($orderData["phone"] ?? "");
    $email = trim($orderData["email"] ?? "");
    $address = trim($orderData["address"] ?? "");
    $city = trim($orderData["city"] ?? "Lahore");
    $preference = in_array($orderData["delivery_preference"] ?? "Delivery", ["Delivery", "Pickup"]) ? $orderData["delivery_preference"] : "Delivery";
    $paymentMethod = trim($orderData["payment_method"] ?? "Cash on Delivery");
    $notes = trim($orderData["notes"] ?? "");
    $couponCode = trim($orderData["coupon_code"] ?? "");
    $items = $orderData["items"] ?? [];

    if ($customerName === "" || $phone === "") {
        return ["success" => false, "message" => "Please provide your name and phone number."];
    }

    if ($preference === "Delivery" && $address === "") {
        return ["success" => false, "message" => "Please provide your delivery address."];
    }

    if (!is_array($items) || empty($items)) {
        return ["success" => false, "message" => "Your cart is empty. Please add items to checkout."];
    }

    $settings = getStoreSettings($conn);
    $conn->begin_transaction();

    try {
        $subtotal = 0;
        $verifiedItems = [];

        // Pricing rules for customizations
        $sizeAddons = [
            "Regular" => 0,
            "Large" => 200,
            "Family" => 500
        ];

        $extraPrices = [
            "Extra Cheese" => 120,
            "Garlic Sauce" => 80,
            "Extra Patty" => 250,
            "Extra Meat" => 250,
            "Chilled Drink" => 150,
            "Raita & Salad" => 80
        ];

        foreach ($items as $item) {
            $productId = (int)($item["id"] ?? 0);
            $qty = (int)($item["quantity"] ?? 1);
            if ($qty < 1) $qty = 1;
            if ($qty > 50) $qty = 50;

            // Fetch product directly from DB
            $product = getProductById($conn, $productId);
            if (!$product) {
                // Try to find by name if ID was not matched
                $nameLook = trim($item["name"] ?? "");
                if ($nameLook !== "") {
                    $stmtLook = $conn->prepare("SELECT * FROM products WHERE name = ? LIMIT 1");
                    $stmtLook->bind_param("s", $nameLook);
                    $stmtLook->execute();
                    $resLook = $stmtLook->get_result();
                    $product = $resLook->fetch_assoc();
                    $stmtLook->close();
                }
            }

            if (!$product || (int)$product["is_available"] !== 1) {
                throw new Exception("One of the selected items is currently unavailable. Please review your cart.");
            }

            if ((int)$product["stock"] < $qty) {
                throw new Exception("Insufficient stock for " . $product["name"] . " (Available: " . $product["stock"] . ").");
            }

            $basePrice = (float)$product["price"];
            $spice = $item["spice"] ?? "Normal";
            $size = $item["size"] ?? "Regular";
            $extras = is_array($item["extras"] ?? null) ? $item["extras"] : [];

            $itemUnitPrice = $basePrice;
            if (isset($sizeAddons[$size])) {
                $itemUnitPrice += $sizeAddons[$size];
            }

            foreach ($extras as $extraName) {
                if (isset($extraPrices[$extraName])) {
                    $itemUnitPrice += $extraPrices[$extraName];
                }
            }

            $lineTotal = round($itemUnitPrice * $qty, 2);
            $subtotal += $lineTotal;

            $customizationDetails = [
                "spice" => $spice,
                "size" => $size,
                "extras" => $extras,
                "special_instructions" => trim($item["instructions"] ?? "")
            ];

            $verifiedItems[] = [
                "product_id" => (int)$product["id"],
                "product_name" => $product["name"],
                "quantity" => $qty,
                "unit_price" => $itemUnitPrice,
                "item_total" => $lineTotal,
                "customizations" => json_encode($customizationDetails, JSON_UNESCAPED_UNICODE)
            ];
        }

        // Calculate delivery fee
        $deliveryFee = 0;
        if ($preference === "Delivery") {
            $baseDelivery = (float)($settings["delivery_fee"] ?? 150);
            $freeThreshold = (float)($settings["free_delivery_min"] ?? 3000);
            if ($subtotal >= $freeThreshold) {
                $deliveryFee = 0;
            } else {
                $deliveryFee = $baseDelivery;
            }
        }

        // Calculate discount
        $discountAmount = 0;
        if ($couponCode !== "") {
            $couponCheck = validateCoupon($conn, $couponCode, $subtotal);
            if ($couponCheck["valid"]) {
                $discountAmount = (float)$couponCheck["discount"];
            }
        }

        $taxPercent = (float)($settings["tax_percent"] ?? 0);
        $taxAmount = round(($subtotal * $taxPercent) / 100, 2);

        $finalTotal = max(0, round($subtotal + $deliveryFee + $taxAmount - $discountAmount, 2));

        $userId = $_SESSION["user_id"] ?? null;
        $orderNumber = "BO-" . date("Ymd") . "-" . strtoupper(substr(uniqid(), -4));

        $insertOrder = $conn->prepare("INSERT INTO orders 
            (order_number, user_id, customer_name, phone, customer_email, address, city, delivery_preference, payment_method, subtotal, delivery_fee, discount_amount, tax_amount, total_amount, order_notes, payment_status, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', 'Pending')");

        if (!$insertOrder) {
            throw new Exception("Order preparation failed: " . $conn->error);
        }

        $insertOrder->bind_param(
            "sisssssssddddds",
            $orderNumber,
            $userId,
            $customerName,
            $phone,
            $email,
            $address,
            $city,
            $preference,
            $paymentMethod,
            $subtotal,
            $deliveryFee,
            $discountAmount,
            $taxAmount,
            $finalTotal,
            $notes
        );

        if (!$insertOrder->execute()) {
            throw new Exception("Could not save order: " . $insertOrder->error);
        }

        $orderId = $conn->insert_id;
        $insertOrder->close();

        // Save order items
        $insertItem = $conn->prepare("INSERT INTO order_items 
            (order_id, product_id, product_name, quantity, price, customizations, item_total)
            VALUES (?, ?, ?, ?, ?, ?, ?)");

        if (!$insertItem) {
            throw new Exception("Could not prepare items record: " . $conn->error);
        }

        $stockStmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

        foreach ($verifiedItems as $vItem) {
            $pId = $vItem["product_id"];
            $pName = $vItem["product_name"];
            $pQty = $vItem["quantity"];
            $pPrice = $vItem["unit_price"];
            $pCust = $vItem["customizations"];
            $pTotal = $vItem["item_total"];

            $insertItem->bind_param("iisidsd", $orderId, $pId, $pName, $pQty, $pPrice, $pCust, $pTotal);
            if (!$insertItem->execute()) {
                throw new Exception("Failed to record ordered item.");
            }

            // Deduct stock safely
            $stockStmt->bind_param("iii", $pQty, $pId, $pQty);
            $stockStmt->execute();
        }

        $insertItem->close();
        $stockStmt->close();

        $conn->commit();
        clearCart();

        return [
            "success" => true,
            "order_id" => $orderId,
            "order_number" => $orderNumber,
            "subtotal" => $subtotal,
            "delivery_fee" => $deliveryFee,
            "discount_amount" => $discountAmount,
            "total" => $finalTotal,
            "customer_name" => $customerName,
            "delivery_preference" => $preference,
            "message" => "Your order has been placed successfully! Order #" . $orderNumber
        ];

    } catch (Throwable $e) {
        $conn->rollback();
        return [
            "success" => false,
            "message" => $e->getMessage()
        ];
    }
}

function getAllOrders($conn, $filters = []) {
    $sql = "SELECT * FROM orders WHERE 1=1";
    $params = [];
    $types = "";

    if (!empty($filters["status"])) {
        $sql .= " AND status = ?";
        $params[] = $filters["status"];
        $types .= "s";
    }

    if (!empty($filters["search"])) {
        $sql .= " AND (order_number LIKE ? OR customer_name LIKE ? OR phone LIKE ? OR city LIKE ?)";
        $search = "%" . trim($filters["search"]) . "%";
        $params[] = $search;
        $params[] = $search;
        $params[] = $search;
        $params[] = $search;
        $types .= "ssss";
    }

    $sql .= " ORDER BY id DESC";

    if (!empty($filters["limit"])) {
        $limit = (int)$filters["limit"];
        $sql .= " LIMIT $limit";
    }

    if (!empty($params)) {
        $stmt = $conn->prepare($sql);
        if (!$stmt) return [];
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $res = $stmt->get_result();
        $orders = [];
        while ($r = $res->fetch_assoc()) {
            $orders[] = $r;
        }
        $stmt->close();
        return $orders;
    } else {
        $res = $conn->query($sql);
        $orders = [];
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $orders[] = $r;
            }
        }
        return $orders;
    }
}

function getOrderById($conn, $orderId) {
    $orderId = (int)$orderId;
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? LIMIT 1");
    if (!$stmt) return null;
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $res = $stmt->get_result();
    $order = $res->fetch_assoc();
    $stmt->close();
    return $order ?: null;
}

function getOrderItems($conn, $orderId) {
    $orderId = (int)$orderId;
    $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
    if (!$stmt) return [];
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $res = $stmt->get_result();
    $items = [];
    while ($r = $res->fetch_assoc()) {
        $items[] = $r;
    }
    $stmt->close();
    return $items;
}

function updateOrderStatus($conn, $orderId, $status) {
    $allowed = ["Pending", "Confirmed", "Preparing", "Ready", "Dispatched", "Delivered", "Completed", "Cancelled"];
    if (!in_array($status, $allowed, true)) {
        return false;
    }
    $orderId = (int)$orderId;
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if (!$stmt) return false;
    $stmt->bind_param("si", $status, $orderId);
    $res = $stmt->execute();
    $stmt->close();
    return $res;
}

function deleteOrder($conn, $orderId) {
    $orderId = (int)$orderId;
    if ($orderId <= 0) return false;
    $conn->begin_transaction();
    try {
        $stmt1 = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
        $stmt1->bind_param("i", $orderId);
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("DELETE FROM orders WHERE id = ?");
        $stmt2->bind_param("i", $orderId);
        $stmt2->execute();
        $stmt2->close();

        $conn->commit();
        return true;
    } catch (Throwable $e) {
        $conn->rollback();
        return false;
    }
}

/*
====================================================
8. DASHBOARD STATISTICS & CHARTS
====================================================
*/

function getDashboardStats($conn) {
    $stats = [
        "total_revenue" => 0,
        "total_orders" => 0,
        "pending_orders" => 0,
        "completed_orders" => 0,
        "average_order" => 0,
        "total_products" => 0,
        "active_products" => 0,
        "low_stock" => 0,
        "total_customers" => 0,
        "unread_messages" => 0
    ];

    // Revenue
    $revRes = $conn->query("SELECT COALESCE(SUM(total_amount), 0) AS total, COUNT(*) AS cnt, COALESCE(AVG(total_amount), 0) AS avg_amt FROM orders WHERE status != 'Cancelled'");
    if ($revRes && $row = $revRes->fetch_assoc()) {
        $stats["total_revenue"] = (float)$row["total"];
        $stats["total_orders"] = (int)$row["cnt"];
        $stats["average_order"] = round((float)$row["avg_amt"], 2);
    }

    // Pending
    $penRes = $conn->query("SELECT COUNT(*) AS cnt FROM orders WHERE status = 'Pending'");
    if ($penRes && $row = $penRes->fetch_assoc()) {
        $stats["pending_orders"] = (int)$row["cnt"];
    }

    // Completed
    $compRes = $conn->query("SELECT COUNT(*) AS cnt FROM orders WHERE status IN ('Delivered', 'Completed')");
    if ($compRes && $row = $compRes->fetch_assoc()) {
        $stats["completed_orders"] = (int)$row["cnt"];
    }

    // Products
    $prodRes = $conn->query("SELECT COUNT(*) AS cnt, SUM(is_available = 1) AS active_cnt, SUM(stock < 10) AS low_cnt FROM products");
    if ($prodRes && $row = $prodRes->fetch_assoc()) {
        $stats["total_products"] = (int)$row["cnt"];
        $stats["active_products"] = (int)$row["active_cnt"];
        $stats["low_stock"] = (int)$row["low_cnt"];
    }

    // Customers
    $custRes = $conn->query("SELECT COUNT(*) AS cnt FROM users WHERE role = 'customer'");
    if ($custRes && $row = $custRes->fetch_assoc()) {
        $stats["total_customers"] = (int)$row["cnt"];
    }

    // Messages
    $msgRes = $conn->query("SELECT COUNT(*) AS cnt FROM contact_messages WHERE status = 'new'");
    if ($msgRes && $row = $msgRes->fetch_assoc()) {
        $stats["unread_messages"] = (int)$row["cnt"];
    }

    return $stats;
}

function getRecentOrders($conn, $limit = 10) {
    return getAllOrders($conn, ["limit" => $limit]);
}

function getSalesChartData($conn) {
    // Last 7 days sales
    $sql = "SELECT DATE(created_at) as order_date, COUNT(*) as count, COALESCE(SUM(total_amount), 0) as total 
            FROM orders 
            WHERE status != 'Cancelled' 
            GROUP BY DATE(created_at) 
            ORDER BY order_date DESC LIMIT 7";
    $res = $conn->query($sql);
    $data = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $data[] = [
                "date" => date("M j", strtotime($row["order_date"])),
                "orders" => (int)$row["count"],
                "revenue" => (float)$row["total"]
            ];
        }
    }
    return array_reverse($data);
}

function getAllCustomers($conn) {
    $sql = "SELECT u.id, u.name, u.email, u.phone, u.role, u.created_at,
            COUNT(o.id) AS order_count, COALESCE(SUM(o.total_amount), 0) AS total_spent
            FROM users u
            LEFT JOIN orders o ON o.user_id = u.id AND o.status != 'Cancelled'
            GROUP BY u.id
            ORDER BY u.id DESC";
    $result = $conn->query($sql);
    $customers = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $customers[] = $row;
        }
    }
    return $customers;
}

/*
====================================================
9. CONTACT MESSAGES & INQUIRIES
====================================================
*/

function saveContactMessage($conn, $name, $email, $phone, $subject, $message) {
    $name = trim($name);
    $email = trim($email);
    $phone = trim($phone);
    $subject = trim($subject);
    $message = trim($message);

    if ($name === "" || $email === "" || $message === "") {
        return false;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    if ($subject === "") {
        $subject = "Customer Inquiry";
    }

    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) return false;
    $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
    $res = $stmt->execute();
    $stmt->close();
    return $res;
}

function getContactMessages($conn, $status = null) {
    $sql = "SELECT * FROM contact_messages";
    if ($status) {
        $sql .= " WHERE status = '" . $conn->real_escape_string($status) . "'";
    }
    $sql .= " ORDER BY id DESC";
    $res = $conn->query($sql);
    $msgs = [];
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $msgs[] = $r;
        }
    }
    return $msgs;
}

function updateContactMessageStatus($conn, $id, $status) {
    $allowed = ["new", "read", "resolved"];
    if (!in_array($status, $allowed, true)) return false;
    $id = (int)$id;
    $stmt = $conn->prepare("UPDATE contact_messages SET status = ? WHERE id = ?");
    if (!$stmt) return false;
    $stmt->bind_param("si", $status, $id);
    $res = $stmt->execute();
    $stmt->close();
    return $res;
}

function deleteContactMessage($conn, $id) {
    $id = (int)$id;
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    if (!$stmt) return false;
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    return $res;
}

/*
====================================================
10. RESERVATIONS
====================================================
*/

function saveReservation($conn, $name, $phone, $date, $time, $guests, $message) {
    $name = trim($name);
    $phone = trim($phone);
    $guests = (int)$guests;
    if ($guests < 1) $guests = 1;
    if ($name === "" || $phone === "" || empty($date) || empty($time)) {
        return false;
    }
    $stmt = $conn->prepare("INSERT INTO reservations (customer_name, phone, reservation_date, reservation_time, guests, message) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) return false;
    $stmt->bind_param("ssssis", $name, $phone, $date, $time, $guests, $message);
    $res = $stmt->execute();
    $stmt->close();
    return $res;
}

function getReservations($conn, $status = null) {
    $sql = "SELECT * FROM reservations";
    if ($status) {
        $sql .= " WHERE status = '" . $conn->real_escape_string($status) . "'";
    }
    $sql .= " ORDER BY reservation_date DESC, reservation_time DESC";
    $res = $conn->query($sql);
    $list = [];
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $list[] = $r;
        }
    }
    return $list;
}

function updateReservationStatus($conn, $id, $status) {
    $allowed = ["Pending", "Confirmed", "Cancelled"];
    if (!in_array($status, $allowed, true)) return false;
    $id = (int)$id;
    $stmt = $conn->prepare("UPDATE reservations SET status = ? WHERE id = ?");
    if (!$stmt) return false;
    $stmt->bind_param("si", $status, $id);
    $res = $stmt->execute();
    $stmt->close();
    return $res;
}

/*
====================================================
11. API DISPATCHER (JSON HANDLERS)
====================================================
*/

if (
    realpath($_SERVER["SCRIPT_FILENAME"] ?? "") === realpath(__FILE__) ||
    isset($_GET["action"]) ||
    (isset($_POST["action"]) && !in_array($_POST["action"], ["login_form", "signup_form"]))
) {
    $action = $_GET["action"] ?? $_POST["action"] ?? "";

    if ($action !== "") {
        header("Content-Type: application/json; charset=UTF-8");

        function sendApiResponse($success, $message, $extra = []) {
            echo json_encode(array_merge([
                "success" => $success,
                "message" => $message
            ], $extra));
            exit;
        }

        // --- SIGNUP ---
        if ($action === "signup") {
            $name = trim($_POST["name"] ?? "");
            $email = strtolower(trim($_POST["email"] ?? ""));
            $phone = trim($_POST["phone"] ?? "");
            $password = $_POST["password"] ?? "";

            if ($name === "" || $email === "" || $password === "") {
                sendApiResponse(false, "Please complete all required fields.");
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                sendApiResponse(false, "Please enter a valid email address.");
            }
            if (strlen($password) < 6) {
                sendApiResponse(false, "Password must be at least 6 characters.");
            }

            $check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $check->bind_param("s", $email);
            $check->execute();
            $check->store_result();
            if ($check->num_rows > 0) {
                $check->close();
                sendApiResponse(false, "An account with this email already exists.");
            }
            $check->close();

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = "customer";
            $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $email, $phone, $hash, $role);
            if (!$stmt->execute()) {
                $stmt->close();
                sendApiResponse(false, "Could not register account. Please try again.");
            }
            $userId = $conn->insert_id;
            $stmt->close();

            session_regenerate_id(true);
            $_SESSION["user_id"] = $userId;
            $_SESSION["user_name"] = $name;
            $_SESSION["user_email"] = $email;
            $_SESSION["user_role"] = $role;

            sendApiResponse(true, "Welcome to BITEORA! Your account has been created.", [
                "user" => [
                    "id" => $userId,
                    "name" => $name,
                    "email" => $email,
                    "role" => $role
                ]
            ]);
        }

        // --- LOGIN ---
        if ($action === "login") {
            $email = strtolower(trim($_POST["email"] ?? ""));
            $password = $_POST["password"] ?? "";

            if ($email === "" || $password === "") {
                sendApiResponse(false, "Please enter your email and password.");
            }

            $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1");
            if (!$stmt) {
                sendApiResponse(false, "Database connection error.");
            }
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->bind_result($id, $name, $dbEmail, $dbPassword, $role);
            if (!$stmt->fetch()) {
                $stmt->close();
                sendApiResponse(false, "Invalid email or password.");
            }
            $stmt->close();

            if (!password_verify($password, $dbPassword)) {
                sendApiResponse(false, "Invalid email or password.");
            }

            session_regenerate_id(true);
            $_SESSION["user_id"] = $id;
            $_SESSION["user_name"] = $name;
            $_SESSION["user_email"] = $dbEmail;
            $_SESSION["user_role"] = $role;

            sendApiResponse(true, "Welcome back, " . htmlspecialchars($name) . "!", [
                "user" => [
                    "id" => $id,
                    "name" => $name,
                    "email" => $dbEmail,
                    "role" => $role
                ]
            ]);
        }

        // --- LOGOUT ---
        if ($action === "logout") {
            $_SESSION = [];
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            session_destroy();
            sendApiResponse(true, "You have been logged out.");
        }

        // --- CHECK AUTH ---
        if ($action === "check_auth") {
            $user = getCurrentUser();
            sendApiResponse(true, "Auth status", ["user" => $user]);
        }

        

        // --- PLACE ORDER ---
if ($action === "place_order") {

    $user = getCurrentUser();

    if (!$user) {
        sendApiResponse(false, "Please login first to place your order.", [
            "login_required" => true
        ]);
        exit;
    }

    $input = json_decode(file_get_contents("php://input"), true) ?: $_POST;
    $res = createFullOrder($conn, $input);
    sendApiResponse($res["success"], $res["message"], $res);
}



        // --- VALIDATE COUPON ---
        if ($action === "validate_coupon") {
            $code = $_GET["code"] ?? $_POST["code"] ?? "";
            $subtotal = (float)($_GET["subtotal"] ?? $_POST["subtotal"] ?? 0);
            $res = validateCoupon($conn, $code, $subtotal);
            sendApiResponse($res["valid"], $res["message"], $res);
        }

        // --- SUBMIT CONTACT FORM ---
        if ($action === "submit_contact") {
            $name = trim($_POST["name"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $phone = trim($_POST["phone"] ?? "");
            $subject = trim($_POST["subject"] ?? "");
            $message = trim($_POST["message"] ?? "");

            // Anti-spam honeypot
            if (!empty($_POST["website_url"])) {
                sendApiResponse(true, "Thank you for contacting BITEORA.");
            }

            if ($name === "" || $email === "" || $message === "") {
                sendApiResponse(false, "Please complete all required fields.");
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                sendApiResponse(false, "Please enter a valid email address.");
            }

            $saved = saveContactMessage($conn, $name, $email, $phone, $subject, $message);
            if ($saved) {
                sendApiResponse(true, "Thank you! Your message has been sent successfully. Our team will get back to you shortly.");
            } else {
                sendApiResponse(false, "Could not send message. Please try again.");
            }
        }

        // --- SUBMIT RESERVATION ---
        if ($action === "submit_reservation") {
            $name = trim($_POST["name"] ?? "");
            $phone = trim($_POST["phone"] ?? "");
            $date = trim($_POST["date"] ?? "");
            $time = trim($_POST["time"] ?? "");
            $guests = (int)($_POST["guests"] ?? 2);
            $message = trim($_POST["message"] ?? "");

            if ($name === "" || $phone === "" || empty($date) || empty($time)) {
                sendApiResponse(false, "Please fill in your name, contact phone, date, and preferred time.");
            }

            $saved = saveReservation($conn, $name, $phone, $date, $time, $guests, $message);
            if ($saved) {
                sendApiResponse(true, "Table reservation submitted! We will contact you to confirm your booking.");
            } else {
                sendApiResponse(false, "Could not submit reservation. Please try again.");
            }
        }

        // ====================================================
        // PROTECTED ADMIN ACTIONS
        // ====================================================

        if (strpos($action, "admin_") === 0) {
            if (!isAdminLoggedIn()) {
                http_response_code(403);
                sendApiResponse(false, "Unauthorized access. Administrator privileges required.");
            }

            $inputData = json_decode(file_get_contents("php://input"), true) ?: $_POST;

            // Update order status
            if ($action === "admin_update_order_status") {
                $id = (int)($inputData["id"] ?? 0);
                $status = trim($inputData["status"] ?? "");
                $res = updateOrderStatus($conn, $id, $status);
                sendApiResponse($res, $res ? "Order status updated to $status." : "Failed to update order status.");
            }

            // Delete order
            if ($action === "admin_delete_order") {
                $id = (int)($inputData["id"] ?? 0);
                $res = deleteOrder($conn, $id);
                sendApiResponse($res, $res ? "Order deleted successfully." : "Failed to delete order.");
            }

            // Save Product (Add / Edit)
            if ($action === "admin_save_product") {
                $id = isset($inputData["id"]) && (int)$inputData["id"] > 0 ? (int)$inputData["id"] : null;
                $res = saveProduct($conn, $inputData, $id);
                sendApiResponse($res, $res ? "Product saved successfully." : "Failed to save product.");
            }

            // Delete Product
            if ($action === "admin_delete_product") {
                $id = (int)($inputData["id"] ?? 0);
                $res = deleteProduct($conn, $id);
                sendApiResponse($res, $res ? "Product removed successfully." : "Failed to delete product.");
            }

            // Toggle Product Availability
            if ($action === "admin_toggle_product") {
                $id = (int)($inputData["id"] ?? 0);
                $res = toggleProductAvailability($conn, $id);
                sendApiResponse($res, $res ? "Product status updated." : "Failed to toggle status.");
            }

            // Save Category
            if ($action === "admin_save_category") {
                $id = isset($inputData["id"]) && (int)$inputData["id"] > 0 ? (int)$inputData["id"] : null;
                $res = saveCategory($conn, $inputData, $id);
                sendApiResponse($res, $res ? "Category saved successfully." : "Failed to save category.");
            }

            // Delete Category
            if ($action === "admin_delete_category") {
                $id = (int)($inputData["id"] ?? 0);
                $res = deleteCategory($conn, $id);
                sendApiResponse($res, $res ? "Category deleted successfully." : "Failed to delete category.");
            }

            // Update Message Status
            if ($action === "admin_update_message_status") {
                $id = (int)($inputData["id"] ?? 0);
                $status = trim($inputData["status"] ?? "read");
                $res = updateContactMessageStatus($conn, $id, $status);
                sendApiResponse($res, $res ? "Message status updated." : "Failed to update message.");
            }

            // Delete Message
            if ($action === "admin_delete_message") {
                $id = (int)($inputData["id"] ?? 0);
                $res = deleteContactMessage($conn, $id);
                sendApiResponse($res, $res ? "Message deleted." : "Failed to delete message.");
            }

            // Update Reservation Status
            if ($action === "admin_update_reservation_status") {
                $id = (int)($inputData["id"] ?? 0);
                $status = trim($inputData["status"] ?? "Confirmed");
                $res = updateReservationStatus($conn, $id, $status);
                sendApiResponse($res, $res ? "Reservation updated." : "Failed to update reservation.");
            }

            // Save Settings
            if ($action === "admin_save_settings") {
                $settings = $inputData["settings"] ?? $inputData;
                $res = saveStoreSettings($conn, $settings);
                sendApiResponse($res, $res ? "Store settings updated successfully." : "Failed to save settings.");
            }

            // Save Coupon
            if ($action === "admin_save_coupon") {
                $id = isset($inputData["id"]) && (int)$inputData["id"] > 0 ? (int)$inputData["id"] : null;
                $code = $inputData["code"] ?? "";
                $type = $inputData["discount_type"] ?? "percent";
                $val = $inputData["discount_value"] ?? 0;
                $min = $inputData["min_spend"] ?? 0;
                $active = $inputData["is_active"] ?? 1;
                $res = saveCoupon($conn, $code, $type, $val, $min, $active, $id);
                sendApiResponse($res, $res ? "Coupon saved successfully." : "Failed to save coupon.");
            }

            // Delete Coupon
            if ($action === "admin_delete_coupon") {
                $id = (int)($inputData["id"] ?? 0);
                $res = deleteCoupon($conn, $id);
                sendApiResponse($res, $res ? "Coupon deleted." : "Failed to delete coupon.");
            }
        }
    }
}
?>