<?php
if (isset($_POST['add_cart'])) {
  $ip_add = $ip_add = getRealUserIp();

  $p_id = $pro_id; // comes from details.php
  $product_qty = $_POST['product_qty'];
  $product_size = $_POST['product_size'];

  // Check if product already exists in cart
  $check_cart = "SELECT * FROM cart WHERE p_id='$p_id' AND ip_add='$ip_add'";
  $run_check = mysqli_query($con, $check_cart);

  if (mysqli_num_rows($run_check) > 0) {
    echo "<script>alert('This product is already in your cart.');</script>";
    echo "<script>window.open('cart.php','_self')</script>";
  } else {
    // Handle coupons if any
    $get_coupon = "SELECT * FROM coupons WHERE product_id='$p_id' AND coupon_active='yes'";
    $run_coupon = mysqli_query($con, $get_coupon);
    $coupon_discount = 0;

    if (mysqli_num_rows($run_coupon) > 0) {
      $row_coupon = mysqli_fetch_array($run_coupon);
      $coupon_discount = $row_coupon['coupon_discount'];
    }

    // Insert into cart
    $insert_cart = "INSERT INTO cart (p_id, ip_add, qty, size) 
                    VALUES ('$p_id', '$ip_add', '$product_qty', '$product_size')";
    $run_insert = mysqli_query($con, $insert_cart);

    if ($run_insert) {
      echo "<script>alert('Product added to your cart!');</script>";
      echo "<script>window.open('cart.php','_self')</script>";
    } else {
      echo "<script>alert('Error adding product to cart.');</script>";
    }
  }
}
?>
