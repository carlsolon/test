<?php
session_start();
include "../includes/database.php";

// Protect admin page
if (!isset($_SESSION["AdminID"])) {
    header("Location: adminlogin.php");
    exit();
}

// Validate customer ID
if (!isset($_GET['id'])) {
    die("Customer ID missing.");
}

$clientID = intval($_GET['id']);

// Fetch customer info
$sql = "SELECT FirstName, LastName, Email FROM clients WHERE ClientID = ?";
$stmt = $connect->prepare($sql);
$stmt->execute([$clientID]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    die("Customer not found.");
}

// Fetch customer orders
$sql2 = "SELECT * FROM orders WHERE ClientID = ? ORDER BY OrderDate DESC";
$stmt2 = $connect->prepare($sql2);
$stmt2->execute([$clientID]);
$orders = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $customer['FirstName']; ?>'s Orders</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="icon" href="../assets/images/SetUpSprint.svg" type="image/icon type">
</head>

<body>

<h2>Orders of <?php echo $customer['FirstName'] . " " . $customer['LastName']; ?></h2>
<p>Email: <?php echo $customer['Email']; ?></p>
<br>

<table class="tbl3" border="1" cellpadding="10" cellspacing="0" width="100%">
    <tr>
        <th>Order ID</th>
        <th>Total Amount</th>
        <th>Date</th>
        <th>Status</th>
        <th>Items</th>
    </tr>

    <?php if (count($orders) > 0): ?>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?php echo $o['OrderID']; ?></td>

                <td>₱<?php echo number_format($o['TotalAmount'], 2); ?></td>

                <td><?php echo $o['OrderDate']; ?></td>

                <td><?php echo $o['Status']; ?></td>

                <td>
                    <a href="orderItems.php?orderID=<?php echo $o['OrderID']; ?>"
                       style="color:blue;">View Items</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5" style="text-align:center;">No orders found</td>
        </tr>
    <?php endif; ?>

</table>

<br>
<a href="adminCustomers.php" style="font-size:18px;">← Back to Customers</a>

</body>
</html>
