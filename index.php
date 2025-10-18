<?php
session_start();
include("includes/db.php");
include("functions/functions.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AbanaPh | Home</title>

  <!-- CSS -->
  <link rel="stylesheet" href="styles/backend.css">
  <link rel="stylesheet" href="styles/index.css">

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
  <!-- HEADER -->
  <header class="topbar">
    <div class="nav-logo">
      <img src="assets/images/logo.png" alt="Abana Logo">
      <span>AbanaPh</span>
    </div>

    <div class="searchwrap">
      <input type="text" placeholder="Search products..." />
      <button class="search-btn" title="Search">
        <i class="fa fa-search"></i>
      </button>
    </div>

    <div class="top-actions">
      <a href="cart.php" class="icon-btn cart-btn" title="Cart">
        <i class="fa fa-shopping-cart"></i>
        <span class="badge">0</span>
      </a>

      <a href="customer/my_wishlist.php" class="icon-btn" title="My Wishlist">
        <i class="fa-regular fa-heart"></i>
      </a>

      <button class="icon-btn" title="Notifications">
        <i class="fa-regular fa-bell"></i>
      </button>

      <div class="avatar">
        <a href="customer/my_account.php" title="My Account">
          <i class="fa-solid fa-user"></i>
        </a>
      </div>
    </div>
  </header>

  <!-- MAIN MENU -->
  <div class="main-menu-bar">
    <div class="dropdown">
      <button class="menu-btn">
        <i class="fa fa-th-large"></i> Browse All Categories
        <i class="fa fa-chevron-down"></i>
      </button>

      <div class="dropdown-content">
        <?php
        $get_p_cats = "SELECT * FROM product_categories ORDER BY p_cat_title ASC";
        $run_p_cats = mysqli_query($con, $get_p_cats);
        while ($row_p_cats = mysqli_fetch_array($run_p_cats)) {
          $p_cat_id = $row_p_cats['p_cat_id'];
          $p_cat_title = $row_p_cats['p_cat_title'];
          echo "<a href='shop.php?p_cat_id=$p_cat_id'>$p_cat_title</a>";
        }
        ?>
      </div>
    </div>

    <div class="menu-links-right">
      <a href="index.php" class="menu-link active">Home</a>
      <a href="shop.php" class="menu-link">Shop</a>
      <a href="about.php" class="menu-link">About</a>
      <a href="contact.php" class="menu-link">Contact</a>
    </div>
  </div>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h1>Shop Smart, Live Better</h1>
      <p>Discover trusted essentials at unbeatable prices — all in one place.</p>
      <a href="shop.php" class="shop-btn">Start Shopping <i class="fa fa-arrow-right"></i></a>
    </div>
  </section>

  <!-- TOP BANNER AD -->
  <section class="ad-top-banner">
    <div class="container">
      <?php
      $get_top_ad = "SELECT * FROM advertisements WHERE ad_position='top_banner' AND ad_status='Active' ORDER BY ad_id DESC LIMIT 1";
      $run_top_ad = mysqli_query($con, $get_top_ad);
      if ($row_top = mysqli_fetch_array($run_top_ad)) {
        $ad_image = $row_top['ad_image'];
        $ad_link = $row_top['ad_link'];
        $ad_title = $row_top['ad_title'];
        if (!empty($ad_link)) {
          echo "<a href='$ad_link' target='_blank'><img src='admin/ad_images/$ad_image' alt='$ad_title'></a>";
        } else {
          echo "<img src='admin/ad_images/$ad_image' alt='$ad_title'>";
        }
      }
      ?>
    </div>
  </section>

  <!-- DAILY DISCOVERY -->
  <section class="daily-discovery">
    <div class="section-header">
      <h2>Daily Discovery</h2>
      <a href="shop.php" class="see-all">See all →</a>
    </div>

    <div class="daily-container">
      <!-- Sidebar Ad -->
      <aside class="sidebar-ad">
        <?php
        $get_side_ad = "SELECT * FROM advertisements WHERE ad_position='sidebar' AND ad_status='Active' ORDER BY ad_id DESC LIMIT 1";
        $run_side_ad = mysqli_query($con, $get_side_ad);
        if ($row_side = mysqli_fetch_array($run_side_ad)) {
          $ad_image = $row_side['ad_image'];
          $ad_link = $row_side['ad_link'];
          $ad_title = $row_side['ad_title'];
          if (!empty($ad_link)) {
            echo "<a href='$ad_link' target='_blank'><img src='admin/ad_images/$ad_image' alt='$ad_title'></a>";
          } else {
            echo "<img src='admin/ad_images/$ad_image' alt='$ad_title'>";
          }
        }
        ?>
      </aside>

      <!-- Product Grid -->
      <<div class="product-grid">
        <?php getPro(); ?>
    </div>

    </div>
  </section>

  <!-- FOOTER AD -->
  <section class="footer-ad">
    <div class="container">
      <?php
      $get_footer_ad = "SELECT * FROM advertisements WHERE ad_position='footer' AND ad_status='Active' ORDER BY ad_id DESC LIMIT 1";
      $run_footer_ad = mysqli_query($con, $get_footer_ad);
      if ($row_footer = mysqli_fetch_array($run_footer_ad)) {
        $ad_image = $row_footer['ad_image'];
        $ad_link = $row_footer['ad_link'];
        $ad_title = $row_footer['ad_title'];
        if (!empty($ad_link)) {
          echo "<a href='$ad_link' target='_blank'><img src='admin/ad_images/$ad_image' alt='$ad_title'></a>";
        } else {
          echo "<img src='admin/ad_images/$ad_image' alt='$ad_title'>";
        }
      }
      ?>
    </div>
  </section>

  <!-- CHAT WIDGET -->
  <div id="chat-icon"><i class="fa-regular fa-comment-dots"></i></div>

  <div id="chat-window" class="hidden">
    <div class="chat-header">
      Shop Owner Chat
      <span id="close-chat">✖</span>
    </div>
    <div id="chat-messages"></div>
    <div id="faq-bubbles-bar">
      <button class="faq-btn" data-answer="Shipping usually takes 2-3 days.">Shipping time?</button>
      <button class="faq-btn" data-answer="We accept GCash, credit card, or COD.">Payment methods?</button>
      <button class="faq-btn" data-answer="Yes, all items are authentic and new.">Are items authentic?</button>
      <button class="faq-btn" data-answer="You can return items within 7 days.">Return policy?</button>
      <button class="faq-btn" data-answer="Email us at support@abanaph.com">Contact support</button>
    </div>
    <div id="chat-input-area">
      <input type="text" id="chat-input" placeholder="Type a message..." autocomplete="off" />
      <button id="send-btn">Send</button>
    </div>
  </div>

  <!-- FOOTER -->
  <?php include("includes/footer.php"); ?>

  <!-- JS -->
  <script src="js/index.js"></script>
</body>

</html>