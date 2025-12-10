<?php
session_start();

// Create a PIN for admin entry
$ADMIN_PIN = "123456"; // ← YOU CAN CHANGE THIS ANYTIME

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputPin = $_POST['pin'];

    if ($inputPin === $ADMIN_PIN) {
        $_SESSION['admin_pin_verified'] = true; 
        header("Location: adminlogin.php");
        exit();
    } else {
        $error = "Incorrect PIN!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin PIN Verification</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/style1.css">
</head>
<body class="signin">

<section>
    <div class="left-image"></div>
    <div class="login-form">

        <h1 class="big-text">Admin Verification</h1>
        <p>Enter Admin Security PIN</p>

        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST">

            <label>Admin PIN</label>
            <input type="password" name="pin" placeholder="Enter PIN" required>

            <input class="log-btn" type="submit" value="Verify PIN">

        </form>

        <p style="margin-top:10px;">
            <a href="../pages/SigninPage.php">← Back to User Login</a>
        </p>

    </div>
</section>

</body>
</html>
