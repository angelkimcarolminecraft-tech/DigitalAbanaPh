<?php
// fetch_conversations.php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_email'])) {
    http_response_code(401);
    echo json_encode([]);
    exit;
}
include("../includes/db.php"); // $con (mysqli)

// We will fetch latest message per conversation and some meta.
// If you have a customers table, we'll try to get customer name/avatar.
$sql = "
SELECT m.conversation_id,
       SUBSTRING(MAX(m.body),1,70) AS preview,
       MAX(m.created_at) AS last_at,
       SUM(CASE WHEN m.recipient_type='admin' AND m.is_read=0 THEN 1 ELSE 0 END) as unread,
       MAX(m.sender_id) as last_sender_id
FROM messages m
GROUP BY m.conversation_id
ORDER BY last_at DESC
LIMIT 200
";
$res = $con->query($sql);
$out = [];
while ($row = $res->fetch_assoc()){
    $conv = $row['conversation_id'];
    // attempt to extract customer id from conversation_id like "user_123"
    $customer_id = null;
    if (preg_match('/user_(\d+)/', $conv, $m)) $customer_id = intval($m[1]);

    // try to get customer name/avatar if customers table exists
    $display_name = $conv;
    $avatar = null;
    if ($customer_id){
        $stmt = $con->prepare("SELECT customer_name, customer_image FROM customers WHERE customer_id = ? LIMIT 1");
        if($stmt){
            $stmt->bind_param('i', $customer_id);
            $stmt->execute();
            $r = $stmt->get_result();
            if($rowc = $r->fetch_assoc()){
                $display_name = $rowc['customer_name'] ?: $display_name;
                $avatar = $rowc['customer_image'] ?: null;
            }
            $stmt->close();
        }
    }

    $out[] = [
      'conversation_id' => $conv,
      'customer_id' => $customer_id,
      'display_name' => $display_name,
      'avatar' => $avatar,
      'preview' => $row['preview'],
      'last_at' => $row['last_at'],
      'unread' => intval($row['unread'])
    ];
}
header('Content-Type: application/json');
echo json_encode($out);
