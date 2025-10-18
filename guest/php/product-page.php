<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>AbanaPh</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="icon" type="image/png" sizes="100x100" href="../assets/images/logo2.png" />
  <link rel="stylesheet" href="../css/product-page.css" />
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
      <div class="page-header">
        <h1>Shop</h1>
        <nav class="breadcrumb">
        </nav>
      </div>
      <div class="app-card">
        <div class="sidebars-stack">
          <aside class="sidebar-outer">
            <div class="sidebar-inner">
              <h3 class="sidebar-title">Product Categories</h3>
              <nav class="categories">
                <div class="filter-group">
                  <label class="filter-label">Categories</label>
                  <div class="filter-item">
                    <input type="checkbox" id="skin-care" value="Skin Care" />
                    <label for="skin-care">Skin Care</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="makeup" value="Makeup" />
                    <label for="makeup">Makeup</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="hair-care" value="Hair Care" />
                    <label for="hair-care">Hair Care</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="fragrances" value="Fragrances" />
                    <label for="fragrances">Fragrances</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="nail-care" value="Nail Care" />
                    <label for="nail-care">Nail Care</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="body-care" value="Body Care" />
                    <label for="body-care">Body Care</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="body-care-2" value="Body Care" />
                    <label for="body-care-2">Body Care</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="body-care-3" value="Body Care" />
                    <label for="body-care-3">Body Care</label>
                  </div>
                </div>
                <div class="filter-group">
                  <label class="filter-label">Price</label>
                  <input type="range" id="price-range" min="100" max="1000" step="1" value="1000" />
                  <div class="range-values">
                    <span>₱100</span>
                    <span id="current-price">₱1000</span>
                  </div>
                </div>
              </nav>
            </div>
          </aside>
          <aside class="sidebar-outer">
            <div class="sidebar-inner">
              <h3 class="sidebar-title">By Brand</h3>
              <nav>
                <div class="filter-group">
                  <label class="filter-label">Brand</label>
                  <div class="filter-item">
                    <input type="checkbox" id="brand-abc" value="ABC" />
                    <label for="brand-abc">ABC</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="brand-def" value="DEF" />
                    <label for="brand-def">DEF</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="brand-ghi" value="GHI" />
                    <label for="brand-ghi">GHI</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="brand-jkl" value="JKL" />
                    <label for="brand-jkl">JKL</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="brand-mno" value="MNO" />
                    <label for="brand-mno">MNO</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="brand-mno-2" value="MNO" />
                    <label for="brand-mno-2">MNO</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="brand-mno-3" value="MNO" />
                    <label for="brand-mno-3">MNO</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="brand-mno-4" value="MNO" />
                    <label for="brand-mno-4">MNO</label>
                  </div>
                </div>
              </nav>
            </div>
          </aside>
          <aside class="sidebar-outer">
            <div class="sidebar-inner">
              <h3 class="sidebar-title">Reviews</h3>
              <nav>
                <div class="filter-group">
                  <label class="filter-label">Review</label>
                  <div class="filter-item">
                    <input type="checkbox" id="star-5" value="5" />
                    <label for="star-5"><span class="star">★★★★★</span> 5 Star</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="star-4" value="4" />
                    <label for="star-4"><span class="star">★★★★</span> 4 Star</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="star-3" value="3" />
                    <label for="star-3"><span class="star">★★★</span> 3 Star</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="star-2" value="2" />
                    <label for="star-2"><span class="star">★★</span> 2 Star</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="star-1" value="1" />
                    <label for="star-1"><span class="star">★</span> 1 Star</label>
                  </div>
                </div>
              </nav>
            </div>
          </aside>
        </div>
        <main class="main-area">
          <div class="products-header-bar">
            <div><span id="product-count"><strong>0</strong> Products found</span></div>
            <div style="display: flex; align-items: center; gap: 18px;">
              <label>
                <select id="sort-select">
                  <option value="latest">Sort by latest</option>
                  <option value="lowest">Lowest price</option>
                  <option value="highest">Highest price</option>
                </select>
              </label>
              <label>
                <select id="promotions-select">
                  <option value="">All Promotions</option>
                  <option value="New">New Arrivals</option>
                  <option value="Best">Best Sellers</option>
                  <option value="Sale">On Sale</option>
                </select>
              </label>
              <label>
                <select id="availability-select">
                  <option value="">All Availability</option>
                  <option value="In Stock">In Stock</option>
                  <option value="Out of Stock">Out of Stock</option>
                </select>
              </label>
            </div>
          </div>

          <div class="active-filter-bar">
            <div id="active-filters-row">
              <span class="af-label">Active Filter</span>
              <div id="active-filters"></div>
              <button id="toggle-hidden-filters" class="filter-toggle-button" style="display:none;" aria-haspopup="listbox" aria-expanded="false">+ More</button>
            </div>
            <button id="clear-filters" class="clear-all">Clear All</button>
            <div id="hidden-filters-dropdown" class="hidden-filters-dropdown" role="listbox" aria-label="More active filters"></div>
          </div>

          <section class="cards-grid"></section>
          <div class="pagination-controls"></div>
        </main>
      </div>

       <!-- Modal Backdrop -->
<div class="modal-backdrop" id="quickViewBackdrop"></div>
<!-- Quick View Modal -->
<div class="modal" id="quickViewModal" tabindex="-1" aria-modal="true">
  <span class="modal-close" id="closeQuickView" aria-label="Close">&times;</span>
  <div class="product-container" style="display: flex; gap: 48px; padding: 36px 48px; max-width: 1050px;">
    <!-- Images Section -->
    <div class="images-section" style="flex: 1 1 460px;">
      <div class="main-image-container" id="main-image-container" style="width: 420px; height: 420px; position: relative; margin-bottom: 22px; overflow: hidden; border-radius: 12px; background: #f7ebdf; display: flex; align-items: center; justify-content: center;">
        <img src="image.jpg" alt="Product Main" class="main-image" id="main-image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.25s, transform-origin 0.15s; cursor: zoom-in;">
        <div class="magnify-icon" id="magnify-icon" style="position: absolute; right: 20px; bottom: 20px; width: 48px; height: 48px; background: rgba(255,255,255,0.8); border-radius: 50%;">
          <!-- Insert SVG magnifier icon here -->
        </div>
      </div>
      <div class="thumbnails" id="thumbnails" style="display: flex; gap: 18px;">
        <div class="thumbnail selected"><img src="image.jpg" alt="Thumb 1"></div>
        <div class="thumbnail"><img src="vegi2.jpg" alt="Thumb 2"></div>
        <div class="thumbnail"><img src="thumb3.jpg" alt="Thumb 3"></div>
        <div class="thumbnail"><img src="thumb4.jpg" alt="Thumb 4"></div>
      </div>
    </div>
    <!-- Product Info Section -->
    <div class="product-info" style="flex: 1 1 375px; display: flex; flex-direction: column; gap: 14px;">
      <div class="category">Clothing</div>
      <div class="title">whdhsfnsdjewec</div>
      <span class="star-rating" style="font-size: 1.15em; color: #FBAB08; margin-left: 8px;">★★★★★</span>
      <div class="modal-price-row">
        <span class="price">₱100</span>
        <span class="old-price">₱150</span>
        <span class="discount">26% Off</span>
      </div>
      <hr class="section-divider">
      <div class="sizes">
        <button class="modal-size-btn selected">Medium</button>
        <button class="modal-size-btn">Small</button>
        <button class="modal-size-btn">Large</button>
      </div>
      <div class="qty-section">
        <button class="qty-btn" id="decrement-button">-</button>
        <span id="qty">1</span>
        <button class="qty-btn" id="increment-button">+</button>
      </div>
      <div class="action-btns" style="display:flex; gap:13px; margin-top:14px;">
        <button class="modal-add-cart-btn">Add to cart</button>
        <button class="wishlist-btn" id="wishlist-btn" title="Add to Wishlist"><i class="fa-regular fa-heart"></i></button>
        <button class="copylink-btn" id="copylink-btn" title="Copy link"><i class="fa-solid fa-link"></i></button>
      </div>
      <hr class="section-divider">
      <div class="product-details">
        <div class="detail-row"><strong>Product Code</strong> FBB00255</div>
        <div class="detail-row"><strong>Availability</strong> In Stock</div>
        <div class="detail-row"><strong>Type</strong> Fruits</div>
        <div class="detail-row"><strong>Shipping</strong> 01 day shipping. Free pickup today</div>
      </div>
    </div>
  </div>
</div>

<!-- CHAT-->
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
  </div>

  <script src="../js/product-page.js"></script>

</body>
</html>
