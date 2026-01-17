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

// Get other user ID
$stmt = mysqli_prepare($conn, "SELECT user1_id, user2_id FROM chats WHERE chat_id = ? AND (user1_id = ? OR user2_id = ?)");
mysqli_stmt_bind_param($stmt, "iii", $chat_id, $current_user_id, $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$chat = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$chat) {
    mysqli_close($conn);
    json_response(false, 'Chat not found');
}

$other_user_id = ($chat['user1_id'] == $current_user_id) ? $chat['user2_id'] : $chat['user1_id'];

// Check if current user blocked other user
$stmt = mysqli_prepare($conn, "SELECT block_id FROM blocked_users WHERE blocker_id = ? AND blocked_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $current_user_id, $other_user_id);
mysqli_stmt_execute($stmt);
$is_blocked_by_me = mysqli_stmt_get_result($stmt)->num_rows > 0;
mysqli_stmt_close($stmt);

// Check if other user blocked current user
$stmt = mysqli_prepare($conn, "SELECT block_id FROM blocked_users WHERE blocker_id = ? AND blocked_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $other_user_id, $current_user_id);
mysqli_stmt_execute($stmt);
$is_blocked_by_them = mysqli_stmt_get_result($stmt)->num_rows > 0;
mysqli_stmt_close($stmt);

mysqli_close($conn);

json_response(true, '', [
    'is_blocked_by_me' => $is_blocked_by_me,
    'is_blocked_by_them' => $is_blocked_by_them
]);
?>