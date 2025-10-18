<?php
include("includes/db.php");
include("includes/header.php");
include_once("functions/functions.php");

if (isset($_GET['c_id'])) {
  $customer_id = $_GET['c_id'];
}

$ip_add = getRealUserIp();
$status = "pending";
$invoice_no = mt_rand();

$select_cart = "SELECT * FROM cart WHERE ip_add='$ip_add'";
$run_cart = mysqli_query($con, $select_cart);

while ($row_cart = mysqli_fetch_array($run_cart)) {
  $pro_id = $row_cart['p_id'];
  $pro_size = $row_cart['size'];
  $pro_qty = $row_cart['qty'];
  $sub_total = $row_cart['p_price'] * $pro_qty;

  // Insert into customer_orders
  $insert_customer_order = "
    INSERT INTO customer_orders (customer_id, due_amount, invoice_no, qty, size, order_date, order_status)
    VALUES ('$customer_id', '$sub_total', '$invoice_no', '$pro_qty', '$pro_size', NOW(), '$status')
  ";
  $run_customer_order = mysqli_query($con, $insert_customer_order);

  // Insert into pending_orders
  $insert_pending_order = "
    INSERT INTO pending_orders (customer_id, invoice_no, product_id, qty, size, order_status)
    VALUES ('$customer_id', '$invoice_no', '$pro_id', '$pro_qty', '$pro_size', '$status')
  ";
  $run_pending_order = mysqli_query($con, $insert_pending_order);
}

// 🧩 NEW FEATURE: Auto-start conversation in messages
$check_convo = "SELECT conversation_id FROM messages WHERE sender_id='$customer_id' OR recipient_id='$customer_id' LIMIT 1";
$run_check = mysqli_query($con, $check_convo);

if (mysqli_num_rows($run_check) == 0) {
  $conversation_id = uniqid('conv_');
  $auto_message = "Hello! 👋 Your order has been received and is now pending. You can chat with us here for updates or any questions.";

  $insert_message = "
    INSERT INTO messages (conversation_id, sender_type, sender_id, recipient_type, recipient_id, body)
    VALUES ('$conversation_id', 'admin', 1, 'customer', '$customer_id', '$auto_message')
  ";
  mysqli_query($con, $insert_message);
}

// 🧹 Clear cart and redirect
$delete_cart = "DELETE FROM cart WHERE ip_add='$ip_add'";
$run_delete = mysqli_query($con, $delete_cart);

echo "<script>alert('Your order has been submitted. Thank you!')</script>";
echo "<script>window.open('customer/my_account.php?my_orders','_self')</script>";
?>
