<?php
include("includes/db.php");

if (isset($_POST['order_id']) && isset($_POST['order_status'])) {
    $order_id = $_POST['order_id'];
    $order_status = $_POST['order_status'];

    // Update the order status in the database
    $update_order = "UPDATE pending_orders SET order_status='$order_status' WHERE order_id='$order_id'";
    $run_update = mysqli_query($con, $update_order);

    if ($run_update) {
        echo "<script>alert('✅ Order status updated successfully!');</script>";
    } else {
        echo "<script>alert('❌ Failed to update order status.');</script>";
    }

    echo "<script>window.open('index.php?view_orders','_self')</script>";
}
?>
