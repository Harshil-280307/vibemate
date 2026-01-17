<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);
$chat_id = intval($input['chat_id'] ?? 0);
$current_user_id = get_current_user_id();

if (!$chat_id) {
    json_response(false, 'Invalid chat ID');
}

$conn = get_db();

// Verify user is part of this chat
$stmt = mysqli_prepare($conn, "SELECT chat_id FROM chats WHERE chat_id = ? AND (user1_id = ? OR user2_id = ?)");
mysqli_stmt_bind_param($stmt, "iii", $chat_id, $current_user_id, $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(false, 'Access denied');
}
mysqli_stmt_close($stmt);

// Mark all messages in this chat as read (only messages received by current user)
$stmt = mysqli_prepare($conn, "
    UPDATE messages 
    SET is_read = 1 
    WHERE chat_id = ? 
    AND sender_id != ? 
    AND is_read = 0
");
mysqli_stmt_bind_param($stmt, "ii", $chat_id, $current_user_id);

if (mysqli_stmt_execute($stmt)) {
    $affected_rows = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(true, 'Messages marked as read', ['marked_count' => $affected_rows]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
json_response(false, 'Failed to mark messages as read');
?>