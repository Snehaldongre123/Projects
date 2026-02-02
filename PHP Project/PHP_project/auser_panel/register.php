<?php
include '../components/connect.php';
session_start();

if (isset($_POST['submit'])) {
    $id = unique_id();

    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
    $pass = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
    $cpass = filter_var($_POST['cpassword'], FILTER_SANITIZE_STRING);

    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $ext = pathinfo($image, PATHINFO_EXTENSION);
    $rename = unique_id() . '.' . $ext;

    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_files/' . $rename;

    $select_seller = $conn->prepare("SELECT * FROM `sellers` WHERE email = ?");
    $select_seller->execute([$email]);

    if ($select_seller->rowCount() > 0) {
        $warning_msg[] = 'Email already exists!';
    } elseif ($pass !== $cpass) {
        $warning_msg[] = 'Confirm password does not match!';
    } else {
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        $insert_seller = $conn->prepare("INSERT INTO `sellers` (id, name, email, password, image) VALUES (?, ?, ?, ?, ?)");
        $insert_seller->execute([$id, $name, $email, $hashed_pass, $rename]);

        if ($insert_seller) {
            move_uploaded_file($image_tmp_name, $image_folder);
            $success_msg[] = 'Registered successfully!';
        } else {
            $error_msg[] = 'Registration failed!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | Recipe Sharing Website</title>
  <link rel="stylesheet" href="../CSS/register.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

  <!-- ===== Navbar ===== -->
  <header class="navbar">
    <div class="logo">
      <img src="../image/logo.png" alt="Logo">
      <h2>Recipe<span>Share</span></h2>
    </div>
    <nav class="nav-links">
      <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
      <a href="shop.php"><i class="fa-solid fa-store"></i> Shop</a>
      <a href="view_recipies.php"><i class="fa-solid fa-utensils"></i> Recipes</a>
      <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
      <a href="register.php" class="active"><i class="fa-solid fa-user-plus"></i> Register</a>
    </nav>
  </header>

  <!-- ===== Spacer to prevent overlap with fixed header ===== -->
  <div class="header-space"></div>

  <!-- ===== Register Section ===== -->
  <section class="register-section">
    <div class="register-container">
      <div class="register-image">
        <img src="../image/register_bg.jpg" alt="Register Illustration">
      </div>

      <form action="" method="post" enctype="multipart/form-data" class="register-form">
        <h2>Join Our Community 🍳</h2>
        <p>Create your account and start sharing your delicious recipes today!</p>

        <div class="input-group">
          <label><i class="fa-solid fa-user"></i> Full Name</label>
          <input type="text" name="name" placeholder="Enter your name" required>
        </div>

        <div class="input-group">
          <label><i class="fa-solid fa-envelope"></i> Email Address</label>
          <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="input-group">
          <label><i class="fa-solid fa-lock"></i> Password</label>
          <input type="password" name="password" placeholder="Enter your password" required>
        </div>

        <div class="input-group">
          <label><i class="fa-solid fa-lock"></i> Confirm Password</label>
          <input type="password" name="cpassword" placeholder="Confirm your password" required>
        </div>

        <div class="input-group">
          <label><i class="fa-solid fa-image"></i> Upload Profile Picture</label>
          <input type="file" name="image" accept="image/*" required>
        </div>

        <input type="submit" name="submit" value="Register Now" class="btn full-width">
        <p class="link">Already have an account? <a href="login.php">Login Now</a></p>
      </form>
    </div>
  </section>

  <!-- ===== Footer ===== -->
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
    <p class="footer-bottom">&copy; 2025 Recipe Sharing Website | All Rights Reserved</p>
  </footer>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
  <?php include '../components/alert.php'; ?>
</body>
</html>
