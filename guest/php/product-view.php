<!DOCTYPE html>
<html lang="en">
<head>
  
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AbanaPh</title>
  <!-- Font Awesome for Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
  <link rel="icon" type="image/png" sizes="100x100" href="../assets/images/logo2.png" />
  <link rel="stylesheet" href="../css/product-view.css" />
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
    </div>
    
    <div class="product-main-container">

      <div class="containers product-container">
    <div class="images-section">
      <div class="main-image-container" id="main-image-container">
        <img src="image.jpg" alt="Product Main" class="main-image" id="main-image">
        <div class="magnify-icon" id="magnify-icon">
          <svg width="32" height="32" fill="none" viewBox="0 0 20 20">
            <circle cx="9" cy="9" r="7" stroke="#14ae63" stroke-width="2"/>
            <path d="M14 14l4.2 4.2" stroke="#14ae63" stroke-width="2" stroke-linecap="round"/>
          </svg>
        </div>
      </div>
     
      <div class="thumbnails" id="thumbnails">
        <div class="thumbnail selected"><img src="image.jpg" alt="Thumb 1"></div>
        <div class="thumbnail"><img src="vegi2.jpg" alt="Thumb 2"></div>
        <div class="thumbnail"><img src="thumb3.jpg" alt="Thumb 3"></div>
        <div class="thumbnail"><img src="thumb4.jpg" alt="Thumb 4"></div>
      </div>
    
    </div>
    <div class="product-info">
      <div class="category">Clothing</div>
      <div class="title">whdhsfnsdjewec</div>
    <span id="mainStarRating" style="font-size:1.15em; color: #FBAB08; margin-left: 8px;">☆☆☆☆☆</span>
      <div>
        <span class="price">₱100</span>
        <span class="old-price">₱150</span>
        <span class="discount">26% Off</span>
      </div>
      <hr class="section-divider">
      <div class="sizes">
        <button class="size-btn selected">Medium</button>
        <button class="size-btn">Small</button>
        <button class="size-btn">Large</button>
      </div>
      <div class="qty-section">
        <button class="qty-btn" id="decrement">-</button>
        <span id="qty">1</span>
        <button class="qty-btn" id="increment">+</button>
      </div>
      <div class="action-btns">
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

  <!-- Reviews / Tab Section -->
  <div class="containers">
    <div class="tabs" role="tablist">
      <button class="tab-btn active" id="tabDetailsBtn" aria-controls="tabDetails" aria-selected="true" role="tab" tabindex="0">Product Details</button>
      <button class="tab-btn" id="tabInfoBtn" aria-controls="tabInfo" aria-selected="false" role="tab" tabindex="-1">Information</button>
      <button class="tab-btn" id="tabReviewsBtn" aria-controls="tabReviews" aria-selected="false" role="tab" tabindex="-1">Reviews</button>
    </div>
    <div class="tab-content" id="tabDetails" role="tabpanel" tabindex="0" aria-labelledby="tabDetailsBtn">
      <h2>Nutrient Value & Benefits</h2>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nisi, tellus iaculis urna bibendum in lacus, integer. Id imperdiet vitae varius sed magnis eu nisi nunc sit. Vel, varius habitant ornare ac rhoncus. Consequat risus facilisis ante ipsum netus risus adipiscing sagittis sed. Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
      <h2>Storage Tips</h2>
      <p>Nisi, tellus iaculis urna bibendum in lacus, integer. Id imperdiet vitae varius sed magnis eu nisi nunc sit. Vel, varius habitant ornare ac rhoncus. Consequat risus facilisis ante ipsum netus risus adipiscing sagittis sed.Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
      <h2>Unit</h2>
      <p>3 units</p>
      <h2>Seller</h2>
      <p>DMart Pvt. LTD</p>
      <h2>Disclaimer</h2>
      <p>Image shown is a representation and may slightly vary from the actual product. Every effort is made to maintain accuracy of all information displayed.</p>
    </div>
    <div class="tab-content" id="tabInfo" role="tabpanel" tabindex="0" aria-labelledby="tabInfoBtn" hidden>
      <h2>Details</h2>
      <table class="info-table" role="table">
        <tbody>
          <tr><td class="label">Weight</td><td>1000 Grams</td></tr>
          <tr><td class="label">Ingredient Type</td><td>Vegetarian</td></tr>
          <tr><td class="label">Brand</td><td>Dmart</td></tr>
          <tr><td class="label">Item Package Quantity</td><td>1</td></tr>
          <tr><td class="label">Form</td><td>Larry the Bird</td></tr>
          <tr><td class="label">Manufacturer</td><td>Dmart</td></tr>
          <tr><td class="label">Net Quantity</td><td>340.0 Gram</td></tr>
          <tr><td class="label">Product Dimensions</td><td>9.6 × 7.49 × 18.49 cm</td></tr>
          <tr><td class="label">ASIN</td><td>SB0025UJ75W</td></tr>
          <tr><td class="label">Best Sellers Rank</td><td>#2 in Fruits</td></tr>
          <tr><td class="label">Date First Available</td><td>30 April 2022</td></tr>
          <tr><td class="label">Item Weight</td><td>500g</td></tr>
          <tr><td class="label">Generic Name</td><td>Banana Robusta</td></tr>
        </tbody>
      </table>
    </div>
    <div class="tab-content" id="tabReviews" role="tabpanel" tabindex="0" aria-labelledby="tabReviewsBtn" hidden>
      <div class="reviews-grid">
        <div class="reviews-flex">
        <div class="reviews-summary">
          <h3>Customer reviews</h3>
          <div class="avg-rating" role="img" aria-label="Average rating 0 out of 5 stars">
            <span class="stars" id="starVisuals">☆☆☆☆☆</span>
            <span class="score" id="avgScore">0.0 out of 5</span>
            <span class="count" id="totalCount">0 global ratings</span>
          </div>
          <div class="rating-bars" aria-hidden="true">
            <div><span>5</span><span class="bar" id="bar5" style="width:0%"></span><span class="percent" id="percent5">0%</span></div>
            <div><span>4</span><span class="bar" id="bar4" style="width:0%"></span><span class="percent" id="percent4">0%</span></div>
            <div><span>3</span><span class="bar" id="bar3" style="width:0%"></span><span class="percent" id="percent3">0%</span></div>
            <div><span>2</span><span class="bar" id="bar2" style="width:0%"></span><span class="percent" id="percent2">0%</span></div>
            <div><span>1</span><span class="bar" id="bar1" style="width:0%"></span><span class="percent" id="percent1">0%</span></div>
          </div>
          <div class="write-review">
            <h4>Create Review</h4>
            <p>Share your thoughts with other customers.</p>
            <button class="review-btn" type="button" id="openReviewModal">Write the Review</button>
          </div>
        </div>
        <div class="reviews-list" id="reviewsList">
          <div class="reviews-header-row">
            <h3>Reviews</h3>
            <select class="sort-select" aria-label="Sort reviews">
              <option>Most Recent</option>
            </select>
          </div>
          <div id="reviewsContainer"></div>
          <button class="read-more-btn" id="readMoreBtn" style="display:none;">Read more reviews</button>
        </div>
      </div>
      </div>
    </div>
  </div>
  <!-- Review Modals and Image Modals -->
  <div class="modal-backdrop" id="modalBackdrop"></div>
  <div class="modal" id="reviewModal" role="dialog" aria-modal="true" aria-labelledby="modalHeader">
    <div class="modal-header" id="modalHeader">Create Review</div>
    <form id="modalForm" autocomplete="off">
      <label class="modal-label">Overall rating</label>
      <div class="modal-stars" id="starContainer">
        <span class="star-input" data-value="1">★</span>
        <span class="star-input" data-value="2">★</span>
        <span class="star-input" data-value="3">★</span>
        <span class="star-input" data-value="4">★</span>
        <span class="star-input" data-value="5">★</span>
      </div>
      <label class="modal-label" for="headlineInput">Add a headline</label>
      <input type="text" class="modal-input" id="headlineInput" maxlength="80" required />
      <label class="modal-label">Add a photo or video</label>
      <div class="modal-dropzone" id="dropzone">
        <span class="modal-dropzone-text" id="dropzoneText">Drop files here to upload</span>
        <div class="modal-preview-images" id="previewImages"></div>
      </div>
      <label class="modal-label" for="reviewTextarea">Add a written review</label>
      <textarea class="modal-textarea" id="reviewTextarea" rows="4" maxlength="500" required></textarea>
      <div class="modal-btn-row">
        <button type="button" class="modal-btn-cancel" id="cancelModal">Cancel</button>
        <button type="submit" class="modal-btn-submit">Submit Review</button>
      </div>
    </form>
  </div>
  <div class="modal-backdrop" id="replyModalBackdrop"></div>
  <div class="modal" id="replyModal" role="dialog" aria-modal="true">
    <div class="modal-header">Reply to Comment</div>
    <form id="replyForm" autocomplete="off">
      <label class="modal-label" for="replyTextarea">Write your reply</label>
      <textarea class="modal-textarea" id="replyTextarea" rows="3" maxlength="300" required></textarea>
      <div class="modal-btn-row">
        <button type="button" class="modal-btn-cancel" id="cancelReplyModal">Cancel</button>
        <button type="submit" class="modal-btn-submit">Submit Reply</button>
      </div>
    </form>
  </div>
  <div class="img-modal-backdrop" id="imgModalBackdrop"></div>
  <div class="img-modal" id="imgModal">
    <button class="img-modal-close" id="imgModalClose" aria-label="Close">&times;</button>
    <div class="img-modal-controls">
      <button type="button" class="img-modal-btn" id="prevImgBtn" aria-label="Previous">←</button>
      <img src="" id="imgModalImg" alt="Zoomed Review Image"/>
      <button type="button" class="img-modal-btn" id="nextImgBtn" aria-label="Next">→</button>
    </div>
    <div class="img-modal-caption" id="imgModalCaption"></div>
  </div>

  <div class="containers related-products-section">
    <h2 class="related-title">Related Items</h2>
    <div class="cards-grid">
      <!-- Single related product card -->
      <div class="card">
        <div class="img-container">
          <div class="card-badge">Sale</div>
          <img src="vegi.jpg" alt="Product" class="img-wrap" /> 
            <div class="hover-icons">
              <button  title="Quick View"><i class="fa-regular fa-eye"></i></button>
              <button  title="Wishlist"><i class="fa-regular fa-heart"></i></button>
            </div>
          </div>   
          <div class="card-info">
            <p class="category">Snack & Munchies</p>
            <h3 class="product-title">Haldiram's Sev Bhujia</h3>
            <div class="rating">★★★★☆ <span class="count">(149)</span></div>
            <div class="price-footer">
            <div class="price-row">
              <span class="price">$18</span>
              <span class="old-price">$24</span>
            </div>
            <button class="add-btn"><span>+</span> Add</button>
          </div>
        </div>
      </div>
      <!-- Repeat for each product: -->
      <div class="card">
        <div class="img-container">
          <div class="card-badge">Sale</div>
          <img src="vegi.jpg" alt="Product" class="img-wrap" /> 
            <div class="hover-icons">
              <button  title="Quick View"><i class="fa-regular fa-eye"></i></button>
              <button  title="Wishlist"><i class="fa-regular fa-heart"></i></button>
            </div>
          </div>   
          <div class="card-info">
            <p class="category">Snack & Munchies</p>
            <h3 class="product-title">Haldiram's Sev Bhujia</h3>
            <div class="rating">★★★★☆ <span class="count">(149)</span></div>
            <div class="price-footer">
            <div class="price-row">
              <span class="price">$18</span>
              <span class="old-price">$24</span>
            </div>
            <button class="add-btn"><span>+</span> Add</button>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="img-container">
          <div class="card-badge">Sale</div>
          <img src="vegi.jpg" alt="Product" class="img-wrap" /> 
            <div class="hover-icons">
              <button  title="Quick View"><i class="fa-regular fa-eye"></i></button>
              <button  title="Wishlist"><i class="fa-regular fa-heart"></i></button>
            </div>
          </div>   
          <div class="card-info">
            <p class="category">Snack & Munchies</p>
            <h3 class="product-title">Haldiram's Sev Bhujia</h3>
            <div class="rating">★★★★☆ <span class="count">(149)</span></div>
            <div class="price-footer">
            <div class="price-row">
              <span class="price">$18</span>
              <span class="old-price">$24</span>
            </div>
            <button class="add-btn"><span>+</span> Add</button>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="img-container">
          <div class="card-badge">Sale</div>
          <img src="vegi.jpg" alt="Product" class="img-wrap" /> 
            <div class="hover-icons">
              <button  title="Quick View"><i class="fa-regular fa-eye"></i></button>
              <button  title="Wishlist"><i class="fa-regular fa-heart"></i></button>
            </div>
          </div>   
          <div class="card-info">
            <p class="category">Snack & Munchies</p>
            <h3 class="product-title">Haldiram's Sev Bhujia</h3>
            <div class="rating">★★★★☆ <span class="count">(149)</span></div>
            <div class="price-footer">
            <div class="price-row">
              <span class="price">$18</span>
              <span class="old-price">$24</span>
            </div>
            <button class="add-btn"><span>+</span> Add</button>
          </div>
        </div>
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






  <script src="../js/product-view.js"></script>

</body>
</html>
