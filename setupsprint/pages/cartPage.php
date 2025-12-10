<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SetUpSprint</title>

    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/images/SetUpSprint.svg" type="image/icon type">     
</head>

<?php include "../includes/header.php" ?>
<body>


<section class="container">
    <h1 class="cart-title">Your Cart</h1>

    <div class="cart-container">

        <!-- CART ITEMS -->
        <div class="cart-items">
            <?php include "../loaders/cartItemsLoader.php" ?>
        </div>

        <!-- SUMMARY -->
        <div class="cart-summary">
            <h2>Order Summary</h2>
            <hr>

            <!-- Subtotal -->
            <div class="sum">
                <h5>Subtotal</h5>
                <h4>₱<?php echo number_format($before_discount, 2); ?></h4>
            </div>

            <!-- Discount -->
            <div class="sum">
                <h5>-<?php echo ($per > 100) ? 0 : $per; ?>%</h5>
                <div class="discount-price">-₱<?php echo number_format($discounted, 2); ?></div>
            </div>

            <!-- Delivery Fee -->
            <div class="sum">
                <h5>Delivery Fee</h5>
                <h4>₱7.00</h4>
            </div>

            <hr>

            <!-- Total -->
            <div class="sum">
                <h5>Total</h5>
                <h4>₱<?php echo number_format($subtotal, 2); ?></h4>
            </div>

            <!-- Checkout Button -->
            <a href="<?php echo (isset($_SESSION['userFname']) && !empty($_SESSION['cart'])) ? 'checkoutPage.php' : 'checkoutPage.php'; ?>">
                <button class="filter-btn">Go to Checkout</button>
            </a>
        </div>

    </div>
</section>

<?php include "../includes/footer.php" ?>

</body>
</html>
