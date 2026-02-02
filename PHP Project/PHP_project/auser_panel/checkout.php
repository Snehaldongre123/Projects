<?php
include '../components/connect.php';
session_start();

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Fetch cart data
$select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
$select_cart->execute([$user_id]);

$grand_total = 0;
$cart_items = [];

if ($select_cart->rowCount() > 0) {
  while ($row = $select_cart->fetch(PDO::FETCH_ASSOC)) {
    $sub_total = $row['price'] * $row['quantity'];
    $grand_total += $sub_total;
    $cart_items[] = $row;
  }
}

// Handle checkout form submission
if (isset($_POST['place_order'])) {
  if (empty($cart_items)) {
    $message = "Your cart is empty!";
  } else {
    $insert_order = $conn->prepare("INSERT INTO `orders` (user_id, total_price, placed_on) VALUES (?, ?, NOW())");
    $insert_order->execute([$user_id, $grand_total]);

    $order_id = $conn->lastInsertId();

    foreach ($cart_items as $item) {
      $insert_details = $conn->prepare("INSERT INTO `order_details` (order_id, product_name, price, quantity, image) VALUES (?, ?, ?, ?, ?)");
      $insert_details->execute([$order_id, $item['name'], $item['price'], $item['quantity'], $item['image']]);
    }

    // Clear cart after placing order
    $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
    $delete_cart->execute([$user_id]);

    $message = "Order placed successfully! 🎉";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout | Recipe Sharing Website</title>
  <link rel="stylesheet" href="../CSS/shop.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .checkout {
      padding: 60px 40px;
      background: #fff0f5;
    }

    .checkout h2 {
      text-align: center;
      color: #333;
      font-size: 32px;
      margin-bottom: 30px;
    }

    .checkout-summary {
      max-width: 800px;
      margin: auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      padding: 30px;
    }

    .checkout-summary table {
      width: 100%;
      border-collapse: collapse;
    }

    .checkout-summary th, .checkout-summary td {
      text-align: left;
      padding: 12px;
      border-bottom: 1px solid #eee;
    }

    .checkout-summary th {
      color: #ff4d6d;
      font-weight: 600;
    }

    .total {
      text-align: right;
      margin-top: 25px;
      font-size: 20px;
      font-weight: 600;
      color: #ff4d6d;
    }

    .checkout-form {
      margin-top: 40px;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    .checkout-form input, .checkout-form textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid #ddd;
      font-size: 15px;
    }

    .checkout-form button {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #ff4d6d, #ff758c);
      border: none;
      color: white;
      font-size: 17px;
      font-weight: 600;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }

    .checkout-form button:hover {
      background: linear-gradient(135deg, #ff2f5b, #ff6482);
      transform: scale(1.03);
    }

    .message {
      text-align: center;
      margin: 20px auto;
      background: #e8ffe8;
      color: #228b22;
      padding: 12px 18px;
      border-radius: 8px;
      width: fit-content;
      font-weight: 500;
    }

    .empty {
      text-align: center;
      margin-top: 60px;
      font-size: 18px;
      color: #666;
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
      <?php if ($user_id): ?>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      <?php else: ?>
        <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <!-- Checkout Section -->
  <section class="checkout">
    <h2>Checkout</h2>

    <?php if (isset($message)) echo "<div class='message'>$message</div>"; ?>

    <?php if (!empty($cart_items)): ?>
      <div class="checkout-summary">
        <table>
          <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Subtotal</th>
          </tr>

          <?php foreach ($cart_items as $item): ?>
          <tr>
            <td><?php echo htmlspecialchars($item['name']); ?></td>
            <td><?php echo htmlspecialchars($item['quantity']); ?></td>
            <td>₹<?php echo htmlspecialchars($item['price']); ?></td>
            <td>₹<?php echo $item['price'] * $item['quantity']; ?></td>
          </tr>
          <?php endforeach; ?>
        </table>

        <div class="total">Total: ₹<?php echo $grand_total; ?></div>
      </div>

      <form method="POST" class="checkout-form">
        <h3 style="color:#ff4d6d;margin-bottom:15px;">Shipping Information</h3>
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="address" placeholder="Shipping Address" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <textarea name="notes" rows="3" placeholder="Any special notes (optional)"></textarea>
        <button type="submit" name="place_order"><i class="fa-solid fa-check"></i> Confirm Order</button>
      </form>
    <?php else: ?>
      <p class="empty">Your cart is empty! <a href="shop.php" class="btn" style="margin-left:10px;">Shop Now</a></p>
    <?php endif; ?>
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
