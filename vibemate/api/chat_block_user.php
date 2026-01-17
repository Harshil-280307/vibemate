<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);
$chat_id = intval($input['chat_id'] ?? 0);
$action = sanitize($input['action'] ?? '');
$current_user_id = get_current_user_id();

if (!$chat_id || !in_array($action, ['block', 'unblock'])) {
    json_response(false, 'Invalid input');
}

$conn = get_db();

// Get other user ID from chat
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

if ($action === 'block') {
    // Block user
    $stmt = mysqli_prepare($conn, "INSERT IGNORE INTO blocked_users (blocker_id, blocked_id) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ii", $current_user_id, $other_user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        json_response(true, 'User blocked successfully');
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(false, 'Failed to block user');
    
} else {
    // Unblock user
    $stmt = mysqli_prepare($conn, "DELETE FROM blocked_users WHERE blocker_id = ? AND blocked_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $current_user_id, $other_user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        json_response(true, 'User unblocked successfully');
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(false, 'Failed to unblock user');
}
?>