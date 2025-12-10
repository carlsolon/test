<?php
session_start();
if (!isset($_SESSION["AdminID"])) {
    header("Location: adminlogin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - SetUpSprint</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="icon" href="../assets/images/SetUpSprint.svg" type="image/icon type">
</head>

<body>

<nav>
  <div>
    <img src="../assets/images/SetUpSprint.svg" class="logo">
  </div>
  <div style="flex-basis: auto;"></div>
</nav>

<div class="mpage">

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



    <div class="rgtcontent" style="padding:30px;">

        <h2>Add New Product</h2>

        <form action="../config/add_product.php" method="POST" enctype="multipart/form-data" class="product-form">

            <!-- CATEGORY -->
            <label>Category</label>
            <select id="category" name="Category" required>
                <option value="">-- Select Category --</option>
                <option value="CPU">CPU</option>
                <option value="GPU">GPU</option>
                <option value="Motherboard">Motherboard</option>
                <option value="RAM">RAM</option>
                <option value="PSU">PSU</option>
                <option value="Storage Drive">Storage Drive</option>
                <option value="CPU Cooler">CPU Cooler</option>
                <option value="Computer Case">Computer Case</option>
                <option value="Case Fan">Case Fan</option>
                <option value="Monitor">Monitor</option>
                <option value="Keyboard">Keyboard</option>
                <option value="Mouse">Mouse</option>
                <option value="Speaker">Speaker</option>
                <option value="Headset">Headset</option>
            </select>

            <!-- BRAND -->
            <label>Brand</label>
            <select id="brand" name="Brand" required>
                <option value="">-- Select Brand --</option>
            </select>

            <!-- PRODUCT NAME -->
            <label>Product Name</label>
            <input type="text" name="ProductName" required>

            <!-- DESCRIPTION -->
            <label>Description</label>
            <textarea name="Description" required></textarea>

            <!-- QUANTITY -->
            <label>Quantity in Stock</label>
            <input type="number" name="QuantityInStock" required>

            <!-- PRICE -->
            <label>Price (₱)</label>
            <input type="number" step="0.01" name="Price" required>

            <!-- IMAGE -->
            <label>Upload Product Image</label>
            <input type="file" name="ProductImage" accept="image/*" required>

            <input type="submit" value="Add Product" class="log-btn">

        </form>

    </div>
</div>


<!-- JAVASCRIPT FOR CATEGORY → BRAND -->
<script>
const brandOptions = {
    "CPU": ["AMD", "Intel"],
    "GPU": ["NVIDIA", "AMD"],
    "Motherboard": ["ASUS", "MSI", "Gigabyte", "ASRock", "Biostar"],
    "RAM": ["TeamGroup (T-Force)", "ADATA (XPG)", "Crucial", "Kingston (Fury)", "Corsair"],
    "PSU": ["Corsair", "Cooler Master", "SilverStone", "DeepCool"],
    "Storage Drive": ["Seagate", "Samsung", "Crucial", "Kingston"],
    "CPU Cooler": ["DeepCool", "Cooler Master", "InPlay"],
    "Computer Case": ["DeepCool", "DarkFlash", "InPlay", "Cooler Master"],
    "Case Fan": ["DeepCool", "Cooler Master", "InPlay", "ASUS", "MSI"],
    "Monitor": ["AOC", "Acer", "ASUS", "Gigabyte", "MSI", "Samsung"],
    "Keyboard": ["Corsair", "Razer", "Redragon", "Logitech", "InPlay"],
    "Mouse": ["Logitech", "Redragon", "Razer", "SteelSeries", "InPlay"],
    "Speaker": ["JBL", "Redragon", "Logitech", "Sony"],
    "Headset": ["HyperX", "Redragon", "Razer", "SteelSeries", "JBL", "Sony"]
};

document.getElementById("category").addEventListener("change", function() {
    const category = this.value;
    const brandSelect = document.getElementById("brand");

    // Clear previous brands
    brandSelect.innerHTML = "<option value=''>-- Select Brand --</option>";

    if (brandOptions[category]) {
        brandOptions[category].forEach(brand => {
            const option = document.createElement("option");
            option.value = brand;
            option.textContent = brand;
            brandSelect.appendChild(option);
        });
    }
});
</script>

</body>
</html>
