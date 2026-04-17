<?php
include 'admin_auth.php';
include 'config.php';


$stmt = $conn->prepare("SELECT * FROM admin WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
} else {
    header("Location: ./login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css">
    <title>Patek Admin</title>
</head>
<body>


<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <span class="logo">⟐</span>
      <span class="brand-name">Patek Admin</span>
    </div>
    <nav class="menu">
      <button class="menu-item active" id="menu-dashboard" onclick="window.location.href='index.php'" data-view="dashboard">
        <span class="icon">🏛️</span><span>Dashboard</span>
      </button>
      <button class="menu-item" id="menu-collection" onclick="window.location.href='collection.php'" data-view="products">
        <span class="icon">🗂️</span><span>Collection</span>
      </button>
      <button class="menu-item" id="menu-products" onclick="window.location.href='products.php'" data-view="products">
        <span class="icon">🕰️</span><span>Products</span>
      </button>
      <button class="menu-item" id="menu-users" onclick="window.location.href='users.php'" data-view="users">
        <span class="icon">👤</span><span>Users</span>
      </button>
      <button class="menu-item" id="menu-orders" onclick="window.location.href='orders.php'" data-view="orders">
        <span class="icon">🧾</span><span>Orders</span>
      </button>
      <button class="menu-item" id="menu-analytics" onclick="window.location.href='analytics.php'" data-view="analytics">
        <span class="icon">📈</span><span>Analytics</span>
      </button>
      
    </nav>
    <div class="sidebar-footer">
      <button id="logoutBtn" onclick="window.location.href='logout.php'" class="btn btn-ghost">Logout</button>
    </div>
  </aside>


<header class="topbar" style="width: 80vw;margin-left: auto;">
      <button id="toggleSidebar" class="icon-btn">☰</button>
      <div class="search">
        <input type="text" id="globalSearch" placeholder="Search products, users, orders..."/>
      </div>
      <div class="top-actions">
        <button class="icon-btn" id="themeToggle" title="Toggle theme">🌗</button>
        <div class="avatar" title="Admin">A</div>
      </div>
    </header>
</body>
</html>
