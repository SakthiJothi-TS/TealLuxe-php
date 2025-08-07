<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tealluxe";

$connect = mysqli_connect($host, $user, $pass, $dbname);
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($connect, "utf8mb4");

$success = false;
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id    = (int) $_POST['product_id'];
    $product_name  = mysqli_real_escape_string($connect, $_POST['product_name'] ?? '');
    $customer_name = mysqli_real_escape_string($connect, $_POST['customer_name'] ?? '');
    $address       = mysqli_real_escape_string($connect, $_POST['address'] ?? '');
    $payment_mode  = mysqli_real_escape_string($connect, $_POST['payment_mode'] ?? '');
    $estimated_date = date('Y-m-d', strtotime('+5 days')); // adjust as needed

    $insert = "
      INSERT INTO orders 
        (product_id, product_name, customer_name, address, payment_mode, estimated_date, order_date)
      VALUES 
        ($product_id, '$product_name', '$customer_name', '$address', '$payment_mode', '$estimated_date', CURRENT_DATE())
    ";

    if (mysqli_query($connect, $insert)) {
        $message = "✅ Your Order placed successfully!";
        $success = true;
    } else {
        $message = "❌ Failed to place order: " . mysqli_error($connect);
    }
} else {
    header("Location: buy.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Order Status</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    body {
      background: #f0f4f8;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.5);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      z-index: 10;
    }

    .modal {
      background: #fff;
      border-radius: 12px;
      padding: 30px 25px;
      max-width: 400px;
      width: 100%;
      box-shadow: 0 12px 32px rgba(0,0,0,0.15);
      text-align: center;
      position: relative;
    }

    .modal h2 {
      margin: 0 0 10px;
      font-size: 1.5rem;
      color: #074f4f;
    }

    .modal p {
      margin: 10px 0 20px;
      font-size: 1rem;
      color: #333;
      word-break: break-word;
    }

    .btn {
      display: inline-block;
      padding: 12px 22px;
      border: none;
      background: #008080;
      color: white;
      font-weight: 600;
      border-radius: 6px;
      cursor: pointer;
      text-decoration: none;
      font-size: 1rem;
      transition: background .2s;
    }
    .btn:hover {
      background: #006d6d;
    }

    .close {
      position: absolute;
      top: 10px;
      right: 12px;
      background: none;
      border: none;
      font-size: 18px;
      cursor: pointer;
      color: #666;
    }

    .error-text {
      color: #b00020;
      font-size: 0.9rem;
      margin-bottom: 12px;
    }
  </style>
</head>
<body>

<div class="modal-backdrop" id="modal">
  <div class="modal">
    <button class="close" onclick="goHome()">×</button>
    <?php if ($success): ?>
      <h2>Success!</h2>
      <p><?= htmlspecialchars($message) ?></p>
    <?php else: ?>
      <h2>Oops!</h2>
      <p class="error-text"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <a href="index.php" class="btn">Back to Home</a>
  </div>
</div>

<script>
  function goHome() {
    window.location.href = 'index.php';
  }

  <?php if ($success): ?>
    setTimeout(() => {
      window.location.href = 'index.php';
    }, 5000);
  <?php endif; ?>
</script>

</body>
</html>
