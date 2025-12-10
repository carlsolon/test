<?php
session_start();
include "../includes/database.php";

// 🔒 Protect admin page
if (!isset($_SESSION["AdminID"])) {
    header("Location: adminlogin.php");
    exit();
}

// Fetch all orders
$sql = "SELECT o.*, 
               CONCAT(c.FirstName, ' ', c.LastName) AS FullName
        FROM orders o
        LEFT JOIN clients c ON o.ClientID = c.ClientID
        ORDER BY o.OrderDate DESC";

$stmt = $connect->prepare($sql);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Orders</title>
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

        <h2>All Orders</h2>
        <br>

        <table class="tbl3" border="1" cellpadding="10" cellspacing="0" width="100%">
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Total Amount</th>
                <th>Order Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php if (count($orders) > 0): ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['OrderID']; ?></td>

                        <td>
                            <?php echo $order['FullName'] ? $order['FullName'] : "Unknown Customer"; ?>
                        </td>

                        <td>₱<?php echo number_format($order['TotalAmount'], 2); ?></td>

                        <td><?php echo $order['OrderDate']; ?></td>

                        <td><?php echo $order['Status']; ?></td>

                        <td>
                            <!-- View Items -->
                            <a href="orderItems.php?orderID=<?php echo $order['OrderID']; ?>" style="color:blue;">
                                View Items
                            </a>

                            |

                            <!-- Update Status -->
                            <a href="update_order_status.php?orderID=<?php echo $order['OrderID']; ?>" 
                               style="color:green;">
                                Update Status
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center;">No orders found</td>
                </tr>
            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>
