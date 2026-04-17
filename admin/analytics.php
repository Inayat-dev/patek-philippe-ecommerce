<?php
include 'admin_header.php';

// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "patek_philippe";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Database error: " . $conn->connect_error);
}

// Total Revenue (completed orders)
$total_revenue = 0;
$stmt = $conn->prepare("SELECT SUM(total) as revenue FROM orders WHERE status = 'completed'");
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $total_revenue = $row['revenue'] ?? 0;
}
$stmt->close();

// Total Orders
$total_orders = 0;
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders");
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $total_orders = $row['count'] ?? 0;
}
$stmt->close();

// Pending Orders
$pending_orders = 0;
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'");
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $pending_orders = $row['count'] ?? 0;
}
$stmt->close();

// Processing Orders
$processing_orders = 0;
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders WHERE status = 'processing'");
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $processing_orders = $row['count'] ?? 0;
}
$stmt->close();

// Completed Orders
$completed_orders = 0;
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders WHERE status = 'completed'");
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $completed_orders = $row['count'] ?? 0;
}
$stmt->close();

// Cancelled Orders
$cancelled_orders = 0;
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders WHERE status = 'cancelled'");
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $cancelled_orders = $row['count'] ?? 0;
}
$stmt->close();

// Total Customers
$total_customers = 0;
$stmt = $conn->prepare("SELECT COUNT(DISTINCT user_id) as count FROM orders");
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $total_customers = $row['count'] ?? 0;
}
$stmt->close();

// Total Products Sold
$total_products_sold = 0;
$stmt = $conn->prepare("SELECT SUM(quantity) as total FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE o.status = 'completed'");
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $total_products_sold = $row['total'] ?? 0;
}
$stmt->close();

// Top Selling Products
$top_products = [];
$stmt = $conn->prepare("
    SELECT p.name as product_name, SUM(oi.quantity) as total_sold, SUM(oi.subtotal) as total_revenue
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.P_id
    WHERE o.status = 'completed'
    GROUP BY oi.product_id
    ORDER BY total_sold DESC
    LIMIT 10
");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $top_products[] = $row;
}
$stmt->close();

// Recent Orders
$recent_orders = [];
$stmt = $conn->prepare("
    SELECT o.id, o.created_at, o.total, o.status, u.name as customer_name
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
    LIMIT 10
");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $recent_orders[] = $row;
}
$stmt->close();

// Monthly Revenue (last 12 months)
$monthly_revenue = [];
$stmt = $conn->prepare("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total) as revenue
    FROM orders
    WHERE status = 'completed' AND created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
    GROUP BY month
    ORDER BY month DESC
");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $monthly_revenue[] = $row;
}
$stmt->close();

$conn->close();
?>

<section class="view" id="view-analytics" style="width: 80vw;margin-left: auto;">
  <div class="card">
    <h3>Analytics Dashboard</h3>

    <!-- Overview Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
      <div class="card" style="text-align: center;">
        <h4>Total Revenue</h4>
        <p style="font-size: 24px; font-weight: bold; color: #28a745;">$<?= number_format($total_revenue, 2) ?></p>
      </div>
      <div class="card" style="text-align: center;">
        <h4>Total Orders</h4>
        <p style="font-size: 24px; font-weight: bold; color: #007bff;"><?= number_format($total_orders) ?></p>
      </div>
      <div class="card" style="text-align: center;">
        <h4>Total Customers</h4>
        <p style="font-size: 24px; font-weight: bold; color: #6f42c1;"><?= number_format($total_customers) ?></p>
      </div>
      <div class="card" style="text-align: center;">
        <h4>Products Sold</h4>
        <p style="font-size: 24px; font-weight: bold; color: #fd7e14;"><?= number_format($total_products_sold) ?></p>
      </div>
    </div>

    <!-- Order Status Breakdown -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px; margin-bottom: 24px;">
      <div class="card" style="text-align: center;">
        <h4>Pending</h4>
        <p style="font-size: 20px; font-weight: bold; color: #ffc107;"><?= number_format($pending_orders) ?></p>
      </div>
      <div class="card" style="text-align: center;">
        <h4>Processing</h4>
        <p style="font-size: 20px; font-weight: bold; color: #17a2b8;"><?= number_format($processing_orders) ?></p>
      </div>
      <div class="card" style="text-align: center;">
        <h4>Completed</h4>
        <p style="font-size: 20px; font-weight: bold; color: #28a745;"><?= number_format($completed_orders) ?></p>
      </div>
      <div class="card" style="text-align: center;">
        <h4>Cancelled</h4>
        <p style="font-size: 20px; font-weight: bold; color: #dc3545;"><?= number_format($cancelled_orders) ?></p>
      </div>
    </div>

    <!-- Top Selling Products -->
    <div class="card" style="margin-bottom: 24px;">
      <h4>Top Selling Products</h4>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Product Name</th>
              <th>Units Sold</th>
              <th>Total Revenue</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($top_products)): ?>
              <tr><td colspan="3" style="text-align:center;">No data available.</td></tr>
            <?php else: ?>
              <?php foreach ($top_products as $product): ?>
                <tr>
                  <td><?= htmlspecialchars($product['product_name']) ?></td>
                  <td><?= number_format($product['total_sold']) ?></td>
                  <td>$<?= number_format($product['total_revenue'], 2) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Recent Orders -->
    <div class="card" style="margin-bottom: 24px;">
      <h4>Recent Orders</h4>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Date</th>
              <th>Total</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($recent_orders)): ?>
              <tr><td colspan="5" style="text-align:center;">No orders found.</td></tr>
            <?php else: ?>
              <?php foreach ($recent_orders as $order): ?>
                <tr>
                  <td><a href="orders.php?view=<?= $order['id'] ?>">#<?= htmlspecialchars($order['id']) ?></a></td>
                  <td><?= htmlspecialchars($order['customer_name']) ?></td>
                  <td><?= htmlspecialchars(date('M d, Y H:i', strtotime($order['created_at']))) ?></td>
                  <td>$<?= number_format($order['total'], 2) ?></td>
                  <td style="text-transform: capitalize;"><?= htmlspecialchars($order['status']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Monthly Revenue -->
    <div class="card">
      <h4>Monthly Revenue (Last 12 Months)</h4>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Month</th>
              <th>Revenue</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($monthly_revenue)): ?>
              <tr><td colspan="2" style="text-align:center;">No data available.</td></tr>
            <?php else: ?>
              <?php foreach ($monthly_revenue as $month): ?>
                <tr>
                  <td><?= htmlspecialchars(date('F Y', strtotime($month['month'] . '-01'))) ?></td>
                  <td>$<?= number_format($month['revenue'], 2) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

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
  setActiveMenu('menu-analytics');
</script>
