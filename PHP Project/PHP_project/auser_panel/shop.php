<?php
include '../components/connect.php';
session_start();

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
  if (!$user_id) {
    header('Location: login.php');
    exit;
  }

  $product_id = $_POST['product_id'];
  $product_name = $_POST['product_name'];
  $price = $_POST['price'];
  $image = $_POST['image'];
  $quantity = 1;

  // Check if product already exists in cart
  $check_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ? AND name = ?");
  $check_cart->execute([$user_id, $product_name]);

  if ($check_cart->rowCount() > 0) {
    // Update quantity
    $update_qty = $conn->prepare("UPDATE `cart` SET quantity = quantity + 1 WHERE user_id = ? AND name = ?");
    $update_qty->execute([$user_id, $product_name]);
  } else {
    // Insert into cart
    $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, name, price, quantity, image) VALUES(?,?,?,?,?)");
    $insert_cart->execute([$user_id, $product_name, $price, $quantity, $image]);
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shop | Recipe Sharing Website</title>
  <link rel="stylesheet" href="../CSS/shop.css">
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
      <a href="shop.php" class="active"><i class="fa-solid fa-store"></i> Shop</a>
      <a href="view_recipies.php"><i class="fa-solid fa-utensils"></i> Recipes</a>
      <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
      <?php if ($user_id): ?>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      <?php else: ?>
        <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Welcome to the <span>Recipe Shop</span></h1>
      <p>Discover and purchase the freshest ingredients from trusted sellers to perfect your recipes!</p>
      <a href="#products" class="btn"><i class="fa-solid fa-cart-shopping"></i> Start Shopping</a>
    </div>
    <div class="hero-img">
      <img src="../image/shop-hero.jpg" alt="Shop Image">
    </div>
  </section>

  <!-- Products Section -->
  <section class="products" id="products">
    <h2>All Products</h2>
    <div class="product-grid">
      <?php
      $select_products = $conn->prepare("SELECT * FROM `products` WHERE status = 'active' ORDER BY id DESC");
      $select_products->execute();
      if ($select_products->rowCount() > 0) {
        while ($row = $select_products->fetch(PDO::FETCH_ASSOC)) {
      ?>
          <form method="post" class="product-card">
            <img src="../uploaded_files/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
            <div class="info">
              <h3><?php echo htmlspecialchars($row['name']); ?></h3>
              <p class="price">₹<?php echo htmlspecialchars($row['price']); ?></p>
              <p class="desc"><?php echo htmlspecialchars(substr($row['product_detail'], 0, 70)); ?>...</p>
              <div class="buttons">
                <a href="product_details.php?id=<?php echo $row['id']; ?>" class="btn read-btn"><i class="fa-solid fa-book-open"></i> Read More</a>
                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($row['name']); ?>">
                <input type="hidden" name="price" value="<?php echo htmlspecialchars($row['price']); ?>">
                <input type="hidden" name="image" value="<?php echo htmlspecialchars($row['image']); ?>">
                <button type="submit" name="add_to_cart" class="btn cart-btn"><i class="fa-solid fa-cart-plus"></i> Add to Cart</button>
              </div>
            </div>
          </form>
      <?php
        }
      } else {
        echo "<p>No active products available yet!</p>";
      }
      ?>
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

</body>
</html>
