<?php
include '../components/connect.php';
session_start();

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Handle item removal
if (isset($_POST['remove_item'])) {
  $cart_id = $_POST['cart_id'];
  $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE id = ?");
  $delete_cart_item->execute([$cart_id]);
}

// Handle quantity update
if (isset($_POST['update_qty'])) {
  $cart_id = $_POST['cart_id'];
  $qty = max(1, intval($_POST['qty']));
  $update_qty = $conn->prepare("UPDATE `cart` SET quantity = ? WHERE id = ?");
  $update_qty->execute([$qty, $cart_id]);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart | Recipe Sharing Website</title>
  <link rel="stylesheet" href="../CSS/shop.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .cart {
      padding: 60px 40px;
      background: #fff0f5;
    }

    .cart h2 {
      text-align: center;
      color: #333;
      font-size: 32px;
      margin-bottom: 30px;
    }

    .cart-table {
      width: 100%;
      max-width: 900px;
      margin: auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
      border-radius: 12px;
      overflow: hidden;
    }

    .cart-table th, .cart-table td {
      padding: 15px;
      text-align: center;
      border-bottom: 1px solid #eee;
    }

    .cart-table th {
      background: linear-gradient(90deg, #ff4d6d, #ff758c);
      color: #fff;
    }

    .cart-table img {
      width: 70px;
      border-radius: 8px;
    }

    .cart-actions {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
    }

    .cart-total {
      text-align: right;
      font-size: 20px;
      margin-top: 30px;
      font-weight: 600;
      color: #ff4d6d;
    }

    .checkout {
      text-align: right;
      margin-top: 20px;
    }

    .checkout .btn {
      font-size: 16px;
      padding: 12px 20px;
    }

    .empty-cart {
      text-align: center;
      color: #555;
      margin-top: 60px;
      font-size: 18px;
    }

    @media (max-width: 768px) {
      .cart-table, .cart-table tr, .cart-table td, .cart-table th {
        display: block;
        width: 100%;
      }

      .cart-table tr {
        margin-bottom: 20px;
        border-bottom: 2px solid #eee;
      }

      .cart-table td {
        text-align: left;
        padding: 10px;
      }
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
      <a href="cart.php" class="active"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
      <?php if ($user_id): ?>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      <?php else: ?>
        <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <!-- Cart Section -->
  <section class="cart">
    <h2>Your Shopping Cart</h2>

    <?php
    $grand_total = 0;
    $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
    $select_cart->execute([$user_id]);

    if ($select_cart->rowCount() > 0) {
      echo '<table class="cart-table">';
      echo '<tr><th>Image</th><th>Name</th><th>Price</th><th>Qty</th><th>Total</th><th>Actions</th></tr>';

      while ($row = $select_cart->fetch(PDO::FETCH_ASSOC)) {
        $sub_total = $row['price'] * $row['quantity'];
        $grand_total += $sub_total;

        echo '
        <tr>
          <td><img src="../uploaded_files/' . htmlspecialchars($row['image']) . '" alt=""></td>
          <td>' . htmlspecialchars($row['name']) . '</td>
          <td>₹' . htmlspecialchars($row['price']) . '</td>
          <td>
            <form method="POST" class="cart-actions">
              <input type="hidden" name="cart_id" value="' . $row['id'] . '">
              <input type="number" name="qty" value="' . $row['quantity'] . '" min="1" style="width:60px;padding:5px;border:1px solid #ccc;border-radius:5px;text-align:center;">
              <button type="submit" name="update_qty" class="btn"><i class="fa-solid fa-rotate"></i></button>
            </form>
          </td>
          <td>₹' . $sub_total . '</td>
          <td>
            <form method="POST">
              <input type="hidden" name="cart_id" value="' . $row['id'] . '">
              <button type="submit" name="remove_item" class="btn" style="background:#ff4d4d;"><i class="fa-solid fa-trash"></i></button>
            </form>
          </td>
        </tr>
        ';
      }

      echo '</table>';
      echo '<div class="cart-total">Grand Total: ₹' . $grand_total . '</div>';
      echo '<div class="checkout"><a href="checkout.php" class="btn"><i class="fa-solid fa-credit-card"></i> Proceed to Checkout</a></div>';
    } else {
      echo '<p class="empty-cart">Your cart is empty! <a href="shop.php" class="btn" style="margin-left:10px;">Shop Now</a></p>';
    }
    ?>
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
