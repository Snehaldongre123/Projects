<?php
include '../components/connect.php';
session_start();

if (!isset($_GET['id'])) {
  die('Recipe not found.');
}

$recipe_id = (int) $_GET['id'];
$select_recipe = $conn->prepare("SELECT * FROM `recipes` WHERE id = ? AND status = 'active' LIMIT 1");
$select_recipe->execute([$recipe_id]);
$recipe = $select_recipe->fetch(PDO::FETCH_ASSOC);

if (!$recipe) {
  die('Recipe not found or inactive.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($recipe['name']); ?> - Recipe</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: "Poppins", sans-serif;
      margin: 0;
      background: #fff6f9;
      color: #333;
      line-height: 1.6;
    }
    header {
      background: #fff;
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .container {
      max-width: 900px;
      margin: 50px auto;
      background: #fff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .container img {
      width: 100%;
      border-radius: 15px;
      margin-bottom: 20px;
    }
    h1 {
      color: #ff4d6d;
      margin-bottom: 10px;
    }
    h3 {
      color: #ff4d6d;
      margin-top: 25px;
    }
    video {
      width: 100%;
      border-radius: 15px;
      margin-top: 20px;
    }
    .btn-back {
      display: inline-block;
      margin-top: 20px;
      background: #ff4d6d;
      color: #fff;
      padding: 10px 20px;
      border-radius: 25px;
      text-decoration: none;
    }
    .btn-back:hover {
      background: #e63956;
    }
  </style>
</head>
<body>

<header>
  <h2>🍓 Recipe World</h2>
  <a href="vieew_recipies.php" class="btn-back">← Back to Recipes</a>
</header>

<div class="container">
  <img src="../uploaded_files/<?= htmlspecialchars($recipe['image']); ?>" alt="<?= htmlspecialchars($recipe['name']); ?>">
  <h1><?= htmlspecialchars($recipe['name']); ?></h1>
  <p><?= nl2br(htmlspecialchars($recipe['description'])); ?></p>

  <h3>🧂 Ingredients</h3>
  <p><?= nl2br(htmlspecialchars($recipe['ingredients'])); ?></p>

  <h3>👩‍🍳 Steps</h3>
  <p><?= nl2br(htmlspecialchars($recipe['steps'])); ?></p>

  <?php if (!empty($recipe['video'])): ?>
    <h3 id="video">🎥 Watch Video</h3>
    <video controls>
      <source src="../uploaded_files/<?= htmlspecialchars($recipe['video']); ?>" type="video/mp4">
      Your browser does not support video playback.
    </video>
  <?php endif; ?>

  <a href="view_recipies.php" class="btn-back">← Back to All Recipes</a>
</div>

</body>
</html>
