<?php
session_start();
include "../includes/database.php";

// Protect admin
if (!isset($_SESSION['AdminID'])) {
    header("Location: ../admin/adminlogin.php");
    exit();
}

if (!isset($_POST['OrderID']) || !isset($_POST['Status'])) {
    echo "<script>alert('Invalid request'); window.location='../admin/adminOrders.php';</script>";
    exit();
}

$orderID = intval($_POST['OrderID']);
$status = $_POST['Status'];

$allowed = ["Pending", "Processing", "Completed", "Cancelled"];

if (!in_array($status, $allowed)) {
    echo "<script>alert('Invalid status'); window.location='../admin/adminOrders.php';</script>";
    exit();
}

$query = $connect->prepare("UPDATE orders SET Status = ? WHERE OrderID = ?");
$ok = $query->execute([$status, $orderID]);

if ($ok) {
    echo "<script>alert('Order status updated!'); window.location='../admin/adminOrders.php';</script>";
} else {
    echo "<script>alert('Failed to update'); window.location='../admin/adminOrders.php';</script>";
}
?>
