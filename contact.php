<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contact Us | Patek Philippe Geneva</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        /* Use your exact same styles here */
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
            padding-top: 70px;
            margin-top:-70px;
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

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 5px;
            margin-bottom: 2rem;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert i {
            font-size: 1.2rem;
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

        .content {
            max-width: 900px;
            margin: 8rem auto 4rem;
            padding: 0 2rem;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 1rem;
            text-align: center;
        }

        p.lead {
            font-size: 1.1rem;
            color: var(--text-dark);
            margin-bottom: 3rem;
            text-align: center;
            line-height: 1.6;
        }

        form.contact-form {
            background-color: white;
            padding: 2rem;
            border-radius: 6px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
            font-family: 'Roboto', sans-serif;
            resize: vertical;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            outline: none;
            border-color: var(--secondary);
        }

        textarea {
            min-height: 150px;
        }

        button.submit-btn {
            background-color: var(--secondary);
            color: var(--dark);
            font-weight: 600;
            padding: 0.9rem 2.5rem;
            border: none;
            border-radius: 2px;
            cursor: pointer;
            font-size: 1.1rem;
            transition: background-color 0.3s, transform 0.3s;
        }

        button.submit-btn:hover {
            background-color: white;
            transform: translateY(-2px);
        }

        .contact-info {
            margin-top: 3rem;
            color: var(--primary);
            font-family: 'Roboto', sans-serif;
        }

        .contact-info h3 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--secondary);
        }

        .contact-info p {
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        .footer {
            background-color: var(--dark);
            color: var(--text-light);
            padding: 3rem 2rem;
            margin-top: 4rem;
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
            h1 {
                font-size: 2.2rem;
            }

            .nav-links {
                gap: 1rem;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.8rem;
            }

            .nav-links {
                display: none;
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
                <a href="contact.php">Contact Us</a>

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

    <main class="content">
        <h1>Contact Us</h1>
        <p class="lead">We would love to hear from you. Whether you have questions about our collections, need assistance, or want to get in touch for any other reason, please fill out the form below or use the contact details.</p>
        <?php if (isset($_GET['res']) && $_GET['res'] == 1): ?>
            <div class="alert success">
                <p><i class="fa-solid fa-circle-check"></i> Your message has been sent successfully!</p>
            </div>
        <?php elseif (isset($_GET['res']) && $_GET['res'] == 2): ?>
            <div class="alert error">
                <p><i class="fa-solid fa-circle-exclamation"></i> Something went wrong. Please try again later.</p>
            </div>
        <?php endif; ?>

        <form class="contact-form" method="POST" action="contact_process.php">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required placeholder="Your full name" />

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required placeholder="your.email@example.com" />

            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" required placeholder="Subject of your message" />

            <label for="message">Message</label>
            <textarea id="message" name="message" required placeholder="Write your message here..."></textarea>

            <button type="submit" class="submit-btn">Send Message</button>
        </form>

        <section class="contact-info">
            <h3>Other Ways to Reach Us</h3>
            <p><i class="fa-solid fa-phone"></i> Phone: +41 22 123 4567</p>
            <p><i class="fa-solid fa-envelope"></i> Email: info@patekphilippe.com</p>
            <p><i class="fa-solid fa-location-dot"></i> Address: Rue du Rhône 41, 1204 Geneva, Switzerland</p>
            <p><i class="fa-solid fa-clock"></i> Business Hours: Mon - Fri, 9:00 AM - 6:00 PM</p>
        </section>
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
    <script>
        setTimeout(() => {
            const alertBox = document.querySelector('.alert');
            if (alertBox) {
                alertBox.style.opacity = '0';
                alertBox.style.transition = 'opacity 0.5s ease';
                setTimeout(() => alertBox.remove(), 500);
            }
        }, 5000); // 5 seconds
    </script>

</body>
</html>
