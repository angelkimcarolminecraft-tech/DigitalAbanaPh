<?php
// Database connection
$con = mysqli_connect("localhost", "root", "", "ecom_store");

// Check connection
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

// Helper function for formatting prices
if (!function_exists('format_price')) {
    function format_price($price) {
        return "₱ " . number_format((float)$price, 2);
    }
}
?>
