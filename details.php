<?php
session_start();
include("includes/db.php");
include("functions/functions.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AbanaPh | Product Details</title>

  <!-- CSS -->
  <link rel="stylesheet" href="styles/backend.css">
  <link rel="stylesheet" href="styles/index.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      background: var(--bg1, #eaf3fc);
      font-family: 'Poppins', sans-serif;
    }

    .product-page-wrapper {
      max-width: 1200px;
      margin: 40px auto;
      display: flex;
      flex-wrap: wrap;
      gap: 50px;
      background: #fff;
      border-radius: 16px;
      padding: 40px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
    }

    .images-section {
      flex: 1 1 45%;
      text-align: center;
    }

    .images-section img.main-image {
      width: 100%;
      border-radius: 16px;
      object-fit: cover;
    }

    .thumbnail-list {
      display: flex;
      justify-content: center;
      gap: 12px;
      margin-top: 15px;
    }

    .thumbnail-list img {
      width: 75px;
      height: 75px;
      object-fit: cover;
      border-radius: 10px;
      border: 2px solid transparent;
      cursor: pointer;
      transition: 0.3s;
    }

    .thumbnail-list img:hover {
      border-color: var(--nav-accent, #b99e04);
    }

    .product-info {
      flex: 1 1 45%;
    }

    .category {
      color: var(--nav-accent, #b99e04);
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.9rem;
    }

    .title {
      font-size: 1.8rem;
      font-weight: 700;
      margin-top: 5px;
    }

    .rating-stars {
      margin: 8px 0 15px;
    }

    .rating-stars i {
      color: #ffd700;
      margin-right: 2px;
    }

    .price-row {
      font-size: 1.3rem;
      color: var(--nav-bg, #102E50);
      margin-bottom: 10px;
    }

    .old-price {
      text-decoration: line-through;
      color: #999;
      margin-left: 8px;
      font-size: 1rem;
    }

    .action-btns {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-top: 20px;
    }

    select {
      border: 1px solid #ccc;
      border-radius: 6px;
      padding: 6px 10px;
      font-size: 0.9rem;
    }

    .add-cart-btn {
      background: #ff7b2e;
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      border: none;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .add-cart-btn:hover {
      background: #e66e28;
    }

    .wishlist-btn {
      background: #f2f2f2;
      border: none;
      border-radius: 8px;
      padding: 10px 14px;
      cursor: pointer;
      transition: 0.3s;
    }

    .wishlist-btn:hover {
      background: #e4e4e4;
    }

    .copylink-btn {
      background: var(--nav-bg, #102E50);
      color: white;
      border-radius: 8px;
      padding: 10px 14px;
      text-decoration: none;
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .copylink-btn:hover {
      background: #153a64;
    }

    .product-details-section {
      max-width: 1000px;
      margin: 40px auto;
      background: #fff;
      border-radius: 16px;
      padding: 30px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .product-details-section h2 {
      font-size: 1.3rem;
      font-weight: 600;
      border-bottom: 2px solid #eee;
      margin-top: 25px;
      padding-bottom: 6px;
    }

    /* --- Reviews --- */
    .review-section {
      margin-top: 40px;
    }

    .review {
      border-bottom: 1px solid #eee;
      padding: 15px 0;
    }

    .review strong {
      display: block;
      font-weight: 600;
      color: var(--nav-bg, #102E50);
    }

    .review .stars i {
      color: #ffd700;
    }

    .review small {
      color: #888;
      font-size: 0.85rem;
    }

    .no-reviews {
      color: #777;
      font-style: italic;
    }

    .review-form {
      margin-top: 30px;
      padding-top: 20px;
      border-top: 1px solid #eee;
    }

    .review-form textarea,
    .review-form select,
    .review-form input[type="text"] {
      width: 100%;
      border: 1px solid #ccc;
      border-radius: 8px;
      padding: 10px;
      margin-bottom: 10px;
      font-size: 0.95rem;
    }

    .review-form button {
      background: #102E50;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
    }

    .review-form button:hover {
      background: #153a64;
    }

    @media(max-width: 768px) {
      .product-page-wrapper {
        flex-direction: column;
        padding: 20px;
      }
    }
  </style>
</head>

<body>
  <?php include("includes/header_simple.php"); ?>

  <?php
  $product_id = $_GET['pro_id'] ?? null;
  if (!$product_id) {
    echo "<script>window.open('index.php','_self')</script>";
    exit;
  }

  $get_product = "SELECT * FROM products WHERE product_id='$product_id'";
  $run_product = mysqli_query($con, $get_product);
  if (!mysqli_num_rows($run_product)) {
    echo "<script>window.open('index.php','_self')</script>";
    exit;
  }

  $row_product = mysqli_fetch_array($run_product);
  extract($row_product);

  $get_p_cat = "SELECT * FROM product_categories WHERE p_cat_id='$p_cat_id'";
  $run_p_cat = mysqli_query($con, $get_p_cat);
  $p_cat_title = mysqli_fetch_array($run_p_cat)['p_cat_title'];

  // ⭐ INSERT REVIEW
  if (isset($_POST['submit_review'])) {
    $customer_name = mysqli_real_escape_string($con, $_POST['customer_name']);
    $rating = intval($_POST['rating']);
    $comment = mysqli_real_escape_string($con, $_POST['comment']);
    $date = date('Y-m-d H:i:s');

    if ($rating > 0 && $comment != "") {
      $insert_review = "INSERT INTO reviews (product_id, customer_name, rating, comment, date)
                        VALUES ('$product_id', '$customer_name', '$rating', '$comment', '$date')";
      mysqli_query($con, $insert_review);
      echo "<script>alert('Thank you for your review!'); window.location='details.php?pro_id=$product_id';</script>";
    } else {
      echo "<script>alert('Please provide rating and comment');</script>";
    }
  }

  // Fetch reviews
  $reviews_query = "SELECT * FROM reviews WHERE product_id='$product_id' ORDER BY date DESC";
  $run_reviews = mysqli_query($con, $reviews_query);
  $review_count = mysqli_num_rows($run_reviews);

  $avg_query = "SELECT AVG(rating) AS avg_rating FROM reviews WHERE product_id='$product_id'";
  $avg_result = mysqli_fetch_assoc(mysqli_query($con, $avg_query));
  $avg_rating = round($avg_result['avg_rating'], 1);
  ?>

  <div class="product-page-wrapper">
    <div class="images-section">
      <img src="admin_area/product_images/<?php echo $product_img1; ?>" class="main-image" id="mainImage" alt="<?php echo $product_title; ?>">
      <div class="thumbnail-list">
        <?php foreach ([$product_img1, $product_img2, $product_img3] as $img)
          if ($img)
            echo "<img src='admin_area/product_images/$img'>"; ?>
      </div>
    </div>

    <div class="product-info">
      <span class="category"><?php echo $p_cat_title; ?></span>
      <h2 class="title"><?php echo $product_title; ?></h2>

      <div class="rating-stars">
        <?php
        if ($avg_rating > 0) {
          for ($i = 1; $i <= 5; $i++) {
            echo $i <= $avg_rating ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>';
          }
          echo " <span>($avg_rating / 5) • $review_count reviews</span>";
        } else
          echo "<span>No reviews yet</span>";
        ?>
      </div>

      <div class="price-row">
        <?php
        if ($product_label == "Sale" || $product_label == "Gift")
          echo "<span>₱$product_psp_price</span><span class='old-price'>₱$product_price</span>";
        else
          echo "<span>₱$product_price</span>";
        ?>
      </div>

      <form method="post" class="action-btns">
        <select name="product_qty" required>
          <option value="">Qty</option>
          <?php for ($i = 1; $i <= 5; $i++) echo "<option>$i</option>"; ?>
        </select>

        <select name="product_size" required>
          <option value="">Size</option>
          <option>Small</option>
          <option>Medium</option>
          <option>Large</option>
        </select>

        <button type="submit" name="add_cart" class="add-cart-btn"><i class="fa fa-shopping-cart"></i> Add to Cart</button>
        <button type="submit" name="add_wishlist" class="wishlist-btn"><i class="fa-regular fa-heart"></i></button>
      </form>

      <?php include(__DIR__ . "/includes/add_to_cart_logic.php"); ?>
    </div>
  </div>

  <div class="product-details-section">
    <h2>Product Description</h2>
    <p><?php echo $product_desc ?: "No description available."; ?></p>

    <h2>Product Features</h2>
    <p><?php echo $product_features ?: "No features available."; ?></p>

    <div class="review-section">
      <h2>Customer Reviews</h2>
      <?php
      if ($review_count > 0) {
        while ($r = mysqli_fetch_array($run_reviews)) {
          echo "<div class='review'>
            <strong>{$r['customer_name']}</strong>
            <div class='stars'>";
          for ($i = 1; $i <= 5; $i++) {
            echo $i <= $r['rating'] ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>';
          }
          echo "</div>
            <p>{$r['comment']}</p>
            <small>{$r['date']}</small>
          </div>";
        }
      } else {
        echo "<p class='no-reviews'>No reviews yet. Be the first to review this product!</p>";
      }
      ?>

      <div class="review-form">
        <h3>Leave a Review</h3>
        <form method="post">
          <input type="text" name="customer_name" placeholder="Your name" required>
          <select name="rating" required>
            <option value="">Rate this product</option>
            <option value="5">⭐⭐⭐⭐⭐ (5)</option>
            <option value="4">⭐⭐⭐⭐ (4)</option>
            <option value="3">⭐⭐⭐ (3)</option>
            <option value="2">⭐⭐ (2)</option>
            <option value="1">⭐ (1)</option>
          </select>
          <textarea name="comment" rows="4" placeholder="Write your review here..." required></textarea>
          <button type="submit" name="submit_review">Submit Review</button>
        </form>
      </div>
    </div>
  </div>

  <?php include("includes/footer.php"); ?>

  <script>
    document.querySelectorAll('.thumbnail-list img').forEach(img => {
      img.addEventListener('click', () => document.getElementById('mainImage').src = img.src);
    });
  </script>
</body>

</html>
