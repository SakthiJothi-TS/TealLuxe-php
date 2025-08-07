<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tealluxe";

// DB connection
$connect = mysqli_connect($host, $user, $pass, $dbname);
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get product ID from query string
if (!isset($_GET['id'])) {
    die("Product ID not specified.");
}
$id = $_GET['id'];

// Fetch product details
$sql = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($connect, $sql);
if (!$result || mysqli_num_rows($result) == 0) {
    die("Product not found.");
}
$product = mysqli_fetch_assoc($result);

// Handle form submission
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $skin_type = $_POST['skin_type'];
    $price = $_POST['price'];
    // $rating = $_POST['rating'];
    // $rating_count = $_POST['rating_count'];

    // Check for image upload
    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $image_path = '../uploads/' . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);

        $update = "UPDATE products SET name='$name', skin_type='$skin_type', price=$price,image='$image_name' WHERE id=$id";
    } else {
        $update = "UPDATE products SET name='$name', skin_type='$skin_type', price=$price WHERE id=$id";
    }

    if (mysqli_query($connect, $update)) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Update failed: " . mysqli_error($connect);
    }
}
?>

<!-- Edit Product Form -->
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
         /* Base form styling */
form#editForm {
  max-width: 500px;
  margin: 20px auto;
  padding: 20px;
  background-color: #ffffff;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  font-family: Arial, sans-serif;
}

form#editForm label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
  color: #333333;
}

form#editForm input[type="text"],
form#editForm input[type="number"],
form#editForm input[type="file"],
form#editForm select {
  width: 100%;
  padding: 8px;
  margin-bottom: 15px;
  border: 1px solid #ccc;
  border-radius: 5px;
  box-sizing: border-box;
  font-size: 14px;
}

form#editForm .error {
  color: red;
  font-size: 13px;
  margin-top: -10px;
  margin-bottom: 10px;
}

form#editForm img {
  max-width: 100%;
  height: auto;
  border-radius: 5px;
  margin-bottom: 10px;
}

form#editForm button {
  background-color: #176E79;
  color: #ffffff;
  border: none;
  padding: 10px 15px;
  border-radius: 5px;
  font-size: 15px;
  cursor: pointer;
  width: 100%;
}

form#editForm button:hover {
  background-color: #145c67;
}

/* Responsive adjustments */
@media screen and (max-width: 480px) {
  form#editForm {
    padding: 15px;
  }

  form#editForm button {
    font-size: 14px;
  }
}

@media screen and (max-width: 320px) {
  form#editForm {
    padding: 10px;
  }

  form#editForm input,
  form#editForm select {
    font-size: 13px;
    padding: 7px;
  }

  form#editForm button {
    font-size: 13px;
    padding: 8px;
  }
}


    </style>
</head>
<body>
    <h2 style="text-align:center;">Edit Product</h2>

<form id="editForm" action="" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
    <label for="name">Product Name</label><br>
    <input type="text" name="name" id="name" value="<?= htmlspecialchars($product['name']) ?>" required>
    <div id="nameError" class="error"></div><br>

    <label for="skin_type">Skin Type</label><br>
    <input type="text" name="skin_type" id="skin_type" value="<?= htmlspecialchars($product['skin_type']) ?>" required>
    <div id="skinTypeError" class="error"></div><br>

    <label for="makeup_type">Makeup Type:</label><br>
    <select name="makeup_type" id="makeup_type" required>
        <option value="">-- Select Makeup Type --</option>
        <option value="Foundation" <?= $product['makeup_type'] == 'Foundation' ? 'selected' : '' ?>>Face</option>
        <option value="Lipstick" <?= $product['makeup_type'] == 'Lipstick' ? 'selected' : '' ?>>Lips</option>
        <option value="Eyeliner" <?= $product['makeup_type'] == 'Eyeliner' ? 'selected' : '' ?>>Eyes</option>
        <option value="Blush" <?= $product['makeup_type'] == 'Blush' ? 'selected' : '' ?>>Nails</option>
        <option value="Concealer" <?= $product['makeup_type'] == 'Concealer' ? 'selected' : '' ?>>Hair</option>
    </select><br><br>

    <label for="color">Color:</label><br>
    <select name="color" id="color" required>
        <option value="">-- Select Color --</option>
        <option value="Red" <?= $product['color'] == 'Red' ? 'selected' : '' ?>>Red</option>
        <option value="Pink" <?= $product['color'] == 'Pink' ? 'selected' : '' ?>>Pink</option>
        <option value="Nude" <?= $product['color'] == 'Nude' ? 'selected' : '' ?>>Coral</option>
        <option value="Brown" <?= $product['color'] == 'Brown' ? 'selected' : '' ?>>Brown</option>
        <option value="Black" <?= $product['color'] == 'Black' ? 'selected' : '' ?>>Black</option>
        <option value="Purple" <?= $product['color'] == 'Purple' ? 'selected' : '' ?>>Purple</option>
    </select><br><br>

    <label for="price">Price</label><br>
    <input type="number" name="price" value="<?= $product['price'] ?>" required><br>

    <p>Current Image:</p><br>
    <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" alt="Product Image"><br>

    <label for="image">Upload New Image</label><br>
    <input type="file" name="image" id="image"><br><br>

    <button type="submit" name="update">Update Product</button>
</form>



    <script>
        function validateForm() {
            let isValid = true;

            const name = document.getElementById('name').value.trim();
            const skinType = document.getElementById('skin_type').value.trim();
            const nameError = document.getElementById('nameError');
            const skinTypeError = document.getElementById('skinTypeError');

            const lettersOnly = /^[A-Za-z\s]+$/;

            nameError.textContent = "";
            skinTypeError.textContent = "";

            if (!lettersOnly.test(name)) {
                nameError.textContent = "Name should contain only letters.";
                isValid = false;
            }

            if (!lettersOnly.test(skinType)) {
                skinTypeError.textContent = "Skin type should contain only letters.";
                isValid = false;
            }

            return isValid;
        }
    </script>
</body>
</html>
