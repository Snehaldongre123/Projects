<?php
include '../components/connect.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RecipeShare | Home</title>
  <link rel="stylesheet" href="../CSS/index.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>

  <!-- Navbar -->
  <header class="navbar">
    <div class="logo">
      <img src="../image/logo.png" alt="Logo">
      <h2>Recipe<span>Share</span></h2>
    </div>
    <nav class="nav-links">
      <a href="index.php" class="active"><i class="fa-solid fa-house"></i> Home</a>
      <a href="shop.php"><i class="fa-solid fa-store"></i> Shop</a>
      <a href="view_recipies.php"><i class="fa-solid fa-utensils"></i> Recipes</a>
      <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
      <a href="register.php"><i class="fa-solid fa-user-plus"></i> Register</a>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Cook, Share & Inspire</h1>
      <p>Discover, cook, and share mouth-watering recipes from around the world. Let your taste buds travel!</p>
      <a href="view_recipies.php" class="btn"><i class="fa-solid fa-utensils"></i> Explore Recipes</a>
    </div>
    <div class="hero-img">
      <img src="../image/hero-food1.jpg" alt="Hero Food Image">
    </div>
  </section>

  <!-- Recipe Gallery -->
  <section class="recipe-gallery">
    <h2>🍽️ Mouth-Watering Recipes</h2>
    <div class="recipe-grid">
      <img src="../image/img1.jpg" alt="Recipe 1">
      <img src="../image/img2.jpg" alt="Recipe 2">
      <img src="../image/img3.jpg" alt="Recipe 3">
      <img src="../image/img4.jpg" alt="Recipe 4">
      <img src="../image/img5.jpg" alt="Recipe 5">
      <img src="../image/img6.jpg" alt="Recipe 6">
      <img src="../image/img7.jpg" alt="Recipe 7">
      <img src="../image/img8.jpg" alt="Recipe 8">
      <img src="../image/img9.jpg" alt="Recipe 9">
      <img src="../image/img10.jpg" alt="Recipe 10">

    </div>
  </section>

  <!-- Featured Products -->
  <section class="products">
    <h2>🛒 Featured Ingredients</h2>
    <div class="product-grid">
      <?php
      $select_products = $conn->prepare("SELECT * FROM `products` WHERE status = 'active' ORDER BY id DESC LIMIT 4");
      $select_products->execute();
      if ($select_products->rowCount() > 0) {
        while ($row = $select_products->fetch(PDO::FETCH_ASSOC)) {
      ?>
        <div class="product-card">
          <img src="../uploaded_files/<?= htmlspecialchars($row['image']); ?>" alt="<?= htmlspecialchars($row['name']); ?>">
          <div class="info">
            <h3><?= htmlspecialchars($row['name']); ?></h3>
            <p class="price">₹<?= htmlspecialchars($row['price']); ?></p>
            <a href="shop.php" class="btn"><i class="fa-solid fa-store"></i> Buy Now</a>
          </div>
        </div>
      <?php
        }
      } else {
        echo "<p>No products available right now!</p>";
      }
      ?>
    </div>
  </section>

  <!-- Info Section -->
  <section class="info-section">
    <h2>Why Choose RecipeShare?</h2>
    <p>
      RecipeShare is a community of passionate food lovers who believe in sharing the joy of cooking. 
      Whether you’re a home chef or a food enthusiast, you can browse, post, and save your favorite recipes — 
      and even shop for ingredients directly from trusted sellers.
    </p>
    <a href="register.php" class="btn"><i class="fa-solid fa-user-plus"></i> Join Now</a>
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
    <p class="footer-bottom">© 2025 RecipeShare | All Rights Reserved</p>
  </footer>

</body>
</html>
