<?php
// my_orders.php - user-facing orders list + detail view
session_start();

// Require login
if (empty($_SESSION['id'])) {
    // redirect to login
    header("Location: index.php");
    exit;
}

$user_id = intval($_SESSION['id']);

// DB config - adjust as needed
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'patek_philippe';

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

function h($s){ return htmlspecialchars($s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }

// Create a simple CSRF token for cancel action
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16));
}
$token = $_SESSION['token'];

/* ---------- Handle Cancel Order (POST) ---------- */
$messages = [];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel_order') {
    $post_token = $_POST['token'] ?? '';
    $order_to_cancel = intval($_POST['order_id'] ?? 0);

    if (!hash_equals($_SESSION['token'], $post_token)) {
        $errors[] = "Invalid request (security token).";
    } elseif ($order_to_cancel <= 0) {
        $errors[] = "Invalid order selected.";
    } else {
        // Verify order belongs to user and status is pending
        $stmt = $conn->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ? LIMIT 1");
        $stmt->bind_param("ii", $order_to_cancel, $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 0) {
            $errors[] = "Order not found or you don't have permission.";
        } else {
            $row = $res->fetch_assoc();
            if ($row['status'] !== 'pending') {
                $errors[] = "Only pending orders can be cancelled.";
            } else {
                $upd = $conn->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND user_id = ?");
                $upd->bind_param("ii", $order_to_cancel, $user_id);
                if ($upd->execute()) {
                    $messages[] = "Order #{$order_to_cancel} has been cancelled.";
                } else {
                    $errors[] = "Failed to cancel order: " . $upd->error;
                }
                $upd->close();
            }
        }
        $stmt->close();
    }
}

/* ---------- Pagination & fetch user's orders ---------- */
$perPage = 12;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

// total count
$stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM orders WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$total_count = (int)($res->fetch_assoc()['cnt'] ?? 0);
$stmt->close();

$total_pages = max(1, ceil($total_count / $perPage));

// fetch page
$stmt = $conn->prepare("
    SELECT o.*, a.first_name, a.last_name
    FROM orders o
    LEFT JOIN addresses a ON o.address_id = a.id
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
    LIMIT ? OFFSET ?
");
$stmt->bind_param("iii", $user_id, $perPage, $offset);
$stmt->execute();
$orders_res = $stmt->get_result();
$orders = $orders_res->fetch_all(MYSQLI_ASSOC);
$stmt->close();

/* ---------- If viewing a specific order ---------- */
$view_order = null;
$view_items = [];
$view_payment = null;
if (isset($_GET['view']) && intval($_GET['view']) > 0) {
    $view_id = intval($_GET['view']);

    // Ensure order belongs to user
    $stmt = $conn->prepare("
        SELECT o.*, a.first_name, a.last_name, a.email as addr_email, a.phone as addr_phone, a.address_line, a.city, a.state, a.postal_code, a.country
        FROM orders o
        JOIN addresses a ON o.address_id = a.id
        WHERE o.id = ? AND o.user_id = ? LIMIT 1
    ");
    $stmt->bind_param("ii", $view_id, $user_id);
    $stmt->execute();
    $r = $stmt->get_result();
    if ($r->num_rows) {
        $view_order = $r->fetch_assoc();

        // items
        $itst = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $itst->bind_param("i", $view_id);
        $itst->execute();
        $itemsR = $itst->get_result();
        $view_items = $itemsR->fetch_all(MYSQLI_ASSOC);
        $itst->close();

        // payment
        $pt = $conn->prepare("SELECT * FROM payments WHERE order_id = ? ORDER BY id DESC LIMIT 1");
        $pt->bind_param("i", $view_id);
        $pt->execute();
        $pRes = $pt->get_result();
        $view_payment = $pRes->fetch_assoc() ?: null;
        $pt->close();
    }
    $stmt->close();
}

// helper format
function money($n){ return number_format((float)$n, 2); }

?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Orders</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background:#f8f9fa; color:#222; margin:0; padding:20px; }
    .container { max-width:1100px; margin:0 auto; }
    .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
    h1 { margin:0; font-weight:400; }
    .card { background:#fff; border-radius:8px; box-shadow:0 6px 20px rgba(0,0,0,0.05); padding:16px; margin-bottom:16px; }
    .muted { color:#666; font-size:14px; }
    table { width:100%; border-collapse:collapse; margin-top:10px; }
    th, td { padding:12px 10px; border-bottom:1px solid #f0f0f0; text-align:left; vertical-align:middle; }
    th { color:#666; font-weight:600; font-size:13px; }
    .status { padding:6px 8px; border-radius:6px; color:#fff; font-weight:600; font-size:13px; display:inline-block; }
    .status.pending { background:#f0ad4e; }
    .status.processing { background:#17a2b8; }
    .status.completed { background:#28a745; }
    .status.cancelled { background:#dc3545; }
    .btn { display:inline-block; padding:8px 12px; border-radius:6px; text-decoration:none; color:#fff; background:#000; }
    .btn-muted { background:#f1f1f1; color:#222; border:1px solid #e0e0e0; }
    .small { font-size:13px; color:#666; }
    .details-grid { display:grid; grid-template-columns:2fr 1fr; gap:16px; }
    .item-row { display:flex; gap:12px; align-items:center; padding:8px 0; border-bottom:1px solid #f3f3f3; }
    .item-row img { width:100px; height:100px; object-fit:cover; border-radius:6px; }
    .actions { display:flex; gap:8px; flex-wrap:wrap; align-items:center;}
    .pager { display:flex; gap:8px; align-items:center; margin-top:12px; }
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>My Orders</h1>
        <div>
            <a href="shop.php" class="btn btn-muted"><i class="fa fa-store"></i> Continue shopping</a>
        </div>
    </div>

    <?php if (!empty($messages)): ?>
        <div class="card" style="border-left:4px solid #28a745;">
            <?php foreach ($messages as $m): ?><div><?= h($m) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
        <div class="card" style="border-left:4px solid #dc3545;">
            <?php foreach ($errors as $e): ?><div><?= h($e) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="small muted">Showing <?= count($orders) ?> of <?= $total_count ?> orders</div>

        <?php if (empty($orders)): ?>
            <div style="padding:18px 0;">You haven't placed any orders yet. <a href="shop.php">Start shopping</a>.</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Placed</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th style="width:220px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><strong>#<?= h($o['id']) ?></strong><div class="small"><?= h($o['first_name'] . ' ' . $o['last_name']) ?></div></td>
                            <td><?= h($o['created_at']) ?></td>
                            <td>$<?= money($o['total']) ?></td>
                            <td><span class="status <?= h($o['status']) ?>"><?= ucfirst(h($o['status'])) ?></span></td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-muted" href="orders.php?view=<?= (int)$o['id'] ?>">View</a>
                                    <a class="btn" href="invoice.php?order_id=<?= (int)$o['id'] ?>" target="_blank">Invoice</a>
                                    <?php if ($o['status'] === 'pending'): ?>
                                        <form method="post" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to cancel order #<?= (int)$o['id'] ?>?');">
                                            <input type="hidden" name="action" value="cancel_order">
                                            <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                                            <input type="hidden" name="token" value="<?= h($token) ?>">
                                            <button type="submit" class="btn btn-muted">Cancel</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="pager">
                <?php if ($page > 1): ?>
                    <a class="btn btn-muted" href="?page=<?= $page - 1 ?>">&laquo; Prev</a>
                <?php endif; ?>
                <div class="small muted">Page <?= $page ?> / <?= $total_pages ?></div>
                <?php if ($page < $total_pages): ?>
                    <a class="btn btn-muted" href="?page=<?= $page + 1 ?>">Next &raquo;</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($view_order): ?>
        <div class="card">
            <a class="small muted" href="my_orders.php">&larr; Back to orders</a>
            <h2 style="margin-top:8px;">Order #<?= h($view_order['id']) ?></h2>
            <div class="small muted">Placed: <?= h($view_order['created_at']) ?> • Status: <strong><?= h($view_order['status']) ?></strong></div>

            <div class="details-grid" style="margin-top:12px;">
                <div>
                    <h3 style="margin:4px 0;">Shipping address</h3>
                    <div class="small">
                        <strong><?= h($view_order['first_name'] . ' ' . $view_order['last_name']) ?></strong><br>
                        <?= nl2br(h($view_order['address_line'])) ?><br>
                        <?= h($view_order['city']) ?>, <?= h($view_order['state']) ?> <?= h($view_order['postal_code']) ?><br>
                        <?= h($view_order['country']) ?><br>
                        Email: <?= h($view_order['addr_email']) ?> • Phone: <?= h($view_order['addr_phone']) ?>
                    </div>

                    <h3 style="margin-top:14px;">Items</h3>
                    <?php if (empty($view_items)): ?>
                        <p class="small muted">No items found for this order.</p>
                    <?php else: ?>
                        <?php foreach ($view_items as $it): ?>
                            <?php
                                // try to fetch product image if product_id present
                                $thumb = 'admin/default.png';
                                if (!empty($it['product_id'])) {
                                    $pstmt = $conn->prepare("SELECT image FROM products WHERE P_id = ? LIMIT 1");
                                    if ($pstmt) {
                                        $pstmt->bind_param("i", $it['product_id']);
                                        $pstmt->execute();
                                        $prow = $pstmt->get_result()->fetch_assoc();
                                        if ($prow && !empty($prow['image'])) $thumb = $prow['image'];
                                        $pstmt->close();
                                    }
                                }
                            ?>
                            <div class="item-row">
                                <img src="/admin/<?= h($thumb) ?>" alt="<?= h($it['product_name']) ?>">
                                <div>
                                    <div style="font-weight:600;"><?= h($it['product_name']) ?></div>
                                    <div class="small muted">Unit: $<?= money($it['unit_price']) ?> • Qty: <?= (int)$it['quantity'] ?></div>
                                </div>
                                <div style="margin-left:auto; font-weight:700;">$<?= money($it['subtotal']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div>
                    <h3 style="margin-top:0;">Summary</h3>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><div>Subtotal</div><div>$<?= money($view_order['subtotal']) ?></div></div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><div>Shipping (<?= h($view_order['shipping_method']) ?>)</div><div>$<?= money($view_order['shipping_cost']) ?></div></div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><div>Tax</div><div>$<?= money($view_order['tax']) ?></div></div>
                    <hr>
                    <div style="display:flex;justify-content:space-between;font-weight:700;"><div>Total</div><div>$<?= money($view_order['total']) ?></div></div>

                    <h3 style="margin-top:12px;">Payment</h3>
                    <?php if ($view_payment): ?>
                        <div class="small muted">Method: <?= h($view_payment['method']) ?></div>
                        <div class="small muted">Amount: $<?= money($view_payment['amount']) ?></div>
                        <div class="small muted">Status: <?= h($view_payment['status']) ?></div>
                        <?php if (!empty($view_payment['card_last4'])): ?>
                            <div class="small muted">Card: **** **** **** <?= h($view_payment['card_last4']) ?></div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="small muted">Payment record not found.</div>
                    <?php endif; ?>

                    <div style="margin-top:12px;">
                        <a class="btn" href="invoice.php?order_id=<?= (int)$view_order['id'] ?>" target="_blank">Download Invoice</a>
                        <?php if ($view_order['status'] === 'pending'): ?>
                            <form method="post" style="display:inline-block;margin-left:8px;" onsubmit="return confirm('Cancel this order?');">
                                <input type="hidden" name="action" value="cancel_order">
                                <input type="hidden" name="order_id" value="<?= (int)$view_order['id'] ?>">
                                <input type="hidden" name="token" value="<?= h($token) ?>">
                                <button type="submit" class="btn btn-muted">Cancel order</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>
</body>
</html>
