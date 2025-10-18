<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>AbanaPh</title>

  <!-- Google font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Js Slider -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <!-- External CSS -->
  <link rel="stylesheet" href="../css/index.css" />
    <!-- Tab Icon -->
    <link rel="icon" type="image/png" sizes="100x100" href="/DigitalStoreAbana/assets/images/logo2.png" />
   
</head>
<body>
  <div class="page-bg">

    <!-- TOP NAVBAR (sticky, full width) -->
    <header class="topbar">
      <!-- Logo + Abana text on the LEFT -->
      <div class="nav-logo">
        <img src="http://localhost/DigitalStoreAbana/assets/images/logo.png" alt="Abana Logo" />
        <span>AbanaPh</span>
      </div>

      <!-- Search bar CENTERED -->
      <div class="searchwrap">
        <input type="text" placeholder="Search" />
        <button class="search-btn" title="Search">
          <i class="fa fa-search"></i>
        </button>
      </div>

      <!-- Right-side actions -->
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
            <i class="fa fa-th-large"></i>
            Browse All Categories
            <i class="fa fa-chevron-down"></i>
          </button>
          <div class="dropdown-content">
            <a href="product-page.php">Fruits</a>
            <a href="product-page.php">Vegetables</a>
            <a href="product-page.php">Dairy</a>
            <a href="product-page.php">Snacks</a>
          </div>
        </div>
      
        <div class="menu-links-right">
          <a href="index.php" class="menu-link active">Home</a>
          <a href="shop.php" class="menu-link">Shop</a>
          <a href="#" class="menu-link">About</a>
          <a href="#" class="menu-link">Contact</a>
        </div>
      </div>
   
      

        <div class="hero-slider">
          <div class="slides">
            <!-- Slide 1 -->
            <div class="slide bg-green" style="color: white; margin-top: -100px;">
              <div class="hero-text">
                <h1>SuperMarket For Fresh Grocery</h1>
                <p>Shop fresh groceries online with home delivery.</p>
                <a href="shop.html" class="shop-btn"> Shop Now
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                  </svg>
                </a>
              </div>
            </div>

            <!-- Slide 2 -->
            <div class="slide bg-orange">
              <div class="hero-text" style="color: white; margin-top: -100px;">
                <h1>Electronics Mega Sale</h1>
                <p>Latest gadgets at unbeatable prices!</p>
                <a href="shop.html" class="shop-btn"> Shop Now
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                  </svg>
                </a>
              </div>
            </div>

            <!-- Slide 3 -->
            <div class="slide bg-blue" style="color: white; margin-top: -100px;">
              <div class="hero-text">
                <h1>Fashion Collection</h1>
                <p>Upgrade your wardrobe with the latest styles.</p>
                <a href="shop.html" class="shop-btn"> Shop Now
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                  </svg>
                </a>
              </div>
            </div>
          </div>

          <!-- Dots -->
          <div class="dots">
            <button class="active"></button>
            <button></button>
            <button></button>
          </div>
        </div>

         <!-- FETURED CAT1 -->

        <section class="categories-section">
          <div class="categories-header">
            <h2>Featured Categories</h2>
            <div class="cat-nav-buttons">
              <button onclick="catScrollLeft()">‹</button>
              <button onclick="catScrollRight()">›</button>
            </div>
          </div>
          <div class="categories-wrapper">
          <div class="categories-slider" id="catSlider">
            <div class="category-card">
              <img src="https://i.ibb.co/0rBNP1X/instantfood.png" alt="Cake & Milk">
              <h4>Cake & Milk</h4>
              <p>11 items</p>
            </div>
            <div class="category-card">
              <img src="https://i.ibb.co/XCW8d1j/beverage.png" alt="Organic Kiwi">
              <h4>Organic Kiwi</h4>
              <p>6 items</p>
            </div>
            <div class="category-card">
              <img src="https://i.ibb.co/mJY6Q9P/snacks.png" alt="Peach">
              <h4>Peach</h4>
              <p>6 items</p>
            </div>
            <div class="category-card">
              <img src="https://i.ibb.co/f4jS2mL/grocery.png" alt="Read Apple">
              <h4>Read Apple</h4>
              <p>10 items</p>
            </div>
            <div class="category-card">
              <img src="https://i.ibb.co/ZTMsTRv/dairy.png" alt="Snacks">
              <h4>Snacks</h4>
              <p>11 items</p>
            </div>
            <div class="category-card">
              <img src="https://i.ibb.co/SvWcs0C/vegetables.png" alt="Vegetables">
              <h4>Vegetables</h4>
              <p>6 items</p>
            </div>
            <div class="category-card">
              <img src="https://i.ibb.co/mTF9Tw7/strawberry.png" alt="Strawberry">
              <h4>Strawberry</h4>
              <p>10 items</p>
            </div>
            <div class="category-card">
              <img src="https://i.ibb.co/5rjJdFq/blackplum.png" alt="Black Plum">
              <h4>Black Plum</h4>
              <p>10 items</p>
            </div>
            <div class="category-card">
              <img src="https://i.ibb.co/NWSrW93/custardapple.png" alt="Custard Apple">
              <h4>Custard Apple</h4>
              <p>10 items</p>
            </div>
            <div class="category-card">
              <img src="https://i.ibb.co/WgC2YHg/coffeetea.png" alt="Coffee & Tea">
              <h4>Coffee & Tea</h4>
              <p>11 items</p>
            </div>
          </div>
          </div>
        </section>


        
           <!-- POPULAR PRODUCTS -->
           <section class="featured-categories">
            <div class="fc-header">
              <h2>Popular Products</h2>
            </div>
            <div class="fc-slider-wrapper">
              <button class="fc-nav-btn left">&#10094;</button>
              <div class="fc-slider-container" id="fcSliderContainer">
                <div class="fc-slider-track" id="fcSliderTrack">
                  <a href="#" class="fc-card">
                    <div><img src="vegi.jpg">
                      <p class="purchases-count">150 sold</p> <!-- New purchase count -->
                      <p>Instant Food</p>
                    </div></a>
                  <a href="#" class="fc-card">
                    <div><img src="vegi.jpg">
                      <p class="purchases-count">1k sold</p> <!-- New purchase count -->
                      <p>Drinks</p>
                    </div></a>
                  <a href="#" class="fc-card">
                    <div><img src="vegi1.jpg">
                      <p class="purchases-count">900 sold</p> <!-- New purchase count -->
                      <p>Snacks</p>
                    </div></a>
                  <a href="#" class="fc-card">
                    <div><img src="https://i.ibb.co/8NymzLp/dairy.png">
                      <p class="purchases-count">60 sold</p> <!-- New purchase count -->
                      <p>Dairy</p>
                    </div></a>
                  <a href="#" class="fc-card">
                    <div><img src="https://i.ibb.co/QH2fQPg/fruits.png">
                      <p class="purchases-count">70 sold</p> <!-- New purchase count -->
                      <p>Fruits</p>
                    </div></a>
                  <a href="#" class="fc-card">
                    <div><img src="https://i.ibb.co/DYzy7sF/vegetables.png">
                      <p class="purchases-count">80 sold</p> <!-- New purchase count -->
                      <p>Vegetables</p>
                    </div></a>
                  <a href="#" class="fc-card">
                    <div><img src="https://i.ibb.co/DYzy7sF/vegetables.png">
                      <p class="purchases-count">200 sold</p> <!-- New purchase count -->
                      <p>Vegetables</p>
                    </div></a>
                  <a href="#" class="fc-card">
                    <div><img src="https://i.ibb.co/DYzy7sF/vegetables.png">
                      <p class="purchases-count">100k sold</p> <!-- New purchase count -->
                      <p>Vegetables</p>
                    </div></a>
                </div>
              </div>
              <button class="fc-nav-btn right">&#10095;</button>
            </div>
          </section>



             <!-- PROMO SECTION-->
        <section class="promo-section">
    
        <!-- Slider 1 -->
            <div class="promo-slider">
             <div class="swiper swiper1">
              <div class="swiper-wrapper">
            <div class="swiper-slide" 
               data-title="Fruits &amp; Vegetables" 
               data-discount="30% Off" 
               data-link="https://yourshop.com/fruits" 
               data-image="vegi.jpg"></div>

          <div class="swiper-slide" 
               data-title="Fresh Juices" 
               data-discount="10% Off" 
               data-link="https://yourshop.com/juices" 
               data-image="https://i.ibb.co/Ny8rQhz/juice.jpg"></div>
        </div>
        <div class="swiper-pagination swiper-pagination1"></div>
      </div>
        </div>

      <!-- Slider 2 -->
     <div class="promo-slider">
      <div class="swiper swiper2">
        <div class="swiper-wrapper">
          <div class="swiper-slide" 
               data-title="Freshly Baked Buns" 
               data-discount="25% Off" 
               data-link="https://yourshop.com/buns" 
               data-image="https://i.ibb.co/CP4tY1r/buns.jpg"></div>

          <div class="swiper-slide" 
               data-title="Artisan Bread" 
               data-discount="15% Off" 
               data-link="https://yourshop.com/bread" 
               data-image="https://i.ibb.co/vk7CzDw/bread.jpg"></div>
        </div>
        <div class="swiper-pagination swiper-pagination2"></div>
      </div>
    </div>

  </section>

  <div class="section-header">
    <h2>Daily Discovery</h2>
    <a class="see-all" href="daily-discovery.php">See all →</a>
  </div>


    <!-- DAILY DISCOVERY -->
    <section class="cards-grid">
      
      <article class="card"> 
        <div class="img-container">
        <div class="card-badge">Sale</div>
        <img src="vegi.jpg" alt="Product" class="img-wrap" /> 
          <div class="hover-icons">
            <button  title="Quick View"><i class="fa-regular fa-eye"></i></button>
            <button  title="Wishlist"><i class="fa-regular fa-heart"></i></button>
            <button  title="Augmented Reality"><i class="fa-solid fa-vr-cardboard"></i></button>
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
      </article>

      

      <article class="card"> 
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
      </article>

      <article class="card"> 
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
      </article>

      <article class="card"> 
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
      </article>

      <article class="card"> 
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
      </article>

      <article class="card"> 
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
      </article>

      <article class="card"> 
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
      </article>
      <article class="card"> 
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
      </article>
      <article class="card"> 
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
      </article>
      <article class="card"> 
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
      </article>
      <article class="card"> 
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
      </article>
      <article class="card"> 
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
      </article>
      <article class="card"> 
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
      </article>
      <article class="card"> 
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
      </article>
      <article class="card"> 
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
      </article>

    </section>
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
      <div class="price-row">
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

 
    </div>

    <!---CHATTT-->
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
   

  <script src="../js/index.js"></script>
</body>
</html>
