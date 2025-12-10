<?php
session_start();
include "../includes/database.php";

// 🔒 Protect admin page
if (!isset($_SESSION["AdminID"])) {
    header("Location: adminlogin.php");
    exit();
}

// Fetch all customers
$sql = "SELECT * FROM clients ORDER BY ClientID DESC";
$stmt = $connect->prepare($sql);
$stmt->execute();
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Customers</title>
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

        <h2>All Customers</h2>
        <br>

        <table class="tbl3" border="1" cellpadding="10" cellspacing="0" width="100%">
            <tr>
                <th>Customer ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Actions</th>

            </tr>

            <?php if (count($customers) > 0): ?>
                <?php foreach ($customers as $c): ?>
                  <tr>
    <td>#<?php echo $c['ClientID']; ?></td>

    <td>
        <?php echo $c['FirstName'] . " " . $c['LastName']; ?>
    </td>

    <td><?php echo $c['Email']; ?></td>

    <td><?php echo $c['PhoneNumber'] ? $c['PhoneNumber'] : "—"; ?></td>

    <td><?php echo $c['Address'] ? $c['Address'] : "—"; ?></td>

    <td>
        <a href="customer_orders.php?id=<?php echo $c['ClientID']; ?>" style="color:blue;">
            View Orders
        </a>
    </td>
</tr>

                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center;">No customers found</td>
                </tr>
            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>
