<?php
include("includes/db.php");

// Count new messages, orders, and reviews
$new_messages = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) AS total FROM messages WHERE status='unread'"))['total'];
$new_orders = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) AS total FROM customer_orders WHERE order_status='pending'"))['total'];
$new_reviews = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) AS total FROM product_reviews WHERE status='pending'"))['total'];

echo json_encode([
    "messages" => $new_messages,
    "orders" => $new_orders,
    "reviews" => $new_reviews
]);
?>
