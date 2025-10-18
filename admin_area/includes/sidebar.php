<?php
if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
} else {
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>AbanaPH Admin</title>

        <!-- Bootstrap & Font Awesome -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

        <style>
            body {
                margin: 0;
                padding: 0;
                height: 100%;
                overflow-x: hidden;
                font-family: Arial, sans-serif;
                background-color: #f4f6f8;
            }

            /* SIDEBAR */
            .sidebar {
                height: 100vh;
                width: 230px;
                background-color: #2f3b4c;
                color: #fff;
                position: fixed;
                top: 0;
                left: 0;
                display: flex;
                flex-direction: column;
                padding-top: 20px;
                overflow-y: auto;
            }

            .sidebar .nav-link {
                color: #b0b0b0;
                padding: 12px 20px;
                transition: 0.3s;
                font-size: 15px;
                display: flex;
                align-items: center;
                text-decoration: none;
            }

            .sidebar .nav-link:hover,
            .sidebar .nav-link.active {
                background-color: #1e2a37;
                color: #fff;
                border-left: 4px solid #0d6efd;
                border-radius: 6px;
                padding-left: 16px;
            }

            .sidebar .nav-link i {
                width: 25px;
                text-align: center;
                margin-right: 8px;
            }

            /* SIDEBAR PROFILE */
            .Image-Text {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                margin-bottom: 20px;
                text-align: center;
            }

            .Image-Text img {
                width: 90px;
                height: 90px;
                border-radius: 50%;
                object-fit: cover;
                border: 3px solid #fff;
                margin-bottom: 10px;
            }

            /* COLLAPSE MENUS */
            .collapse .nav-link {
                padding-left: 45px;
                font-size: 14px;
            }

            /* FOOTER LOGOUT */
            .sidebar-footer {
                margin-top: auto;
                padding: 15px 20px;
                border-top: 1px solid #1e2a37;
            }
        </style>
    </head>

    <body>
        <?php
        $current_page = isset($_GET) && count($_GET) > 0 ? array_key_first($_GET) : 'dashboard';
        ?>

        <!-- Sidebar -->
        <div class="sidebar">
            <div class="Image-Text">
                <img src="admin_images/<?php echo isset($_SESSION['admin_image']) && $_SESSION['admin_image'] != '' ? $_SESSION['admin_image'] : 'profile.png'; ?>"
                    alt="Admin">
                <h6 class="mt-2"><?php echo isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Administrator'; ?>
                </h6>
                <small class="text-secondary">Administrator</small>
            </div>

            <!-- Dashboard -->
            <a href="index.php?dashboard" class="nav-link <?php if ($current_page == 'dashboard')
                echo 'active'; ?>">
                <i class="fa fa-home"></i> Dashboard
            </a>

            <!-- Products -->
            <a class="nav-link" data-bs-toggle="collapse" href="#productsMenu"
                aria-expanded="<?php echo ($current_page == 'insert_product' || $current_page == 'view_products') ? 'true' : 'false'; ?>">
                <i class="fa fa-box"></i> Products
            </a>
            <div class="collapse <?php echo ($current_page == 'insert_product' || $current_page == 'view_products') ? 'show' : ''; ?>"
                id="productsMenu">
                <a href="index.php?insert_product" class="nav-link <?php if ($current_page == 'insert_product')
                    echo 'active'; ?>">Insert Product</a>
                <a href="index.php?view_products" class="nav-link <?php if ($current_page == 'view_products')
                    echo 'active'; ?>">View Products</a>
            </div>

            <a href="index.php?reviews" class="nav-link <?php if ($current_page == 'reviews')
                echo 'active'; ?>">
                <i class="fa fa-star"></i> Reviews
            </a>


            <!-- Bundles -->
            <a class="nav-link" data-bs-toggle="collapse" href="#bundlesMenu"
                aria-expanded="<?php echo ($current_page == 'insert_bundle' || $current_page == 'view_bundles') ? 'true' : 'false'; ?>">
                <i class="fa fa-gift"></i> Bundles
            </a>
            <div class="collapse <?php echo ($current_page == 'insert_bundle' || $current_page == 'view_bundles') ? 'show' : ''; ?>"
                id="bundlesMenu">
                <a href="index.php?insert_bundle" class="nav-link <?php if ($current_page == 'insert_bundle')
                    echo 'active'; ?>">Insert Bundle</a>
                <a href="index.php?view_bundles" class="nav-link <?php if ($current_page == 'view_bundles')
                    echo 'active'; ?>">View Bundles</a>
            </div>


            <a href="index.php?archive_center" class="nav-link <?php if ($current_page == 'archive_center')
                echo 'active'; ?>">
                <i class="fa fa-archive"></i> Archive Center
            </a>

            <a href="index.php?historical_data" class="nav-link <?php if ($current_page == 'historical_data')
                echo 'active'; ?>">
                <i class="fa fa-clock-rotate-left"></i> Historical Data
            </a>

            <!-- Categories -->
            <a class="nav-link" data-bs-toggle="collapse" href="#catMenu"
                aria-expanded="<?php echo ($current_page == 'insert_cat' || $current_page == 'view_cats') ? 'true' : 'false'; ?>">
                <i class="fa fa-list"></i> Categories
            </a>
            <div class="collapse <?php echo ($current_page == 'insert_cat' || $current_page == 'view_cats') ? 'show' : ''; ?>"
                id="catMenu">
                <a href="index.php?insert_cat" class="nav-link <?php if ($current_page == 'insert_cat')
                    echo 'active'; ?>">
                    Insert Category
                </a>
                <a href="index.php?view_cats" class="nav-link <?php if ($current_page == 'view_cats')
                    echo 'active'; ?>">
                    View Categories
                </a>
            </div>

            <!-- Product Categories -->
            <a class="nav-link" data-bs-toggle="collapse" href="#pCatMenu"
                aria-expanded="<?php echo ($current_page == 'insert_p_cat' || $current_page == 'view_p_cats') ? 'true' : 'false'; ?>">
                <i class="fa fa-tags"></i> Product Categories
            </a>
            <div class="collapse <?php echo ($current_page == 'insert_p_cat' || $current_page == 'view_p_cats') ? 'show' : ''; ?>"
                id="pCatMenu">
                <a href="index.php?insert_p_cat"
                    class="nav-link <?php if ($current_page == 'insert_p_cat')
                        echo 'active'; ?>">
                    Insert Product Category
                </a>
                <a href="index.php?view_p_cats"
                    class="nav-link <?php if ($current_page == 'view_p_cats')
                        echo 'active'; ?>">
                    View Product Categories
                </a>
            </div>


            <!-- Coupons -->
            <a class="nav-link" data-bs-toggle="collapse" href="#couponMenu"
                aria-expanded="<?php echo ($current_page == 'insert_coupon' || $current_page == 'view_coupons') ? 'true' : 'false'; ?>">
                <i class="fa fa-tags"></i> Coupons
            </a>
            <div class="collapse <?php echo ($current_page == 'insert_coupon' || $current_page == 'view_coupons') ? 'show' : ''; ?>"
                id="couponMenu">
                <a href="index.php?insert_coupon" class="nav-link <?php if ($current_page == 'insert_coupon')
                    echo 'active'; ?>">Insert Coupon</a>
                <a href="index.php?view_coupons" class="nav-link <?php if ($current_page == 'view_coupons')
                    echo 'active'; ?>">View Coupons</a>
            </div>

            <!-- Terms -->
            <a class="nav-link" data-bs-toggle="collapse" href="#termsMenu"
                aria-expanded="<?php echo ($current_page == 'insert_term' || $current_page == 'view_terms') ? 'true' : 'false'; ?>">
                <i class="fa fa-file-contract"></i> Terms
            </a>
            <div class="collapse <?php echo ($current_page == 'insert_term' || $current_page == 'view_terms') ? 'show' : ''; ?>"
                id="termsMenu">
                <a href="index.php?insert_term" class="nav-link <?php if ($current_page == 'insert_term')
                    echo 'active'; ?>">Insert Terms</a>
                <a href="index.php?view_terms" class="nav-link <?php if ($current_page == 'view_terms')
                    echo 'active'; ?>">View
                    Terms</a>
            </div>

            <!-- Orders -->
            <a href="index.php?view_orders" class="nav-link <?php if ($current_page == 'view_orders')
                echo 'active'; ?>">
                <i class="fa fa-shopping-cart"></i> Orders
            </a>

            <!-- Payments -->
            <a href="index.php?view_payments" class="nav-link <?php if ($current_page == 'view_payments')
                echo 'active'; ?>">
                <i class="fa fa-credit-card"></i> Payments
            </a>

            <!-- Customers -->
            <a href="index.php?view_customers" class="nav-link <?php if ($current_page == 'view_customers')
                echo 'active'; ?>">
                <i class="fa fa-users"></i> Customers
            </a>

            <li>

                <a href="index.php?messages" class="nav-link <?php if ($current_page == 'messages')
                    echo 'active'; ?>">
                    <i class="fa fa-comments"></i> Messages
                </a>

                <a href="index.php?advertisement" class="nav-link <?php if ($current_page == 'advertisement')
                    echo 'active'; ?>">
                    <i class="fa fa-bullhorn"></i> Advertisement
                </a>


                <!-- About Us -->
                <a href="index.php?edit_about_us" class="nav-link <?php if ($current_page == 'edit_about_us')
                    echo 'active'; ?>">
                    <i class="fa fa-info-circle"></i> About Us
                </a>

                <!-- Account Settings -->
                <a href="index.php?user_profile" class="nav-link <?php if ($current_page == 'user_profile')
                    echo 'active'; ?>">
                    <i class="fa fa-user-cog"></i> Account Settings
                </a>

                <!-- Logout -->
                <div class="sidebar-footer">
                    <a href="logout.php" class="nav-link text-danger">
                        <i class="fa fa-power-off"></i> Logout
                    </a>
                </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>
<?php } ?>