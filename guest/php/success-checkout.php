<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>AbanaPh - Checkout Success</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="icon" type="image/png" sizes="100x100" href="../assets/images/logo2.png" />
  <link rel="stylesheet" href="../css/success-checkout.css" />
</head>
<body>
  <div class="page-bg">
    <!-- NAVBAR -->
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
    </header>

    <!-- MENU BAR -->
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

      <!-- PROGRESS BAR -->
      <div class="progress-bar">
        <div class="step-wrap">
          <div class="progress-step complete">
            <span class="step-icon"><i class="fas fa-cart-shopping"></i></span>
            <span class="step-label">Cart</span>
          </div>
          <div class="step-connector"></div>
          <div class="progress-step complete">
            <span class="step-icon"><i class="fas fa-map-marker-alt"></i></span>
            <span class="step-label">Address</span>
          </div>
          <div class="step-connector"></div>
          <div class="progress-step complete">
            <span class="step-icon"><i class="fas fa-credit-card"></i></span>
            <span class="step-label">Payment</span>
          </div>
          <div class="step-connector"></div>
          <div class="progress-step success">
            <span class="step-icon"><i class="fas fa-check-circle"></i></span>
            <span class="step-label">Success</span>
          </div>
        </div>
      </div>

      <!-- SUCCESS PANEL AND HISTORY -->
      <div class="checkout-success-container">
        <div class="checkout-success-panel">
          <i class="fas fa-check-circle"></i>
          <div class="checkout-success-title">Thank you for your purchase!</div>
          <div class="order-number">Order #<span id="order-no">230198</span></div>
          <div>Your order has been placed successfully. A confirmation has been sent to your email.</div>
        </div>
        
        <hr style="border-color:#e5e7eb; margin:30px 0 18px 0;">

        <div class="purchase-history-title">Purchase Summary</div>
        <table class="history-table" id="order-summary-table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Info</th>
              <th>Qty</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody id="order-summary-body"></tbody>
        </table>

        <div class="history-summary" id="order-summary-text"></div>
        <div class="customer-info" id="customer-info-block"></div>

        <a href="index.php" class="order-back-btn"><i class="fa fa-arrow-left"></i> Continue shopping</a>
      </div>
    </div>
    <footer>
      <p>© 2025 Abana Digital Store. All rights reserved.</p>
    </footer>
  </div>
  
  <script src="../js/success-checkout.js"></script>

</body>
</html>
