<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Payment - AbanaPh</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="icon" type="image/png" sizes="100x100" href="../assets/images/logo2.png" />
  <link rel="stylesheet" href="../css/payment.css" />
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
  <!-- PROGRESS BAR -->
  <div class="progress-bar">
    <div class="step-wrap">
      <div class="progress-step complete">
        <span class="step-icon"><i class="fas fa-cart-shopping"></i></span><span class="step-label">Cart</span>
      </div>
      <div class="step-connector"></div>
      <div class="progress-step complete">
        <span class="step-icon"><i class="fas fa-map-marker-alt"></i></span>
        <span class="step-label">Address</span>
      </div>
      <div class="step-connector"></div>
      <div class="progress-step active">
        <span class="step-icon"><i class="fas fa-credit-card"></i></span>
        <span class="step-label">Payment</span>
      </div>
      <div class="step-connector"></div>
      <div class="progress-step">
        <span class="step-icon"><i class="fas fa-check-circle"></i></span>
        <span class="step-label">Success</span>
      </div>
    </div>
  </div>
</div>
<!-- PAGE CONTENT -->
<div class="container">
  <div class="payment-page-content">
    <div class="pay-left">
      <div class="pay-title">Payment Method</div>
      <div class="pay-method-row">
        <div class="pm-option selected" id="pm-gcash" onclick="setPayMethod('gcash')">
          <i class="fa-solid fa-g gcash-icon"></i>
          <span>Gcash</span>
        </div>
        <div class="pm-option" id="pm-credit" onclick="setPayMethod('credit')">
          <i class="fa fa-credit-card"></i>Card
        </div>
        <div class="pm-option" id="pm-cash" onclick="setPayMethod('cash')">
          <i class="fa fa-money-bill-wave"></i>Cash
        </div>
      </div>
      <div id="method-gcash" class="pay-method-content">
        <div class="gcash-block">
          <div class="gcash-label">Scan to Pay with GCash</div>
          <div id="gcash-qr-area" style="display:none;">
            <img class="qr-code" id="gcash-qr" src="" alt="GCash QR" />
            <div class="qr-code-num" id="gcash-code"></div>
            <div class="qr-expires" id="gcash-expiry"></div>
          </div>
          <span class="qr-generate" id="gcash-gen-btn" onclick="generateGcashCode()">Generate Code</span>
        </div>
        <div style="color:#9b9b9b;font-size:13px;">Open the GCash app and scan or enter the code above to pay.<br><br></div>
      </div>
      <div id="method-credit" class="pay-method-content" style="display:none;">
        <form id="cardform" autocomplete="off">
          <input class="pay-input" id="cardnum" type="text" maxlength="19" placeholder="Card Number" autocomplete="cc-number" required oninput="formatCard(this);updatePreview();">
          <input class="pay-input" id="cardname" type="text" maxlength="28" placeholder="Name" autocomplete="cc-name" required oninput="updatePreview();">
          <div class="pay-small-row">
            <input class="pay-input" id="cardexp" type="text" maxlength="5" style="flex:2;" placeholder="MM/YY" autocomplete="cc-exp" required oninput="updatePreview();">
            <input class="pay-input" id="cardcvv" type="text" maxlength="3" style="flex:1;" placeholder="CVV" autocomplete="cc-csc" required>
          </div>
          <label class="pay-savebox"><input type="checkbox"> Save Card Information</label>
        </form>
      </div>
      <div id="method-cash" class="pay-method-content" style="display:none;">
        <div class="cash-info-block">
          <i class="fa fa-money-bill-wave" style="color:#e3bd05;font-size:32px;display:block;margin-bottom:8px;"></i>
          Pay with <b>Cash on Delivery</b><br>
          Please prepare exact amount for the courier.
        </div>
      </div>
      <div class="pay-btn-row">
        <button type="button" class="pay-btn pay-backbtn">&lt; Back</button>
        <button type="submit" class="pay-btn pay-finishbtn">Finish <i class="fa fa-check"></i></button>
      </div>
    </div>
    <div class="pay-right">
      <div class="sum-title">Summary</div>
      <div class="sum-accordion open">
        <div class="sum-head" onclick="toggleSum(this)">
          <span>Item Chart</span><i class="fa fa-chevron-down"></i>
        </div>
        <div class="sum-body" style="display:block;">
          <div>Red Apple x2 <span style="float:right;">160₱</span></div>
          <div>Organic Kale x1 <span style="float:right;">129₱</span></div>
          <div style="color:#888;">Subtotal <span style="float:right;">289₱</span></div>
        </div>
      </div>
      <div class="sum-accordion">
        <div class="sum-head" onclick="toggleSum(this)">
          <span>Shipping Address</span><i class="fa fa-chevron-down"></i>
        </div>
        <div class="sum-body">
          123 F. Torres St., Sampaloc, Manila, 1008<br>
          <span style="color:#929392;font-size:13px;">Juan Dela Cruz</span>
        </div>
      </div>
      <div class="sum-accordion open">
        <div class="sum-head" onclick="toggleSum(this)">
          <span>Payment Method</span><i class="fa fa-chevron-down"></i>
        </div>
        <div class="sum-body" style="display:block;">
          <div id="summary-payment-method"></div>
        </div>
      </div>
    </div><!--/pay-right-->
  </div><!--/payment-page-content-->
</div><!--/container-->
<footer>
  <p>© 2025 Abana Digital Store. All rights reserved.</p>
</footer>
</div>

<script src="../js/payment.js"></script>
</body>
</html>
