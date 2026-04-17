<?php
  include 'config.php';
  session_start();


  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
      $user = $result->fetch_assoc();
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['admin_name'] = $user['username'];
      header("Location: index.php");
      exit();
    } else {
      $error = "Invalid username or password";
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Patek Philippe Admin — Login</title>
  <link rel="stylesheet" href="assets/style.css"/>
</head>
<body class="login-body">
  <div class="login-card">
    <div class="brand">
      <div class="logo">⟐</div>
      <div class="brand-text">
        <h1>Patek Philippe</h1>
        <p>Admin Console</p>
      </div>
    </div>
    <form id="loginForm" class="form" action="#" method="POST">
      <label>Username</label>
      <input type="text" id="username" name="username" placeholder="username" required />
      <label>Password</label>
      <input type="password" id="password" name="password" placeholder="••••••••" required />
      <div class="row-between">
      </div>
      <div style="text-align: center;color:red;"><?php echo $error ?? ''; ?></div>
      <button class="btn btn-primary" type="submit">Sign in</button>
    </form>
  </div>
  <script>
    
  </script>
</body>
</html>
