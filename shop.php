<?php
session_start();
include("includes/db.php");
include_once("functions/functions.php");

// ✅ Fetch total product count
$count_query = "SELECT COUNT(*) AS total FROM products";
$run_count = mysqli_query($con, $count_query);
$row_count = mysqli_fetch_assoc($run_count);
$total_products = $row_count['total'];
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>AbanaPh | Shop</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <!-- Favicon -->
  <link rel="icon" type="image/png" sizes="100x100" href="assets/images/logo2.png" />

  <!-- Styles -->
  <link rel="stylesheet" href="styles/backend.css" />
  <link rel="stylesheet" href="styles/shop.css" />
  <link rel="stylesheet" href="styles/footer.css">
</head>

<body>
  <div class="page-bg">

    <!-- ✅ HEADER -->
    <header class="topbar">
      <div class="nav-logo">
        <img src="assets/images/logo.png" alt="Abana Logo" />
        <span>AbanaPh</span>
      </div>

      <div class="searchwrap">
        <input type="text" id="search-input" placeholder="Search products" aria-label="Search products" />
        <button class="search-btn"><i class="fa fa-search"></i></button>
      </div>

      <div class="top-actions">
        <a href="cart.php" class="icon-btn cart-btn" title="Cart">
          <i class="fa-solid fa-cart-shopping"></i>
          <span class="badge"><?php echo items(); ?></span>
        </a>

        <a href="customer/my_wishlist.php" class="icon-btn" title="Wishlist">
          <i class="fa-regular fa-heart"></i>
        </a>

        <a href="#" class="icon-btn" title="Notifications">
          <i class="fa-regular fa-bell"></i>
        </a>

        <div class="avatar">
          <?php if (isset($_SESSION['customer_email'])) { ?>
            <a href="customer/my_account.php"><i class="fa-solid fa-user"></i></a>
          <?php } else { ?>
            <a href="checkout.php"><i class="fa-solid fa-user"></i></a>
          <?php } ?>
        </div>
      </div>
    </header>

    <!-- ✅ NAVIGATION -->
    <div class="container">
      <div class="main-menu-bar">
        <div class="menu-links-right">
          <a href="index.php" class="menu-link">Home</a>
          <a href="shop.php" class="menu-link active">Shop</a>
          <a href="about.php" class="menu-link">About</a>
          <a href="contact.php" class="menu-link">Contact</a>
        </div>
      </div>

      <!-- ✅ PAGE HEADER -->
      <div class="page-header">
        <h1>Shop</h1>
      </div>

      <!-- ✅ CONTENT -->
      <div class="shop-container">
        <!-- Sidebar -->
        <aside class="shop-sidebar">
          <?php include("includes/sidebar.php"); ?>
        </aside>

        <!-- Main Product Area -->
        <main class="shop-main">
          <div class="products-header-bar">
            <div class="product-count">
              <strong><?php echo $total_products; ?></strong> Products found
            </div>
            <div class="filter-controls">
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
            </div>
          </div>

          <!-- ✅ PRODUCT GRID -->
          <section class="cards-grid" aria-live="polite">
            <?php getProducts(); ?>
          </section>

          <!-- ✅ PAGINATION -->
          <div class="pagination-controls">
            <ul class="pagination">
              <?php getPaginator(); ?>
            </ul>
          </div>
        </main>
      </div>
    </div>

    <?php include("includes/footer.php"); ?>
  </div>

  <script src="js/jquery.min.js"></script>
  <script src="js/shop.js"></script>

  <script>
    // Handle "Add to Cart" actions
    document.querySelectorAll('.add-btn').forEach(btn => {
      btn.addEventListener('click', e => {
        e.preventDefault();
        const productId = btn.getAttribute('data-id');

        fetch('ajax_add_to_cart.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({ product_id: productId, quantity: 1 })
        })
          .then(res => res.json())
          .then(data => {
            if (data.status === 'success') {
              document.querySelector('.badge').textContent = data.count;
              alert(`Added to cart! Total: ₱${data.total}`);
            } else {
              alert(data.message || 'Something went wrong.');
            }
          });
      });
    });
  </script>

</body>

</html>
