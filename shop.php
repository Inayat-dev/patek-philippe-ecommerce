<?php 
session_start();
include 'config.php'; // Your DB connection
 // Your DB connection

// Handle Filters
$whereClauses = [];
if(isset($_GET['collection']) && $_GET['collection'] != '') {
    $collection = $con->real_escape_string($_GET['collection']);
    $whereClauses[] = "c.C_id='$collection'";
}
if(isset($_GET['min_price']) && is_numeric($_GET['min_price'])) {
    $minPrice = floatval($_GET['min_price']);
    $whereClauses[] = "p.price >= $minPrice";
}
if(isset($_GET['max_price']) && is_numeric($_GET['max_price'])) {
    $maxPrice = floatval($_GET['max_price']);
    $whereClauses[] = "p.price <= $maxPrice";
}
if(isset($_GET['search']) && $_GET['search'] != '') {
    $search = $con->real_escape_string($_GET['search']);
    $whereClauses[] = "(p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
}
$whereSQL = '';
if(count($whereClauses) > 0){
    $whereSQL = "WHERE ".implode(' AND ', $whereClauses);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patek Philippe | Shop</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Raleway:wght@300;400;500;600&display=swap');
        :root {
            --primary: #1a1a1a;
            --secondary: #c0a062;
            --light: #f8f8f8;
            --dark: #0a0a0a;
            --text-light: #e0e0e0;
            --text-dark: #333333;
        }
        html {
            min-height: 100%;
        }


        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f5f5;
            color: var(--text-dark);
            margin-top:-80px;
        }
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--secondary) !important;
        }
        .product-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .product-card img {
            height: 250px;
            object-fit: cover;
        }
        .collection-badge {
            background-color: var(--secondary);
            color: #fff;
            font-size: 0.8rem;
            padding: 3px 8px;
            border-radius: 5px;
        }
        .hero-section {
            margin-top: 70px;
        }
        .banner-slide {
            height: 450px;
            overflow: hidden;
        }
        .banner-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .filter-sidebar {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .filter-sidebar h5 {
            font-family: 'Playfair Display', serif;
            color: var(--primary);
            margin-bottom: 15px;
        }
        .footer {
            background-color: var(--dark);
            color: var(--text-light);
            padding: 3rem 2rem;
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
            color: var(--secondary);
        }
        .footer-column ul {
            list-style: none;
            padding: 0;
        }
        .footer-column ul li {
            margin-bottom: 0.8rem;
        }
        .footer-column ul li a {
            color: var(--text-light);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }
        .footer-column ul li a:hover {
            color: var(--secondary);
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
        /* Search input */
        #searchInput {
            border-radius: 30px;
            padding-left: 15px;
        }

        .section-header {
  text-align: center;
  padding: 40px 20px 20px;
  background-color: #f8f8f8; /* light gray background */
}

.section-header h2 {
  font-size: 36px;
  font-weight: 600;
  color: #222;
  margin: 0;
  position: relative;
}

.divider {
  width: 60px;
  height: 4px;
  background-color: #000;
  margin: 12px auto 0;
  border-radius: 2px;
}

.divider {
  width: 60px;
  height: 4px;
  background-color: #000;
  margin: 12px auto 0;
  border-radius: 2px;
  animation: expand 1s ease-in-out;
}

@keyframes expand {
  0% { width: 0; opacity: 0; }
  100% { width: 60px; opacity: 1; }
}

.header {
            background-color: var(--primary);
            color: white;
            padding: 1rem 2rem;
            position: fixed;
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
            color: var(--secondary);
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
        }
        
        .nav-links a {
            color: var(--text-light);
            text-decoration: none;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: var(--secondary);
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
                <a href="contact.php">Contect Us</a>

                <?php if(isset($_SESSION['id'])): ?>
                        <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i>Cart</a>
                        <a href="dashboard.php" class="navigation-link flex items-center">
                            <i class="fas fa-user-circle mr-2"></i> Dashboard
                        </a>
                        <a href="orders.php" class="navigation-link flex items-center">
                            <i class="fas fa-clipboard-list mr-2"></i> Orders
                        </a>
                    <?php else: ?>
                        <div class="relative group">
                            <a href="#" class="navigation-link flex items-center">
                                <i class="fas fa-user-circle mr-2"></i> Account
                            </a>
                            <div class="absolute hidden group-hover:block  shadow-lg rounded-md p-2 z-10">
                                <a href="index.php" class="block px-4 py-2 hover:bg-gray-100">Login/Register</a>
                            </div>
                        </div>
                    <?php endif; ?>
            </nav>
        </div>
    </header>
    
    

<!-- Banner Carousel -->
<div id="bannerCarousel" class="carousel slide hero-section" data-bs-ride="carousel">
  <div class="carousel-inner">
    <?php
    $banners = ['Banner2.webp','banner1.webp','Banner3.webp'];
    foreach($banners as $index => $banner) {
        $active = $index === 0 ? 'active' : '';
        echo "<div class='carousel-item $active'>
                <center><img src='assets/banner/$banner' class='d-block ' style='width:80%;height:400px;' alt='Banner'></center>
              </div>";
    }
    ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- Filters & Products -->
 <section class="section-header">
  <h2>Watches</h2>
  <div class="divider"></div>
</section>

<section class="container py-5">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <div class="filter-sidebar">
                <h5>Search</h5>
                <form method="GET">
                    <input type="text" name="search" id="searchInput" class="form-control mb-3" placeholder="Search products..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">

                    <h5>Collection</h5>
                    <select name="collection" class="form-select mb-3">
                        <option value="">All Collections</option>
                        <?php
                        $collections = $con->query("SELECT * FROM collecations");
                        while($col = $collections->fetch_assoc()){
                            $selected = (isset($_GET['collection']) && $_GET['collection']==$col['C_id']) ? 'selected' : '';
                            echo "<option value='{$col['C_id']}' $selected>{$col['name']}</option>";
                        }
                        ?>
                    </select>

                    <h5>Price</h5>
                    <div class="d-flex mb-3">
                        <input type="number" name="min_price" class="form-control me-2" placeholder="Min" value="<?php echo isset($_GET['min_price']) ? $_GET['min_price'] : ''; ?>">
                        <input type="number" name="max_price" class="form-control" placeholder="Max" value="<?php echo isset($_GET['max_price']) ? $_GET['max_price'] : ''; ?>">
                    </div>

                    <button type="submit" class="btn btn-secondary w-100">Apply Filters</button>
                    <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">Reset</a>
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <div class="row g-4">
                <?php
                $products = $con->query("SELECT p.*, c.name as collection_name FROM products p JOIN collecations c ON p.C_id=c.C_id $whereSQL ORDER BY p.P_id DESC");
                if($products->num_rows > 0){
                    while($row = $products->fetch_assoc()){
                        echo "<div class='col-sm-6 col-md-4 col-lg-4' onclick='window.location.href=\""."/product.php?id=".$row['P_id']."\"'>
                                <div class='card product-card'>
                                    <img src='admin/{$row['image']}' class='card-img-top' alt='{$row['name']}'>
                                    <div class='card-body'>
                                        <span class='collection-badge'>{$row['collection_name']}</span>
                                        <h5 class='card-title mt-2'>{$row['name']}</h5>
                                        <p class='card-text fw-bold'>\${$row['price']}</p>
                                        <p class='card-text text-truncate'>{$row['description']}</p>
                                        <p class='card-text'>Stock: {$row['stock']}</p>
                                        <a href='#' class='btn btn-outline-secondary btn-sm'>View Details</a>
                                    </div>
                                </div>
                              </div>";
                    }
                } else {
                    echo "<p class='text-center fs-5'>No products found matching your filters.</p>";
                }
                ?>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
