<?php
include '../components/connect.php';
session_start();

// Fetch active recipes
$select_recipes = $conn->prepare("SELECT * FROM `recipes` WHERE status = 'active' ORDER BY id DESC");
$select_recipes->execute();
$recipes = $select_recipes->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recipes | RecipeShare</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../CSS/index.css"> <!-- ✅ using same header/footer style -->
  <style>
    /* ===== Recipes Section ===== */
    .recipes {
        background: #fff;
        padding: 60px 40px;
        text-align: center;
    }

    .recipes h2 {
        font-size: 32px;
        color: #ff4d6d;
        margin-bottom: 30px;
    }

    /* --- Recipe Grid --- */
    .recipe-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr); /* ✅ 2 per row */
        gap: 30px;
        justify-content: center;
        align-items: stretch;
        margin-top: 20px;
    }

    /* --- Recipe Card --- */
    .recipe-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
        text-align: left;
    }

    .recipe-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }

    .recipe-card img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    .recipe-card .info {
        padding: 18px;
        flex-grow: 1;
    }

    .recipe-card .info h3 {
        font-size: 22px;
        color: #222;
        margin-bottom: 8px;
    }

    .recipe-card .info p {
        color: #555;
        font-size: 15px;
        line-height: 1.4;
    }

    /* --- Buttons --- */
    .recipe-buttons {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 18px 20px;
        gap: 10px;
    }

    .recipe-buttons .btn {
        flex: 1;
        text-align: center;
    }

    /* --- Responsive --- */
    @media (max-width: 900px) {
        .recipe-grid {
            grid-template-columns: 1fr; /* ✅ single column on smaller screens */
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
      <a href="recipes.php" class="active"><i class="fa-solid fa-utensils"></i> Recipes</a>
      <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
      <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
    </nav>
  </header>

  <!-- Heading -->
  <section class="heading">
    <h1>Discover Delicious Recipes</h1>
    <p>Cook, Share, and Enjoy — explore tasty creations from our community 🍰</p>
  </section>

  <!-- Recipes Section -->
  <section class="recipes">
    <h2>All Recipes</h2>
    <div class="recipe-grid">
      <?php if (count($recipes) > 0): ?>
        <?php foreach ($recipes as $row): ?>
          <div class="recipe-card">
            <img src="../uploaded_files/<?= htmlspecialchars($row['image']); ?>" alt="<?= htmlspecialchars($row['name']); ?>">
            <div class="info">
              <h3><?= htmlspecialchars($row['name']); ?></h3>
              <p><?= htmlspecialchars(substr($row['description'], 0, 80)); ?>...</p>
            </div>
            <div class="recipe-buttons">
              <a href="read_recipe.php?id=<?= $row['id']; ?>" class="btn"><i class="fa-solid fa-book-open"></i> Read</a>
              <?php if (!empty($row['video'])): ?>
                <a href="read_recipe.php?id=<?= $row['id']; ?>#video" class="btn"><i class="fa-solid fa-video"></i> Watch</a>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p style="grid-column: 1/-1; text-align:center; font-size:18px;">No recipes available yet 😋</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-logo">
        <img src="../image/logo.png" alt="Logo">
        <h3>Recipe<span>Share</span></h3>
      </div>
      <p>Cook, Share, and Enjoy your favorite recipes with the world.</p>
      <div class="socials">
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-youtube"></i></a>
      </div>
      <p class="footer-bottom">© 2025 RecipeShare | All Rights Reserved.</p>
    </div>
  </footer>

</body>
</html>
