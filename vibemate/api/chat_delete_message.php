<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);
$message_id = intval($input['message_id'] ?? 0);
$current_user_id = get_current_user_id();

if (!$message_id) {
    json_response(false, 'Invalid message ID');
}

$conn = get_db();

// Verify message belongs to user
$stmt = mysqli_prepare($conn, "SELECT message_id FROM messages WHERE message_id = ? AND sender_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $message_id, $current_user_id);
mysqli_stmt_execute($stmt);
if (mysqli_stmt_get_result($stmt)->num_rows === 0) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(false, 'You can only delete your own messages');
}
mysqli_stmt_close($stmt);

// Mark as deleted
$stmt = mysqli_prepare($conn, "UPDATE messages SET is_deleted = 1 WHERE message_id = ?");
mysqli_stmt_bind_param($stmt, "i", $message_id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(true, 'Message deleted');
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
json_response(false, 'Failed to delete message');
?>