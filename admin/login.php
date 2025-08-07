<?php
session_name('user_session');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "tealluxe";

$connect = mysqli_connect($host, $user, $pass, $dbname);
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: dashboard.php");
    exit();
}

$emailErr = $passwordErr = "";
$email = $password = "";
$loginError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valid = true;

    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
        $valid = false;
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
            $valid = false;
        }
    }

    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
        $valid = false;
    } else {
        $password = trim($_POST["password"]);
    }

    if ($valid) {
        $stmt = mysqli_prepare($connect, "SELECT * FROM admin WHERE email = ? AND password = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $email, $password);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if ($result && mysqli_num_rows($result) === 1) {
                $adminRow = mysqli_fetch_assoc($result);
                $_SESSION['username'] = $adminRow['name'] ?? $adminRow['email'];
                $_SESSION['role']     = 'admin';
                $_SESSION['admin_id'] = $adminRow['id'];

                header("Location: dashboard.php");
                exit();
            } else {
                $loginError = "Invalid email or password.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $loginError = "Server error. Try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Tealluxe</title>
    <link rel="stylesheet" href="../css/login.css">
<style>
body {
  background-color: #f5f5f5;
  margin: 0;
  font-family: Arial, sans-serif;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding-top: 140px;
}

h2 {
  text-align: center;
  color: #00675f;
  margin-top: 20px;
}

form {
  max-width: 360px;
  width: 90%;
  margin: 20px auto;
  padding: 25px;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 10px 30px rgba(0,128,128,0.1);
}

label {
  display: block;
  margin-top: 12px;
  font-weight: 600;
}

input[type="email"] {
  width: 100%;
  padding: 10px;
  margin-top: 6px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
}

input[type="password"] {
  width: 93%;
  padding: 10px;
  margin-top: 6px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
}

input[type="submit"] {
  margin-top: 16px;
  background: teal;
  color: white;
  border: none;
  padding: 12px;
  width: 100%;
  border-radius: 5px;
  cursor: pointer;
  font-weight: bold;
  font-size: 16px;
}

input[type="submit"]:hover {
  background: #00595a;
}

.error {
  color: red;
  font-size: 14px;
  display: block;
  margin-top: 4px;
}

.note {
  font-size: 14px;
  text-align: center;
  margin-top: 12px;
}

.note a {
  color: blue;
  text-decoration: none;
}

.sticky-bar {
  position: fixed;
  top: 0;
  width: 100%;
  background-color: #176E79;
  color: white;
  text-align: center;
  padding: 12px;
  font-size: 16px;
  z-index: 999;
}

@media (max-width: 480px) {
  form {
    padding: 20px;
  }

  h2 {
    font-size: 20px;
  }

  .sticky-bar {
    font-size: 14px;
    padding: 10px;
  }

  input[type="submit"] {
    font-size: 14px;
    padding: 10px;
  }
}

</style>


</head>
<body>

    <!-- <div class="sticky-bar">Buy 3 at ₹999 only!</div> -->

    <h2>Admin Login - Tealluxe</h2>

    <form method="POST" action="">
        <label>Email</label><br>
        <input type="email" name="email" placeholder="Enter Email" value="<?= htmlspecialchars($email) ?>">
        <span class="error"><?= $emailErr ?></span><br><br>

        <label>Password</label><br>
        <input type="password" name="password" placeholder="Enter Password">
        <span class="error"><?= $passwordErr ?></span><br>

        <input type="submit" value="Login">

        <div class="note">
            <span class="error"><?= $loginError ?></span>
        </div>
    </form>

</body>
</html>
