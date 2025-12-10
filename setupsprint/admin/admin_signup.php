<?php
session_start();

// Only allow access if correct PIN is entered
if (!isset($_SESSION['admin_pin_verified']) || $_SESSION['admin_pin_verified'] !== true) {
    header("Location: admin_pin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin Account</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/style1.css">
</head>
<body class="signin">

<section>
    <div class="left-image"></div>
    <div class="login-form">

        <h1 class="big-text">Create Admin Account</h1>

        <form action="../config/admin_signup.php" method="POST">

            <label>Admin Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirmpassword" required>

            <input class="log-btn" type="submit" value="Create Admin">

        </form>

        <p style="margin-top:10px;">
            <a href="adminlogin.php">← Back to Admin Login</a>
        </p>

    </div>
</section>

</body>
</html>
