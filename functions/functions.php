<?php
// ==============================
// functions/functions.php
// ==============================

// ✅ Connect to the database
$db = mysqli_connect("localhost", "root", "", "ecom_store");

if (!$db) {
  die("Database connection failed: " . mysqli_connect_error());
}

// ==============================
// 1️⃣ Get Real User IP
// ==============================
if (!function_exists('getRealUserIp')) {
  function getRealUserIp()
  {
    switch (true) {
      case (!empty($_SERVER['HTTP_X_REAL_IP'])):
        return $_SERVER['HTTP_X_REAL_IP'];
      case (!empty($_SERVER['HTTP_CLIENT_IP'])):
        return $_SERVER['HTTP_CLIENT_IP'];
      case (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])):
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
      default:
        return $_SERVER['REMOTE_ADDR'];
    }
  }
}

// ==============================
// 2️⃣ Count Cart Items
// ==============================
if (!function_exists('items')) {
  function items()
  {
    global $db;
    $ip_add = getRealUserIp();
    $run_items = mysqli_query($db, "SELECT * FROM cart WHERE ip_add='$ip_add'");
    echo mysqli_num_rows($run_items);
  }
}

// ==============================
// 3️⃣ Calculate Total Price
// ==============================
if (!function_exists('total_price')) {
  function total_price()
  {
    global $db;
    $ip_add = getRealUserIp();
    $total = 0;

    $run_cart = mysqli_query($db, "SELECT * FROM cart WHERE ip_add='$ip_add'");
    while ($record = mysqli_fetch_array($run_cart)) {
      $pro_id = $record['p_id'];
      $pro_qty = $record['qty'];

      $run_price = mysqli_query($db, "SELECT * FROM products WHERE product_id='$pro_id'");
      while ($row_price = mysqli_fetch_array($run_price)) {
        $sub_total = $row_price['product_price'] * $pro_qty;
        $total += $sub_total;
      }
    }
    echo "₱" . number_format($total, 2);
  }
}

// ==============================
// 4️⃣ Display Featured Products
// ==============================
if (!function_exists('getPro')) {
  function getPro()
  {
    global $db;
    $run_products = mysqli_query($db, "SELECT * FROM products ORDER BY 1 DESC LIMIT 0,8");

    while ($row_products = mysqli_fetch_array($run_products)) {
      $pro_id = $row_products['product_id'];
      $pro_title = $row_products['product_title'];
      $pro_price = $row_products['product_price'];
      $pro_img1 = $row_products['product_img1'];

      echo "
            <div class='col-md-4 col-sm-6 single'>
              <div class='product'>
                <a href='details.php?pro_id=$pro_id'>
                  <img src='admin_area/product_images/$pro_img1' class='img-responsive'>
                </a>
                <div class='text'>
                  <h3><a href='details.php?pro_id=$pro_id'>$pro_title</a></h3>
                  <p class='price'>₱$pro_price</p>
                  <p class='buttons'>
                    <a href='details.php?pro_id=$pro_id' class='btn btn-default'>View details</a>
                    <a href='details.php?pro_id=$pro_id' class='btn btn-primary'>
                      <i class='fa fa-shopping-cart'></i> Add to cart
                    </a>
                  </p>
                </div>
              </div>
            </div>
            ";
    }
  }
}

// ==============================
// 5️⃣ Display Filtered Products
// ==============================
// ==============================
// 5️⃣ Display Filtered Products (Updated)
// ==============================
if (!function_exists('getProducts')) {
  function getProducts()
  {
    global $db;

    $aWhere = [];
    $per_page = 6;
    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $start_from = ($page - 1) * $per_page;

    // Filters
    if (isset($_REQUEST['man']) && is_array($_REQUEST['man'])) {
      foreach ($_REQUEST['man'] as $val) {
        $aWhere[] = 'manufacturer_id=' . (int) $val;
      }
    }

    if (isset($_REQUEST['p_cat']) && is_array($_REQUEST['p_cat'])) {
      foreach ($_REQUEST['p_cat'] as $val) {
        $aWhere[] = 'p_cat_id=' . (int) $val;
      }
    }

    if (isset($_REQUEST['cat']) && is_array($_REQUEST['cat'])) {
      foreach ($_REQUEST['cat'] as $val) {
        $aWhere[] = 'cat_id=' . (int) $val;
      }
    }

    $sWhere = count($aWhere) > 0 ? ' WHERE ' . implode(' OR ', $aWhere) : '';
    $query = "SELECT * FROM products $sWhere ORDER BY product_id DESC LIMIT $start_from,$per_page";
    $run_products = mysqli_query($db, $query);

    $product_count = mysqli_num_rows($run_products);

    echo "<div class='products-container'>";

    if ($product_count == 0) {
      echo "<p class='no-products'>No products found.</p>";
    } else {
      while ($row = mysqli_fetch_array($run_products)) {
        $pro_id = $row['product_id'];
        $pro_title = htmlspecialchars($row['product_title']);
        $pro_price = number_format($row['product_price'], 2);
        $pro_img1 = $row['product_img1'] ?: 'placeholder.png';

        echo "
          <div class='product-card'>
            <img src='admin_area/product_images/$pro_img1' alt='$pro_title'>
            <div class='info'>
              <h4>$pro_title</h4>
              <p class='price'>₱$pro_price</p>
              <div class='actions'>
                <a href='details.php?pro_id=$pro_id' class='view-link'>View</a>
                <a href='details.php?pro_id=$pro_id' class='add-btn'>
                  <i class='fa fa-cart-plus'></i>
                </a>
              </div>
            </div>
          </div>
        ";
      }
    }

    echo "</div>";
  }
}




// ==============================
// 6️⃣ Pagination
// ==============================
if (!function_exists('getPaginator')) {
  function getPaginator()
  {
    global $db;
    $per_page = 6;
    $aWhere = [];
    $aPath = '';

    // Collect filters
    if (isset($_REQUEST['man']) && is_array($_REQUEST['man'])) {
      foreach ($_REQUEST['man'] as $val) {
        $aWhere[] = 'manufacturer_id=' . (int) $val;
        $aPath .= 'man[]=' . (int) $val . '&';
      }
    }

    if (isset($_REQUEST['p_cat']) && is_array($_REQUEST['p_cat'])) {
      foreach ($_REQUEST['p_cat'] as $val) {
        $aWhere[] = 'p_cat_id=' . (int) $val;
        $aPath .= 'p_cat[]=' . (int) $val . '&';
      }
    }

    if (isset($_REQUEST['cat']) && is_array($_REQUEST['cat'])) {
      foreach ($_REQUEST['cat'] as $val) {
        $aWhere[] = 'cat_id=' . (int) $val;
        $aPath .= 'cat[]=' . (int) $val . '&';
      }
    }

    $sWhere = count($aWhere) > 0 ? ' WHERE ' . implode(' OR ', $aWhere) : '';
    $query = "SELECT * FROM products $sWhere";
    $result = mysqli_query($db, $query);
    $total_records = mysqli_num_rows($result);
    $total_pages = ceil($total_records / $per_page);

    echo "<li><a href='shop.php?page=1&$aPath'>First</a></li>";
    for ($i = 1; $i <= $total_pages; $i++) {
      echo "<li><a href='shop.php?page=$i&$aPath'>$i</a></li>";
    }
    echo "<li><a href='shop.php?page=$total_pages&$aPath'>Last</a></li>";
  }
}

// ==============================
// 7️⃣ Add to Cart
// ==============================
if (!function_exists('add_cart')) {
  function add_cart()
  {
    global $db;

    if (isset($_GET['add_cart'])) {
      $ip_add = getRealUserIp();
      $p_id = $_GET['add_cart'];
      $product_qty = $_POST['product_qty'] ?? 1;
      $product_size = $_POST['product_size'] ?? 'Default';

      $check = mysqli_query($db, "SELECT * FROM cart WHERE ip_add='$ip_add' AND p_id='$p_id'");
      if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('This product is already in your cart')</script>";
        echo "<script>window.open('details.php?pro_id=$p_id','_self')</script>";
      } else {
        $run_price = mysqli_query($db, "SELECT product_price FROM products WHERE product_id='$p_id'");
        $row_price = mysqli_fetch_array($run_price);
        $p_price = $row_price['product_price'];

        $query = "INSERT INTO cart (p_id, ip_add, qty, size, p_price)
                          VALUES ('$p_id', '$ip_add', '$product_qty', '$product_size', '$p_price')";
        mysqli_query($db, $query);

        echo "<script>alert('Product added to cart')</script>";
        echo "<script>window.open('details.php?pro_id=$p_id','_self')</script>";
      }
    }
  }
}

// ==============================
// 8️⃣ Update Cart Items
// ==============================
if (!function_exists('update_cart_items')) {
  function update_cart_items()
  {
    global $db;
    $ip_add = getRealUserIp();

    // Remove items
    if (isset($_POST['remove'])) {
      foreach ($_POST['remove'] as $remove_id) {
        mysqli_query($db, "DELETE FROM cart WHERE p_id='$remove_id' AND ip_add='$ip_add'");
      }
    }

    // Update quantities
    if (isset($_POST['quantity'])) {
      foreach ($_POST['quantity'] as $product_id => $qty) {
        $qty = intval($qty);
        if ($qty > 0) {
          mysqli_query($db, "UPDATE cart SET qty='$qty' WHERE p_id='$product_id' AND ip_add='$ip_add'");
        }
      }
    }

    echo "<script>window.open('cart.php','_self');</script>";
  }
}

// ==============================
// 9️⃣ Alias for Compatibility
// ==============================
if (!function_exists('totalItems')) {
  function totalItems()
  {
    return items();
  }
}
?>