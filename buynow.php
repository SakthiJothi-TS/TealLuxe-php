<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tealluxe";

$connect = mysqli_connect($host, $user, $pass, $dbname);
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

$all_products_query = "SELECT * FROM products WHERE status='active' ORDER BY id ASC";
$all_products_result = mysqli_query($connect, $all_products_query);

$product = null;

if (isset($_GET['product_id'])) {
    $product_id = (int) $_GET['product_id'];
    $query = "SELECT * FROM products WHERE id = $product_id AND status = 'active'";
    $result = mysqli_query($connect, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
    } else {
        echo "<h3>Product not found or inactive.</h3>";
        exit;
    }
} else {
    echo "<h3>Invalid request. Product ID missing.</h3>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Buy Now</title>
  <link rel="stylesheet" href="./css/style.css">
  <link rel="stylesheet" href="./css/footer.css">
  <link rel="shortcut icon" href="./src/images/java-logo.png" type="image/x-icon">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
        background-color: #e0f2f1;
        margin: 0;
        padding: 0;
    }
    .buy-container {
        background-color: #ffffff;
        max-width: 500px;
        margin: 100px auto;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0px 4px 12px rgba(0, 150, 136, 0.3);
    }
    .buy-container h2 {
        margin-bottom: 10px;
        color: #00695c;
    }
    .buy-container h3 {
        color: #00796b;
    }
    input, select, button {
        width: 100%;
        padding: 12px;
        margin-top: 12px;
        border: 1px solid #b2dfdb;
        border-radius: 5px;
        box-sizing: border-box;
    }
    input[name="address"] {
        height: 70px;
    }
    button {
        background-color: #008080;
        color: white;
        border: none;
        cursor: pointer;
        font-weight: bold;
    }
    button:hover {
        background-color: #00796b;
    }
    label {
        margin-top: 10px;
        display: block;
        color: #004d40;
    }
    .error {
        color: red;
        margin-top: 5px;
        font-size: 14px;
        display: none;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<header>
  <nav class="navbar">
    <div class="logo_img">
      <a href="./index.html">
        <img src="./src/images/java-logo.png" alt="logo_img" />
        <h4 class="logo">TealLuxe</h4>
      </a>
    </div>

    <input type="checkbox" id="nav-btn">
    <label for="nav-btn" class="nav-icon">
      <i class="bi bi-list open-icon"></i>
      <i class="bi bi-x close-icon"></i>
    </label>

    <ul class="nav-links">
      <li><a class="blink" href="./index.php">Home</a></li>
      <li><a class="blink" href="./shop.php">Shop</a></li>
      <li><a class="blink" href="#">About Us</a></li>
      <!-- <li><a class="blink" href="#">Offers</a></li> -->
      <li><a class="blink" href="./contact.php">Contact Us</a></li>
    </ul>

    <!-- <div class="search-cart">
      <form class="search-box" onsubmit="return validateSearch()">
        <input type="text" id="search-input" placeholder=" " autocomplete="off" required>
        <button type="submit"><i class="bi bi-search"></i></button>
      </form> -->
      <a href="login.php" title="Logout" style="margin-left: 18px; color: white; text-decoration: none; display: flex; align-items: center;">
        Logout
        <i class="bi bi-box-arrow-right" style="margin-left: 10px; color: white; font-size: 20px;"></i>
      </a>
    </div>
  </nav>
</header>

<!-- Buy Now Form -->
<div class="buy-container">
  <h2>Buy Now: <?= htmlspecialchars($product['name']) ?></h2>
  <h3>Price: ₹<?= htmlspecialchars($product['price']) ?></h3>

  <form id="orderForm" method="post" action="orders.php" onsubmit="return validateForm()">
  <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
<input type="hidden" name="product_name" value="<?= htmlspecialchars($product['name'], ENT_QUOTES) ?>">


    <label>Your Name</label>
    <input type="text" name="customer_name" id="customer_name" required>
    <div id="nameError" class="error">Name should not contain numbers.</div>

    

    <label>Address</label>
    <input type="text" name="address" required>

    <label>Choose Payment Method</label>
    <select name="payment_mode" required>
      <option value="">-- Select Payment --</option>
      <option value="COD">Cash on Delivery</option>
      <option value="GPay">Google Pay</option>
      <option value="PhonePe">PhonePe</option>
      <option value="Paytm">Paytm</option>
    </select>

    <button type="submit">Confirm Order</button>
  </form>
</div>

<!-- Footer -->
<footer class="footer">
  <div class="footer-container">
    <div class="footer-column">
      <div class="lo-go">
        <a href="./index.php">
          <img src="./src/images/java-logo.png" alt="logo_img" />
          <h4 class="logo">TealLuxe</h4>
        </a>
      </div>
      <p>Your trusted partner in skincare excellence.</p>
    </div>

    <div class="footer-column">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="./shop.php">Shop</a></li>
        <li><a href="./index.php#story-sec">About Us</a></li>
        <li><a href="./index.php#skincare-tips-section">Skincare Tips</a></li>
        <li><a href="./contact.php">Offers</a></li>
        <li><a href="./contact.php">Contact Us</a></li>
      </ul>
    </div>

    <div class="footer-column">
      <h3>Connect</h3>
      <p><a href="mailto:tealluxe@gmail.com"><i class="bi bi-envelope-fill"></i> tealluxe@gmail.com</a></p>
      <p><a href="tel:+6378973467"><i class="bi bi-telephone-fill"></i> +91-63789-73467</a></p>
      <div class="social-icons">
        <span><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-square-instagram"></i></a></span>
        <span><a href="https://www.facebook.com/" target="_blank"><i class="fa-brands fa-square-facebook"></i></a></span>
        <span><a href="https://www.youtube.com/" target="_blank"><i class="fa-brands fa-square-youtube"></i></a></span>
        <span><a href="https://in.pinterest.com/" target="_blank"><i class="fa-brands fa-square-pinterest"></i></a></span>
      </div>
    </div>

    <div class="footer-column">
      <h3>Newsletter</h3>
      <div class="newsletter">
        <form action="subscribe.php" method="POST">
          <input type="email" name="email" placeholder="Enter your email" required>
          <button type="submit">Subscribe</button>
        </form>
      </div>
      <a href="https://play.google.com/store" target="_blank"><img src="./src/images/google_play.png" alt="Google Play" class="store-badge"></a>
      <a href="https://www.apple.com/app-store/" target="_blank"><img src="./src/images/app_store.png" alt="App Store" class="store-badge"></a>
    </div>
  </div>

  <div class="footer-bottom">
    <p><a href="#">&copy; 2025 TealLuxe Beauty. All rights reserved.</a></p>
    <p><a href="#">Terms & Service</a> | <a href="#">Privacy Policy</a></p>
    <p>Design & Developed by <a href="https://www.behance.net/sakthijothi" target="_blank">Sakthi Jothi</a></p>
  </div>
</footer>

<!-- JavaScript -->
<script>
  function validateForm() {
    const nameInput = document.getElementById('customer_name');
    const nameError = document.getElementById('nameError');
    const nameValue = nameInput.value.trim();

    if (/\d/.test(nameValue)) {
      nameError.style.display = 'block';
      return false;
    } else {
      nameError.style.display = 'none';
      return true;
    }
  }
</script>

</body>
</html>
