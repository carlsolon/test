<?php
session_start();
include "../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../admin/adminProducts.php");
    exit();
}

$id = intval($_POST["ProductID"]);
$name = $_POST["ProductName"];
$desc = $_POST["Description"];
$qty = intval($_POST["QuantityInStock"]);
$price = floatval($_POST["Price"]);

$updateImage = "";

// Check if new image uploaded
if (!empty($_FILES["ProductImage"]["name"])) {

    $targetFolder = __DIR__ . "/../assets/product_images/";
    $ext = pathinfo($_FILES["ProductImage"]["name"], PATHINFO_EXTENSION);
    $newFile = time() . "_" . bin2hex(random_bytes(6)) . "." . $ext;
    $targetPath = $targetFolder . $newFile;

    if (move_uploaded_file($_FILES["ProductImage"]["tmp_name"], $targetPath)) {

        // get old image to delete later
        $stmtOld = $connect->prepare("SELECT ImageURL FROM product WHERE ProductID = ?");
        $stmtOld->execute([$id]);
        $old = $stmtOld->fetchColumn();

        // delete old image
        if ($old && file_exists($targetFolder . $old)) {
            unlink($targetFolder . $old);
        }

        $updateImage = ", ImageURL = '$newFile'";
    }
}

// Update DB
$sql = "UPDATE product SET 
        ProductName = ?, 
        Description = ?, 
        QuantityInStock = ?, 
        Price = ?
        $updateImage
        WHERE ProductID = ?";

$stmt = $connect->prepare($sql);
$ok = $stmt->execute([$name, $desc, $qty, $price, $id]);

if ($ok) {
    echo "<script>alert('Product updated!'); window.location='../admin/adminProducts.php';</script>";
    exit();
}

echo "Update error.";
