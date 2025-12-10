<?php
session_start();

// Always clear previous admin session when arriving from PIN check.
// This prevents automatic redirect to dashboard if a stale AdminID exists.
unset($_SESSION['AdminID']);

// 🔐 CHECK PIN FIRST: if PIN not verified, send back to PIN page
if (!isset($_SESSION['admin_pin_verified']) || $_SESSION['admin_pin_verified'] !== true) {
    header("Location: admin_pin.php");
    exit();
}

// If already logged in as admin (rare because we just unset AdminID), go to dashboard
if (isset($_SESSION['AdminID'])) {
    header("Location: adminDashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SetUpSprint</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/style1.css">
    <link rel="icon" href="../assets/images/SetUpSprint.svg" type="image/icon type">
</head>
<body class="signin">

    <section>
    <div class="left-image"></div>

    <div class="login-form">
        <h1 class="big-text">Admin Login</h1>

        <form action="../config/admin_signin.php" method="POST">

            <label>Username</label>
            <input type="text" placeholder="Admin Username" name="username" required>

            <label>Password</label>
            <input type="password" placeholder="Password" name="password" required>

            <p style="margin-top:10px; font-size:14px;">
                <a href="../pages/signinpage.php">← Back to User Login</a>
            </p>

            <input class="log-btn" type="submit" name="admin_login" value="Login">

        </form>

        <!-- THIS IS THE IMPORTANT PART (signup link) -->
        <p style="margin-top:15px; font-size:14px; text-align:center;">
            <a href="admin_signup.php" style="text-decoration: underline; color:#333;">
                Create New Admin Account
            </a>
        </p>

    </div>
</section>

