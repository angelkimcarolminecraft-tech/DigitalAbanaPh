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
  <title>My Cart | AbanaPh</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      padding: 0;
    }
    header {
      background: #007bff;
      color: #fff;
      padding: 20px;
      text-align: center;
      font-size: 1.5em;
      font-weight: 600;
      letter-spacing: 0.5px;
    }
    .container {
      max-width: 1100px;
      margin: 40px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      overflow: hidden;
      padding: 30px;
    }
    .cart-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid #eee;
      padding: 15px 0;
    }
    .cart-item:last-child {
      border-bottom: none;
    }
    .cart-item img {
      width: 90px;
      height: 90px;
      object-fit: cover;
      border-radius: 8px;
    }
    .cart-info {
      flex: 1;
      margin-left: 20px;
    }
    .cart-info h3 {
      margin: 0 0 8px;
      font-size: 1.1em;
      color: #333;
    }
    .cart-info p {
      color: #777;
      font-size: 0.9em;
    }
    .quantity-box {
      display: flex;
      align-items: center;
      background: #f0f0f0;
      border-radius: 8px;
      overflow: hidden;
    }
    .quantity-box button {
      border: none;
      background: #007bff;
      color: #fff;
      width: 32px;
      height: 32px;
      font-size: 1em;
      cursor: pointer;
    }
    .quantity-box input {
      width: 40px;
      text-align: center;
      border: none;
      background: transparent;
      font-size: 1em;
      outline: none;
    }
    .cart-price {
      font-weight: 600;
      color: #333;
      width: 100px;
      text-align: right;
    }
    .remove-btn {
      color: #ff4444;
      cursor: pointer;
      font-size: 1.2em;
      margin-left: 15px;
    }
    .cart-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-top: 20px;
      margin-top: 20px;
      border-top: 1px solid #eee;
    }
    .cart-footer h3 {
      margin: 0;
      font-size: 1.2em;
      color: #333;
    }
    .checkout-btn {
      background: #007bff;
      color: #fff;
      padding: 12px 25px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 1em;
      transition: 0.3s;
    }
    .checkout-btn:hover {
      background: #0056b3;
    }
    .empty-cart {
      text-align: center;
      padding: 80px 20px;
      color: #777;
    }
    .empty-cart i {
      font-size: 3em;
      margin-bottom: 15px;
      color: #ccc;
    }
  </style>
</head>
<body>

<header>🛒 My Cart</header>

<div class="container">
  <form action="cart.php" method="post" enctype="multipart/form-data">
    <?php
    $ip_add =$ip_add = getRealUserIp();

    $select_cart = "SELECT * FROM cart WHERE ip_add='$ip_add'";
    $run_cart = mysqli_query($con, $select_cart);
    $count = mysqli_num_rows($run_cart);

    if ($count == 0) {
      echo "
      <div class='empty-cart'>
        <i class='fa-solid fa-cart-shopping'></i>
        <h2>Your cart is empty</h2>
        <p>Looks like you haven’t added anything yet.</p>
        <a href='shop.php'>
          <button type='button' class='checkout-btn'>Start Shopping</button>
        </a>
      </div>";
    } else {
      $total = 0;
      while ($row_cart = mysqli_fetch_array($run_cart)) {
        $pro_id = $row_cart['p_id'];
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
          <div class="cart-item">
            <img src="admin_area/product_images/<?php echo $product_img1; ?>" alt="<?php echo $product_title; ?>">
            <div class="cart-info">
              <h3><?php echo $product_title; ?></h3>
              <p>₱<?php echo number_format($only_price, 2); ?></p>
            </div>
            <div class="quantity-box">
              <button type="button" class="qty-minus">−</button>
              <input type="text" name="qty[<?php echo $pro_id; ?>]" value="<?php echo $pro_qty; ?>" class="qty-input">
              <button type="button" class="qty-plus">+</button>
            </div>
            <div class="cart-price">₱<?php echo number_format($sub_total, 2); ?></div>
            <button type="submit" name="remove[]" value="<?php echo $pro_id; ?>" class="remove-btn" title="Remove item"><i class="fa-solid fa-trash"></i></button>
          </div>
    <?php
        }
      }
    ?>
    <div class="cart-footer">
      <h3>Total: ₱<?php echo number_format($total, 2); ?></h3>
      <div>
        <button type="submit" name="update" class="checkout-btn" style="background:#ffc107; color:#000; margin-right:10px;">Update Cart</button>
        <a href="checkout.php">
          <button type="button" class="checkout-btn">Proceed to Checkout</button>
        </a>
      </div>
    </div>
    <?php } ?>
  </form>
</div>

<script>
document.querySelectorAll('.qty-plus').forEach(btn => {
  btn.addEventListener('click', e => {
    const input = e.target.parentElement.querySelector('.qty-input');
    input.value = parseInt(input.value) + 1;
  });
});
document.querySelectorAll('.qty-minus').forEach(btn => {
  btn.addEventListener('click', e => {
    const input = e.target.parentElement.querySelector('.qty-input');
    if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
  });
});
</script>

<?php
// ===== CART UPDATE LOGIC =====
if (isset($_POST['update'])) {
  foreach ($_POST['qty'] as $id => $qty) {
    $update_qty = "UPDATE cart SET qty='$qty' WHERE p_id='$id' AND ip_add='$ip_add'";
    mysqli_query($con, $update_qty);
  }

  if (isset($_POST['remove'])) {
    foreach ($_POST['remove'] as $remove_id) {
      $delete_product = "DELETE FROM cart WHERE p_id='$remove_id' AND ip_add='$ip_add'";
      mysqli_query($con, $delete_product);
    }
  }

  echo "<script>window.open('cart.php','_self')</script>";
}
?>

</body>
</html>
