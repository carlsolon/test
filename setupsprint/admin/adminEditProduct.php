<?php
session_start();
include "../includes/database.php";

// Protect Admin
if (!isset($_SESSION["AdminID"])) {
    header("Location: adminlogin.php");
    exit();
}

// Get Product ID
if (!isset($_GET['id'])) {
    echo "<script>alert('No product selected!'); window.location='adminProducts.php';</script>";
    exit();
}

$id = intval($_GET['id']);

// Fetch product
$stmt = $connect->prepare("SELECT * FROM product WHERE ProductID = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<script>alert('Product not found!'); window.location='adminProducts.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<h2 style="margin-left:30px;">Edit Product</h2>

<div class="rgtcontent" style="padding:30px;">

<form action="../config/update_product.php" method="POST" enctype="multipart/form-data">

    <input type="hidden" name="ProductID" value="<?php echo $product['ProductID']; ?>">

    <label>Category</label>
    <input type="text" value="<?php echo $product['Category']; ?>" readonly>

    <label>Brand</label>
    <input type="text" value="<?php echo $product['Brand']; ?>" readonly>

    <label>Product Name</label>
    <input type="text" name="ProductName" value="<?php echo $product['ProductName']; ?>" required>

    <label>Description</label>
    <textarea name="Description" required><?php echo $product['Description']; ?></textarea>

    <label>Quantity</label>
    <input type="number" name="QuantityInStock" value="<?php echo $product['QuantityInStock']; ?>" required>

    <label>Price</label>
    <input type="number" step="0.01" name="Price" value="<?php echo $product['Price']; ?>" required>

    <label>Current Image</label><br>
    <img src="../assets/product_images/<?php echo $product['ImageURL']; ?>" width="100"><br><br>

    <label>Change Image (optional)</label>
    <input type="file" name="ProductImage">

    <br><br>
    <input type="submit" value="Update Product" class="log-btn">

</form>

</div>

</body>
</html>
