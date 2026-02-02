<?php
include '../components/connect.php';
session_start();

if (!isset($_GET['id'])) {
  header('Location: shop.php');
  exit;
}

$id = $_GET['id'];
$select_product = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
$select_product->execute([$id]);
$product = $select_product->fetch(PDO::FETCH_ASSOC);
if (!$product) {
  echo "<h2>Product not found!</h2>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($product['name']); ?> | RecipeShare</title>
  <link rel="stylesheet" href="../CSS/shop.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .product-details {
      display: flex;
      gap: 40px;
      padding: 60px 80px;
      background: #fff0f5;
      flex-wrap: wrap;
      align-items: center;
    }

    .product-details img {
      width: 400px;
      border-radius: 12px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    }

    .details-content {
      max-width: 500px;
    }

    .details-content h2 {
      color: #222;
      font-size: 30px;
      margin-bottom: 10px;
    }

    .details-content p {
      color: #555;
      line-height: 1.6;
    }

    .price {
      color: #ff4d6d;
      font-size: 22px;
      font-weight: bold;
      margin: 15px 0;
    }

    .btns {
      display: flex;
      gap: 10px;
      margin-top: 15px;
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
    <a href="shop.php" class="active"><i class="fa-solid fa-store"></i> Shop</a>
    <a href="view_recipies.php"><i class="fa-solid fa-utensils"></i> Recipes</a>
    <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
  </nav>
</header>

<section class="product-details">
  <img src="../uploaded_files/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
  <div class="details-content">
    <h2><?php echo htmlspecialchars($product['name']); ?></h2>
    <p><?php echo htmlspecialchars($product['product_detail']); ?></p>
    <p class="price">₹<?php echo htmlspecialchars($product['price']); ?></p>

    <div class="btns">
      <form method="post" action="cart.php">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <input type="hidden" name="product_name" value="<?php echo $product['name']; ?>">
        <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
        <input type="hidden" name="product_image" value="<?php echo $product['image']; ?>">
        <button type="submit" name="add_to_cart" class="btn">
          <i class="fa-solid fa-cart-plus"></i> Add to Cart
        </button>
      </form>
      <a href="shop.php" class="btn"><i class="fa-solid fa-arrow-left"></i> Back to Shop</a>
    </div>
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
