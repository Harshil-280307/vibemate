<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);
$group_id = intval($input['group_id'] ?? 0);
$message_text = validate_message($input['message_text'] ?? '');
$current_user_id = get_current_user_id();

if (!$group_id) json_response(false, 'Invalid group ID');
if (!$message_text) json_response(false, 'Message cannot be empty');

$conn = get_db();

// Verify user is member
$stmt = mysqli_prepare($conn, "SELECT member_id FROM group_members WHERE group_id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $group_id, $current_user_id);
mysqli_stmt_execute($stmt);
if (mysqli_stmt_get_result($stmt)->num_rows === 0) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(false, 'Access denied');
}
mysqli_stmt_close($stmt);

// Insert message
$stmt = mysqli_prepare($conn, "INSERT INTO group_messages (group_id, sender_id, message_text) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iis", $group_id, $current_user_id, $message_text);

if (mysqli_stmt_execute($stmt)) {
    $message_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(true, 'Message sent', ['message_id' => $message_id]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
json_response(false, 'Failed to send message');
?>