<?php
session_start();
include 'config.php';

// Ensure user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: index.php"); // redirect to login
    exit;
}

$user_id = $_SESSION['id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: shop.php");
    exit;
}

$product_id = intval($_GET['id']);
$stmt = $con->prepare("SELECT p.*, c.name as collection_name 
                       FROM products p 
                       JOIN collecations c ON p.C_id = c.C_id 
                       WHERE p.P_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo "<h2 class='text-center mt-5'>Product not found.</h2>";
    exit;
}
$product = $result->fetch_assoc();

// Handle Add to Cart (DB-based)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    // Check stock
    if ($product['stock'] <= 0) {
        header("Location: product.php?id=$product_id&error=outofstock");
        exit;
    }
    // Check if already in cart
    $check = $con->prepare("SELECT id, quantity FROM cart WHERE user_id=? AND product_id=?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        // Update quantity
        $row = $res->fetch_assoc();
        $newQty = $row['quantity'] + 1;
        $update = $con->prepare("UPDATE cart SET quantity=? WHERE id=?");
        $update->bind_param("ii", $newQty, $row['id']);
        $update->execute();
    } else {
        // Insert new
        $insert = $con->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $insert->bind_param("ii", $user_id, $product_id);
        $insert->execute();
    }

    header("Location: product.php?id=$product_id&added=1");
    exit;
}

// Handle Feedback Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {
    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);
    if ($rating >= 1 && $rating <= 5 && !empty($comment)) {
        $insert_feedback = $con->prepare("INSERT INTO feedback (user_id, product_id, rating, comment) VALUES (?, ?, ?, ?)");
        $insert_feedback->bind_param("iiis", $user_id, $product_id, $rating, $comment);
        $insert_feedback->execute();
        header("Location: product.php?id=$product_id&feedback=1");
        exit;
    }
}

// Fetch Feedbacks
$feedbacks = [];
$feedback_stmt = $con->prepare("SELECT f.*, u.name FROM feedback f JOIN users u ON f.user_id = u.id WHERE f.product_id = ? ORDER BY f.created_at DESC");
$feedback_stmt->bind_param("i", $product_id);
$feedback_stmt->execute();
$feedback_result = $feedback_stmt->get_result();
while ($row = $feedback_result->fetch_assoc()) {
    $feedbacks[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> | Patek Philippe</title>
    <!-- Bootstrap CSS & Fonts (same as shop.php) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ...copy your style from shop.php here for consistency... */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f5f5;
            color: #333;
            margin-top:80px;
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
        .product-detail-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            padding: 30px;
            margin-top: 100px;
        }
        .product-detail-img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 12px;
            background: #f8f8f8;
            transition: transform 0.3s ease;
        }
        .product-detail-img:hover {
            transform: scale(1.05);
        }
        .btn {
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .collection-badge {
            background: linear-gradient(45deg, #c0a062, #d4af37);
            color: #fff;
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .product-detail-card h2 {
            color: #1a1a1a;
            font-weight: 700;
        }
        .product-detail-card h4 {
            color: #c0a062;
            font-weight: 600;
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
    </style>
</head>
<body>
<!-- Navbar (same as shop.php) -->
<header class="header">
    <div class="nav-container">
        <div class="logo">PATEK PHILIPPE</div>
        <nav class="nav-links">
            <a href="home.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="collection.php">Collections</a>
            <a href="about.php">About</a>
            <a href="contect.php">Contect Us</a>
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

<!-- Product Detail Section -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="product-detail-card mt-5">
                <div class="row">
                    <div class="col-md-6">
                        <img src="admin/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-detail-img mb-3">
                    </div>
                    <div class="col-md-6">
                        <span class="collection-badge"><?= htmlspecialchars($product['collection_name']) ?></span>
                        <h2 class="mt-3"><?= htmlspecialchars($product['name']) ?></h2>
                        <h4 class="text-secondary mb-3">$<?= number_format($product['price'], 2) ?></h4>
                        <p>
                            <?php if ($product['stock'] > 0): ?>
                                In Stock: <?= htmlspecialchars($product['stock']) ?>
                            <?php else: ?>
                                <span style="color:red;">Out of Stock</span>
                            <?php endif; ?>
                        </p>
                        <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                        <form method="post" class="mt-4">
                            <button type="submit" name="add_to_cart" class="btn btn-secondary btn-lg" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
                                <i class="fa fa-cart-plus"></i> Add to Cart
                            </button>
                            <?php if (isset($_GET['added'])): ?>
                                <span class="text-success ms-3">Added to cart!</span>
                            <?php elseif (isset($_GET['error']) && $_GET['error'] === 'outofstock'): ?>
                                <span class="text-danger ms-3">Sorry, this product is out of stock.</span>
                            <?php endif; ?>
                        </form>
                        <a href="shop.php" class="btn btn-link mt-3">← Back to Shop</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Feedback Section -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="product-detail-card">
                <h3 class="mb-4">Customer Reviews</h3>
                <?php if (!empty($feedbacks)): ?>
                    <?php foreach ($feedbacks as $fb): ?>
                        <div class="mb-3 p-3 border rounded">
                            <div class="d-flex justify-content-between">
                                <strong><?= htmlspecialchars($fb['name']) ?></strong>
                                <div>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fa<?= $i <= $fb['rating'] ? 's' : 'r' ?> fa-star" style="color: #ffc107;"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="mb-1"><?= nl2br(htmlspecialchars($fb['comment'])) ?></p>
                            <small class="text-muted"><?= htmlspecialchars($fb['created_at']) ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No reviews yet. Be the first to leave a review!</p>
                <?php endif; ?>

                <hr>
                <h4>Leave a Review</h4>
                <form method="post">
                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating</label>
                        <select name="rating" id="rating" class="form-select" required>
                            <option value="">Select rating</option>
                            <option value="5">5 Stars</option>
                            <option value="4">4 Stars</option>
                            <option value="3">3 Stars</option>
                            <option value="2">2 Stars</option>
                            <option value="1">1 Star</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="comment" class="form-label">Comment</label>
                        <textarea name="comment" id="comment" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" name="submit_feedback" class="btn btn-primary">Submit Review</button>
                    <?php if (isset($_GET['feedback'])): ?>
                        <span class="text-success ms-3">Thank you for your review!</span>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Footer (same as shop.php) -->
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