<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patek Philippe | Geneva</title>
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
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            color: var(--text-dark);
            background-color: var(--light);
            overflow-x: hidden;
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
        
        .hero {
            height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 2rem;
        }

        .hero-video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
        }
        
        .hero-content {
            max-width: 800px;
        }
        
        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 600;
            color: white;
            margin-bottom: 1.5rem;
            letter-spacing: 1px;
        }
        
        .hero p {
            font-size: 1.1rem;
            color: var(--text-light);
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .btn {
            display: inline-block;
            padding: 0.8rem 2rem;
            background-color: var(--secondary);
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            border-radius: 2px;
            transition: all 0.3s;
        }
        
        .btn:hover {
            background-color: white;
            transform: translateY(-2px);
        }
        
        .featured {
            padding: 6rem 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 600;
            color: var(--primary);
        }
        
        .section-title p {
            font-size: 1rem;
            color: var(--text-dark);
            max-width: 700px;
            margin: 1rem auto 0;
            line-height: 1.6;
        }
        
        .watch-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 3rem;
            padding: 0 1rem;
        }

        .watch-card {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            cursor: pointer;
        }

        .watch-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .watch-image {
            height: 400px;
            overflow: hidden;
            position: relative;
        }

        .watch-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .watch-card:hover .watch-image img {
            transform: scale(1.08);
        }

        .watch-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 2rem 1.5rem 1.5rem;
            transform: translateY(100%);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0;
        }

        .watch-card:hover .watch-overlay {
            transform: translateY(0);
            opacity: 1;
        }

        .watch-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            font-weight: 600;
            color: white;
            margin-bottom: 0.5rem;
            letter-spacing: 0.5px;
        }

        .watch-description {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .watch-details {
            padding: 1.5rem;
            background-color: white;
        }

        .watch-details .watch-name {
            color: var(--primary);
            font-size: 1.2rem;
            margin-bottom: 0.3rem;
        }

        .watch-details .watch-description {
            color: var(--text-dark);
            font-size: 0.85rem;
            margin-bottom: 0;
        }
        
        .heritage {
            background-color: var(--primary);
            color: white;
            padding: 6rem 2rem;
        }
        
        .heritage-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }
        
        .heritage-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--secondary);
        }
        
        .heritage-content p {
            color: var(--text-light);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }
        
        .heritage-image {
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .heritage-image img {
            width: 100%;
            height: auto;
            display: block;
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
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .nav-links {
                gap: 1rem;
            }
            
            .heritage-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .heritage-image {
                order: -1;
            }
        }
        
        @media (max-width: 480px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .nav-links {
                display: none;
            }
        }

        .navigation-link {
            position: relative;
        }
        
        .navigation-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--gold);
            transition: width 0.3s ease;
        }
        
        .navigation-link:hover:after {
            width: 100%;
        }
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
                            <div class="absolute hidden group-hover:block bg-white shadow-lg rounded-md p-2 z-10">
                                <a href="index.php" class="block px-4 py-2 hover:bg-gray-100">Login/Register</a>
                            </div>
                        </div>
                    <?php endif; ?>
            </nav>
        </div>
    </header>
    
   
    
    <?php
include 'config.php'; // Your database connection

// Fetch all watches from the collections table
$result = mysqli_query($con, "SELECT * FROM collecations ORDER BY C_id DESC");
?>

<section class="featured">
    <div class="section-title">
        <h2>Our Latest Collection</h2>
        <p>Crafted with unparalleled precision and timeless elegance, each Patek Philippe watch is a masterpiece of horological artistry.</p>
    </div>

    <div class="watch-grid">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($watch = mysqli_fetch_assoc($result)) {
                ?>
                <div class="watch-card" onclick="cellection_redirect(<?= htmlspecialchars($watch['C_id']) ?>)">
                    <div class="watch-image">
                        <img src="
                        <?php
                            if(strchr($watch['image'],"http")==$watch['image']){
                                echo$watch['image'];
                            }else{
                                echo "/admin/".$watch['image'];
                            }
                        ?>" alt="<?= htmlspecialchars($watch['name']) ?>">
                        <div class="watch-overlay">
                            <h3 class="watch-name"><?= htmlspecialchars($watch['name']) ?></h3>
                            <p class="watch-description"><?= htmlspecialchars($watch['description']) ?></p>
                        </div>
                    </div>
                    <div class="watch-details">
                        <h3 class="watch-name"><?= htmlspecialchars($watch['name']) ?></h3>
                        <p class="watch-description"><?= htmlspecialchars(substr($watch['description'], 0, 100)) ?>...</p>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>No watches found.</p>";
        }
        ?>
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
        // Smooth scroll for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Parallax effect for hero section
        window.addEventListener('scroll', function() {
            const scrollPosition = window.pageYOffset;
            const hero = document.querySelector('.hero');
            
            if(hero) {
                hero.style.backgroundPositionY = `-${scrollPosition * 0.3}px`;
            }
        });
        
        // Intersection Observer for animation
        const observerOptions = {
            threshold: 0.1
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.watch-card').forEach(card => {
            observer.observe(card);
        });

        function cellection_redirect(id){
            window.location.href="/shop.php?search=&collection="+id+"&min_price=&max_price="
        }
    </script>
</body>
</html>
