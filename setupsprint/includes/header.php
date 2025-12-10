<!-- ================= DESKTOP HEADER ================= -->
<header class="desktop-header">
  <div class="left-desktop">

    <!-- LOGO -->
    <div class="logo">
      <img src="../assets/images/SetUpSprint.svg" height="40" alt="logo">
    </div>

    <!-- DESKTOP NAVIGATION -->
    <!-- <nav class="nav-links">
      <a href="homePage.php">Home</a>
      <a href="shopPage.php">Shop</a>
      <a href="brandsPage.php">Brands</a>
    </nav> -->

  </div>

  <!-- RIGHT ICONS (DESKTOP ONLY) -->
  <div class="right-desktop icons">
    <a href="../config/login.php" class="icon">
      <img src="../assets/images/profile.svg" height="25" alt="profile">
    </a>

    <a href="cartPage.php" class="icon">
      <img src="../assets/images/cart.svg" height="25" alt="cart">
    </a>

    <a href="../config/signin.php" class="logout-btn">Logout</a>
  </div>
</header>


<!-- ================= MOBILE HEADER ================= -->
<header class="mobile-header">

  <!-- HAMBURGER BUTTON -->
  <div class="mobile-left">
    <button class="hamburger" id="hamburger" aria-label="menu">
      <span></span><span></span><span></span>
    </button>
  </div>

  <!-- MOBILE LOGO -->
  <div class="mobile-logo">
    <img src="../assets/images/SetUpSprint.svg" height="35" alt="logo">
  </div>

  <!-- MOBILE CART ICON -->
  <div class="mobile-right">
    <a href="cartPage.php">
      <img src="../assets/images/cart.svg" height="30" alt="cart">
    </a>
  </div>

</header>


<!-- ================= NAV UNDER LOGO (DESKTOP + MOBILE) ================= -->
<nav class="under-logo-nav">
  <a href="homePage.php">Home</a>
  <a href="shopPage.php">Shop</a>
  <a href="brandsPage.php">Brands</a>
</nav>


<!-- ================= MOBILE DROPDOWN ================= -->
<div class="mobile-menu" id="mobile-menu">
  <ul>
    <li><a href="../config/login.php">Profile</a></li>
    <li><a href="../config/signin.php">Logout</a></li>
  </ul>
</div>


<!-- ================= JAVASCRIPT ================= -->
<script>
  const burger = document.getElementById("hamburger");
  const mobileMenu = document.getElementById("mobile-menu");

  burger.addEventListener("click", () => {
    burger.classList.toggle("active");
    mobileMenu.classList.toggle("active");
  });
</script>
