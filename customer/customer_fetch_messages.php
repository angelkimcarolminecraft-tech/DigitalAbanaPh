<?php
session_start();
include("../includes/db.php");

// Ensure response is JSON
header('Content-Type: application/json');

// If customer not logged in, return empty array
if (!isset($_SESSION['customer_email'])) {
  echo json_encode([]);
  exit();
}

// Get customer details
$customer_email = $_SESSION['customer_email'];
$get_customer = mysqli_query($con, "SELECT * FROM customers WHERE customer_email='$customer_email'");

if (!$get_customer || mysqli_num_rows($get_customer) === 0) {
  echo json_encode([]);
  exit();
}

$row_customer = mysqli_fetch_assoc($get_customer);
$customer_id = $row_customer['customer_id'];
$conversation_id = "user_" . $customer_id;

// Fetch all messages for this conversation
$query = "
  SELECT sender_type, body, created_at 
  FROM messages 
  WHERE conversation_id = '$conversation_id'
  ORDER BY created_at ASC
";
$result = mysqli_query($con, $query);

if (!$result) {
  echo json_encode(['error' => mysqli_error($con)]);
  exit();
}

$messages = [];
while ($msg = mysqli_fetch_assoc($result)) {
  $messages[] = [
    'sender_type' => htmlspecialchars($msg['sender_type']),
    'body' => htmlspecialchars($msg['body']),
    'created_at' => $msg['created_at']
  ];
}

echo json_encode($messages);
?>
