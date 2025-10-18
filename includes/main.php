<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include("functions/functions.php");

// Detect correct path (root or inside /customer/)
$prefix = (basename(dirname($_SERVER['PHP_SELF'])) == 'customer') ? '../' : '';
?>

</head>

<body>

  <header class="page-header">
    <!-- Topline -->
    <div class="page-header__topline">
      <div class="container clearfix">

        <div class="currency">
          <a class="currency__change" href="<?php echo $prefix; ?>customer/my_account.php?my_orders">
            <?php
            if (!isset($_SESSION['customer_email'])) {
              echo "Welcome : Guest";
            } else {
              echo "Welcome : " . $_SESSION['customer_email'];
            }
            ?>
          </a>
        </div>

        <div class="basket">
          <a href="<?php echo $prefix; ?>cart.php" class="btn btn--basket">
            <i class="icon-basket"></i>
            <?php items(); ?> items
          </a>
        </div>

        <ul class="login">
          <li class="login__item">
            <?php
            if (!isset($_SESSION['customer_email'])) {
              echo '<a href="' . $prefix . 'customer_register.php" class="login__link">Register</a>';
            } else {
              echo '<a href="' . $prefix . 'customer/my_account.php?my_orders" class="login__link">My Account</a>';
            }
            ?>
          </li>

          <li class="login__item">
            <?php
            if (!isset($_SESSION['customer_email'])) {
              echo '<a href="' . $prefix . 'checkout.php" class="login__link">Sign In</a>';
            } else {
              echo '<a href="' . $prefix . 'logout.php" class="login__link">Logout</a>';
            }
            ?>
          </li>
        </ul>

      </div>
    </div>

    <!-- Bottomline -->
    <div class="page-header__bottomline">
      <div class="container clearfix">

        <div class="logo">
          <a class="logo__link" href="<?php echo $prefix; ?>index.php">
            <img class="logo__img" src="<?php echo $prefix; ?>images/logo.png" alt="Avenue Fashion Logo" width="237" height="19">
          </a>
        </div>

        <nav class="main-nav">
          <ul class="categories">

            <li class="categories__item"><a class="categories__link" href="#">Mens</a></li>
            <li class="categories__item"><a class="categories__link" href="#">Womens</a></li>
            <li class="categories__item">
              <a class="categories__link categories__link--active" href="<?php echo $prefix; ?>shop.php">Shop</a>
            </li>

            <!-- ✅ Fixed Messages link -->
            <?php if (isset($_SESSION['customer_email'])) { ?>
              <li class="categories__item">
                <a class="categories__link" href="<?php echo $prefix; ?>customer/customer_messages.php">Messages</a>
              </li>
            <?php } ?>

            <li class="categories__item dropdown-parent">
              <a class="categories__link" href="<?php echo $prefix; ?>customer/my_account.php?my_orders">
                My Account
                <i class="icon-down-open-1"></i>
              </a>

              <!-- Dropdown menu -->
              <div class="dropdown dropdown--lookbook">
                <div class="clearfix">
                  <div class="dropdown__half">
                    <div class="dropdown__heading">Account Settings</div>
                    <ul class="dropdown__items">
                      <li class="dropdown__item">
                        <a href="<?php echo $prefix; ?>customer/my_account.php?my_wishlist" class="dropdown__link">My Wishlist</a>
                      </li>
                      <li class="dropdown__item">
                        <a href="<?php echo $prefix; ?>customer/my_account.php?my_orders" class="dropdown__link">My Orders</a>
                      </li>
                      <li class="dropdown__item">
                        <a href="<?php echo $prefix; ?>cart.php" class="dropdown__link">View Shopping Cart</a>
                      </li>
                    </ul>
                  </div>

                  <div class="dropdown__half">
                    <div class="dropdown__heading">More Options</div>
                    <ul class="dropdown__items">
                      <li class="dropdown__item">
                        <a href="<?php echo $prefix; ?>customer/my_account.php?edit_account" class="dropdown__link">Edit Your Account</a>
                      </li>
                      <li class="dropdown__item">
                        <a href="<?php echo $prefix; ?>customer/my_account.php?change_pass" class="dropdown__link">Change Password</a>
                      </li>
                      <li class="dropdown__item">
                        <a href="<?php echo $prefix; ?>customer/my_account.php?delete_account" class="dropdown__link">Delete Account</a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </li>

          </ul>
        </nav>

      </div>
    </div>
  </header>

  <style>
    /* Dropdown styling fix */
    .dropdown {
      display: none;
      position: absolute;
      background: #fff;
      z-index: 9999;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .dropdown-parent {
      position: relative;
    }

    .dropdown-parent:hover .dropdown {
      display: block;
    }

    .dropdown__items {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .dropdown__link {
      color: #333;
      text-decoration: none;
      display: block;
      padding: 5px 0;
    }

    .dropdown__link:hover {
      color: #007bff;
    }
  </style>

</body>
