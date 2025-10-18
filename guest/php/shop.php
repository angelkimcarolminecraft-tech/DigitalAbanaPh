<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>AbanaPh</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="icon" type="image/png" sizes="100x100" href="../assets/images/logo2.png" />
  <link rel="stylesheet" href="../css/shop.css" />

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
        <div class="menu-links-right">
          <a href="index.php" class="menu-link">Home</a>
          <a href="shop.php" class="menu-link active">Shop</a>
          <a href="#" class="menu-link">About</a>
          <a href="#" class="menu-link">Contact</a>
        </div>
      </div>

      <div class="page-header">
        <h1>Shop</h1>
        <nav class="breadcrumb"></nav>
      </div>

      <div class="app-card">
        <div class="sidebars-stack">

          <!-- Sidebar: Categories with accordion -->
          <aside class="sidebar-outer">
            <div class="sidebar-inner">
              <h3 class="sidebar-title">Product Categories</h3>

              <!-- Accordion -->
              <ul class="accordion" id="categories-accordion">

                <!-- Dairy -->
                <li class="accordion-item" data-category="Dairy">
                  <div class="accordion-header" tabindex="0">
                    Dairy
                    <span class="chev"><i class="fa fa-chevron-down"></i></span>
                  </div>
                  <div class="accordion-body">
                    <div class="sub-item">
                      <input type="checkbox" id="dairy-milk" data-type="category" data-category="Dairy" value="Milk">
                      <label for="dairy-milk">Milk</label>
                    </div>
                    <div class="sub-item">
                      <input type="checkbox" id="dairy-yogurt" data-type="category" data-category="Dairy" value="Curd & Yogurt">
                      <label for="dairy-yogurt">Curd & Yogurt</label>
                    </div>
                    <div class="sub-item">
                      <input type="checkbox" id="dairy-cheese" data-type="category" data-category="Dairy" value="Cheese">
                      <label for="dairy-cheese">Cheese</label>
                    </div>
                  </div>
                </li>

                <!-- Snacks & Munchies -->
                <li class="accordion-item" data-category="Snacks & Munchies">
                  <div class="accordion-header" tabindex="0">
                    Snacks & Munchies
                    <span class="chev"><i class="fa fa-chevron-down"></i></span>
                  </div>
                  <div class="accordion-body">
                    <div class="sub-item">
                      <input type="checkbox" id="snacks-chips" data-type="category" data-category="Snacks & Munchies" value="Chips">
                      <label for="snacks-chips">Chips</label>
                    </div>
                    <div class="sub-item">
                      <input type="checkbox" id="snacks-nuts" data-type="category" data-category="Snacks & Munchies" value="Nuts & Seeds">
                      <label for="snacks-nuts">Nuts & Seeds</label>
                    </div>
                  </div>
                </li>

                <!-- Fruits & Vegetables -->
                <li class="accordion-item" data-category="Fruits & Vegetables">
                  <div class="accordion-header" tabindex="0">
                    Fruits & Vegetables
                    <span class="chev"><i class="fa fa-chevron-down"></i></span>
                  </div>
                  <div class="accordion-body">
                    <div class="sub-item">
                      <input type="checkbox" id="fv-fruits" data-type="category" data-category="Fruits & Vegetables" value="Fruits">
                      <label for="fv-fruits">Fruits</label>
                    </div>
                    <div class="sub-item">
                      <input type="checkbox" id="fv-veggies" data-type="category" data-category="Fruits & Vegetables" value="Vegetables">
                      <label for="fv-veggies">Vegetables</label>
                    </div>
                  </div>
                </li>

                <!-- Cold Drinks & Juices -->
                <li class="accordion-item" data-category="Cold Drinks & Juices">
                  <div class="accordion-header" tabindex="0">
                    Cold Drinks & Juices
                    <span class="chev"><i class="fa fa-chevron-down"></i></span>
                  </div>
                  <div class="accordion-body">
                    <div class="sub-item">
                      <input type="checkbox" id="drinks-soft" data-type="category" data-category="Cold Drinks & Juices" value="Soft Drinks">
                      <label for="drinks-soft">Soft Drinks</label>
                    </div>
                    <div class="sub-item">
                      <input type="checkbox" id="drinks-juices" data-type="category" data-category="Cold Drinks & Juices" value="Fruit Juices">
                      <label for="drinks-juices">Fruit Juices</label>
                    </div>
                  </div>
                </li>

                <!-- Breakfast & Instant Food -->
                <li class="accordion-item" data-category="Breakfast & Instant Food">
                  <div class="accordion-header" tabindex="0">
                    Breakfast & Instant Food
                    <span class="chev"><i class="fa fa-chevron-down"></i></span>
                  </div>
                  <div class="accordion-body">
                    <div class="sub-item">
                      <input type="checkbox" id="bf-cereals" data-type="category" data-category="Breakfast & Instant Food" value="Cereals">
                      <label for="bf-cereals">Cereals</label>
                    </div>
                    <div class="sub-item">
                      <input type="checkbox" id="bf-instant" data-type="category" data-category="Breakfast & Instant Food" value="Instant Meals">
                      <label for="bf-instant">Instant Meals</label>
                    </div>
                  </div>
                </li>

                <!-- Bakery & Biscuits -->
                <li class="accordion-item" data-category="Bakery & Biscuits">
                  <div class="accordion-header" tabindex="0">
                    Bakery & Biscuits
                    <span class="chev"><i class="fa fa-chevron-down"></i></span>
                  </div>
                  <div class="accordion-body">
                    <div class="sub-item">
                      <input type="checkbox" id="bakery-bread" data-type="category" data-category="Bakery & Biscuits" value="Bread & Bakery">
                      <label for="bakery-bread">Bread & Bakery</label>
                    </div>
                    <div class="sub-item">
                      <input type="checkbox" id="bakery-biscuits" data-type="category" data-category="Bakery & Biscuits" value="Biscuits">
                      <label for="bakery-biscuits">Biscuits</label>
                    </div>
                  </div>
                </li>

                <!-- Chicken, Meat & Fish -->
                <li class="accordion-item" data-category="Chicken, Meat & Fish">
                  <div class="accordion-header" tabindex="0">
                    Chicken, Meat & Fish
                    <span class="chev"><i class="fa fa-chevron-down"></i></span>
                  </div>
                  <div class="accordion-body">
                    <div class="sub-item">
                      <input type="checkbox" id="meat-chicken" data-type="category" data-category="Chicken, Meat & Fish" value="Chicken">
                      <label for="meat-chicken">Chicken</label>
                    </div>
                    <div class="sub-item">
                      <input type="checkbox" id="meat-fish" data-type="category" data-category="Chicken, Meat & Fish" value="Fish">
                      <label for="meat-fish">Fish</label>
                    </div>
                  </div>
                </li>

              </ul>

              <!-- Price slider -->
              <div class="filter-group" style="margin-top:18px;">
                <label class="filter-label">Price</label>
                <input type="range" id="price-range" min="100" max="2000" step="1" value="2000" />
                <div class="range-values"><span>₱100</span><span id="current-price">₱2000</span></div>
              </div>
            </div>
          </aside>

          <!-- Sidebar: Brands & Reviews -->
          <aside class="sidebar-outer">
            <div class="sidebar-inner">
              <h3 class="sidebar-title">By Brand</h3>
              <nav>
                <div class="filter-group">
                  <label class="filter-label">Brand</label>
                  <div class="filter-item">
                    <input type="checkbox" id="brand-abc" data-type="brand" value="ABC" />
                    <label for="brand-abc">ABC</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="brand-def" data-type="brand" value="DEF" />
                    <label for="brand-def">DEF</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="brand-ghi" data-type="brand" value="GHI" />
                    <label for="brand-ghi">GHI</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="brand-jkl" data-type="brand" value="JKL" />
                    <label for="brand-jkl">JKL</label>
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
                    <input type="checkbox" id="star-5" data-type="star" value="5" />
                    <label for="star-5"><span class="star">★★★★★</span> 5 Star</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="star-4" data-type="star" value="4" />
                    <label for="star-4"><span class="star">★★★★</span> 4 Star</label>
                  </div>
                  <div class="filter-item">
                    <input type="checkbox" id="star-3" data-type="star" value="3" />
                    <label for="star-3"><span class="star">★★★</span> 3 Star</label>
                  </div>
                </div>
              </nav>
            </div>
          </aside>

        </div>

        <main class="main-area">
          <div class="products-header-bar">
            <div><span id="product-count"><strong>0</strong> Products found</span></div>
            <div style="display:flex; align-items:center; gap:18px;">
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

          <section class="cards-grid" aria-live="polite"></section>
          <div class="pagination-controls" role="navigation" aria-label="Pagination"></div>
        </main>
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
        <span class="modal-price">₱100</span>
        <span class="modal-old-price">₱150</span>
        <span class="discount">26% Off</span>
      </div>
      <hr class="section-divider">
      <div class="modal-sizes">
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
        <button class="add-cart-btn">Add to cart</button>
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


      <footer>
        <p>© 2025 Abana Digital Store. All rights reserved.</p>
      </footer>

    </div>
  </div>


  <script src="../js/shop.js"></script>
</body>
</html>
