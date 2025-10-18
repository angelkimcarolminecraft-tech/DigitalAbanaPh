<?php
session_start();
include("../includes/db.php");

header('Content-Type: application/json');

// Ensure the customer is logged in
if (!isset($_SESSION['customer_email'])) {
    echo json_encode(["error" => "Not logged in"]);
    exit;
}

// Get the customer info
$customer_email = $_SESSION['customer_email'];
$get_customer = mysqli_query($con, "SELECT * FROM customers WHERE customer_email='$customer_email'");
$row_customer = mysqli_fetch_array($get_customer);
$customer_id = $row_customer['customer_id'];

// Handle GET: fetch messages
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = "SELECT * FROM customer_messages WHERE customer_id='$customer_id' ORDER BY date DESC LIMIT 30";
    $run = mysqli_query($con, $query);

    $messages = [];
    while ($row = mysqli_fetch_assoc($run)) {
        $messages[] = [
            'message' => $row['message_text'],
            'sender' => $row['sender_type'],
            'date' => $row['date']
        ];
    }

    echo json_encode($messages);
    exit;
}

// Handle POST: send new message
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);
    $message = mysqli_real_escape_string($con, $input['message']);

    $query = "INSERT INTO customer_messages (customer_id, sender_type, message_text, date)
              VALUES ('$customer_id', 'customer', '$message', NOW())";
    $run = mysqli_query($con, $query);

    echo json_encode(["success" => true]);
    exit;
}

echo json_encode(["error" => "Invalid request"]);
?>
