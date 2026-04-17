<?php 
session_start();
include 'config.php';

if (!isset($_SESSION['id'])) {
    header("Location: index.php"); 
    exit;
}

$user_id = $_SESSION['id'];

// Handle quantity update or remove
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_qty'], $_POST['product_id'])) {
        $pid = intval($_POST['product_id']);
        $qty = max(1, intval($_POST['quantity']));
        $update = $con->prepare("UPDATE cart SET quantity=? WHERE user_id=? AND product_id=?");
        $update->bind_param("iii", $qty, $user_id, $pid);
        $update->execute();
    }
    if (isset($_POST['remove'], $_POST['product_id'])) {
        $pid = intval($_POST['product_id']);
        $delete = $con->prepare("DELETE FROM cart WHERE user_id=? AND product_id=?");
        $delete->bind_param("ii", $user_id, $pid);
        $delete->execute();
    }
    header("Location: cart.php");
    exit;
}

// Fetch cart products
$products = [];
$total = 0.0;

$stmt = $con->prepare("SELECT p.*, c.name as collection_name, ct.quantity 
                       FROM cart ct
                       JOIN products p ON ct.product_id = p.P_id
                       JOIN collecations c ON p.C_id = c.C_id
                       WHERE ct.user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $products[] = $row;
    $total += $row['subtotal'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart | Patek Philippe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f5f5;
            color: #333;
            margin-top: 80px;
        }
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
        .cart-table {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            padding: 30px;
            margin-top: 40px;
        }
        .cart-img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
            background: #f8f8f8;
        }
        .collection-badge {
            background-color: #c0a062;
            color: #fff;
            font-size: 0.8rem;
            padding: 3px 8px;
            border-radius: 5px;
        }
        .cart-summary {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            padding: 30px;
            margin-top: 40px;
        }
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
        .btn-remove {
            color: #dc3545;
            border: none;
            background: none;
        }
        .btn-remove:hover {
            text-decoration: underline;
        }
        .empty-cart {
            text-align: center;
            padding: 80px 0;
            color: #888;
        }
    </style>
</head>
<body>
<!-- Navbar -->
<header class="header">
    <div class="nav-container">
        <div class="logo">PATEK PHILIPPE</div>
        <nav class="nav-links">
            <a href="home.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="collection.php">Collections</a>
            <a href="about.php">About</a>
            <a href="contact.php">contact Us</a>
            <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i>Cart</a>
            <?php if(isset($_SESSION['id'])): ?>
                <a href="checkout.php"><i class="fas fa-shopping-bag"></i> Checkout</a>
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

<div class="container">
    <h2 class="mt-5 mb-4 text-center" style="font-family:'Playfair Display',serif;font-weight:600;">Your Cart</h2>
    <?php if (empty($products)): ?>
        <div class="cart-table empty-cart">
            <i class="fa fa-shopping-cart fa-3x mb-3"></i>
            <h4>Your cart is empty.</h4>
            <a href="shop.php" class="btn btn-secondary mt-3">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="cart-table table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Collection</th>
                                <th>Price</th>
                                <th style="width:120px;">Quantity</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($products as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="admin/<?= htmlspecialchars($item['image']) ?>" class="cart-img me-3" alt="<?= htmlspecialchars($item['name']) ?>">
                                        <div>
                                            <div style="font-weight:500;"><?= htmlspecialchars($item['name']) ?></div>
                                            <a href="product.php?id=<?= $item['P_id'] ?>" class="text-decoration-none small text-secondary">View</a>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="collection-badge"><?= htmlspecialchars($item['collection_name']) ?></span>
                                </td>
                                <td>$<?= number_format($item['price'], 2) ?></td>
                                <td>
                                    <form method="post" class="d-flex align-items-center">
                                        <input type="hidden" name="product_id" value="<?= $item['P_id'] ?>">
                                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" class="form-control form-control-sm" style="width:60px;">
                                        <button type="submit" name="update_qty" class="btn btn-outline-secondary btn-sm ms-2"><i class="fa fa-sync"></i></button>
                                    </form>
                                </td>
                                <td>$<?= number_format($item['subtotal'], 2) ?></td>
                                <td>
                                    <form method="post">
                                        <input type="hidden" name="product_id" value="<?= $item['P_id'] ?>">
                                        <button type="submit" name="remove" class="btn-remove" title="Remove"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="cart-summary">
                    <h5 class="mb-3">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3" style="font-weight:600;">
                        <span>Total</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>
                    <a href="checkout.php" class="btn btn-secondary w-100 btn-lg">Proceed to Checkout</a>
                    <a href="shop.php" class="btn btn-link w-100 mt-2">← Continue Shopping</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>