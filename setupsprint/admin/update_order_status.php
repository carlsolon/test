<?php
session_start();
include "../includes/database.php";

if (!isset($_SESSION["AdminID"])) {
    header("Location: adminlogin.php");
    exit();
}

if (!isset($_GET['orderID'])) {
    die("Order ID missing.");
}

$orderID = intval($_GET['orderID']);

// If form submitted, update status
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $newStatus = $_POST["status"];

    $sql = "UPDATE orders SET Status = ? WHERE OrderID = ?";
    $stmt = $connect->prepare($sql);
    $stmt->execute([$newStatus, $orderID]);

    echo "<script>alert('Order status updated!'); window.location='adminOrders.php';</script>";
    exit();
}

// Get current status
$sql = "SELECT Status FROM orders WHERE OrderID = ?";
$stmt = $connect->prepare($sql);
$stmt->execute([$orderID]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Order Status</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<h2>Update Status for Order #<?php echo $orderID; ?></h2>

<form method="POST">

    <label>Select New Status:</label>
    <select name="status" required>
        <option value="Pending"     <?= $order['Status']=="Pending"?"selected":"" ?>>Pending</option>
        <option value="Processing"  <?= $order['Status']=="Processing"?"selected":"" ?>>Processing</option>
        <option value="Completed"   <?= $order['Status']=="Completed"?"selected":"" ?>>Completed</option>
        <option value="Cancelled"   <?= $order['Status']=="Cancelled"?"selected":"" ?>>Cancelled</option>
    </select>

    <br><br>

    <button type="submit">Update</button>

</form>

<br>
<a href="adminOrders.php">← Back</a>

</body>
</html>
