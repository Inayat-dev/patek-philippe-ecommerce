<?php
// invoice.php
session_start();

// --- DB config (change to match your environment) ---
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'patek_philippe';

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

function h($s) {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// get and validate order_id
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
if ($order_id <= 0) {
    http_response_code(400);
    echo "Invalid order id.";
    exit;
}

// fetch order + address
$orderSql = "
    SELECT o.*, 
           a.first_name, a.last_name, a.email AS addr_email, a.phone AS addr_phone, a.address_line, a.city, a.state, a.postal_code, a.country
    FROM orders o
    JOIN addresses a ON o.address_id = a.id
    WHERE o.id = ?
    LIMIT 1
";
$stmt = $conn->prepare($orderSql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $order_id);
$stmt->execute();
$orderRes = $stmt->get_result();
if ($orderRes->num_rows === 0) {
    http_response_code(404);
    echo "Order not found.";
    exit;
}
$order = $orderRes->fetch_assoc();
$stmt->close();

// fetch items
$items = [];
$stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $order_id);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()) {
    $items[] = $r;
}
$stmt->close();

// fetch payment (if any)
$payment = null;
$stmt = $conn->prepare("SELECT * FROM payments WHERE order_id = ? ORDER BY id DESC LIMIT 1");
if ($stmt) {
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $pres = $stmt->get_result();
    $payment = $pres->fetch_assoc() ?: null;
    $stmt->close();
}

// currency format helper
function money($n) {
    return number_format((float)$n, 2);
}

// invoice number (you may want to change format)
$invoice_no = sprintf('INV-%06d', $order['id']);
$issued_at = date('F j, Y', strtotime($order['created_at'] ?? date('Y-m-d')));

// optional: company info - change as needed
$company = [
    'name' => 'PATEK PHILIPPE',
    'address' => 'Geneva, Switzerland',
    'phone' => '+41 22 000 0000',
    'email' => 'support@patekphilippe.example'
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Invoice <?= h($invoice_no) ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    :root { --accent:#000; --muted:#666; --bg:#f8f9fa; }
    body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background:var(--bg); color:#222; margin:0; padding:24px; }
    .container { max-width:900px; margin:0 auto; }
    .card { background:#fff; border-radius:8px; box-shadow:0 8px 30px rgba(0,0,0,0.06); padding:24px; }
    .top { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; }
    .brand { font-weight:700; font-size:20px; letter-spacing:1px; color:var(--accent); }
    .meta { text-align:right; color:var(--muted); }
    .meta div { margin-bottom:6px; }
    .section { margin-top:18px; display:flex; gap:20px; }
    .address-box { flex:1; background:#fafafa; padding:12px; border-radius:6px; border:1px solid #f0f0f0; }
    .items { margin-top:18px; width:100%; overflow:auto; }
    table { width:100%; border-collapse:collapse; }
    th, td { padding:12px 10px; text-align:left; border-bottom:1px solid #eee; }
    th { background:transparent; color:var(--muted); font-weight:600; font-size:13px; }
    tfoot td { border-top:2px solid #eee; font-weight:700; }
    .text-right { text-align:right; }
    .small { font-size:13px; color:var(--muted); }
    .print-actions { margin-top:18px; display:flex; gap:10px; }
    .btn { display:inline-block; padding:10px 14px; border-radius:6px; text-decoration:none; color:#fff; background:var(--accent); }
    .btn-light { background:#f1f1f1; color:#222; border:1px solid #ddd; }
    @media print {
        body { background: #fff; }
        .print-actions { display:none; }
        .card { box-shadow:none; border-radius:0; padding:0; }
    }
</style>
</head>
<body>
<div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <a href="shop.php" class="small" style="text-decoration:none;color:var(--muted);"><i class="fa fa-chevron-left"></i> Continue shopping</a>
        <div class="print-actions">
            <button onclick="window.print()" class="btn"><i class="fa fa-print"></i> Print / Save as PDF</button>
            <a href="order_success.php?order_id=<?= h($order_id) ?>" class="btn btn-light">Order details</a>
        </div>
    </div>

    <div class="card">
        <div class="top">
            <div>
                <div class="brand"><?= h($company['name']) ?></div>
                <div class="small" style="margin-top:6px;"><?= h($company['address']) ?> <br> Phone: <?= h($company['phone']) ?> • Email: <?= h($company['email']) ?></div>
            </div>
            <div class="meta">
                <div><strong>Invoice:</strong> <?= h($invoice_no) ?></div>
                <div><strong>Order #:</strong> <?= h($order['id']) ?></div>
                <div><strong>Issued:</strong> <?= h($issued_at) ?></div>
                <div><strong>Status:</strong> <?= h(ucfirst($order['status'])) ?></div>
            </div>
        </div>

        <div class="section" style="margin-top:18px;">
            <div class="address-box">
                <div style="font-weight:600;margin-bottom:6px;">BILL TO</div>
                <div class="small"><?= h($order['first_name'] . ' ' . $order['last_name']) ?></div>
                <div class="small"><?= nl2br(h($order['address_line'])) ?></div>
                <div class="small"><?= h($order['city']) ?>, <?= h($order['state']) ?> <?= h($order['postal_code']) ?></div>
                <div class="small"><?= h($order['country']) ?></div>
                <div class="small" style="margin-top:8px;">Email: <?= h($order['addr_email']) ?> • Phone: <?= h($order['addr_phone']) ?></div>
            </div>

            <div class="address-box" style="min-width:220px;">
                <div style="font-weight:600;margin-bottom:6px;">Payment</div>
                <?php if ($payment): ?>
                    <div class="small">Method: <?= h($payment['method']) ?></div>
                    <div class="small">Status: <?= h($payment['status']) ?></div>
                    <?php if (!empty($payment['card_last4'])): ?>
                        <div class="small">Card: **** **** **** <?= h($payment['card_last4']) ?></div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="small">Method: N/A</div>
                <?php endif; ?>

                <div style="height:12px;"></div>
                <div style="font-weight:600;margin-bottom:6px;">Shipping</div>
                <div class="small"><?= h($order['shipping_method']) ?></div>
            </div>
        </div>

        <div class="items">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-right">Unit Price</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $it): ?>
                        <tr>
                            <td style="vertical-align:middle;">
                                <div style="font-weight:600;"><?= h($it['product_name']) ?></div>
                                <div class="small"><?= $it['product_id'] ? 'Product ID: '.h($it['product_id']) : '' ?></div>
                            </td>
                            <td class="text-right">$<?= money($it['unit_price']) ?></td>
                            <td class="text-right"><?= (int)$it['quantity'] ?></td>
                            <td class="text-right">$<?= money($it['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="3" class="text-right small">Subtotal</td>
                        <td class="text-right">$<?= money($order['subtotal']) ?></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-right small">Shipping</td>
                        <td class="text-right">$<?= money($order['shipping_cost']) ?></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-right small">Tax</td>
                        <td class="text-right">$<?= money($order['tax']) ?></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-right" style="font-weight:700;">Total</td>
                        <td class="text-right" style="font-weight:700;">$<?= money($order['total']) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div style="margin-top:18px; display:flex; justify-content:space-between; align-items:center;">
            <div class="small">Thank you for your purchase. If you have any questions, please contact <?= h($company['email']) ?>.</div>
            
        </div>
    </div>
</div>
</body>
</html>
