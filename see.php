<?php
$image = isset($_GET['img']) ? $_GET['img'] : 'default.png'; // fallback image
$name = isset($_GET['name']) ? $_GET['name'] : '';
$skin = isset($_GET['skin']) ? $_GET['skin'] : '';
$price = isset($_GET['price']) ? $_GET['price'] : '';
?>


<!DOCTYPE html>
<html>
<head>
  <title>Product Details</title>
  <style>
    .card {
      width: 300px;
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 20px;
      margin: 50px auto;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      font-family: Arial;
    }
    .card img {
      width: 50%;
      height: auto;
      border-radius: 10px;
    }
    .card h3 {
      margin-top: 10px;
    }
    .card p {
      margin: 5px 0;
    }
    .back-link {
      display: block;
      text-align: center;
      margin-top: 20px;
    }
  </style>
</head>
<body>

<div class="card">
  <img src="uploads/<?= htmlspecialchars($image) ?>" alt="Product Image">
  <h3><?= htmlspecialchars($name) ?></h3>
  <p><strong>Skin Type:</strong> <?= htmlspecialchars($skin) ?></p>
  <p><strong>Price:</strong> ₹<?= htmlspecialchars($price) ?></p>
</div>




<a href="dashboard.php" class="back-link">← Back to all products</a>

</body>
</html>
