<?php
// fetch_messages.php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_email'])) {
    http_response_code(401);
    echo json_encode([]);
    exit;
}
include("../includes/db.php");

$conv = isset($_GET['conversation_id']) ? $con->real_escape_string($_GET['conversation_id']) : '';
if (!$conv) { echo json_encode([]); exit; }

$sql = "SELECT id, conversation_id, sender_type, sender_id, recipient_type, recipient_id, body, attachment, attachment_type, is_read,
        DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') as created_at
        FROM messages
        WHERE conversation_id = ?
        ORDER BY created_at ASC";
$stmt = $con->prepare($sql);
$stmt->bind_param('s', $conv);
$stmt->execute();
$res = $stmt->get_result();
$out = [];
while ($r = $res->fetch_assoc()){
    $r['attachment_name'] = $r['attachment'] ? basename($r['attachment']) : null;
    $out[] = $r;
}
header('Content-Type: application/json');
echo json_encode($out);
