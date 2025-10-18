<?php
if (isset($_POST['add_cart'])) {
    $ip_add = $ip_add = getRealUserIp();

    $p_id = $_POST['product_id'];
    $product_qty = $_POST['product_qty'];
    $product_size = $_POST['product_size'];

    // Check if product already in cart
    $check_product = "SELECT * FROM cart WHERE ip_add='$ip_add' AND p_id='$p_id'";
    $run_check = mysqli_query($con, $check_product);

    if (mysqli_num_rows($run_check) > 0) {
        echo "<script>alert('This product is already in your cart.');</script>";
        echo "<script>window.open('cart.php','_self');</script>";
    } else {
        $insert_cart = "INSERT INTO cart (p_id, ip_add, qty, size) VALUES ('$p_id', '$ip_add', '$product_qty', '$product_size')";
        $run_cart = mysqli_query($con, $insert_cart);

        echo "<script>window.open('cart.php','_self');</script>";
    }
}
?>
