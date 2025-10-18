<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>AbanaPh - My Wishlist</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="icon" type="image/png" sizes="100x100" href="../assets/images/logo2.png" />
  <link rel="stylesheet" href="../css/wishlist.css" />
</head>
<body>
  <div class="page-bg">
    <!-- HEADER NAVBAR -->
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
      <!-- MAIN MENU BAR -->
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

      <!-- WISHLIST UI STARTS HERE -->
      <div class="wishlist-container">
        <div class="wishlist-card">
          <h1>My Wishlist</h1>
          <p class="wishlist-info">There are <span id="productCount">5</span> products in this wishlist.</p>
          <table class="wishlist-table">
            <thead>
              <tr>
                <th>Product</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Actions</th>
                <th>Remove</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="product-cell">
                  <div class="product-avatar">B</div>
                  <div class="product-info">
                    <span class="product-name">Organic Banana</span>
                    <span class="product-details">$6.98 / lb</span>
                  </div>
                </td>
                <td>$35.00</td>
                <td><span class="status in-stock">In Stock</span></td>
                <td><button class="action-btn">Add to Cart</button></td>
                <td><button class="remove-btn" onclick="removeRow(this)" title="Remove">&#128465;</button></td>
              </tr>
              <tr>
                <td class="product-cell">
                  <div class="product-avatar">K</div>
                  <div class="product-info">
                    <span class="product-name">Fresh Kiwi</span>
                    <span class="product-details">4 no</span>
                  </div>
                </td>
                <td>$20.97</td>
                <td><span class="status out-of-stock">Out of Stock</span></td>
                <td><button class="contact-btn">Contact us</button></td>
                <td><button class="remove-btn" onclick="removeRow(this)" title="Remove">&#128465;</button></td>
              </tr>
              <tr>
                <td class="product-cell">
                  <div class="product-avatar">P</div>
                  <div class="product-info">
                    <span class="product-name">Golden Pineapple</span>
                    <span class="product-details">2 no</span>
                  </div>
                </td>
                <td>$35.00</td>
                <td><span class="status in-stock">In Stock</span></td>
                <td><button class="action-btn">Add to Cart</button></td>
                <td><button class="remove-btn" onclick="removeRow(this)" title="Remove">&#128465;</button></td>
              </tr>
              <tr>
                <td class="product-cell">
                  <div class="product-avatar">R</div>
                  <div class="product-info">
                    <span class="product-name">BeatRoot</span>
                    <span class="product-details">1 kg</span>
                  </div>
                </td>
                <td>$29.00</td>
                <td><span class="status in-stock">In Stock</span></td>
                <td><button class="action-btn">Add to Cart</button></td>
                <td><button class="remove-btn" onclick="removeRow(this)" title="Remove">&#128465;</button></td>
              </tr>
              <tr>
                <td class="product-cell">
                  <div class="product-avatar">A</div>
                  <div class="product-info">
                    <span class="product-name">Fresh Apple</span>
                    <span class="product-details">2 kg</span>
                  </div>
                </td>
                <td>$70.00</td>
                <td><span class="status in-stock">In Stock</span></td>
                <td><button class="action-btn">Add to Cart</button></td>
                <td><button class="remove-btn" onclick="removeRow(this)" title="Remove">&#128465;</button></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <!-- WISHLIST UI ENDS -->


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

    </div> <!-- END .container -->
    <!-- FOOTER -->
    <footer>
      <p>© 2025 Abana Digital Store. All rights reserved.</p>
    </footer>
  </div>

  <!-- Wishlist UI JS -->
  <script src="../js/wishlist.js"></script>
  
</body>
</html>
