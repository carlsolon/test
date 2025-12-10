<?php
session_start();
include "../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    // Retrieve admin account from DB
    $query = $connect->prepare("SELECT * FROM admin WHERE Username = ?");
    $query->execute([$username]);
    $admin = $query->fetch(PDO::FETCH_ASSOC);

    if ($admin) {

        // Validate password using password_verify
        if (password_verify($password, $admin["PasswordHash"])) {

            // Save admin session
            $_SESSION["AdminID"] = $admin["AdminID"];
            $_SESSION["AdminUsername"] = $admin["Username"];

            // After login, remove the PIN session for safety
            unset($_SESSION["admin_pin_verified"]);

            // Redirect to Admin Dashboard
            header("Location: ../admin/adminDashboard.php");
            exit();

        } else {
            echo "<script>alert('Incorrect password!'); window.location='../admin/adminlogin.php';</script>";
            exit();
        }

    } else {
        echo "<script>alert('Admin account not found!'); window.location='../admin/adminlogin.php';</script>";
        exit();
    }
}
?>
