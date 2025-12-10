<?php
session_start();
include "../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../admin/adminAddProduct.php");
    exit();
}

// Basic sanitization
$category = $_POST['Category'] ?? '';
$brand = $_POST['Brand'] ?? '';
$name = $_POST['ProductName'] ?? '';
$description = $_POST['Description'] ?? '';
$quantity = intval($_POST['QuantityInStock'] ?? 0);
$price = floatval($_POST['SpecialPrice'] ?? 0.00);

// Validate required fields
$errors = [];
if ($category === '') $errors[] = "Category is required.";
if ($brand === '') $errors[] = "Brand is required.";
if ($name === '') $errors[] = "Product name is required.";

// Handle image upload
$imageFileName = null;
if (!empty($_FILES['ProductImage']) && $_FILES['ProductImage']['error'] !== UPLOAD_ERR_NO_FILE) {

    $allowedTypes = ['image/jpeg','image/png','image/gif','image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['ProductImage']['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowedTypes)) {
        $errors[] = "Uploaded file is not a supported image type.";
    } elseif ($_FILES['ProductImage']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Upload error code: " . $_FILES['ProductImage']['error'];
    } else {
        // create images folder if not exists
        $targetFolder = __DIR__ . "/../assets/product_images/";
        if (!is_dir($targetFolder)) {
            mkdir($targetFolder, 0755, true);
        }

        // generate unique filename to avoid collisions
        $ext = pathinfo($_FILES['ProductImage']['name'], PATHINFO_EXTENSION);
        $imageFileName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $targetPath = $targetFolder . $imageFileName;

        if (!move_uploaded_file($_FILES['ProductImage']['tmp_name'], $targetPath)) {
            $errors[] = "Failed to move uploaded file.";
        }
    }
} else {
    $errors[] = "Product image is required.";
}

if (!empty($errors)) {
    // show first error and go back (you can improve error UI later)
    $msg = htmlspecialchars($errors[0], ENT_QUOTES);
    echo "<script>alert('Error: $msg'); window.history.back();</script>";
    exit();
}

// Insert into DB — adapt column names to your schema
$sql = "INSERT INTO product 
    (Category, Brand, ProductName, Description, QuantityInStock, Price, ImageURL)
    VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $connect->prepare($sql);
$ok = $stmt->execute([
    $category,
    $brand,
    $name,
    $description,
    $quantity,
    $price,
    $imageFileName
]);

if ($ok) {
    echo "<script>alert('Product added successfully!'); window.location='../admin/adminProducts.php';</script>";
    exit();
} else {
    $err = $stmt->errorInfo();
    echo "DB error: " . htmlspecialchars($err[2]);
    exit();
}
