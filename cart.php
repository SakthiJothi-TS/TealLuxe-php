<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Your Cart</title>
  <style>
    table {
      width: 80%;
      margin: 50px auto;
      border-collapse: collapse;
    }
    th, td {
      border: 1px solid #333;
      padding: 12px;
      text-align: center;
    }
  </style>
</head>
<body>

<h2 style="text-align:center;">🛒 Your Cart Items</h2>

<?php if (!empty($_SESSION['cart'])): ?>
  <table>
    <tr>
      <th>Product</th>
      <th>Description</th>
      <th>Price</th>
    </tr>
    <?php foreach ($_SESSION['cart'] as $item): ?>
      <tr>
        <td><?php echo htmlspecialchars($item['productname']); ?></td>
        <td><?php echo htmlspecialchars($item['description']); ?></td>
        <td>₹<?php echo htmlspecialchars($item['price']); ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php else: ?>
  <p style="text-align:center;">Your cart is empty.</p>
<?php endif; ?>

</body>
</html>
