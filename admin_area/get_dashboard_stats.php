<?php
include("includes/db.php");

function getCount($query, $con) {
    $result = mysqli_query($con, $query);
    return mysqli_num_rows($result);
}

function getSum($query, $con) {
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['Total'] ?? 0;
}

$data = [
    'products' => getCount("SELECT * FROM products", $con),
    'customers' => getCount("SELECT * FROM customers", $con),
    'product_categories' => getCount("SELECT * FROM product_categories", $con),
    'pending_orders' => getCount("SELECT * FROM customer_orders WHERE LOWER(order_status)='pending'", $con),
    'completed_orders' => getCount("SELECT * FROM customer_orders WHERE LOWER(order_status)='completed'", $con),
    'total_earnings' => getSum("SELECT SUM(due_amount) AS Total FROM customer_orders WHERE LOWER(order_status)='completed'", $con),
    'coupons' => getCount("SELECT * FROM coupons", $con)
];

echo json_encode($data);
?>
