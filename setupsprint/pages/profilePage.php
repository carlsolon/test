<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SetUpSprint</title>
    <link rel="stylesheet" href="../assets/css/style1.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/images/SetUpSprint.svg" type="image/icon type">
    <script src="../assets/js/scripts.js"></script>
</head>

<body>
    <?php include "../includes/header.php"; ?>
    <!-- End Header -->

    <section class="container">

        <div class="top">
            <h1 class="cart-title" style="margin-right:35%;">Profile</h1>

            <?php
                if(isset($_SESSION["userFname"])) {
                    echo "<h1 class='cart-title'>Welcome Back, " . htmlspecialchars($_SESSION["userFname"]) . "!</h1>";
                }
            ?>
        </div>

        <hr>

        <!-- Personal Information -->
        <div>
            <h2 class="medium-text">Personal Information</h2>

            <div class="personal-info">
                <div class="info">
                    <h4>Name:</h4>
                    <h4>Email:</h4>
                    <h4>Phone Number:</h4>
                    <h4>Default Address:</h4>
                </div>

                <div class="info-details">
                    <h3><?php echo htmlspecialchars($_SESSION["userFname"] . " " . $_SESSION["userLname"]); ?></h3>
                    <h3><?php echo htmlspecialchars($_SESSION["email"]); ?></h3>
                    <h3><?php echo htmlspecialchars($_SESSION["phone"]); ?></h3>
                    <h3><?php echo htmlspecialchars($_SESSION["address"]); ?></h3>
                </div>
            </div>
        </div>
        <!-- End Personal Info -->

        <!-- Previous Orders Table -->
        <div class="past-purshase">
            <h2 class="medium-text">Previous Orders:</h2>

            <table width="100%">
                <thead>
                    <tr>
                        <td></td>
                        <td>Product</td>
                        <td>Qte</td>
                        <td>Total</td>
                        <td>Date</td>
                        <td>Status</td>
                    </tr>
                </thead>

                <tbody>
                    <?php include "../loaders/profilePastOrdersLoader.php"; ?>
                </tbody>
            </table>
        </div>
        <!-- End Orders -->

    </section>

    <?php include "../includes/footer.php"; ?>

</body>
</html>
