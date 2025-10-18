<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>AbanaPh</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="icon" type="image/png" sizes="100x100" href="../assets/images/logo2.png" />
  
 <link rel="stylesheet" href="../css/shopping-cart.css" />
</head>
<body>
  <div class="page-bg">
    <header class="topbar" role="banner" aria-label="Primary header">
      <div class="nav-logo">
      <img src="http://localhost/DigitalStoreAbana/assets/images/logo.png" alt="Abana Logo" />
        <span>AbanaPh</span>
      </div>
      <div class="searchwrap">
        <input type="text" id="search-input" placeholder="Search products" aria-label="Search products" />
        <button class="search-btn" title="Search">
          <i class="fa fa-search"></i>
        </button>
      </div>
      <div class="top-actions">
        <button class="icon-btn cart-btn" title="cart" aria-label="Cart">
          <svg viewBox="0 0 24 24">
            <path d="M3 3h2l1 12h12l1-7H8"
              stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
          </svg>
          <span class="badge">6</span>
        </button>
        <button class="icon-btn" title="favorites" aria-label="Favorites">
          <i class="fa-regular fa-heart" style="font-size:20px;"></i>
        </button>
        <button class="icon-btn" title="notifications" aria-label="Notifications">
          <i class="fa-regular fa-bell" style="font-size:20px;"></i>
        </button>
        <div class="avatar">
          <a href="#"><i class="fa-solid fa-user"></i></a>
        </div>
      </div>
    </header>

    <div class="container">
      <div class="main-menu-bar">
        <div class="dropdown">
          <button class="menu-btn">
            <i class="fa fa-th-large"></i> Browse All Categories <i class="fa fa-chevron-down"></i>
          </button>
          <div class="dropdown-content">
            <a href="product-page.php">Fruits</a>
            <a href="product-page.php">Vegetables</a>
            <a href="product-page.php">Dairy</a>
            <a href="product-page.php">Snacks</a>
          </div>
        </div>
        <div class="menu-links-right">
          <a href="index.php" class="menu-link">Home</a>
          <a href="shop.php" class="menu-link">Shop</a>
          <a href="#" class="menu-link">About</a>
          <a href="#" class="menu-link">Contact</a>
        </div>
      </div>
      <div class="cart-progress-bar">
        <div class="progress-step active">
            <span class="step-icon"><i class="fas fa-shopping-cart"></i></span>
            <span class="step-label">Cart</span>
        </div>
        <div class="step-connector"></div>
        <div class="progress-step">
            <span class="step-icon"><i class="fas fa-location-dot"></i></span>
            <span class="step-label">Address</span>
        </div>
        <div class="step-connector"></div>
        <div class="progress-step">
            <span class="step-icon"><i class="fas fa-credit-card"></i></span>
            <span class="step-label">Payment</span>
        </div>
        <div class="step-connector"></div>
        <div class="progress-step">
            <span class="step-icon"><i class="fas fa-circle-check"></i></span>
            <span class="step-label">Success</span>
        </div>
    </div>
    <div class="cart-table-wrapper">
      <table class="cart-table">
        <thead>
          <tr>
            <th></th>
            <th>PRODUCT</th>
            <th>PRICE</th>
            <th>QUANTITY</th>
            <th>TOTAL</th>
            <th>DELETE</th>
          </tr>
        </thead>
        <tbody id="cart-body"></tbody>
      </table>
    </div>
    <div class="cart-footer-area">
      <div class="footer-fields-stack">
        <div class="footer-group">
          <label class="footer-label">PROMOTION CODE</label>
          <div class="footer-fields-row">
            <select id="coupon-select">
              <option value="">Select Coupon</option>
            </select>
            <input type="text" id="promo" placeholder="Enter Coupon" />
            <button id="apply-promo" class="border-btn">APPLY</button>
          </div>
          <div id="promo-msg"></div>
        </div>
      </div>
      <div class="footer-summary-col">
        <div class="footer-total-label">TOTAL <span id="cart-total">₱0.00</span></div>
        <button id="checkout" class="black-btn">PROCEED TO CHECKOUT</button>
      </div>
    </div>
    <footer>
      <p>© 2025 Abana Digital Store. All rights reserved.</p>
    </footer>
    </div>
    <script src="../js/shopping-cart.js"></script>
</body>
</html>
