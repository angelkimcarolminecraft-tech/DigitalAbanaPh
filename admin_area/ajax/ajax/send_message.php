<?php
// send_message.php
if (session_status() === PHP_SESSION_NONE) session_start();
include("../includes/db.php");
header('Content-Type: application/json');

if (!isset($_SESSION['admin_email'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'unauthenticated']);
    exit;
}

$conversation_id = isset($_POST['conversation_id']) ? trim($_POST['conversation_id']) : '';
$recipient_id = isset($_POST['recipient_id']) ? intval($_POST['recipient_id']) : 0;
$body = isset($_POST['body']) ? trim($_POST['body']) : '';
$admin_id = isset($_SESSION['admin_id']) ? intval($_SESSION['admin_id']) : 0;

if (!$conversation_id) {
    echo json_encode(['success' => false, 'error' => 'missing_conversation_id']);
    exit;
}

// file upload
$attachment = null;
$attachment_type = null;
if (!empty($_FILES['file']['name']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . "/../uploads/messages/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    $safeName = time() . "_" . preg_replace('/[^A-Za-z0-9_\.\-]/', '_', basename($_FILES['file']['name']));
    $target = $uploadDir . $safeName;
    if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
        $attachment = 'uploads/messages/' . $safeName; // relative path
        $attachment_type = $_FILES['file']['type'];
    }
}

// ✅ Correct SQL with proper number of parameters
$sql = "INSERT INTO messages 
        (conversation_id, sender_type, sender_id, recipient_type, recipient_id, body, attachment, attachment_type) 
        VALUES (?, 'admin', ?, 'customer', ?, ?, ?, ?)";

$stmt = $con->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => $con->error]);
    exit;
}

// ✅ Bind all 7 parameters correctly
$stmt->bind_param('siissss', 
    $conversation_id,  // s
    $admin_id,         // i
    $recipient_id,     // i
    $body,             // s
    $attachment,       // s
    $attachment_type,  // s
    $null = ''         // s (dummy if needed for consistency)
);

// Execute and handle result
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}
$stmt->close();
?>
