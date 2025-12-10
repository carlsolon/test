<?php
session_start();
include "../includes/database.php";

if (!isset($_GET['id'])) {
    header("Location: ../admin/adminProducts.php");
    exit();
}

$id = intval($_GET['id']);

// get image first
$stmt = $connect->prepare("SELECT ImageURL FROM product WHERE ProductID = ?");
$stmt->execute([$id]);
$image = $stmt->fetchColumn();

$folder = __DIR__ . "/../assets/product_images/";

if ($image && file_exists($folder . $image)) {
    unlink($folder . $image); // delete photo
}

// delete product
$stmt = $connect->prepare("DELETE FROM product WHERE ProductID = ?");
$stmt->execute([$id]);

echo "<script>alert('Product deleted!'); window.location='../admin/adminProducts.php';</script>";
exit();
