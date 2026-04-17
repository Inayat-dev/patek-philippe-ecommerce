<?php
// order_success.php
session_start();

// DB config — update if different from checkout.php
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'patek_philippe';

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

// Get order_id from query
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
if ($order_id <= 0) {
    http_response_code(400);
    echo "Invalid order ID.";
    exit;
}

// Load order
$order_stmt = $conn->prepare("
    SELECT o.*, a.first_name, a.last_name, a.email AS addr_email, a.phone AS addr_phone, a.address_line, a.city, a.state, a.postal_code, a.country
    FROM orders o
    JOIN addresses a ON o.address_id = a.id
    WHERE o.id = ?
    LIMIT 1
");
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_res = $order_stmt->get_result();
if ($order_res->num_rows === 0) {
    http_response_code(404);
    echo "Order not found.";
    exit;
}
$order = $order_res->fetch_assoc();
$order_stmt->close();

// Load order items
$items_stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_res = $items_stmt->get_result();
$order_items = $items_res->fetch_all(MYSQLI_ASSOC);
$items_stmt->close();

// Load payment (if exists)
$pay_stmt = $conn->prepare("SELECT * FROM payments WHERE order_id = ? ORDER BY id DESC LIMIT 1");
$pay_stmt->bind_param("i", $order_id);
$pay_stmt->execute();
$pay_res = $pay_stmt->get_result();
$payment = $pay_res->fetch_assoc() ?: null;
$pay_stmt->close();

function h($s){ return htmlspecialchars($s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Order Confirmation — #<?= h($order['id']) ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Keep styles simple and consistent with checkout */
    body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background:#f8f9fa; color:#222; margin:0; padding:30px 10px; }
    .container { max-width: 1100px; margin: 0 auto; }
    .card { background:#fff; border-radius:8px; box-shadow:0 6px 30px rgba(0,0,0,0.06); padding:24px; margin-bottom:20px; }
    h1 { margin:0 0 8px 0; font-weight:400; }
    .muted { color:#666; }
    .grid { display:grid; grid-template-columns: 2fr 1fr; gap:20px; }
    @media (max-width: 900px) { .grid { grid-template-columns: 1fr; } }
    .order-meta { display:flex; gap:20px; flex-wrap:wrap; margin-top:12px; }
    .meta-item { background:#f6f6f6; padding:10px 12px; border-radius:6px; font-size:14px; }
    .items { margin-top:12px; }
    .item { display:flex; gap:12px; align-items:center; padding:12px 0; border-bottom:1px solid #eee; }
    .item img { width:72px; height:72px; object-fit:cover; border-radius:6px; background:#fafafa; }
    .item .title { font-weight:600; }
    .totals { margin-top:14px; }
    .totals .row { display:flex; justify-content:space-between; padding:6px 0; border-top:1px dashed #eee; }
    .totals .row:first-child { border-top: none; }
    .totals .total { font-size:18px; font-weight:700; padding-top:8px; border-top:1px solid #eee; }
    .btn { display:inline-block; padding:10px 16px; border-radius:6px; text-decoration:none; }
    .btn-primary { background:#000; color:#fff; }
    .small { font-size:13px; color:#666; }
    .address { line-height:1.4; }
    .success { display:flex; gap:12px; align-items:center; margin-bottom:14px; }
    .success .icon { width:44px; height:44px; border-radius:50%; background:#eaf9ee; color:#1b8a3e; display:flex; align-items:center; justify-content:center; font-size:18px; }
</style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="success">
            <div class="icon"><i class="fa-solid fa-check"></i></div>
            <div>
                <h1>Thank you — your order is confirmed</h1>
                <div class="muted">We've received your order and sent a confirmation email to <strong><?= h($order['addr_email'] ?? $order['email'] ?? '') ?></strong> (if provided).</div>
            </div>
        </div>

        <div class="order-meta">
            <div class="meta-item">Order #: <strong><?= h($order['id']) ?></strong></div>
            <div class="meta-item">Status: <strong><?= h(ucfirst($order['status'])) ?></strong></div>
            <div class="meta-item">Placed: <strong><?= h($order['created_at']) ?></strong></div>
            <div class="meta-item">Payment: <strong><?= h($payment['status'] ?? 'N/A') ?></strong></div>
            <div class="meta-item">Payment method: <strong><?= h($payment['method'] ?? 'N/A') ?></strong></div>
        </div>

        <div style="margin-top:16px;">
            <a class="btn btn-primary" href="shop.php">Continue shopping</a>
            <a class="btn" href="orders.php" style="margin-left:8px">View my orders</a>
        </div>
    </div>

    <div class="grid">
        <div>
            <div class="card">
                <h3 style="margin-bottom:8px;">Shipping Address</h3>
                <div class="address">
                    <div><strong><?= h($order['first_name'] . ' ' . $order['last_name']) ?></strong></div>
                    <div><?= nl2br(h($order['address_line'])) ?></div>
                    <div><?= h($order['city']) ?>, <?= h($order['state']) ?> <?= h($order['postal_code']) ?></div>
                    <div><?= h($order['country']) ?></div>
                    <div class="small" style="margin-top:6px;">Email: <?= h($order['addr_email']) ?> &nbsp; | &nbsp; Phone: <?= h($order['addr_phone']) ?></div>
                </div>

                <hr style="margin:16px 0">

                <h3 style="margin-bottom:8px;">Order items</h3>
                <div class="items">
                    <?php if (empty($order_items)): ?>
                        <p>No items found for this order.</p>
                    <?php else: ?>
                        <?php foreach ($order_items as $it): ?>
                            <div class="item">
                                <?php
                                // Attempt to show product image if available (order_items doesn't store image).
                                // If products table exists and product_id set, try fetch image url (non-critical).
                                $imgUrl = '';
                                if (!empty($it['product_id'])) {
                                    $pstmt = $conn->prepare("SELECT image FROM products WHERE P_id = ? LIMIT 1");
                                    if ($pstmt) {
                                        $pstmt->bind_param("i", $it['product_id']);
                                        $pstmt->execute();
                                        $pres = $pstmt->get_result();
                                        if ($pres && $pres->num_rows) {
                                            $prow = $pres->fetch_assoc();
                                            $imgUrl = $prow['image'];
                                        }
                                        $pstmt->close();
                                    }
                                }
                                // fallback thumbnail
                                $thumb = $imgUrl ?: 'admin/default.png';
                                ?>
                                <img src="/admin/<?= h($thumb) ?>" alt="<?= h($it['product_name']) ?>">
                                <div style="flex:1">
                                    <div class="title"><?= h($it['product_name']) ?></div>
                                    <div class="small">Unit price: $<?= number_format($it['unit_price'],2) ?> &nbsp; | &nbsp; Qty: <?= (int)$it['quantity'] ?></div>
                                </div>
                                <div style="min-width:120px;text-align:right">
                                    <div style="font-weight:700">$<?= number_format($it['subtotal'], 2) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card" style="margin-top:12px;">
                <h3 style="margin-bottom:8px;">Payment details</h3>
                <?php if ($payment): ?>
                    <div class="small">Method: <strong><?= h($payment['method']) ?></strong></div>
                    <div class="small">Amount: <strong>$<?= number_format($payment['amount'], 2) ?></strong></div>
                    <div class="small">Status: <strong><?= h($payment['status']) ?></strong></div>
                    <?php if (!empty($payment['card_last4'])): ?>
                        <div class="small">Card ending: <strong><?= h($payment['card_last4']) ?></strong></div>
                    <?php endif; ?>
                    <?php if (!empty($payment['provider_txn_id'])): ?>
                        <div class="small">Provider txn: <?= h($payment['provider_txn_id']) ?></div>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="small">Payment information not available.</p>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <div class="card">
                <h3 style="margin-bottom:8px;">Order summary</h3>
                <div style="display:flex; justify-content:space-between; margin-bottom:6px;"><div>Subtotal</div><div>$<?= number_format($order['subtotal'], 2) ?></div></div>
                <div style="display:flex; justify-content:space-between; margin-bottom:6px;"><div>Shipping (<?= h($order['shipping_method']) ?>)</div><div>$<?= number_format($order['shipping_cost'], 2) ?></div></div>
                <div style="display:flex; justify-content:space-between; margin-bottom:6px;"><div>Tax</div><div>$<?= number_format($order['tax'], 2) ?></div></div>
                <div class="summary-divider" style="height:1px;background:#eee;margin:12px 0"></div>
                <div class="totals">
                    <div class="row total"><div>Total</div><div>$<?= number_format($order['total'], 2) ?></div></div>
                </div>
                <div style="margin-top:12px;">
                    <a class="btn" href="invoice.php?order_id=<?= h($order['id']) ?>" style="margin-right:8px;">Download Invoice</a>
                    <a class="btn" href="contact.php">Contact Support</a>
                </div>
            </div>

            <div class="card" style="margin-top:12px;">
                <h3 style="margin-bottom:8px;">Need help?</h3>
                <p class="small">If you have questions about your order, contact our support with your order number <strong>#<?= h($order['id']) ?></strong>.</p>
                <p class="small"><a href="contact.php">Contact support</a> • <a href="orders.php">View orders</a></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
