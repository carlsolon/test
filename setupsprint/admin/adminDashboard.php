<?php
session_start();
include "../includes/database.php";

// 🔒 Protect admin dashboard
if (!isset($_SESSION["AdminID"])) {
    header("Location: adminlogin.php");
    exit();
}

/* ---------------------------------------------
   1) TOTAL EARNINGS
--------------------------------------------- */
$totalEarnings = $connect->query("SELECT SUM(TotalAmount) FROM orders")->fetchColumn();
$totalEarnings = $totalEarnings ? $totalEarnings : 0;

/* ---------------------------------------------
   2) SALES THIS MONTH
--------------------------------------------- */
$salesThisMonth = $connect->query("
    SELECT SUM(TotalAmount)
    FROM orders
    WHERE MONTH(OrderDate) = MONTH(CURRENT_DATE())
    AND YEAR(OrderDate) = YEAR(CURRENT_DATE())
")->fetchColumn();
$salesThisMonth = $salesThisMonth ? $salesThisMonth : 0;

/* ---------------------------------------------
   3) TOTAL CUSTOMERS
--------------------------------------------- */
$totalCustomers = $connect->query("SELECT COUNT(*) FROM clients")->fetchColumn();
$totalCustomers = $totalCustomers ? $totalCustomers : 0;

/* ---------------------------------------------
   4) ORDERS THIS MONTH
--------------------------------------------- */
$ordersThisMonth = $connect->query("
    SELECT COUNT(*)
    FROM orders
    WHERE MONTH(OrderDate) = MONTH(CURRENT_DATE())
    AND YEAR(OrderDate) = YEAR(CURRENT_DATE())
")->fetchColumn();
$ordersThisMonth = $ordersThisMonth ? $ordersThisMonth : 0;

/* ---------------------------------------------
   5) MOST SOLD PRODUCTS
--------------------------------------------- */
$topProducts = $connect->query("
    SELECT p.ProductName, COALESCE(SUM(od.Quantity), 0) AS TotalSold
    FROM orderdetail od
    INNER JOIN product p ON p.ProductID = od.ProductID
    GROUP BY od.ProductID
    ORDER BY TotalSold DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// TOTAL PRODUCTS
$totalProducts = $connect->query("SELECT COUNT(*) FROM product")->fetchColumn();

// TOTAL STOCK (sum of all quantities)
$totalStock = $connect->query("SELECT SUM(QuantityInStock) FROM product")->fetchColumn();
if (!$totalStock) $totalStock = 0;

// LOW STOCK (<= 5)
$lowStock = $connect->query("SELECT COUNT(*) FROM product WHERE QuantityInStock <= 5 AND QuantityInStock > 0")->fetchColumn();

// OUT OF STOCK (=0)
$outOfStock = $connect->query("SELECT COUNT(*) FROM product WHERE QuantityInStock = 0")->fetchColumn();

// LOW STOCK (≤5)
$lowStockProducts = $connect->query("
    SELECT ProductName, QuantityInStock
    FROM product
    WHERE QuantityInStock <= 5 AND QuantityInStock > 0
")->fetchAll(PDO::FETCH_ASSOC);

// OUT OF STOCK (=0)
$outOfStockProducts = $connect->query("
    SELECT ProductName
    FROM product
    WHERE QuantityInStock = 0
")->fetchAll(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="admin.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="../assets/images/SetUpSprint.svg" type="image/icon type">
  <title>Dashboard - Admin</title>
</head>
<body>

<nav>
  <div>
    <img src="../assets/images/SetUpSprint.svg" class="logo">
  </div>
  
</nav>

<div class="mpage">

  <!-- LEFT MENU -->
  <div class="lfttable">

      <div class="tablrow">
          <div class="tablecol"><img src="../assets/images/dashboard.png"></div>
          <div class="tablecol"><a href="adminDashboard.php"> Dashboard </a></div>
      </div>

      <div class="tablrow">
          <div class="tablecol"><img src="../assets/images/costumers.png"></div>
          <div class="tablecol"><a href="adminCustomers.php"> Customers </a></div>
      </div>

      <div class="tablrow">
          <div class="tablecol"><img src="../assets/images/orders.png"></div>
          <div class="tablecol"><a href="adminOrders.php"> Orders </a></div>
      </div>

      <div class="tablrow">
          <div class="tablecol"><img src="../assets/images/products.png"></div>
          <div class="tablecol"><a href="adminProducts.php"> Products </a></div>
      </div>

  </div>

  <!-- RIGHT CONTENT -->
  <div class="rgtcontent">

    <div class="tbl1">

      <div class="col1">
        <div class="ll"><img src="../assets/images/reseauu.png"></div>
        <div class="rr">
          <p>Total Earnings</p>
          <h1>₱ <?php echo number_format($totalEarnings, 2); ?></h1>
        </div>
      </div>

      <div class="col1">
        <div class="ll"><img src="../assets/images/money.png"></div>
        <div class="rr">
          <p>This Month</p>
          <h1>₱ <?php echo number_format($salesThisMonth, 2); ?></h1>
        </div>
      </div>

      <div class="col2">
        <p>Customers</p>
        <h1><?php echo $totalCustomers; ?></h1>
      </div>

      <div class="col2">
        <p>Orders This Month</p>
        <h1><?php echo $ordersThisMonth; ?></h1>
      </div>

    </div>

    <div class="dashboard-cards">

    <div class="card">
        <h3>Total Products</h3>
        <h1><?php echo $totalProducts; ?></h1>
    </div>

    <div class="card">
        <h3>Total Stock</h3>
        <h1><?php echo $totalStock; ?></h1>
    </div>

    <div class="card" style="color:orange;">
        <h3>Low Stock</h3>
        <h1><?php echo $lowStock; ?></h1>
    </div>

    <div class="card" style="color:red;">
        <h3>Out of Stock</h3>
        <h1><?php echo $outOfStock; ?></h1>
    </div>

    
</div>


  
   

    <!-- MOST SOLD PRODUCTS -->
    <table class="tbl3">
      <th colspan="2">Top Selling Products</th>

      <?php if (count($topProducts) > 0): ?>
          <?php foreach ($topProducts as $prod): ?>
              <tr>
                <td><?php echo $prod["ProductName"]; ?></td>
                <td><?php echo $prod["TotalSold"]; ?> sold</td>
              </tr>
          <?php endforeach; ?>
      <?php else: ?>
          <tr><td colspan="2">No sales data yet</td></tr>
      <?php endif; ?>
    </table>

  </div>
</div>

</body>
</html>
