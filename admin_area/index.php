<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
} else {

    $admin_session = $_SESSION['admin_email'];
    $get_admin = "SELECT * FROM admins WHERE admin_email='$admin_session'";
    $run_admin = mysqli_query($con, $get_admin);
    $row_admin = mysqli_fetch_array($run_admin);

    $admin_id = $row_admin['admin_id'];
    $admin_name = $row_admin['admin_name'];
    $admin_email = $row_admin['admin_email'];
    $admin_image = $row_admin['admin_image'];
    $admin_country = $row_admin['admin_country'];
    $admin_job = $row_admin['admin_job'];
    $admin_contact = $row_admin['admin_contact'];
    $admin_about = $row_admin['admin_about'];
    ?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>Admin Panel</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
        <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet">
        <link rel="shortcut icon" href="//cdn.shopify.com/s/files/1/2484/9148/files/SDQSDSQ_32x32.png?v=1511436147"
            type="image/png">

        <style>
            /* ===== Floating Admin Notification Bar ===== */
            .admin-notification {
                position: fixed;
                top: 20px;
                right: 30px;
                min-width: 260px;
                background: #007bff;
                color: #fff;
                padding: 14px 20px;
                border-radius: 12px;
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
                display: flex;
                align-items: center;
                justify-content: space-between;
                z-index: 1050;
                opacity: 0;
                transform: translateY(-20px);
                pointer-events: none;
                transition: opacity 0.4s ease, transform 0.4s ease;
                font-weight: 500;
            }

            .admin-notification.show {
                opacity: 1;
                transform: translateY(0);
                pointer-events: auto;
            }

            .admin-notification i {
                font-size: 18px;
                margin-right: 10px;
            }

            #closeNotification {
                background: transparent;
                border: none;
                color: white;
                font-size: 20px;
                cursor: pointer;
                margin-left: 10px;
            }

            #closeNotification:hover {
                opacity: 0.8;
            }
        </style>
    </head>

    <body>

        <!-- 🔔 Floating Notification Bar -->
        <div id="adminNotification" class="admin-notification">
            <div style="display: flex; align-items: center;">
                <i class="fa fa-bell"></i>
                <span id="notificationText">Welcome back!</span>
            </div>
            <button id="closeNotification">&times;</button>
        </div>

        <div id="wrapper">
            <?php include("includes/sidebar.php"); ?>

            <div id="page-wrapper">
                <div class="container-fluid">

                    <?php
                    // 🧭 Dashboard
                    if (isset($_GET['dashboard']))
                        include("dashboard.php");

                    // 🛍️ Products
                    if (isset($_GET['insert_product']))
                        include("insert_product.php");
                    if (isset($_GET['view_products']))
                        include("view_products.php");
                    if (isset($_GET['edit_product']))
                        include("edit_product.php");
                    if (isset($_GET['delete_product']))
                        include("delete_product.php");

                    // 📦 Bundles
                    if (isset($_GET['insert_bundle']))
                        include("insert_bundle.php");
                    if (isset($_GET['view_bundles']))
                        include("view_bundles.php");
                    if (isset($_GET['edit_bundle']))
                        include("edit_bundle.php");
                    if (isset($_GET['delete_bundle']))
                        include("delete_bundle.php");

                    // 🧾 Terms
                    if (isset($_GET['insert_term']))
                        include("insert_term.php");
                    if (isset($_GET['view_terms']))
                        include("view_terms.php");
                    if (isset($_GET['edit_term']))
                        include("edit_term.php");
                    if (isset($_GET['delete_term']))
                        include("delete_term.php");

                    // 👥 Customers
                    if (isset($_GET['view_customers']))
                        include("view_customers.php");

                    // 🧺 Orders & Payments
                    if (isset($_GET['view_orders']))
                        include("view_orders.php");
                    if (isset($_GET['view_payments']))
                        include("view_payments.php");

                    // 🎫 Coupons
                    if (isset($_GET['view_coupons']))
                        include("view_coupons.php");
                    if (isset($_GET['insert_coupon']))
                        include("insert_coupon.php");
                    if (isset($_GET['edit_coupon']))
                        include("edit_coupon.php");
                    if (isset($_GET['delete_coupon']))
                        include("delete_coupon.php");

                    // 👤 Profile
                    if (isset($_GET['user_profile']))
                        include("user_profile.php");

                    // 🗂️ Archive Section
                    if (isset($_GET['archive_center']))
                        include("archive_center.php");

                    // 🏢 About Us
                    if (isset($_GET['edit_about_us']))
                        include("edit_about_us.php");

                    // 📚 Categories
                    if (isset($_GET['insert_cat']))
                        include("insert_cat.php");
                    if (isset($_GET['view_cats']))
                        include("view_cats.php");
                    if (isset($_GET['delete_cat']))
                        include("delete_cat.php");
                    if (isset($_GET['edit_cat']))
                        include("edit_cat.php");

                    if (isset($_GET['insert_p_cat']))
                        include("insert_p_cat.php");
                    if (isset($_GET['view_p_cats']))
                        include("view_p_cats.php");
                    if (isset($_GET['delete_p_cat']))
                        include("delete_p_cat.php");
                    if (isset($_GET['edit_p_cat']))
                        include("edit_p_cat.php");


                    // 💬 Messages, Ads, Reviews
                    if (isset($_GET['messages']))
                        include("messages.php");
                    if (isset($_GET['advertisement']))
                        include("advertisement.php");
                    if (isset($_GET['reviews']))
                        include("reviews.php");

                    if (isset($_GET['edit_ad']))
                        include("edit_advertisement.php");
                    ?>

                </div>
            </div>
        </div>

        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.min.js"></script>

        <!-- 🌀 Dashboard Auto Refresh -->
        <script>
            function updateDashboardStats() {
                $.getJSON("get_dashboard_stats.php", function (data) {
                    $(".panel-primary .huge").text(data.products);
                    $(".panel-green .huge").text(data.customers);
                    $(".panel-yellow .huge").text(data.product_categories);
                    $(".panel-warning .huge").text(data.pending_orders);
                    $(".panel-info .huge").text(data.completed_orders);
                    $(".panel-success .huge").text("₱" + parseFloat(data.total_earnings).toFixed(2));
                    $(".panel-danger .huge").text(data.coupons);
                });
            }
            updateDashboardStats();
            setInterval(updateDashboardStats, 10000);
        </script>

        <!-- 🔔 Floating Notification Script -->
        <script>
            function showNotification(message, type = "info") {
                const notif = document.getElementById("adminNotification");
                const text = document.getElementById("notificationText");

                text.textContent = message;

                const colors = {
                    success: "#28a745",
                    error: "#dc3545",
                    warning: "#ffc107",
                    info: "#007bff"
                };
                notif.style.background = colors[type] || colors.info;

                notif.classList.add("show");
                setTimeout(() => notif.classList.remove("show"), 4000);
            }

            document.getElementById("closeNotification").onclick = () => {
                document.getElementById("adminNotification").classList.remove("show");
            };

            // 👋 Only show welcome message when on dashboard or first load
            window.addEventListener("load", () => {
                const url = window.location.href;
                if (url.includes("dashboard") || url.endsWith("index.php") || !url.includes("?")) {
                    showNotification("Welcome back, <?php echo $admin_name; ?>!", "info");
                }
            });
        </script>

    </body>

    </html>

<?php } ?>