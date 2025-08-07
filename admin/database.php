<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tealluxe";

$connect = mysqli_connect($host, $user, $pass, $dbname);

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $skin_type = $_POST['skin_type'];
    $price = $_POST['price'];
    $makeup_type = $_POST['makeup_type'];
    $color = $_POST['color'];

    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $upload_path = '../uploads/' . $image;

    move_uploaded_file($tmp_name, $upload_path);

    $sql = "INSERT INTO products (image, name, skin_type, price, makeup_type, color) 
            VALUES ('$image', '$name', '$skin_type', '$price', '$makeup_type', '$color')";

    if (mysqli_query($connect, $sql)) {
        echo '
        <script>
        alert("Product added successfully.");
        window.location.href="./dashboard.php";
        </script>';
    } else {
        $message = "Error: " . mysqli_error($connect);
    }
}
?>
