<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>AbanaPh</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="icon" type="image/png" sizes="100x100" href="../assets/images/logo2.png" />
  <link rel="stylesheet" href="../css/address-details.css" />
  <style>
   
  </style>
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
      <div>
        <div class="progress-bar">
          <div class="step-wrap">
            <div class="progress-step active">
              <span class="step-icon"><i class="fas fa-cart-shopping"></i></span>
              <span class="step-label">Cart</span>
            </div>
            <div class="step-connector"></div>
            <div class="progress-step active">
              <span class="step-icon"><i class="fas fa-map-marker-alt"></i></span>
              <span class="step-label">Address</span>
            </div>
            <div class="step-connector"></div>
            <div class="progress-step">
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
        <div class="address-container-main">
          <div class="address-form-section">
            <h1>Address details</h1>
            <p>.............</p>
            <form id="address-form">
              <div class="form-group">
                <label class="form-label" for="city-picker-input">Region, Province, City, Barangay</label>
                <div class="city-picker-fieldbox">
                  <input id="city-picker-input" class="city-picker-input" placeholder="Region, Province, City, Barangay" type="text" required onclick="showCityDropdown()" />
                  <div id="city-modal-dropdown" class="city-modal-dropdown hidden">
                    <div class="tab-header-row">
                      <div id="tabRegion" class="tab-header active" onclick="citySwitchTab('Region')">Region</div>
                      <div id="tabProvince" class="tab-header" onclick="citySwitchTab('Province')">Province</div>
                      <div id="tabCity" class="tab-header" onclick="citySwitchTab('City')">City</div>
                      <div id="tabBarangay" class="tab-header" onclick="citySwitchTab('Barangay')">Barangay</div>
                    </div>
                    <div class="tab-lists">
                      <div id="panelRegion"></div>
                      <div id="panelProvince" class="hidden"></div>
                      <div id="panelCity" class="hidden"></div>
                      <div id="panelBarangay" class="hidden"></div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="address-fields-row">
                <div class="form-group">
                  <label class="form-label" for="street">Street Address</label>
                  <input type="text" id="street" name="street" required>
                </div>
                <div class="form-group">
                  <label class="form-label" for="zip">Zip Code</label>
                  <input type="text" id="zip" name="zip" required pattern="\d{4}" minlength="4" maxlength="4" inputmode="numeric">
                </div>
              </div>
              <div class="form-group">
                <label class="form-label" for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" required pattern="\d{11}">
                <div class="phone-note">Keep 11-digit format with no spaces and dashes.</div>
              </div>
              <button class="submit-btn" type="submit">Next</button>
            </form>
          </div>
          <div class="summary-section">
            <div class="section-title">Order summary</div>
            <table class="summary-table">
              <thead>
                <tr>
                  <th>Product</th>
                  <th>Qty</th>
                  <th>Price</th>
                </tr>
              </thead>
              <tbody id="summary-body"></tbody>
            </table>
            <div class="summary-footer summary-costs">
              <span class="summary-label">Subtotal (<span id="summary-items">0</span> items)</span>
              <span style="float:right;" id="summary-subtotal">0,00 ₱</span><br>
              <span class="summary-label">Shipping cost</span>
              <span style="float:right;" id="summary-shipping">8,99 ₱</span>
            </div>
            <div class="summary-footer">
              <span class="summary-label">Total</span>
              <span class="summary-total" style="float:right;" id="summary-total">0,00 ₱</span>
            </div>
            <div class="contact-box">
              Need help? Contact us!
              <br>Please call:
              <span class="phone">??</span>
            </div>
          </div>
        </div>
      </div>
      <div id="chat-icon">
        <i class="fa-regular fa-comment-dots" aria-hidden="true"></i>
      </div>
      <div id="chat-window" class="hidden">
        <div class="chat-header">
          Shop Owner Chat
          <span id="close-chat">✖</span>
        </div>
        <div id="chat-messages"></div>
        <div id="faq-bubbles-bar">
          <button class="faq-btn" data-answer="Shipping is usually 2-3 days.">How long is shipping?</button>
          <button class="faq-btn" data-answer="You can pay via GCash, credit card, or COD.">Payment methods?</button>
          <button class="faq-btn" data-answer="Yes, all items are authentic and new.">Are items authentic?</button>
          <button class="faq-btn" data-answer="You can return items within 7 days.">Return policy?</button>
          <button class="faq-btn" data-answer="Contact us at support@example.com.">Contact us</button>
          <button class="faq-btn" data-answer="Free shipping for orders > $50.">Free shipping?</button>
          <button class="faq-btn" data-answer="Discounts available during sales.">Discounts?</button>
          <!-- Add or remove buttons as needed -->
        </div>
        <div id="chat-input-area">
          <input type="text" id="chat-input" placeholder="Type a message..." autocomplete="off"/>
          <button id="send-btn">Send</button>
        </div>
      </div>
    
    <footer>
      <p>© 2025 Abana Digital Store. All rights reserved.</p>
    </footer>
  </div>
  <script src="../js/address-details.js"></script>
</body>
</html>
