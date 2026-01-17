<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(false, 'Invalid request method');
}

$current_user_id = get_current_user_id();
$conn = get_db();

// Get pending requests
$stmt = mysqli_prepare($conn, "
    SELECT cr.request_id, u.user_id, u.username, u.gender, u.current_mood, cr.created_at
    FROM chat_requests cr
    INNER JOIN users u ON cr.sender_id = u.user_id
    WHERE cr.receiver_id = ? AND cr.status = 'pending'
    ORDER BY cr.created_at DESC
");
mysqli_stmt_bind_param($stmt, "i", $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$requests = [];
while ($row = mysqli_fetch_assoc($result)) {
    $requests[] = $row;
}
mysqli_stmt_close($stmt);

// Get chats with last message
$stmt = mysqli_prepare($conn, "
    SELECT 
        c.chat_id,
        CASE 
            WHEN c.user1_id = ? THEN c.user2_id 
            ELSE c.user1_id 
        END AS other_user_id,
        u.username AS other_username,
        u.gender AS other_gender,
        u.current_mood AS other_mood,
        (
            SELECT m.message_text 
            FROM messages m 
            WHERE m.chat_id = c.chat_id AND m.is_deleted = 0
            ORDER BY m.sent_at DESC 
            LIMIT 1
        ) AS last_message,
        c.last_message_at
    FROM chats c
    INNER JOIN users u ON (
        CASE 
            WHEN c.user1_id = ? THEN c.user2_id 
            ELSE c.user1_id 
        END = u.user_id
    )
    WHERE c.user1_id = ? OR c.user2_id = ?
    ORDER BY c.last_message_at DESC, c.created_at DESC
");
mysqli_stmt_bind_param($stmt, "iiii", $current_user_id, $current_user_id, $current_user_id, $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$chats = [];
while ($row = mysqli_fetch_assoc($result)) {
    $chats[] = $row;
}
mysqli_stmt_close($stmt);
mysqli_close($conn);

json_response(true, '', [
    'requests' => $requests,
    'chats' => $chats
]);
?>