<?php
// mark_read.php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_email'])) {
    http_response_code(401);
    echo json_encode(['ok'=>false]);
    exit;
}
include("../includes/db.php");
$conv = isset($_POST['conversation_id']) ? $con->real_escape_string($_POST['conversation_id']) : '';
if (!$conv) { echo json_encode(['ok'=>false]); exit; }

// mark messages where admin is recipient as read
$stmt = $con->prepare("UPDATE messages SET is_read = 1 WHERE conversation_id = ? AND recipient_type = 'admin' AND is_read = 0");
$stmt->bind_param('s', $conv);
$stmt->execute();
echo json_encode(['ok'=>true, 'updated' => $stmt->affected_rows]);
