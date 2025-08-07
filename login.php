<?php
session_start();

$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "tealluxe";

$connect = mysqli_connect($host, $user, $pass, $dbname);
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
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
        $email    = mysqli_real_escape_string($connect, $email);
        $password = mysqli_real_escape_string($connect, $password);


        $adminQuery  = "SELECT * FROM admin WHERE email='$email' AND password='$password'";
        $adminResult = mysqli_query($connect, $adminQuery);

        if (mysqli_num_rows($adminResult) == 1) {
            $adminRow = mysqli_fetch_assoc($adminResult);

            // store in session
            $_SESSION['username'] = $adminRow['name'] ?? $adminRow['email'];
            $_SESSION['role']     = 'admin';

            header("Location: dashboard.php");
            exit();
        }

        $userQuery  = "SELECT * FROM users WHERE email='$email' AND password='$password'";
        $userResult = mysqli_query($connect, $userQuery);

        if (mysqli_num_rows($userResult) == 1) {
            $userRow = mysqli_fetch_assoc($userResult);

            // store in session
            $_SESSION['username'] = $userRow['username'] ?? $userRow['email'];
            $_SESSION['role']     = 'user';

            header("Location: index.php");
            exit();
        }

        $loginError = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login - Tealluxe</title>
    <link rel="stylesheet" href="./css/login.css">
    <style>
        .error {
            color: red;
            font-size: 16px;
        }

        input {
            width: 100%;
            padding: 8px;
        }
    </style>
</head>

<body>
    <h2 align="center">Login - Tealluxe</h2>

    <form method="POST" action="">
        <label>Email</label><br><br>
        <input type="email"
            name="email"
            placeholder="Enter Email"
            value="<?= htmlspecialchars($email) ?>"><br>
        <span class="error"><?= $emailErr ?></span><br><br>

<label for="password">Password</label><br><br>
<div style="position: relative; display: inline-block; width: 100%; max-width: 400px;">
  <input 
    type="password" 
    id="password" 
    name="password" 
    placeholder="Enter Password" 
    style="padding: 12px; width: 118%; font-size: 16px; border: 1px solid #ccc; border-radius: 6px;"
    aria-describedby="togglePassword"
  >
  <button 
    type="button" 
    id="togglePassword" 
    aria-label="Toggle password visibility" 
    style="
      position: absolute;
      right: -90px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      padding: 12px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
    "
  >
    <!-- eye open (default) -->
    <svg id="icon-eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#555" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
      <path d="M1.05 12c1.73-4 6-7 10.95-7s9.22 3 10.95 7c-1.73 4-6 7-10.95 7S2.78 16 1.05 12z"/>
      <circle cx="12" cy="12" r="3"/>
    </svg>

    <!-- eye closed (hidden) -->
    <svg id="icon-eye" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#555" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="display: none;">
      <path d="M1 1l22 22"/>
      <path d="M17.94 17.94A10.07 10.07 0 0 1 12 19c-5 0-9.27-3-11-7 1.08-2.32 2.9-4.21 5.1-5.4"/>
      <path d="M9.88 9.88a3 3 0 0 0 4.24 4.24"/>
      <path d="M14.12 14.12L9.88 9.88"/>
      <path d="M10.66 5.64A9.97 9.97 0 0 1 12 5c5 0 9.27 3 11 7-1.23 2.64-3.28 4.8-5.8 6.02"/>
    </svg>
  </button>
</div>
<span class="error" style="color: red; font-size: 14px;"><?= $passwordErr ?></span>
<br><br>

        <input type="submit" value="Login"><br><br>

        <p style="margin-top:10px; text-align:center;">
            Already have an account?
            <a href="register.php" style="color: blue; text-decoration: none;">Sign Up</a>
        </p>

        <span class="error"><?= $loginError ?></span>
    </form>


    

<script>
  const passwordInput = document.getElementById('password');
  const toggleBtn = document.getElementById('togglePassword');
  const eyeOpen = document.getElementById('icon-eye-open');
  const eyeClosed = document.getElementById('icon-eye');

  toggleBtn.addEventListener('click', () => {
    const isPassword = passwordInput.type === 'password';
    passwordInput.type = isPassword ? 'text' : 'password';
    eyeOpen.style.display = isPassword ? 'none' : 'block';
    eyeClosed.style.display = isPassword ? 'block' : 'none';
  });
</script>

</body>

</html>