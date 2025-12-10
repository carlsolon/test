<?php
session_start();
include "../includes/database.php";

// Protect admin page
if (!isset($_SESSION["AdminID"])) {
    header("Location: adminlogin.php");
    exit();
}

if (!isset($_GET['orderID'])) {
    die("Order ID missing.");
}

$orderID = intval($_GET['orderID']);

// Fetch order info
$sql = "SELECT o.*, c.FirstName, c.LastName
        FROM orders o
        LEFT JOIN clients c ON o.ClientID = c.ClientID
        WHERE o.OrderID = ?";
$stmt = $connect->prepare($sql);
$stmt->execute([$orderID]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order not found.");
}

// Fetch order items
$sql2 = "SELECT od.*, p.ProductName, p.ImageURL
         FROM orderdetail od
         LEFT JOIN product p ON od.ProductID = p.ProductID
         WHERE od.OrderID = ?";
$stmt2 = $connect->prepare($sql2);
$stmt2->execute([$orderID]);
$items = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order #<?php echo $orderID; ?> - Items</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<h2>Order #<?php echo $orderID; ?> - Items</h2>
<p>
    Customer: <strong><?php echo $order['FirstName'] . " " . $order['LastName']; ?></strong><br>
    Status: <strong><?php echo $order['Status']; ?></strong><br>
    Total: <strong>₱<?php echo number_format($order['TotalAmount'], 2); ?></strong>
</p>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <tr>
        <th>Image</th>
        <th>Product</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Subtotal</th>
    </tr>

    <?php foreach ($items as $item): ?>
        <tr>
            <td>
                <img src="../assets/product_images/<?php echo $item['ImageURL']; ?>"
                width="60" height="60" style="object-fit:cover;">
            </td>
            <td><?php echo $item['ProductName']; ?></td>
            <td>₱<?php echo number_format($item['Price'], 2); ?></td>
            <td><?php echo $item['Quantity']; ?></td>
            <td>₱<?php echo number_format($item['Price'] * $item['Quantity'], 2); ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="adminOrders.php" style="font-size:18px;">← Back to Orders</a>

</body>
</html>
