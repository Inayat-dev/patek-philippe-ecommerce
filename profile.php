<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "patek_philippe";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Database error: " . $conn->connect_error);
}

$user_id = $_SESSION['id'];
$success_msg = "";
$error_msg = "";

// Fetch current user info
$sql = "SELECT id, name, email, created_at FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (empty($name) || empty($email)) {
        $error_msg = "Name and Email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Invalid email format.";
    } else {
        $update_sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ssi", $name, $email, $user_id);
        if ($update_stmt->execute()) {
            $success_msg = "Profile updated successfully.";
            // Refresh user data
            $user['name'] = $name;
            $user['email'] = $email;
        } else {
            $error_msg = "Failed to update profile.";
        }
        $update_stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit Profile | Patek Philippe</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Roboto&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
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
            margin-left:-10px;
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
        .profile-container {
            max-width: 600px;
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
        form input {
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
        .user-info {
            background: #f1f1f1;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
        }
        .user-info p {
            margin: 0.4rem 0;
            font-size: 0.95rem;
        }
        @media (max-width: 600px) {
            .profile-container {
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
                <a href="#"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
                <?php if(isset($_SESSION['id'])): ?>
                    <a href="checkout.php"><i class="fas fa-shopping-bag"></i> Checkout</a>
                    <a href="dashboard.php"><i class="fas fa-user-circle"></i> Dashboard</a>
                    <a href="orders.php"><i class="fas fa-clipboard-list"></i> Orders</a>
                <?php else: ?>
                    <a href="index.php"><i class="fas fa-user-circle"></i> Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="profile-container">
        <h1>Edit Profile</h1>

        <?php if ($success_msg): ?>
            <div class="message success"><?php echo htmlspecialchars($success_msg); ?></div>
        <?php elseif ($error_msg): ?>
            <div class="message error"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <div class="user-info">
            <p><strong>User ID:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
            <p><strong>Created At:</strong> <?php echo htmlspecialchars($user['created_at']); ?></p>
        </div>

        <form method="POST" action="">
            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" />

            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" />

            <button type="submit" class="btn">Update Profile</button>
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
