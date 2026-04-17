<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

$host = "localhost";
$username = "root";
$password = "";
$database = "patek_philippe";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Database error: " . $conn->connect_error);
}

$user_id = $_SESSION['id'];

// Initialize variables for feedback
$success_msg = "";
$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Fetch current password hash from database
    $sql = "SELECT password FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows !== 1) {
        $error_msg = "User not found.";
    } else {
        $row = $result->fetch_assoc();
        $hashed_password = $row['password'];

        // Verify current password
        if (!password_verify($current_password, $hashed_password)) {
            $error_msg = "Current password is incorrect.";
        } elseif ($new_password !== $confirm_password) {
            $error_msg = "New passwords do not match.";
        } elseif (strlen($new_password) < 6) {
            $error_msg = "New password must be at least 6 characters.";
        } else {
            // Hash new password and update in database
            $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $update_sql = "UPDATE users SET password = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $new_hashed_password, $user_id);
            if ($update_stmt->execute()) {
                $success_msg = "Password changed successfully.";
            } else {
                $error_msg = "Failed to update password.";
            }
            $update_stmt->close();
        }
    }

    $stmt->close();
}

$conn->close();
?>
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
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .watch-card {
            background-color: white;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }
        
        .watch-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .watch-image {
            height: 300px;
            overflow: hidden;
        }
        
        .watch-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .watch-card:hover .watch-image img {
            transform: scale(1.05);
        }
        
        .watch-details {
            padding: 1.5rem;
        }
        
        .watch-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .watch-collection {
            font-size: 0.9rem;
            color: var(--secondary);
            margin-bottom: 0.5rem;
        }
        
        .watch-description {
            font-size: 0.9rem;
            color: var(--text-dark);
            margin-bottom: 1rem;
            line-height: 1.5;
        }
        
        .watch-price {
            font-weight: 500;
            color: var(--primary);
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

        .change-password-container {
            max-width: 500px;
            margin: 10rem auto;
            background: white;
            padding: 2rem;
            border-radius: 6px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            text-align: center;
        }
        form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--primary);
        }
        form input[type="password"] {
            width: 100%;
            padding: 0.6rem;
            margin-bottom: 1.2rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
        }
        .btn {
            width: 100%;
            padding: 0.8rem;
            background-color: var(--secondary);
            color: var(--dark);
            border: none;
            font-weight: 600;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s ease;
        }
        .btn:hover {
            background-color: var(--primary);
            color: white;
        }
        .message {
            margin-bottom: 1rem;
            padding: 0.8rem;
            border-radius: 4px;
            font-weight: 600;
            text-align: center;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        @media (max-width: 600px) {
            .change-password-container {
                margin: 8rem 1rem 2rem 1rem;
            }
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
        

        .header {
            background-color: var(--primary);
            color: white;
            padding: 1rem 2rem;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1400px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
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
        }

        .nav-links a:hover {
            color: var(--secondary);
        }

        .dashboard-container {
            max-width: 1000px;
            margin: 4rem auto;
            padding: 2rem;
            background: white;
            border-radius: 6px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .welcome {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }

        .user-info {
            margin-bottom: 2rem;
            padding: 1rem;
            background: var(--light);
            border-left: 4px solid var(--secondary);
        }

        .user-info p {
            margin: 0.5rem 0;
        }

        .dashboard-actions {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .dashboard-actions a {
            flex: 1;
            min-width: 180px;
            text-align: center;
            padding: 1rem;
            background-color: var(--secondary);
            color: var(--dark);
            font-weight: 600;
            border-radius: 4px;
            text-decoration: none;
            transition: background 0.3s;
        }

        .dashboard-actions a:hover {
            background: var(--primary);
            color: white;
        }

        @media (max-width: 768px) {
            .dashboard-actions {
                flex-direction: column;
            }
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
                <a href="contect.php">Contact Us</a>
                                <a href="#"><i class="fa-solid fa-cart-shopping"></i>Cart</a>

                <?php if(isset($_SESSION['id'])): ?>
                        <a href="checkout.php" class="navigation-link flex items-center">
                            <i class="fas fa-shopping-bag mr-2"></i> Checkout
                        </a>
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
    
    <main class="change-password-container">
        <h1>Change Password</h1>

        <?php if ($success_msg): ?>
            <div class="message success"><?php echo htmlspecialchars($success_msg); ?></div>
        <?php elseif ($error_msg): ?>
            <div class="message error"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="current_password">Current Password</label>
            <input type="password" name="current_password" id="current_password" required />

            <label for="new_password">New Password</label>
            <input type="password" name="new_password" id="new_password" required minlength="6" />

            <label for="confirm_password">Confirm New Password</label>
            <input type="password" name="confirm_password" id="confirm_password" required minlength="6" />

            <button type="submit" class="btn">Change Password</button>
        </form>
    </main>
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
    
</body>
</html>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Change Password | Patek Philippe</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        /* Reuse your existing styles (shortened here for brevity) */
        :root {
            --primary: #1a1a1a;
            --secondary: #c0a062;
            --light: #f8f8f8;
            --dark: #0a0a0a;
            --text-light: #e0e0e0;
            --text-dark: #333333;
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
            top: 0;
            width: 100%;
            z-index: 1000;
        }
        .nav-container {
            max-width: 1400px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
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
        }
        .nav-links a:hover {
            color: var(--secondary);
        }
        .change-password-container {
            max-width: 500px;
            margin: 10rem auto;
            background: white;
            padding: 2rem;
            border-radius: 6px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            text-align: center;
        }
        form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--primary);
        }
        form input[type="password"] {
            width: 100%;
            padding: 0.6rem;
            margin-bottom: 1.2rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
        }
        .btn {
            width: 100%;
            padding: 0.8rem;
            background-color: var(--secondary);
            color: var(--dark);
            border: none;
            font-weight: 600;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s ease;
        }
        .btn:hover {
            background-color: var(--primary);
            color: white;
        }
        .message {
            margin-bottom: 1rem;
            padding: 0.8rem;
            border-radius: 4px;
            font-weight: 600;
            text-align: center;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        @media (max-width: 600px) {
            .change-password-container {
                margin: 8rem 1rem 2rem 1rem;
            }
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
                <a href="contect.php">Contact Us</a>
                <a href="checkout.php"><i class="fa-solid fa-shopping-bag"></i> Checkout</a>
                <a href="dashboard.php"><i class="fa-solid fa-user-circle"></i> Dashboard</a>
                <a href="orders.php"><i class="fa-solid fa-clipboard-list"></i> Orders</a>
                <a onclick="logout()" style="cursor:pointer;"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
            </nav>
        </div>
    </header>

    <main class="change-password-container">
        <h1>Change Password</h1>

        <?php if ($success_msg): ?>
            <div class="message success"><?php echo htmlspecialchars($success_msg); ?></div>
        <?php elseif ($error_msg): ?>
            <div class="message error"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="current_password">Current Password</label>
            <input type="password" name="current_password" id="current_password" required />

            <label for="new_password">New Password</label>
            <input type="password" name="new_password" id="new_password" required minlength="6" />

            <label for="confirm_password">Confirm New Password</label>
            <input type="password" name="confirm_password" id="confirm_password" required minlength="6" />

            <button type="submit" class="btn">Change Password</button>
        </form>
    </main>

    <script>
        function logout() {
            fetch('logout.php')
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        window.location.href = 'index.php';
                    }
                })
                .catch(console.error);
        }
    </script>
</body>
</html>
