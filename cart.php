<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

include("includes/db.php");
include("functions/functions.php");

// Redirect if not logged in
if (!isset($_SESSION['customer_email'])) {
  echo "<script>window.open('checkout.php','_self')</script>";
  exit();
}

// ✅ Handle cart updates (quantity changes or removals)
if (isset($_POST['update'])) {
  update_cart_items(); // make sure function name matches in functions.php
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>My Cart</title>
  <link rel="stylesheet" href="styles/bootstrap.min.css">
  <link rel="stylesheet" href="font-awesome/css/font-awesome.min.css">
  <style>
    body {
      background: #f9f9f9;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .box {
      background: #fff;
      border-radius: 8px;
      padding: 25px;
      margin-top: 40px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    h1 {
      font-weight: 600;
      font-size: 28px;
    }
    thead {
      background: #343a40;
      color: #fff;
    }
    .btn {
      border-radius: 6px;
    }
    .summary-box {
      background: #f1f1f1;
      padding: 20px;
      border-radius: 6px;
    }
    .total-price {
      font-size: 22px;
      font-weight: 600;
    }
  </style>
</head>

<body>
  <?php include("includes/header.php"); ?>

  <div id="content" class="container">
    <div class="row">
      <div class="col-md-9">
        <div class="box">
          <h1>Shopping Cart</h1>
          <p class="text-muted">
            You currently have <?php items(); ?> item(s) in your cart.
          </p>

          <form action="cart.php" method="post" enctype="multipart/form-data">
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th colspan="2">Product</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Size</th>
                    <th>Delete</th>
                    <th colspan="2">Sub Total</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $total = 0;
                  $ip_add = getRealUserIp();

                  $select_cart = "SELECT * FROM cart WHERE ip_add='$ip_add'";
                  $run_cart = mysqli_query($con, $select_cart);

                  while ($row_cart = mysqli_fetch_array($run_cart)) {
                    $pro_id = $row_cart['p_id'];
                    $pro_size = $row_cart['size'];
                    $pro_qty = $row_cart['qty'];

                    $get_products = "SELECT * FROM products WHERE product_id='$pro_id'";
                    $run_products = mysqli_query($con, $get_products);

                    while ($row_products = mysqli_fetch_array($run_products)) {
                      $product_title = $row_products['product_title'];
                      $product_img1 = $row_products['product_img1'];
                      $only_price = $row_products['product_price'];
                      $sub_total = $only_price * $pro_qty;
                      $total += $sub_total;
                  ?>
                      <tr>
                        <td>
                          <img src="admin_area/product_images/<?php echo $product_img1; ?>" width="70" height="70" alt="<?php echo $product_title; ?>">
                        </td>
                        <td>
                          <a href="details.php?pro_id=<?php echo $pro_id; ?>">
                            <?php echo $product_title; ?>
                          </a>
                        </td>
                        <td>
                          <input type="number" name="quantity[<?php echo $pro_id; ?>]" value="<?php echo $pro_qty; ?>" min="1" class="form-control input-sm" style="width:70px;">
                        </td>
                        <td>₱<?php echo $only_price; ?></td>
                        <td><?php echo $pro_size; ?></td>
                        <td>
                          <input type="checkbox" name="remove[]" value="<?php echo $pro_id; ?>">
                        </td>
                        <td>₱<?php echo $sub_total; ?></td>
                      </tr>
                  <?php } } ?>
                </tbody>
                <tfoot>
                  <tr>
                    <th colspan="5">Total</th>
                    <th colspan="2">₱<?php echo $total; ?></th>
                  </tr>
                </tfoot>
              </table>
            </div>

            <div class="box-footer d-flex justify-content-between">
              <div class="pull-left">
                <a href="shop.php" class="btn btn-outline-dark">
                  <i class="fa fa-chevron-left"></i> Continue Shopping
                </a>
              </div>

              <div class="pull-right">
                <button type="submit" name="update" class="btn btn-outline-secondary">
                  <i class="fa fa-refresh"></i> Update Cart
                </button>
                <a href="checkout.php" class="btn btn-primary">
                  Proceed to Checkout <i class="fa fa-chevron-right"></i>
                </a>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="col-md-3">
        <div class="box summary-box">
          <h4>Order Summary</h4>
          <p class="text-muted">Shipping and additional costs are calculated based on your entered details.</p>
          <p class="total-price">Total: ₱<?php echo $total; ?></p>
        </div>
      </div>
    </div>
  </div>

  <?php include("includes/footer.php"); ?>
</body>
</html>
