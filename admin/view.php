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
    body {
      margin: 0;
      padding: 0;
      font-family: Arial;
      background-color: #f5f5f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      flex-direction: column;
    }

    .card {
      width: 300px;
      background-color: white;
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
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
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #176E79;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .back-link:hover {
      background-color: #0a5761;
    }
  </style>
</head>
<body>

  <div class="card">
    <img src="../uploads/<?= htmlspecialchars($image) ?>" alt="Product Image">
    <h3><?= htmlspecialchars($name) ?></h3>
    <p><strong>Skin Type:</strong> <?= htmlspecialchars($skin) ?></p>
    <p><strong>Price:</strong> ₹<?= htmlspecialchars($price) ?></p>
  </div>

 <a href="dashboard.php#products" class="back-link">← Back to products page</a>


</body>
</html>
