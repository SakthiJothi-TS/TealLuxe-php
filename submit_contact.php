<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tealluxe";

// Connect to DB
$connect = mysqli_connect($host, $user, $pass, $dbname);
if (!$connect) {
  die("Connection failed: " . mysqli_connect_error());
}

// Get form data safely
$name = mysqli_real_escape_string($connect, $_POST['name']);
$email = mysqli_real_escape_string($connect, $_POST['email']);
$message = mysqli_real_escape_string($connect, $_POST['message']);

// Insert data into the table
$sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";

if (mysqli_query($connect, $sql)) {
  echo "Message sent successfully!";
} else {
  echo "Error: " . mysqli_error($connect);
}

// Close connection
mysqli_close($connect);
?>
