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

// Verify user is part of chat
$stmt = mysqli_prepare($conn, "SELECT chat_id FROM chats WHERE chat_id = ? AND (user1_id = ? OR user2_id = ?)");
mysqli_stmt_bind_param($stmt, "iii", $chat_id, $current_user_id, $current_user_id);
mysqli_stmt_execute($stmt);
if (mysqli_stmt_get_result($stmt)->num_rows === 0) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(false, 'Access denied');
}
mysqli_stmt_close($stmt);

// Delete chat and all messages
$stmt = mysqli_prepare($conn, "DELETE FROM chats WHERE chat_id = ?");
mysqli_stmt_bind_param($stmt, "i", $chat_id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(true, 'User removed from chat list');
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
json_response(false, 'Failed to remove user');
?>