<?php
include '../components/connect.php';
session_start();

if (isset($_POST['submit'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
    $pass = filter_var($_POST['pass'], FILTER_SANITIZE_STRING);

    $select_seller = $conn->prepare("SELECT * FROM `sellers` WHERE email = ?");
    $select_seller->execute([$email]);

    if ($select_seller->rowCount() > 0) {
        $row = $select_seller->fetch(PDO::FETCH_ASSOC);

        if (password_verify($pass, $row['password'])) {
            setcookie('seller_id', $row['id'], time() + 60 * 60 * 24 * 30, '/');
            header('Location: ../admin_panel/dashboard.php');
            exit();
        } else {
            $warning_msg[] = 'Incorrect email or password';
        }
    } else {
        $warning_msg[] = 'Incorrect email or password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | RecipeShare</title>
  <link rel="stylesheet" href="../CSS/index.css"> <!-- shared navbar/footer -->
  <link rel="stylesheet" href="../CSS/login.css"> <!-- page specific -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

  <!-- Navbar -->
  <header class="navbar">
    <div class="logo">
      <img src="../image/logo.png" alt="Logo">
      <h2>Recipe<span>Share</span></h2>
    </div>
    <nav class="nav-links">
      <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
      <a href="shop.php"><i class="fa-solid fa-store"></i> Shop</a>
      <a href="recipes.php"><i class="fa-solid fa-utensils"></i> Recipes</a>
      <a href="login.php" class="active"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
      <a href="register.php"><i class="fa-solid fa-user-plus"></i> Register</a>
    </nav>
  </header>

  <!-- Login Section -->
  <section class="login-section">
    <div class="login-container">
      <div class="login-image">
        <img src="../image/login_bg.jpg" alt="Login Illustration">
      </div>

      <form action="" method="post" class="login-form">
        <h2>Welcome Back 👋</h2>
        <p>Login to continue exploring and sharing amazing recipes!</p>

        <div class="input-group">
          <label><i class="fa-solid fa-envelope"></i> Email Address</label>
          <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="input-group">
          <label><i class="fa-solid fa-lock"></i> Password</label>
          <input type="password" name="pass" placeholder="Enter your password" required>
        </div>

        <input type="submit" name="submit" value="Login Now" class="btn full-width">
        <p class="link">Don’t have an account? <a href="register.php">Register Now</a></p>
      </form>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-logo">
        <img src="../image/logo.png" alt="Logo">
        <h3>Recipe<span>Share</span></h3>
      </div>
      <p>Cook, Share, and Enjoy. Join our community and explore the taste of creativity!</p>
      <div class="socials">
        <a href="#"><i class="fab fa-facebook"></i></a> 
        <a href="#"><i class="fab fa-instagram"></i></a> 
        <a href="#"><i class="fab fa-youtube"></i></a>
      </div>
    </div>
    <p class="footer-bottom">&copy; 2025 RecipeShare | All Rights Reserved</p>
  </footer>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
  <?php include '../components/alert.php'; ?>
</body>
</html>
