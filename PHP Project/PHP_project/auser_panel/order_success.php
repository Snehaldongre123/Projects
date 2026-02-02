<?php
include '../components/connect.php';
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
  header('location: login.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Success | Recipe Sharing Website</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #fff0f5;
      color: #333;
      overflow-x: hidden;
    }

    /* ===== Navbar ===== */
    .navbar {
      background: linear-gradient(90deg, #ff4d6d, #ff758c);
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .navbar .logo {
      display: flex;
      align-items: center;
      color: #fff;
    }

    .navbar .logo img {
      width: 50px;
      margin-right: 10px;
    }

    .navbar .logo span {
      color: #ffe5ec;
    }

    .nav-links a {
      margin: 0 14px;
      color: #fff;
      font-weight: 500;
      text-decoration: none;
      transition: color 0.3s, transform 0.2s;
    }

    .nav-links a:hover {
      color: #fff3f3;
      transform: translateY(-2px);
    }

    .nav-links a.active {
      border-bottom: 2px solid #fff;
    }

    /* ===== Success Section ===== */
    .success-section {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      min-height: 80vh;
      padding: 40px 20px;
      position: relative;
    }

    .success-card {
      background: #fff;
      padding: 50px 40px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      max-width: 600px;
      position: relative;
      z-index: 2;
    }

    .success-icon {
      font-size: 70px;
      color: #ff4d6d;
      margin-bottom: 20px;
      animation: bounce 1s infinite alternate;
    }

    @keyframes bounce {
      from { transform: translateY(0); }
      to { transform: translateY(-10px); }
    }

    .success-card h1 {
      font-size: 36px;
      margin-bottom: 10px;
      color: #333;
    }

    .success-card p {
      color: #555;
      font-size: 16px;
      margin-bottom: 30px;
    }

    .btn {
      background: linear-gradient(135deg, #ff4d6d, #ff758c);
      color: #fff;
      padding: 12px 24px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
      display: inline-block;
    }

    .btn:hover {
      transform: scale(1.05);
      background: linear-gradient(135deg, #ff2f5b, #ff6482);
    }

    /* ===== Confetti Animation ===== */
    .confetti {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      overflow: hidden;
      z-index: 1;
    }

    .confetti-piece {
      position: absolute;
      width: 10px;
      height: 20px;
      background-color: #ff758c;
      animation: fall 3s linear infinite;
    }

    @keyframes fall {
      0% {
        transform: translateY(-10px) rotate(0deg);
        opacity: 1;
      }
      100% {
        transform: translateY(100vh) rotate(720deg);
        opacity: 0;
      }
    }

    /* ===== Footer ===== */
    .footer {
      background: #222;
      color: #fff;
      padding: 40px 20px 10px;
      text-align: center;
    }

    .footer-content {
      max-width: 800px;
      margin: auto;
    }

    .footer-logo {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
    }

    .footer-logo img {
      width: 50px;
    }

    .footer-logo span {
      color: #ff758c;
    }

    .footer p {
      margin: 10px 0;
      color: #ccc;
    }

    .socials a {
      color: #ff758c;
      margin: 0 10px;
      font-size: 20px;
      transition: 0.3s;
    }

    .socials a:hover {
      color: #fff;
    }

    .footer-bottom {
      margin-top: 20px;
      font-size: 14px;
      color: #aaa;
      border-top: 1px solid #333;
      padding-top: 10px;
    }
  </style>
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
      <a href="view_recipies.php"><i class="fa-solid fa-utensils"></i> Recipes</a>
      <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
      <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>
  </header>

  <!-- Success Message -->
  <section class="success-section">
    <div class="confetti" id="confetti"></div>
    <div class="success-card">
      <i class="fa-solid fa-circle-check success-icon"></i>
      <h1>Order Placed Successfully!</h1>
      <p>Thank you for shopping with us. Your order has been confirmed and will be delivered soon.</p>
      <a href="shop.php" class="btn"><i class="fa-solid fa-store"></i> Continue Shopping</a>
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
    <p class="footer-bottom">&copy; 2025 Recipe Sharing Website | All Rights Reserved</p>
  </footer>

  <script>
    // 🎊 Confetti Effect
    const confettiContainer = document.getElementById("confetti");
    for (let i = 0; i < 120; i++) {
      const confetti = document.createElement("div");
      confetti.classList.add("confetti-piece");
      confetti.style.left = Math.random() * 100 + "vw";
      confetti.style.backgroundColor = `hsl(${Math.random() * 360}, 70%, 60%)`;
      confetti.style.animationDelay = Math.random() * 2 + "s";
      confetti.style.width = Math.random() * 8 + 5 + "px";
      confetti.style.height = Math.random() * 12 + 8 + "px";
      confettiContainer.appendChild(confetti);
    }
  </script>

</body>
</html>
