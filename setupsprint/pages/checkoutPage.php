<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SetUpSprint</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/styles.css">

    <link rel="icon" href="../assets/images/SetUpSprint.svg" type="image/icon type">
</head>

<body>

<?php session_start(); ?>
<?php include "../includes/header.php"; ?>

<section class="checkout-wrapper">

    <h1 class="checkout-title">Checkout</h1>

    <div class="checkout-grid">

        <!-- LEFT: PAYMENT FORM -->
        <div class="checkout-left">

            <div class="payment-card">

                <label class="form-label">Card Number</label>
                <input type="text" class="form-input full" placeholder="XXXX - XXXX - XXXX - XXXX">

                

                <div class="two-col">
                    <div>
                        <label class="form-label">Expiration Date</label>
                        <input type="month" class="form-input" placeholder="MM/YY">
                    </div>
                    <div>
                        <label class="form-label">CVC</label>
                        <input type="text" class="form-input" placeholder="CVC">
                    </div>
                </div>

                <div class="two-col">
                    <div>
                        <label class="form-label">Country</label>
                        <input type="text" class="form-input" placeholder="Philippines">
                    </div>
                    <div>
                        <label class="form-label">Postal Code</label>
                        <input type="number" class="form-input" placeholder="0000">
                    </div>
                </div>

                <form method="POST" action="../config/orderManagement.php">
                    <button class="confirm-btn" type="submit">
                        Confirm Purchase
                        <img src="../assets/images/right-arrow.svg">
                    </button>
                </form>

            </div>

        </div>

        <!-- RIGHT: SUMMARY -->
        <div class="checkout-summary">

            <div class="summary-card">

                <h2>Order Summary</h2>
                <hr>

                <div class="sum-row">
                    <span>Subtotal</span>
                    <strong>₱<?php echo number_format($_SESSION['total-bd'], 2); ?></strong>
                </div>

                <div class="sum-row">
                    <span>Discount (<?php echo ($_SESSION['per'] > 100 ? 0 : $_SESSION['per']); ?>%)</span>
                    <span class="discount-price">-₱<?php echo number_format($_SESSION['ds'], 2); ?></span>
                </div>

                <div class="sum-row">
                    <span>Delivery Fee</span>
                    <strong>₱7.00</strong>
                </div>

                <hr>

                <div class="sum-row total">
                    <span>Total</span>
                    <strong>₱<?php echo number_format($_SESSION['total'], 2); ?></strong>
                </div>

            </div>

        </div>

    </div>

</section>

<?php include "../includes/footer.php"; ?>

</body>
</html>
