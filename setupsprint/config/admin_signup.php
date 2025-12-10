<?php
session_start();
include "../includes/database.php";

// Only allow if PIN verification is valid
if (!isset($_SESSION['admin_pin_verified']) || $_SESSION['admin_pin_verified'] !== true) {
    header("Location: ../admin/admin_pin.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];
    $confirm  = $_POST["confirmpassword"];

    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match!'); window.location='../admin/admin_signup.php';</script>";
        exit();
    }

    // Check if admin username already exists
    $check = $connect->prepare("SELECT AdminID FROM admin WHERE Username = ?");
    $check->execute([$username]);

    if ($check->fetch()) {
        echo "<script>alert('Admin username already exists!'); window.location='../admin/admin_signup.php';</script>";
        exit();
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert into admin table
    $insert = $connect->prepare("
        INSERT INTO admin (Username, PasswordHash)
        VALUES (?, ?)
    ");

    if ($insert->execute([$username, $hashedPassword])) {
        echo "<script>alert('Admin account created successfully!'); window.location='../admin/adminlogin.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error creating admin account');</script>";
    }
}
?>
