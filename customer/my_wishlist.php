<?php
session_start();
require_once("../includes/db.php");
require_once("../functions/functions.php");

// Redirect if not logged in
if (!isset($_SESSION['customer_email'])) {
  echo "<script>window.open('../checkout.php','_self')</script>";
  exit();
}

$customer_session = $_SESSION['customer_email'];
$get_customer = mysqli_query($con, "SELECT * FROM customers WHERE customer_email='$customer_session'");
$row_customer = mysqli_fetch_array($get_customer);
$customer_id = $row_customer['customer_id'];

$get_wishlist = mysqli_query($con, "SELECT * FROM wishlist WHERE customer_id='$customer_id'");
$count_wishlist = mysqli_num_rows($get_wishlist);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Wishlist | AbanaPh</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="../assets/images/logo2.png">
  <style>
    :root {
      --bg1: #f5f3f3;
      --nav-accent: #b99e04;
      --muted: #7a7d82;
      --topbar-height: 72px;
      --menu-hover: #e4e4e4;
      --nav-bg: #102E50;
      --wishlist-bg: #fff;
      --card-accent: #ff7b2c;
      --soft-shadow: 0 18px 40px rgba(26,30,35,0.06);
      --p: 'Poppins', 'Segoe UI', Arial, sans-serif;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: var(--p);
      background: var(--bg1);
      color: var(--muted);
    }

    /* HEADER */
    .topbar {
      position: sticky;
      top: 0;
      z-index: 1000;
      background: linear-gradient(90deg, rgba(3,96,143,1) 11%, rgba(21,97,122,1) 41%, rgba(32,81,110,1) 77%, rgba(6,51,89,1) 97%);
      padding: 10px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: var(--topbar-height);
    }

    .nav-logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .nav-logo img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
    }

    .nav-logo span {
      font-size: 20px;
      font-weight: 700;
      color: var(--nav-accent);
    }

    .top-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .icon-btn {
      border: none;
      background: transparent;
      color: #fff;
      padding: 10px;
      cursor: pointer;
      position: relative;
      font-size: 20px;
      transition: 0.3s;
    }

    .icon-btn:hover { color: var(--nav-accent); }

    .icon-btn .badge {
      position: absolute;
      right: 6px;
      top: 6px;
      background: var(--nav-accent);
      color: #fff;
      border-radius: 999px;
      font-size: 11px;
      padding: 3px 6px;
      line-height: 1;
    }

    .avatar a {
      color: #fff;
      text-decoration: none;
    }

    .avatar a:hover {
      color: var(--nav-accent);
    }

    /* NAV MENU */
    .main-menu-bar {
      display: flex;
      justify-content: center;
      background: #fff;
      border-bottom: 1px solid #eee;
      padding: 12px 0;
    }

    .menu-link {
      color: #262b35;
      text-decoration: none;
      font-weight: 600;
      padding: 8px 18px;
      border-radius: 6px;
      transition: background 0.2s, color 0.2s;
    }

    .menu-link:hover, .menu-link.active {
      color: var(--nav-bg);
      background: var(--menu-hover);
    }

    /* WISHLIST */
    .wishlist-container {
      max-width: 1160px;
      margin: 60px auto;
      background: var(--wishlist-bg);
      border-radius: 18px;
      box-shadow: 0 4px 24px rgba(44,62,80,.09);
      padding: 38px 28px 32px 28px;
    }

    .wishlist-container h1 {
      font-size: 2rem;
      font-weight: 700;
      color: #203457;
      margin-bottom: 8px;
      text-align: center;
    }

    .wishlist-info {
      color: #637d9c;
      text-align: center;
      margin-bottom: 26px;
      font-size: 1.1rem;
    }

    .wishlist-table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
    }

    .wishlist-table th, .wishlist-table td {
      padding: 16px;
      text-align: center;
      font-size: 1rem;
      border-bottom: 1.5px solid #e3e7ef;
    }

    .wishlist-table th {
      background: #f6faff;
      color: #253858;
      font-weight: 700;
    }

    .product-cell {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 16px;
    }

    .product-avatar {
      width: 80px;
      height: 80px;
      border-radius: 14px;
      object-fit: cover;
      border: 1px solid #e3e7ef;
    }

    .product-name {
      color: #18406a;
      font-weight: 600;
      text-decoration: none;
    }

    .product-name:hover {
      color: var(--nav-accent);
    }

    .remove-btn {
      background: none;
      border: none;
      color: #b4b4b4;
      font-size: 20px;
      cursor: pointer;
      border-radius: 6px;
      transition: color 0.14s, background 0.12s;
      padding: 6px;
    }

    .remove-btn:hover {
      color: #ea5858;
      background: #fff0f0;
    }

    .empty-wishlist {
      text-align: center;
      padding: 40px;
      font-size: 16px;
      color: #777;
    }

    .empty-wishlist i {
      font-size: 48px;
      color: #ccc;
      margin-bottom: 15px;
    }

    /* FOOTER */
    footer {
      background: #fff;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
      border-top: 1px solid #ddd;
      font-size: 14px;
      color: var(--muted);
    }
  </style>
</head>

<body>
  <!-- HEADER -->
  <header class="topbar">
    <div class="nav-logo">
      <img src="../assets/images/logo.png" alt="Abana Logo">
      <span>AbanaPh</span>
    </div>
    <div class="top-actions">
      <a href="../cart.php" class="icon-btn" title="Cart">
        <i class="fa fa-shopping-cart"></i>
        <span class="badge"><?php items(); ?></span>
      </a>
      <a href="my_wishlist.php" class="icon-btn" title="Wishlist">
        <i class="fa-regular fa-heart"></i>
      </a>
      <div class="avatar">
        <a href="my_account.php"><i class="fa-solid fa-user"></i></a>
      </div>
    </div>
  </header>

  <!-- NAVIGATION MENU -->
  <div class="main-menu-bar">
    <a href="../index.php" class="menu-link">Home</a>
    <a href="../shop.php" class="menu-link">Shop</a>
    <a href="../about.php" class="menu-link">About</a>
    <a href="../contact.php" class="menu-link">Contact</a>
  </div>

  <!-- WISHLIST CONTENT -->
  <div class="wishlist-container">
    <h1>My Wishlist</h1>
    <p class="wishlist-info">
      <?php echo ($count_wishlist > 0) ? "You have $count_wishlist item(s) saved." : "Your wishlist is empty."; ?>
    </p>

    <table class="wishlist-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Product</th>
          <th>Remove</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($count_wishlist == 0) {
          echo "
          <tr>
            <td colspan='3'>
              <div class='empty-wishlist'>
                <i class='fa fa-heart-broken'></i><br>
                You don’t have any items in your wishlist yet.
              </div>
            </td>
          </tr>";
        } else {
          $i = 0;
          while ($row_wishlist = mysqli_fetch_array($get_wishlist)) {
            $wishlist_id = $row_wishlist['wishlist_id'];
            $product_id = $row_wishlist['product_id'];
            $get_products = mysqli_query($con, "SELECT * FROM products WHERE product_id='$product_id'");
            $row_products = mysqli_fetch_array($get_products);

            $product_title = $row_products['product_title'];
            $product_url = $row_products['product_url'];
            $product_img1 = $row_products['product_img1'];

            $i++;
            echo "
            <tr>
              <td>$i</td>
              <td>
                <div class='product-cell'>
                  <img src='../admin_area/product_images/$product_img1' alt='$product_title' class='product-avatar'>
                  <a href='../$product_url' class='product-name'>$product_title</a>
                </div>
              </td>
              <td>
                <a href='my_account.php?delete_wishlist=$wishlist_id' class='remove-btn' title='Remove'>
                  <i class='fa fa-trash'></i>
                </a>
              </td>
            </tr>";
          }
        }
        ?>
      </tbody>
    </table>
  </div>

  <!-- FOOTER -->
  <footer>
    &copy; <?php echo date("Y"); ?> AbanaPh. All rights reserved.
  </footer>
</body>
</html>
