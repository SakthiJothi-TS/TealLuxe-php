<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tealluxe";

// Connect to the database
$connect = mysqli_connect($host, $user, $pass, $dbname);
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($connect, $_POST['email']);

    // Check if email already exists
    $check_query = "SELECT * FROM newsletter WHERE email = '$email'";
    $result = mysqli_query($connect, $check_query);

    if (mysqli_num_rows($result) > 0) {
        $message = "You are already subscribed!";
        $status = "error";
    } else {
        // Insert new subscriber
        $query = "INSERT INTO newsletter (email) VALUES ('$email')";
        if (mysqli_query($connect, $query)) {
            $message = "Subscribed successfully!";
            $status = "success";
        } else {
            $message = "Something went wrong. Please try again.";
            $status = "error";
        }
    }
}

mysqli_close($connect);
?>

<!-- HTML + Modal -->
<!DOCTYPE html>
<html>
<head>
    <title>Newsletter Subscribe</title>
    <style>
        .modal {
            display: flex;
            align-items: center;
            justify-content: center;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9999;
        }

        .modal-content {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
            font-size: 18px;
            font-family: sans-serif;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

<?php if ($message): ?>
    <div class="modal">
        <div class="modal-content <?= $status ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    </div>

    <script>
        // Redirect after 2 seconds
        setTimeout(function () {
            window.location.href = "index.php";
        }, 2000);
    </script>
<?php endif; ?>

</body>
</html>
