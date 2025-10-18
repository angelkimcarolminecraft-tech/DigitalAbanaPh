<?php
// ajax_count_cart.php

session_start();
include("includes/db.php");
include("functions/functions.php");

// Set content type for AJAX response
header('Content-Type: application/json');

// Get the real user IP
$ip_add = getRealUserIp();

// Count how many items are in the user's cart
$query = "SELECT COUNT(*) AS count FROM cart WHERE ip_add='$ip_add'";
$result = mysqli_query($db, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo json_encode([
        'status' => 'success',
        'count' => (int)$row['count']
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database query failed'
    ]);
}
?>
