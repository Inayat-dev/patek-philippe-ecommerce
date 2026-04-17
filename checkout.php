<?php
// checkout.php - combined frontend + backend (keeps your design)
// -------------------------- BACKEND --------------------------
session_start();

// DB config - change these to your credentials
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'patek_philippe';

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

/* ------------------ ENSURE SUPPORT TABLES ------------------ */
/* These CREATE TABLE calls are safe (IF NOT EXISTS). You can remove them if you already created tables. */


/* ------------------ Helper ------------------ */
function clean($s) {
    return trim($s);
}

/* ------------------ Get Cart Items ------------------ */
$cart_items = [];
$subtotal = 0.0;
$user_id = isset($_SESSION['id']) ? intval($_SESSION['id']) : null;

if ($user_id) {
    // DB cart expected: cart(user_id, product_id, quantity)
    $sql = "SELECT p.P_id, p.name, p.price, p.image, ct.quantity
            FROM cart ct
            JOIN products p ON ct.product_id = p.P_id
            WHERE ct.user_id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) {
            $r['subtotal'] = (float)$r['price'] * (int)$r['quantity'];
            $cart_items[] = $r;
            $subtotal += $r['subtotal'];
        }
        $stmt->close();
    }
} else {
    // session fallback
    $sess_cart = $_SESSION['cart'] ?? [];
    if (!empty($sess_cart)) {
        $ids = array_map('intval', array_keys($sess_cart));
        // build safe IN list because we cast to int
        $in = implode(',', $ids);
        $sql = "SELECT P_id, name, price, image FROM products WHERE P_id IN ($in)";
        $res = $conn->query($sql);
        while ($r = $res->fetch_assoc()) {
            $qty = intval($sess_cart[$r['P_id']] ?? 1);
            $r['quantity'] = $qty;
            $r['subtotal'] = (float)$r['price'] * $qty;
            $cart_items[] = $r;
            $subtotal += $r['subtotal'];
        }
    }
}

/* ------------------ Pre-calc shown totals (client can change shipping) ------------------ */
$selected_shipping = $_POST['shipping'] ?? 'standard';
$shipping_cost = ($selected_shipping === 'express') ? 120.00 : (($selected_shipping === 'overnight') ? 250.00 : 50.00);
$tax = round($subtotal * 0.08, 2); // example 8%
$total = round($subtotal + $shipping_cost + $tax, 2);

/* ------------------ Handle Place Order ------------------ */
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'place_order') {

    $firstName = clean($_POST['firstName'] ?? '');
    $lastName  = clean($_POST['lastName'] ?? '');
    $email     = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL) ? $_POST['email'] : '';
    $phone     = clean($_POST['phone'] ?? '');
    $address_line = clean($_POST['address'] ?? '');
    $city      = clean($_POST['city'] ?? '');
    $state     = clean($_POST['country'] ?? '');
    $postal    = clean($_POST['postalCode'] ?? '');
    $shipping_method = clean($_POST['shipping'] ?? 'standard');

    // Payment (demo only) — DO NOT STORE CVV IN PRODUCTION
    $cardNumberRaw = preg_replace('/\D+/', '', ($_POST['cardNumber'] ?? ''));
    $card_last4 = $cardNumberRaw ? substr($cardNumberRaw, -4) : null;
    $cardName = clean($_POST['cardName'] ?? '');
    $expiry = clean($_POST['expiry'] ?? '');
    $cvv = preg_replace('/\D+/', '', ($_POST['cvv'] ?? ''));

    // Server-side validation
    if (!$firstName) $errors[] = "First name is required.";
    if (!$lastName) $errors[] = "Last name is required.";
    if (!$email) $errors[] = "A valid email is required.";
    if (!$phone) $errors[] = "Phone is required.";
    if (empty($cart_items)) $errors[] = "Your cart is empty.";
    if (!$address_line) $errors[] = "Address is required.";
    if (!$city) $errors[] = "City is required.";
    if (!$state) $errors[] = "State is required.";
    if (!$postal) $errors[] = "Postal code is required.";
    if (!$card_last4 || strlen($card_last4) < 4) $errors[] = "Enter a valid card number (demo).";
    if (!$cardName) $errors[] = "Name on card is required.";
    if (!$expiry) $errors[] = "Card expiry is required.";
    if (!$cvv || strlen($cvv) < 3) $errors[] = "CVV is required.";

    if (empty($errors)) {
        // Recompute totals server-side from cart items
        $subtotal_server = 0.0;
        foreach ($cart_items as $it) $subtotal_server += $it['subtotal'];
        $shipping_cost_server = ($shipping_method === 'express') ? 120.00 : (($shipping_method === 'overnight') ? 250.00 : 50.00);
        $tax_server = round($subtotal_server * 0.08, 2);
        $total_server = round($subtotal_server + $shipping_cost_server + $tax_server, 2);

        $conn->begin_transaction();
        try {
            // store user_id as integer (0 for guest)
            $order_user_id = $user_id ? $user_id : 0;

            // 1) Insert address
            $insAddr = $conn->prepare("INSERT INTO addresses (user_id, first_name, last_name, email, phone, address_line, city, state, postal_code, country) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if (!$insAddr) throw new Exception("Prepare addresses failed: " . $conn->error);
            // types: i + 9 strings => "isssssssss"
            $insAddr->bind_param("isssssssss", $order_user_id, $firstName, $lastName, $email, $phone, $address_line, $city, $state, $postal, $state);
            if (!$insAddr->execute()) throw new Exception("Insert address failed: " . $insAddr->error);
            $address_id = $insAddr->insert_id;
            $insAddr->close();

            // 2) Insert order
            $stmtOrder = $conn->prepare("INSERT INTO orders (user_id, address_id, status, shipping_method, shipping_cost, subtotal, tax, total) VALUES (?, ?, 'pending', ?, ?, ?, ?, ?)");
            if (!$stmtOrder) throw new Exception("Prepare orders failed: " . $conn->error);
            // types: user_id (i), address_id (i), shipping_method (s), shipping_cost (d), subtotal (d), tax (d), total (d) => "iisdddd"
            $stmtOrder->bind_param("iisdddd", $order_user_id, $address_id, $shipping_method, $shipping_cost_server, $subtotal_server, $tax_server, $total_server);
            if (!$stmtOrder->execute()) throw new Exception("Insert order failed: " . $stmtOrder->error);
            $order_id = $stmtOrder->insert_id;
            $stmtOrder->close();

            // 3) Insert order_items
            $insItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
            if (!$insItem) throw new Exception("Prepare order_items failed: " . $conn->error);
            foreach ($cart_items as $it) {
                $pid = isset($it['P_id']) ? intval($it['P_id']) : 0;
                $pname = $it['name'];
                $unit_price = (float)$it['price'];
                $qty = intval($it['quantity']);
                $sub = (float)$it['subtotal'];
                // types: i i s d i d => "iisdid"
                $insItem->bind_param("iisdid", $order_id, $pid, $pname, $unit_price, $qty, $sub);
                if (!$insItem->execute()) throw new Exception("Insert item failed: " . $insItem->error);
            }
            $insItem->close();

            // Update stock
            $updateStock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE P_id = ?");
            foreach ($cart_items as $it) {
                $pid = intval($it['P_id']);
                $qty = intval($it['quantity']);
                $updateStock->bind_param("ii", $qty, $pid);
                if (!$updateStock->execute()) throw new Exception("Update stock failed: " . $updateStock->error);
            }
            $updateStock->close();

            // 4) Payments (demo: store method and last4)
            $method = 'card';
            $card_brand = null;
            $stmtPay = $conn->prepare("INSERT INTO payments (order_id, method, amount, status, provider_txn_id, card_last4, card_brand) VALUES (?, ?, ?, 'paid', NULL, ?, ?)");
            if (!$stmtPay) throw new Exception("Prepare payments failed: " . $conn->error);
            // types: i s d s s => "isdss"
            $stmtPay->bind_param("isdss", $order_id, $method, $total_server, $card_last4, $card_brand);
            if (!$stmtPay->execute()) throw new Exception("Insert payment failed: " . $stmtPay->error);
            $stmtPay->close();

            // 5) Clear cart
            if ($user_id) {
                $del = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
                $del->bind_param("i", $user_id);
                $del->execute();
                $del->close();
            } else {
                unset($_SESSION['cart']);
            }

            $conn->commit();
            header("Location: order_success.php?order_id=" . $order_id);
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = "Order processing failed: " . $e->getMessage();
        }
    }
}

/* ------------------ HTML + Frontend (your original design kept) ------------------ */

// -------------------------- END BACKEND --------------------------
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patek Philippe - Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* (Your unchanged CSS from original design) */
        /* ... copy your full CSS exactly as before ... */
        /* For brevity, paste your CSS here (same as in your original file). */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body { background-color: #f8f9fa; color: #333; line-height: 1.6; }
        .container { max-width: 1200px; margin: 20px auto 10px auto; padding: 0 20px; }
        .header {
            background-color: #1a1a1a;
            color: white;
            padding: 1rem 2rem;
            position: fixed;
            
            top: 0;
            width: 100%;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: 1px;
            color: #c0a062;
        }
        .nav-links {
            display: flex;
            gap: 2rem;
        }
        .nav-links a {
            color: #e0e0e0;
            text-decoration: none;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            transition: color 0.3s;
        }
        .nav-links a:hover {
            color: #c0a062;
        }
        .checkout-section { padding:40px 0; }
        .checkout-title { text-align:center; margin-bottom:40px; font-size:32px; font-weight:300; color:#222; }
        .progress-steps { display:flex; justify-content:center; align-items:center; margin-bottom:40px; }
        .step { display:flex; align-items:center; }
        .step-number { width:35px; height:35px; border-radius:50%; background:#e9ecef; color:#6c757d; display:flex; justify-content:center; align-items:center; font-weight:600; margin-right:10px; }
        .step.active .step-number { background:#000; color:#fff; }
        .step-name{ font-size:14px; color:#6c757d; }
        .step.active .step-name { color:#000; }
        .step-divider { width:60px; height:1px; background:#dee2e6; margin:0 15px; }
        .checkout-content { display:grid; grid-template-columns:2fr 1fr; gap:30px; }
        @media (max-width:992px) { .checkout-content{ grid-template-columns:1fr; } }
        .card { background:#fff; border-radius:8px; box-shadow:0 2px 20px rgba(0,0,0,.08); overflow:hidden; }
        .card-header { background:#f8f9fa; padding:20px; border-bottom:1px solid #e9ecef; }
        .card-title { font-size:20px; font-weight:500; color:#222; }
        .card-body { padding:25px; }
        .form-group { margin-bottom:20px; }
        .form-label { display:block; margin-bottom:8px; font-weight:500; color:#444; }
        .form-control { width:100%; padding:12px 15px; border:1px solid #ced4da; border-radius:4px; font-size:16px; transition:border-color .3s; }
        .form-control:focus { outline:none; border-color:#000; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:15px; }
        @media (max-width:576px) { .form-row { grid-template-columns:1fr; } }
        .radio-group { margin-top:10px; }
        .radio-option { display:flex; align-items:center; margin-bottom:10px; }
        .radio-option input { margin-right:10px; }
        .card-footer { padding:20px; border-top:1px solid #e9ecef; display:flex; justify-content:space-between; }
        .btn { padding:12px 25px; border:none; border-radius:4px; font-size:16px; cursor:pointer; transition:background-color .3s; }
        .btn-outline { background:transparent; border:1px solid #ced4da; }
        .btn-outline:hover { background:#f8f9fa; }
        .btn-primary { background:#000; color:#fff; }
        .btn-primary:hover { background:#333; }
        .order-summary { position:sticky; top:100px; }
        .product-item { display:flex; margin-bottom:20px; }
        .product-image { width:80px; height:80px; object-fit:cover; border-radius:6px; margin-right:15px; }
        .product-details h4 { font-size:16px; margin-bottom:5px; }
        .product-details p { color:#6c757d; font-size:14px; margin-bottom:5px; }
        .product-price { font-size:18px; font-weight:600; color:#222; }
        .summary-divider { height:1px; background:#e9ecef; margin:20px 0; }
        .summary-row { display:flex; justify-content:space-between; margin-bottom:10px; }
        .summary-total { font-size:18px; font-weight:600; padding-top:15px; border-top:1px solid #e9ecef; }
        .trust-card { margin-top:30px; }
        .trust-item { display:flex; align-items:center; margin-bottom:15px; }
        .trust-icon { width:30px; height:30px; background:#e8f5e9; border-radius:50%; display:flex; justify-content:center; align-items:center; margin-right:15px; color:#4caf50; }
        .footer {
            background-color: #0a0a0a;
            color: #e0e0e0;
            padding: 3rem 2rem;
            margin-top: 80px;
        }
        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }
        .footer-column h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            color: #c0a062;
        }
        .footer-column ul {
            list-style: none;
            padding: 0;
        }
        .footer-column ul li {
            margin-bottom: 0.8rem;
        }
        .footer-column ul li a {
            color: #e0e0e0;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }
        .footer-column ul li a:hover {
            color: #c0a062;
        }
        .footer-bottom {
            text-align: center;
            padding-top: 3rem;
            margin-top: 3rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        .footer-bottom p {
            font-size: 0.9rem;
        }
        .step-content { display:none; }
        .step-content.active { display:block; }
    </style>
</head>
<body>
    <header class="header">
      <div class="nav-container">
          <div class="logo">PATEK PHILIPPE</div>
          <nav class="nav-links">
              <a href="home.php">Home</a>
              <a href="shop.php">Shop</a>
              <a href="collection.php">Collections</a>
              <a href="about.php">About</a>
              <a href="contect.php">Contect Us</a>
              <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i>Cart</a>
              <?php if(isset($_SESSION['id'])): ?>
                  <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i>Cart</a>
                  <a href="dashboard.php"><i class="fas fa-user-circle"></i> Dashboard</a>
                  <a href="orders.php"><i class="fas fa-clipboard-list"></i> Orders</a>
              <?php else: ?>
                  <div class="relative group">
                      <a href="#"><i class="fas fa-user-circle"></i> Account</a>
                      <div class="absolute hidden group-hover:block  shadow-lg rounded-md p-2 z-10">
                          <a href="index.php" class="block px-4 py-2 hover:bg-gray-100">Login/Register</a>
                      </div>
                  </div>
              <?php endif; ?>
          </nav>
      </div>
  </header>


    <section class="checkout-section">
        <div class="container">
            <h1 class="checkout-title">Checkout</h1>

            <?php if (!empty($errors)): ?>
                <div style="background:#ffe6e6;border:1px solid #ffb3b3;padding:12px;margin-bottom:20px;border-radius:6px;">
                    <strong>Please fix the following:</strong>
                    <ul>
                        <?php foreach ($errors as $er): ?>
                            <li><?= htmlspecialchars($er) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Progress Steps -->
            <div class="progress-steps">
                <div class="step active">
                    <div class="step-number">1</div>
                    <div class="step-name">Information</div>
                </div>
                <div class="step-divider"></div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-name">Shipping</div>
                </div>
                <div class="step-divider"></div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-name">Payment</div>
                </div>
            </div>

            <!-- Checkout Content -->
            <div class="checkout-content">
                <!-- Left Column - Form -->
                <div class="left-column">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title" id="form-title">Customer Information</h2>
                        </div>
                        <div class="card-body">
                            <!-- Step 1: Customer Information -->
                            <form id="checkout-form" method="POST" action="">
                                <div class="step-content active" id="step-1">
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label class="form-label" for="firstName">First Name</label>
                                            <input type="text" class="form-control" id="firstName" name="firstName" required value="<?= htmlspecialchars($_POST['firstName'] ?? '') ?>">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" for="lastName">Last Name</label>
                                            <input type="text" class="form-control" id="lastName" name="lastName" required value="<?= htmlspecialchars($_POST['lastName'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="email">Email Address</label>
                                        <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="phone">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                                    </div>
                                </div>

                                <!-- Step 2: Shipping Details -->
                                <div class="step-content" id="step-2">
                                    <div class="form-group">
                                        <label class="form-label" for="address">Street Address</label>
                                        <input type="text" class="form-control" id="address" name="address" required value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label class="form-label" for="city">City</label>
                                            <input type="text" class="form-control" id="city" name="city" required value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" for="country">Country</label>
                                            <select class="form-control" id="country" name="country" required>
                                                <option value="">Select state</option>
                                                <?php
                                                $states = ["Andhra Pradesh","Arunachal Pradesh","Assam","Bihar","Chhattisgarh","Goa","Gujarat","Haryana","Himachal Pradesh","Jharkhand","Karnataka","Kerala","Madhya Pradesh","Maharashtra","Manipur","Meghalaya","Mizoram","Nagaland","Odisha","Punjab","Rajasthan","Sikkim","Tamil Nadu","Telangana","Tripura","Uttar Pradesh","Uttarakhand","West Bengal","Andaman and Nicobar Islands","Chandigarh","Dadra and Nagar Haveli and Daman and Diu","Delhi","Jammu and Kashmir","Ladakh","Lakshadweep","Puducherry"];
                                                foreach ($states as $s) {
                                                    $sel = (isset($_POST['country']) && $_POST['country'] === $s) ? 'selected' : '';
                                                    echo "<option value=\"" . htmlspecialchars($s) . "\" $sel>" . htmlspecialchars($s) . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" for="postalCode">Postal Code</label>
                                            <input type="text" class="form-control" id="postalCode" name="postalCode" required value="<?= htmlspecialchars($_POST['postalCode'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Shipping Method</label>
                                        <div class="radio-group">
                                            <?php $sm = $_POST['shipping'] ?? 'standard'; ?>
                                            <div class="radio-option">
                                                <input type="radio" id="standard" name="shipping" value="standard" <?= $sm==='standard' ? 'checked' : '' ?>>
                                                <label for="standard">Standard Shipping (5-7 business days) - $50</label>
                                            </div>
                                            <div class="radio-option">
                                                <input type="radio" id="express" name="shipping" value="express" <?= $sm==='express' ? 'checked' : '' ?>>
                                                <label for="express">Express Shipping (2-3 business days) - $120</label>
                                            </div>
                                            <div class="radio-option">
                                                <input type="radio" id="overnight" name="shipping" value="overnight" <?= $sm==='overnight' ? 'checked' : '' ?>>
                                                <label for="overnight">Overnight Shipping - $250</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 3: Payment Method -->
                                <div class="step-content" id="step-3">
                                    <div class="form-group">
                                        <label class="form-label" for="cardNumber">Card Number</label>
                                        <input type="text" class="form-control" id="cardNumber" name="cardNumber" placeholder="1234 5678 9012 3456" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="cardName">Name on Card</label>
                                        <input type="text" class="form-control" id="cardName" name="cardName" required>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label class="form-label" for="expiry">Expiry Date</label>
                                            <input type="text" class="form-control" id="expiry" name="expiry" placeholder="MM/YY" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" for="cvv">CVV</label>
                                            <input type="text" class="form-control" id="cvv" name="cvv" placeholder="123" required>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" name="action" value="place_order">
                            </form>
                        </div>
                        <div class="card-footer">
                            <button type="button" class="btn btn-outline" id="back-btn" style="visibility: hidden;">Back</button>
                            <button type="button" class="btn btn-primary" id="next-btn">Continue</button>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Order Summary -->
                <div class="right-column">
                    <div class="card order-summary">
                        <div class="card-header">
                            <h2 class="card-title">Order Summary</h2>
                        </div>
                        <div class="card-body">
                            <?php if (empty($cart_items)): ?>
                                <p>Your cart is empty.</p>
                            <?php else: ?>
                                <?php foreach ($cart_items as $it): ?>
                                    <div class="product-item">
                                        <?php
                                        $img = htmlspecialchars($it['image'] ?? 'admin/default.png');
                                        $img_url = $img;
                                        ?>
                                        <img src="/admin/<?= $img_url ?>" alt="<?= htmlspecialchars($it['name']) ?>" class="product-image">
                                        <div class="product-details">
                                            <h4><?= htmlspecialchars($it['name']) ?></h4>
                                            <p>Qty: <?= (int)$it['quantity'] ?></p>
                                            <div class="product-price">$<?= number_format($it['price'], 2) ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                                <div class="summary-divider"></div>
                                <div class="summary-row"><span>Subtotal</span><span>$<?= number_format($subtotal, 2) ?></span></div>
                                <div class="summary-row"><span>Shipping</span><span>$<?= number_format($shipping_cost, 2) ?></span></div>
                                <div class="summary-row"><span>Tax</span><span>$<?= number_format($tax, 2) ?></span></div>
                                <div class="summary-divider"></div>
                                <div class="summary-row summary-total"><span>Total</span><span>$<?= number_format($total, 2) ?></span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card trust-card">
                        <div class="card-header">
                            <h2 class="card-title">Security & Trust</h2>
                        </div>
                        <div class="card-body">
                            <div class="trust-item">
                                <div class="trust-icon">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <span>SSL Secure Encryption</span>
                            </div>
                            <div class="trust-item">
                                <div class="trust-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <span>Authenticity Guaranteed</span>
                            </div>
                            <div class="trust-item">
                                <div class="trust-icon">
                                    <i class="fas fa-certificate"></i>
                                </div>
                                <span>Official Patek Philippe Warranty</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
<footer class="footer">
    <div class="footer-container">
        <div class="footer-column">
            <h3>Collections</h3>
            <ul>
                <li><a href="#">Nautilus</a></li>
                <li><a href="#">Aquanaut</a></li>
                <li><a href="#">Calatrava</a></li>
                <li><a href="#">Grand Complications</a></li>
                <li><a href="#">Complications</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h3>Company</h3>
            <ul>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Heritage</a></li>
                <li><a href="#">Manufacture</a></li>
                <li><a href="#">News & Events</a></li>
                <li><a href="#">Careers</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h3>Services</h3>
            <ul>
                <li><a href="#">After-Sales Service</a></li>
                <li><a href="#">Watchmaking Care</a></li>
                <li><a href="#">Authentication</a></li>
                <li><a href="#">Extract from the Archives</a></li>
                <li><a href="#">Insurance Valuation</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h3>Contact</h3>
            <ul>
                <li><a href="#">Boutiques</a></li>
                <li><a href="#">Customer Service</a></li>
                <li><a href="#">Press</a></li>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms & Conditions</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2024 Patek Philippe Geneva. All rights reserved.</p>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentStep = 1;
    const totalSteps = 3;
    const form = document.getElementById('checkout-form');
    const formTitle = document.getElementById('form-title');
    const nextBtn = document.getElementById('next-btn');
    const backBtn = document.getElementById('back-btn');
    const stepElements = document.querySelectorAll('.step');
    const stepContents = document.querySelectorAll('.step-content');

    function updateUI() {
        stepElements.forEach((step, index) => {
            step.classList.toggle('active', index + 1 <= currentStep);
        });
        stepContents.forEach((content, index) => {
            content.classList.toggle('active', index + 1 === currentStep);
        });
        if (currentStep === 1) {
            formTitle.textContent = 'Customer Information';
            backBtn.style.visibility = 'hidden';
            nextBtn.textContent = 'Continue';
        } else if (currentStep === 2) {
            formTitle.textContent = 'Shipping Details';
            backBtn.style.visibility = 'visible';
            nextBtn.textContent = 'Continue';
        } else if (currentStep === 3) {
            formTitle.textContent = 'Payment Method';
            backBtn.style.visibility = 'visible';
            nextBtn.textContent = 'Complete Purchase';
        }
    }

    function validateStep(stepNumber) {
        const step = document.getElementById(`step-${stepNumber}`);
        const inputs = step.querySelectorAll('input, select, textarea');
        for (let input of inputs) {
            if (!input.checkValidity()) {
                input.reportValidity();
                input.focus();
                return false;
            }
        }
        return true;
    }

    nextBtn.addEventListener('click', function() {
        if (validateStep(currentStep)) {
            if (currentStep < totalSteps) {
                currentStep++;
                updateUI();
            } else {
                if (validateStep(currentStep)) {
                    // final submit: set hidden action and submit
                    const actionInput = document.querySelector('input[name="action"]');
                    if (actionInput) actionInput.value = 'place_order';
                    form.submit();
                }
            }
        }
    });

    backBtn.addEventListener('click', function() {
        if (currentStep > 1) {
            currentStep--;
            updateUI();
        }
    });

    updateUI();
});
</script>
</body>
</html>
