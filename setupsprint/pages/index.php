<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SetUpSprint</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- <link rel="stylesheet" href="../assets/css/style1.css"> -->
    <link rel="icon" href="../assets/images/SetUpSprint.svg" type="image/icon type">
</head>
<?php include "../includes/header.php" ?>
<body>


<!-- ========================= HERO SECTION ========================= -->
<section class="hero-section">
    <div class="hero-left">
        <h1 class="hero-text">ALL YOU NEED <br>TO BUILD<br>A PERFECT<br> SETUP</h1>
        <button class="shop-btn"><a href="shopPage.php">Shop Now</a></button>
    </div>
</section>

<!-- ========================= STATS ========================= -->
<section class="stats-section">
    <div>
        <p><span class="numbers" id="counter1"></span><span class="desc-number"><br>International Brands</span></p>
    </div>
    <div class="mid">
        <p><span class="numbers" id="counter2"></span><span class="desc-number"><br>High-Quality Products</span></p>
    </div>
    <div>
        <p><span class="numbers" id="counter3"></span><span class="desc-number"><br>Happy Customers</span></p>
    </div>
</section>

<!-- ========================= BRANDS ========================= -->
<section class="brands-section">
    <div class="br1">
        <div class="brand"><img src="../assets/images/amd.svg"/></div>
        <div class="brand"><img src="../assets/images/logitech.svg"/></div>
        <div class="brand"><img src="../assets/images/jbl.svg"/></div>
        <div class="brand"><img src="../assets/images/nvidia.svg"/></div>
    </div>
    <div class="br1">
        <div class="brand"><img src="../assets/images/intel.svg"/></div>
        <div class="brand"><img src="../assets/images/msi.svg"/></div>
        <div class="brand"><img src="../assets/images/lenovo.svg"/></div>
    </div>
</section>

<!-- =========================== VIDEO BG ============================ -->
<section class="vbg">
    <video autoplay loop muted class="video-bg">
        <source src="../assets/images/MY PC BUILD _ CINEMATIC B-ROLL.mp4" type="video/mp4">
    </video>
</section>

<!-- ========================= FEEDBACK SECTION ========================= -->
<hr style="width: 90%;">
<section class="container">
    <div class="title">
        <h1 class="title-text">OUR HAPPY CUSTOMERS</h1>
    </div>
    <div class="Feedbacks">
        <ul>
            <li>
                <div class="feedback">
                    <div><img src="../assets/images/rating.png" alt="rating"/></div>
                    <div style="display:flex;align-items:center;">
                        <h3>Brahmi Saif eddin</h3>
                        <img src="../assets/images/check.svg" height="20px"/>
                    </div>
                    <p>As someone new to building PCs...</p>
                </div>
            </li>

            <li>
                <div class="feedback">
                    <div><img src="../assets/images/rating.png" alt="rating"/></div>
                    <div style="display:flex;align-items:center;">
                        <h3>Chebbi Med Ayoub</h3>
                        <img src="../assets/images/check.svg" height="20px"/>
                    </div>
                    <p>Shopping for PC components...</p>
                </div>
            </li>

            <li>
                <div class="feedback">
                    <div><img src="../assets/images/rating.png" alt="rating"/></div>
                    <div style="display:flex;align-items:center;">
                        <h3>Nguira Mohamed</h3>
                        <img src="../assets/images/check.svg" height="20px"/>
                    </div>
                    <p>I've been a loyal customer...</p>
                </div>
            </li>
        </ul>
    </div>
</section>

<!-- ========================= FOOTER ========================= -->
<footer>
    <div class="footer-container">
        <div class="footer-item">
            <img src="../assets/images/SetUpSprint.svg" alt="logo" />
            <p>Elevate your PC setup...</p>
            <div class="socials">
                <a href="https://github.com/AhmedTrb/E-commerce-web-project">
                    <img src="../assets/images/Social.svg"/>
                </a>
            </div>
        </div>

        <div class="footer-item">
            <p class="title">Company</p>
            <ul>
                <li>About</li><li>Features</li><li>Works</li><li>Career</li>
            </ul>
        </div>

        <div class="footer-item">
            <p class="title">Help</p>
            <ul>
                <li>Customer Support</li><li>Delivery Details</li>
                <li>Terms & Conditions</li><li>Privacy Policy</li>
            </ul>
        </div>

        <div class="footer-item">
            <p class="title">FAQ</p>
            <ul>
                <li>Account</li><li>Manage Deliveries</li>
                <li>Orders</li><li>Payments</li>
            </ul>
        </div>
    </div>

    <hr style="width:90%;">
    <div class="flex-items">
        <p class="copyrights">
            Shop.co © 2000-2023, All Rights Reserved
        </p>
        <div class="flex">
            <img src="../assets/images/visa.svg"/>
        </div>
    </div>
</footer>

</body>
</html>
