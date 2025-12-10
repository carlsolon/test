<?php
session_start();
include "../includes/database.php";

// Protect admin page
if (!isset($_SESSION["AdminID"])) {
    header("Location: adminlogin.php");
    exit();
}

// Fetch all products
$query = $connect->prepare("SELECT * FROM product ORDER BY DateAdded DESC");
$query->execute();
$products = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Products - Admin</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="icon" href="../assets/images/SetUpSprint.svg" type="image/icon type">
</head>

<body>

<nav>
    <div><img src="../assets/images/SetUpSprint.svg" class="logo"></div>
    <div></div>
</nav>

<div class="mpage">

    <!-- LEFT MENU -->
    <div class="lfttable">

        <div class="tablrow">
            <div class="tablecol"><img src="../assets/images/dashboard.png"></div>
            <div class="tablecol"><a href="adminDashboard.php">Dashboard</a></div>
        </div>

        <div class="tablrow">
            <div class="tablecol"><img src="../assets/images/costumers.png"></div>
            <div class="tablecol"><a href="adminCustomers.php">Customers</a></div>
        </div>

        <div class="tablrow">
            <div class="tablecol"><img src="../assets/images/orders.png"></div>
            <div class="tablecol"><a href="adminOrders.php">Orders</a></div>
        </div>

        <div class="tablrow">
            <div class="tablecol"><img src="../assets/images/products.png"></div>
            <div class="tablecol"><a href="adminProducts.php">Products</a></div>
        </div>

    </div>

    <!-- RIGHT CONTENT -->
    <div class="rgtcontent" style="padding:30px;">

        <h2>All Products</h2>

        <!-- ADD PRODUCT BUTTON UNDER TITLE -->
        <div class="tablrow" style="margin: 15px 0;">
            <div class="tablecol"><img src="../assets/images/add.png"></div>
            <div class="tablecol">
                <a href="adminAddProduct.php" style="font-weight:bold;">Add Product</a>
            </div>
        </div>

        <br>

        <!-- PRODUCTS TABLE -->
        <table class="tbl3" border="1" cellspacing="0" cellpadding="10" width="100%">
            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Category</th>
                <th>Brand</th>
                <th>Price (₱)</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>

            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $prod): ?>

                    <?php
                    // Determine image filename column (support ImageURL or Image)
                    $imageCol = null;
                    if (isset($prod['ImageURL']) && $prod['ImageURL']) $imageCol = 'ImageURL';
                    elseif (isset($prod['Image']) && $prod['Image']) $imageCol = 'Image';

                    // Build file path and check existence
                    $imgName = $imageCol ? $prod[$imageCol] : '';
                    $imagePath = "../assets/product_images/" . $imgName;
                    $fsPath = __DIR__ . "/../assets/product_images/" . $imgName; // filesystem path for file_exists

                    if ($imgName && file_exists($fsPath)) {
                        $imgSrc = $imagePath;
                    } else {
                        // fallback placeholder - make sure this file exists in your assets/images folder
                        $imgSrc = "../assets/images/no-image.png";
                    }

                    // Determine price field (try Price, then SpecialPrice, then OldPrice)
                    $price = 0;
                    if (isset($prod['Price']) && $prod['Price'] !== null) {
                        $price = $prod['Price'];
                    } elseif (isset($prod['SpecialPrice']) && $prod['SpecialPrice'] !== null) {
                        $price = $prod['SpecialPrice'];
                    } elseif (isset($prod['OldPrice']) && $prod['OldPrice'] !== null) {
                        $price = $prod['OldPrice'];
                    }

                    // Ensure safe output
                    $productName = htmlspecialchars($prod['ProductName'] ?? '');
                    $category = htmlspecialchars($prod['Category'] ?? '');
                    $brand = htmlspecialchars($prod['Brand'] ?? '');
                    $stock = (int)($prod['QuantityInStock'] ?? 0);
                    $productId = (int)($prod['ProductID'] ?? 0);
                    ?>

                    <tr>

                        <!-- IMAGE -->
                        <td style="width:90px; text-align:center;">
                            <img src="<?php echo $imgSrc; ?>" 
                                 width="70" height="70" style="object-fit: cover; border-radius:4px;">
                        </td>

                        <!-- PRODUCT NAME -->
                        <td><?php echo $productName; ?></td>

                        <!-- CATEGORY -->
                        <td><?php echo $category; ?></td>

                        <!-- BRAND -->
                        <td><?php echo $brand; ?></td>

                        <!-- PRICE -->
                        <td>₱<?php echo number_format($price, 2); ?></td>

                        <!-- STOCK -->
                        <td>
                            <?php echo $stock; ?>

                            <?php if ($stock <= 2): ?>
                                <span style="color:red; font-weight:bold;"> 🔥 Critical! </span>
                            <?php elseif ($stock <= 5): ?>
                                <span style="color:orange; font-weight:bold;"> ⚠ Low Stock </span>
                            <?php endif; ?>
                        </td>

                        <!-- ACTIONS -->
                        <td>
                            <a href="adminEditProduct.php?id=<?php echo $productId; ?>" 
                               style="color:blue;">Edit</a>
                            |
                            <a href="../config/delete_product.php?id=<?php echo $productId; ?>" 
                               style="color:red;"
                               onclick="return confirm('Delete this product?');">Delete</a>
                        </td>

                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align:center;">No products found</td>
                </tr>
            <?php endif; ?>
        </table>

    </div>
</div>

</body>
</html>
