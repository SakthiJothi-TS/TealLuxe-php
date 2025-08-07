<?php
session_start();
// prevent going back to register after successful registration
if (isset($_SESSION['registered']) && $_SESSION['registered'] === true) {
    // header("Location: login.php");
    // exit();
}

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tealluxe";

$connect = mysqli_connect($host, $user, $pass, $dbname);
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

// Initialize variables
$username = $email = $password = "";
$usernameErr = $emailErr = $passwordErr = "";
$mobile = $country = $state = $city = $gender = "";
$mobileErr = $countryErr = $stateErr = $cityErr = $genderErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isValid = true;

    // Get input safely
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $mobile   = isset($_POST['mobile']) ? trim($_POST['mobile']) : '';
    $country  = isset($_POST['country']) ? trim($_POST['country']) : '';
    $state    = isset($_POST['state']) ? trim($_POST['state']) : '';
    $city     = isset($_POST['city']) ? trim($_POST['city']) : '';
    $gender   = isset($_POST['gender']) ? trim($_POST['gender']) : '';

    // Validation
    if ($username === '' || !preg_match("/^[a-zA-Z\s]+$/", $username)) {
        $usernameErr = "Username should contain only letters and spaces.";
        $isValid = false;
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Enter a valid email.";
        $isValid = false;
    }
    if ($password === '' || strlen($password) < 5) {
        $passwordErr = "Password must be at least 5 characters.";
        $isValid = false;
    }
    if ($mobile === '') {
        $mobileErr = "Mobile number is required.";
        $isValid = false;
    } elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $mobileErr = "Enter a valid 10-digit mobile number.";
        $isValid = false;
    }
    if (!isset($country) || $country === '') {
        $countryErr = "Please select your country.";
        $isValid = false;
    }
    if (!isset($state) || $state === '') {
        $stateErr = "Please select your state.";
        $isValid = false;
    }
    if (!isset($city) || $city === '') {
        $cityErr = "Please select your city.";
        $isValid = false;
    }
    if ($gender === '') {
        $genderErr = "Please select your gender.";
        $isValid = false;
    } elseif (!in_array($gender, ['Male', 'Female', 'Other'])) {
        $genderErr = "Invalid gender selected.";
        $isValid = false;
    }

    if ($isValid) {
        // check username exists
        $check = "SELECT * FROM users WHERE username='$username'";
        $result = mysqli_query($connect, $check);
        if (mysqli_num_rows($result) > 0) {
            $usernameErr = "Username already exists. Try another.";
        } else {
            // Insert (ensure your users table has columns: mobile, country, state, city, gender)
            $sql = "INSERT INTO users (username, email, password, mobile, country, state, city, gender) 
                    VALUES ('$username', '$email', '$password', '$mobile', '$country', '$state', '$city', '$gender')";
            if (mysqli_query($connect, $sql)) {
                // mark as registered so user can't revisit register.php
                $_SESSION['registered'] = true;
                header("Location: login.php");
                exit();
            } else {
                echo "Error: " . mysqli_error($connect);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Register - Tealluxe</title>
    <!-- <link rel="stylesheet" href="./css/register.css"> -->
    <style>
        
        .error {
            color: red;
            font-size: 14px;
        }
        form {
            max-width: 420px;
            margin: 60px auto;
            padding: 25px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 12px 30px rgba(0, 128, 128, 0.1);
            font-family: Arial, sans-serif;
        }
        h2 {
            text-align: center;
            color: #00675f;
            /* margin-bottom: 20px; */
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: 600;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #cfdfe1;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            background: #f9fdfd;
            box-sizing: border-box;
        }
        input[type="submit"] {
            margin-top: 18px;
            background: #008080;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        input[type="submit"]:hover {
            background: #00675f;
        }
        .inline-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .gender-group {
            display: flex;
            gap: 10px;
            margin-top: 6px;
        }
        .gender-group label {
            font-weight: normal;
        }
        .login-link {
            text-align: center;
            margin-top: 12px;
        }
        .login-link a {
            color: blue;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <h2>Register - Tealluxe</h2>
    <form method="POST" action="">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Enter Username" value="<?php echo htmlspecialchars($username); ?>">
        <span class="error"><?= $usernameErr ?></span>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter Email" value="<?php echo htmlspecialchars($email); ?>">
        <span class="error"><?= $emailErr ?></span>

 <label for="password">Password</label>
<div style="position: relative; display: inline-block; max-width: 100%;">
  <input 
    type="password" 
    id="password" 
    name="password" 
    placeholder="Enter Password" 
    style="padding-right: 240px;"
    aria-describedby="togglePassword"
  >
  <button 
    type="button" 
    id="togglePassword" 
    aria-label="Show password" 
    style="
      position: absolute;
      right: 0.8rem;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      padding: 0;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 1rem;
      height: 1rem;
    "
  >
    <!-- eye closed (hidden) icon initially -->
    <svg id="icon-eye" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" viewBox="0 0 24 24">
      <path d="M1 1l22 22"/>
      <path d="M17.94 17.94A10.07 10.07 0 0 1 12 19c-5 0-9.27-3-11-7 1.08-2.32 2.9-4.21 5.1-5.4"/>
      <path d="M9.88 9.88a3 3 0 0 0 4.24 4.24"/>
      <path d="M14.12 14.12L9.88 9.88"/>
      <path d="M10.66 5.64A9.97 9.97 0 0 1 12 5c5 0 9.27 3 11 7-1.23 2.64-3.28 4.8-5.8 6.02"/>
    </svg>
    <!-- eye open icon, hidden by default -->
    <svg id="icon-eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" viewBox="0 0 24 24" style="display: none;">
      <path d="M1.05 12c1.73-4 6-7 10.95-7s9.22 3 10.95 7c-1.73 4-6 7-10.95 7S2.78 16 1.05 12z"/>
      <circle cx="12" cy="12" r="3"/>
    </svg>
  </button>
</div>
<span class="error"><?= $passwordErr ?></span>

        <label for="mobile">Mobile Number</label>
        <input type="text" id="mobile" name="mobile" placeholder="Enter Mobile Number" value="<?php echo htmlspecialchars($mobile); ?>">
        <span class="error"><?= $mobileErr ?></span>

        <label for="country">Country</label>
        <select name="country" id="country">
            <option value="">-- Select Country --</option>
            <option value="India" <?= $country === 'India' ? 'selected' : '' ?>>India</option>
            <option value="United States" <?= $country === 'United States' ? 'selected' : '' ?>>United States</option>
            <option value="United Kingdom" <?= $country === 'United Kingdom' ? 'selected' : '' ?>>United Kingdom</option>
            <option value="Canada" <?= $country === 'Canada' ? 'selected' : '' ?>>Canada</option>
            <option value="Australia" <?= $country === 'Australia' ? 'selected' : '' ?>>Australia</option>
        </select>
        <span class="error"><?= $countryErr ?></span>

        <label for="state">State</label>
        <select name="state" id="state">
            <option value="">-- Select State --</option>
            <option value="Karnataka" <?= $state === 'Karnataka' ? 'selected' : '' ?>>Karnataka</option>
            <option value="Maharashtra" <?= $state === 'Maharashtra' ? 'selected' : '' ?>>Maharashtra</option>
            <option value="Tamil Nadu" <?= $state === 'Tamil Nadu' ? 'selected' : '' ?>>Tamil Nadu</option>
            <option value="Delhi" <?= $state === 'Delhi' ? 'selected' : '' ?>>Delhi</option>
            <option value="California" <?= $state === 'California' ? 'selected' : '' ?>>California</option>
            <option value="Texas" <?= $state === 'Texas' ? 'selected' : '' ?>>Texas</option>
            <option value="New York" <?= $state === 'New York' ? 'selected' : '' ?>>New York</option>
        </select>
        <span class="error"><?= $stateErr ?></span>

        <label for="city">City</label>
        <select name="city" id="city">
            <option value="">-- Select City --</option>
            <?php
            $cities = ['Chennai', 'Madurai', 'Bangalore', 'Salem', 'Coimbatore'];
            foreach ($cities as $c) {
                $sel = ($city === $c) ? 'selected' : '';
                echo "<option value=\"{$c}\" {$sel}>{$c}</option>";
            }
            ?>
        </select>
        <span class="error"><?= $cityErr ?></span>

        <label>Gender</label>
        <div class="gender-group">
            <label><input type="radio" name="gender" value="Male" <?= $gender === 'Male' ? 'checked' : '' ?>> Male</label>
            <label><input type="radio" name="gender" value="Female" <?= $gender === 'Female' ? 'checked' : '' ?>> Female</label>
            <label><input type="radio" name="gender" value="Other" <?= $gender === 'Other' ? 'checked' : '' ?>> Other</label>
        </div>
        <span class="error"><?= $genderErr ?></span>

        <input type="submit" value="Register">

        <p class="login-link">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </form>


<script>
  const passwordInput = document.getElementById("password");
  const toggleBtn = document.getElementById("togglePassword");
  const iconEye = document.getElementById("icon-eye");
  const iconEyeOpen = document.getElementById("icon-eye-open");

  toggleBtn.addEventListener("click", () => {
    const isHidden = passwordInput.type === "password";
    passwordInput.type = isHidden ? "text" : "password";
    // swap icons
    iconEye.style.display = isHidden ? "none" : "block";
    iconEyeOpen.style.display = isHidden ? "block" : "none";
    // update aria-label
    toggleBtn.setAttribute("aria-label", isHidden ? "Hide password" : "Show password");
  });
</script>

</body>


</html>
