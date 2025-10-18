<?php
// ✅ Session and database setup
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include_once(__DIR__ . '/../includes/db.php');
include_once(__DIR__ . '/../functions/functions.php');
?>

<!-- ✅ AbanaPh Header -->
<header class="topbar" role="banner">
  <div class="nav-logo">
    <a href="/ecommerce-website-php/index.php">
      <img src="/ecommerce-website-php/assets/images/logo.png" alt="Abana Logo" />
      <span>AbanaPh</span>
    </a>
  </div>

  <!-- ✅ Search bar -->
  <div class="searchwrap">
    <input type="text" id="search-input" placeholder="Search products..." aria-label="Search products" />
    <button class="search-btn"><i class="fa fa-search"></i></button>
  </div>

  <!-- ✅ Topbar Icons -->
  <div class="top-actions">
    <!-- Cart -->
    <a href="/ecommerce-website-php/cart.php" class="icon-btn cart-btn" title="Cart">
      <svg viewBox="0 0 24 24">
        <path d="M3 3h2l1 12h12l1-7H8"
          stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
      </svg>
      <span class="badge"><?php echo items(); ?></span>
    </a>

    <!-- Wishlist -->
    <a href="/ecommerce-website-php/customer/my_wishlist.php" class="icon-btn" title="Wishlist">
      <i class="fa-regular fa-heart"></i>
    </a>

    <!-- Notifications -->
    <a href="#" class="icon-btn" title="Notifications">
      <i class="fa-regular fa-bell"></i>
    </a>

    <!-- User -->
    <div class="avatar">
      <?php if (isset($_SESSION['customer_email'])): ?>
        <a href="/ecommerce-website-php/customer/my_account.php"><i class="fa-solid fa-user"></i></a>
      <?php else: ?>
        <a href="/ecommerce-website-php/checkout.php"><i class="fa-solid fa-user"></i></a>
      <?php endif; ?>
    </div>
  </div>
</header>
