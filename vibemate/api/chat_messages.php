<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(false, 'Invalid request method');
}

$chat_id = intval($_GET['chat_id'] ?? 0);
$current_user_id = get_current_user_id();

if (!$chat_id) {
    json_response(false, 'Invalid chat ID');
}

$conn = get_db();

// Verify user is part of this chat
$stmt = mysqli_prepare($conn, "SELECT chat_id FROM chats WHERE chat_id = ? AND (user1_id = ? OR user2_id = ?)");
mysqli_stmt_bind_param($stmt, "iii", $chat_id, $current_user_id, $current_user_id);
mysqli_stmt_execute($stmt);
if (mysqli_stmt_get_result($stmt)->num_rows === 0) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(false, 'Access denied');
}
mysqli_stmt_close($stmt);

// Get messages
$stmt = mysqli_prepare($conn, "
    SELECT m.message_id, m.sender_id, m.message_text, m.sent_at, m.is_deleted, u.username
    FROM messages m
    INNER JOIN users u ON m.sender_id = u.user_id
    WHERE m.chat_id = ? AND m.is_deleted = 0
    ORDER BY m.sent_at ASC
");
mysqli_stmt_bind_param($stmt, "i", $chat_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$messages = [];
while ($row = mysqli_fetch_assoc($result)) {
    $messages[] = $row;
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

json_response(true, '', ['messages' => $messages]);
?>