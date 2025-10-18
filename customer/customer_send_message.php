<?php
session_start();
include("../includes/db.php");

header('Content-Type: application/json');

// ✅ Ensure the customer is logged in
if (!isset($_SESSION['customer_email'])) {
  echo json_encode(['success' => false, 'error' => 'not_logged_in']);
  exit();
}

$customer_email = $_SESSION['customer_email'];

// ✅ Get customer info safely
$get_customer = mysqli_query($con, "SELECT * FROM customers WHERE customer_email='$customer_email'");
if (!$get_customer || mysqli_num_rows($get_customer) === 0) {
  echo json_encode(['success' => false, 'error' => 'customer_not_found']);
  exit();
}

$row = mysqli_fetch_assoc($get_customer);
$customer_id = $row['customer_id'];

// ✅ Get and sanitize the message
$message = trim($_POST['message'] ?? '');
if ($message === '') {
  echo json_encode(['success' => false, 'error' => 'empty_message']);
  exit();
}

// Prevent SQL injection
$message = mysqli_real_escape_string($con, $message);

// ✅ Set conversation ID (linked to this customer)
$conversation_id = "user_" . $customer_id;

// ✅ Insert into messages table
$sql = "
  INSERT INTO messages (
    conversation_id,
    sender_type,
    sender_id,
    recipient_type,
    recipient_id,
    body,
    created_at
  ) VALUES (
    '$conversation_id',
    'customer',
    '$customer_id',
    'admin',
    1,
    '$message',
    NOW()
  )
";

$ok = mysqli_query($con, $sql);

// ✅ Send response
if ($ok) {
  echo json_encode([
    'success' => true,
    'message' => 'Message sent successfully',
    'body' => htmlspecialchars($_POST['message']),
    'created_at' => date('Y-m-d H:i:s')
  ]);
} else {
  echo json_encode(['success' => false, 'error' => mysqli_error($con)]);
}
?>
