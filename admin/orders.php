<?php
include 'admin_header.php';

// Database connection (adjust as needed)
$host = "localhost";
$username = "root";
$password = "";
$database = "patek_philippe";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Database error: " . $conn->connect_error);
}

// Handle order actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && isset($_POST['order_id'])) {
    $action = $_POST['action'];
    $order_id = intval($_POST['order_id']);

    if ($action === 'confirm') {
        $new_status = 'processing';
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
    } elseif ($action === 'complete') {
        $new_status = 'completed';
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
    } elseif ($action === 'cancel') {
        $new_status = 'cancelled';
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->bind_param("i", $order_id);
    } else {
        // Invalid action
        header("Location: orders.php");
        exit;
    }

    $stmt->execute();
    $stmt->close();

    // Redirect back to orders page
    header("Location: orders.php" . (!empty($_GET['status']) ? "?status=" . urlencode($_GET['status']) : ""));
    exit;
}

// Fetch orders with optional status filter from GET parameter
$status_filter = $_GET['status'] ?? '';

// Sanitize input and prepare SQL accordingly
if ($status_filter && in_array($status_filter, ['pending', 'processing', 'completed', 'cancelled'])) {
    $stmt = $conn->prepare("
        SELECT o.*, u.name AS customer_name
        FROM orders o
        JOIN users u ON o.user_id = u.id
        WHERE o.status = ?
        ORDER BY o.created_at DESC
    ");
    $stmt->bind_param("s", $status_filter);
} else {
    $stmt = $conn->prepare("
        SELECT o.*, u.name AS customer_name
        FROM orders o
        JOIN users u ON o.user_id = u.id
        ORDER BY o.created_at DESC
    ");
}

$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();

// Fetch order items for all orders in one query to avoid N+1 queries
$order_ids = array_column($orders, 'id');
$order_items = [];
if (!empty($order_ids)) {
    // Prepare statement with IN clause dynamically
    $placeholders = implode(',', array_fill(0, count($order_ids), '?'));
    $types = str_repeat('i', count($order_ids));
    $sql = "SELECT * FROM order_items WHERE order_id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$order_ids);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($item = $result->fetch_assoc()) {
        $order_items[$item['order_id']][] = $item;
    }
    $stmt->close();
}

// If viewing a specific order
$view_order = null;
$view_items = [];
$view_payment = null;
if (isset($_GET['view']) && intval($_GET['view']) > 0) {
    $view_id = intval($_GET['view']);

    // Fetch order details
    $stmt = $conn->prepare("
        SELECT o.*, a.first_name, a.last_name, a.email as addr_email, a.phone as addr_phone, a.address_line, a.city, a.state, a.postal_code, a.country
        FROM orders o
        JOIN addresses a ON o.address_id = a.id
        WHERE o.id = ? LIMIT 1
    ");
    $stmt->bind_param("i", $view_id);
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
?>

<section class="view" id="view-orders" style="width: 80vw;margin-left: auto;">
  <div class="card">
    <div class="card-header between">
      <h3>Orders</h3>
      <div class="row">
        <form id="filterForm" method="GET" action="">
          <select id="orderFilter" name="status" class="input" onchange="document.getElementById('filterForm').submit();">
            <option value="">All statuses</option>
            <option value="pending" <?= ($status_filter === 'pending') ? 'selected' : '' ?>>Pending</option>
            <option value="processing" <?= ($status_filter === 'processing') ? 'selected' : '' ?>>Processing</option>
            <option value="completed" <?= ($status_filter === 'completed') ? 'selected' : '' ?>>Completed</option>
            <option value="cancelled" <?= ($status_filter === 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
          </select>
        </form>
      </div>
    </div>
    <div class="table-wrap">
      <table class="table" id="ordersTable">
        <thead>
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Products</th>
            <th>Total</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($orders)): ?>
            <tr><td colspan="6" style="text-align:center;">No orders found.</td></tr>
          <?php else: ?>
            <?php foreach ($orders as $order): ?>
              <tr>
                <td><?= htmlspecialchars($order['id']) ?></td>
                <td><?= htmlspecialchars($order['customer_name']) ?></td>
                <td>
                  <ul style="padding-left: 1.2rem;">
                    <?php
                      if (isset($order_items[$order['id']])) {
                        foreach ($order_items[$order['id']] as $item) {
                          echo '<li>' . htmlspecialchars($item['product_name']) . ' x' . intval($item['quantity']) . '</li>';
                        }
                      } else {
                        echo 'No items';
                      }
                    ?>
                  </ul>
                </td>
                <td>$<?= number_format($order['total'], 2) ?></td>
                <td style="text-transform: capitalize;"><?= htmlspecialchars($order['status']) ?></td>
                <td>
                  <a href="orders.php?view=<?= $order['id'] ?>" class="btn btn-sm">View</a>
                  <?php if ($order['status'] === 'pending'): ?>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="action" value="confirm">
                      <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-primary">Confirm</button>
                    </form>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="action" value="cancel">
                      <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-warning">Cancel</button>
                    </form>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this order?');">Delete</button>
                    </form>
                  <?php elseif ($order['status'] === 'processing'): ?>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="action" value="complete">
                      <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-success">Complete</button>
                    </form>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="action" value="cancel">
                      <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-warning">Cancel</button>
                    </form>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this order?');">Delete</button>
                    </form>
                  <?php else: ?>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this order?');">Delete</button>
                    </form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php if ($view_order): ?>
<section class="view" id="view-order-detail" style="width: 80vw;margin-left: auto;">
  <div class="card">
    <a href="orders.php" style="color: #666; text-decoration: none; font-size: 14px;">&larr; Back to orders</a>
    <h2 style="margin-top: 8px;">Order #<?= htmlspecialchars($view_order['id']) ?></h2>
    <div style="font-size: 14px; color: #666;">Placed: <?= htmlspecialchars($view_order['created_at']) ?> • Status: <strong style="text-transform: capitalize;"><?= htmlspecialchars($view_order['status']) ?></strong></div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px; margin-top: 12px;">
      <div>
        <h3 style="margin: 4px 0;">Shipping address</h3>
        <div style="font-size: 14px;">
          <strong><?= htmlspecialchars($view_order['first_name'] . ' ' . $view_order['last_name']) ?></strong><br>
          <?= nl2br(htmlspecialchars($view_order['address_line'])) ?><br>
          <?= htmlspecialchars($view_order['city']) ?>, <?= htmlspecialchars($view_order['state']) ?> <?= htmlspecialchars($view_order['postal_code']) ?><br>
          <?= htmlspecialchars($view_order['country']) ?><br>
          Email: <?= htmlspecialchars($view_order['addr_email']) ?> • Phone: <?= htmlspecialchars($view_order['addr_phone']) ?>
        </div>

        <h3 style="margin-top: 14px;">Items</h3>
        <?php if (empty($view_items)): ?>
          <p style="font-size: 14px; color: #666;">No items found for this order.</p>
        <?php else: ?>
          <?php foreach ($view_items as $it): ?>
            <?php
              $thumb = 'default.png';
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
            <div style="display: flex; gap: 12px; align-items: center; padding: 8px 0; border-bottom: 1px solid #f3f3f3;">
              <img src="/admin/<?= htmlspecialchars($thumb) ?>" alt="<?= htmlspecialchars($it['product_name']) ?>" style="width: 72px; height: 72px; object-fit: cover; border-radius: 6px;">
              <div>
                <div style="font-weight: 600;"><?= htmlspecialchars($it['product_name']) ?></div>
                <div style="font-size: 14px; color: #666;">Unit: $<?= number_format($it['unit_price'], 2) ?> • Qty: <?= intval($it['quantity']) ?></div>
              </div>
              <div style="margin-left: auto; font-weight: 700;">$<?= number_format($it['subtotal'], 2) ?></div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div>
        <h3 style="margin-top: 0;">Summary</h3>
        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;"><div>Subtotal</div><div>$<?= number_format($view_order['subtotal'], 2) ?></div></div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;"><div>Shipping (<?= htmlspecialchars($view_order['shipping_method']) ?>)</div><div>$<?= number_format($view_order['shipping_cost'], 2) ?></div></div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;"><div>Tax</div><div>$<?= number_format($view_order['tax'], 2) ?></div></div>
        <hr>
        <div style="display: flex; justify-content: space-between; font-weight: 700;"><div>Total</div><div>$<?= number_format($view_order['total'], 2) ?></div></div>

        <h3 style="margin-top: 12px;">Payment</h3>
        <?php if ($view_payment): ?>
          <div style="font-size: 14px; color: #666;">Method: <?= htmlspecialchars($view_payment['method']) ?></div>
          <div style="font-size: 14px; color: #666;">Amount: $<?= number_format($view_payment['amount'], 2) ?></div>
          <div style="font-size: 14px; color: #666;">Status: <?= htmlspecialchars($view_payment['status']) ?></div>
          <?php if (!empty($view_payment['card_last4'])): ?>
            <div style="font-size: 14px; color: #666;">Card: **** **** **** <?= htmlspecialchars($view_payment['card_last4']) ?></div>
          <?php endif; ?>
        <?php else: ?>
          <div style="font-size: 14px; color: #666;">Payment record not found.</div>
        <?php endif; ?>

        <div style="margin-top: 12px;">
          <a href="invoice.php?order_id=<?= intval($view_order['id']) ?>" target="_blank" class="btn">Download Invoice</a>
          <?php if ($view_order['status'] === 'pending'): ?>
            <form method="post" style="display: inline-block; margin-left: 8px;" onsubmit="return confirm('Cancel this order?');">
              <input type="hidden" name="action" value="cancel">
              <input type="hidden" name="order_id" value="<?= intval($view_order['id']) ?>">
              <button type="submit" class="btn btn-muted">Cancel order</button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>
<script>
  function setActiveMenu(menuId) {
    // Get all menu items
    const menuItems = document.querySelectorAll('.menu-item');

    // Remove 'active' class from all menu items
    menuItems.forEach(item => item.classList.remove('active'));

    // Add 'active' class to the selected menu item
    const selectedItem = document.getElementById(menuId);
    if (selectedItem) {
      selectedItem.classList.add('active');
    }
  }
  setActiveMenu('menu-orders');
</script>

<?php $conn->close(); ?>
