<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);
$receiver_id = intval($input['receiver_id'] ?? 0);
$sender_id = get_current_user_id();

if (!$receiver_id || $receiver_id === $sender_id) {
    json_response(false, 'Invalid receiver');
}

$conn = get_db();

// Check if request already exists
$stmt = mysqli_prepare($conn, "SELECT request_id, status FROM chat_requests WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)");
mysqli_stmt_bind_param($stmt, "iiii", $sender_id, $receiver_id, $receiver_id, $sender_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$existing = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($existing) {
    if ($existing['status'] === 'pending') {
        mysqli_close($conn);
        json_response(false, 'Request already sent');
    }
    if ($existing['status'] === 'rejected') {
        mysqli_close($conn);
        json_response(false, 'Request was rejected');
    }
}

// Check if chat already exists
$stmt = mysqli_prepare($conn, "SELECT chat_id FROM chats WHERE (user1_id = ? AND user2_id = ?) OR (user1_id = ? AND user2_id = ?)");
mysqli_stmt_bind_param($stmt, "iiii", $sender_id, $receiver_id, $receiver_id, $sender_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if (mysqli_num_rows($result) > 0) {
    $chat = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(false, 'Chat already exists', ['chat_id' => $chat['chat_id']]);
}
mysqli_stmt_close($stmt);

// Create chat request
$stmt = mysqli_prepare($conn, "INSERT INTO chat_requests (sender_id, receiver_id, status) VALUES (?, ?, 'pending')");
mysqli_stmt_bind_param($stmt, "ii", $sender_id, $receiver_id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(true, 'Chat request sent');
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
json_response(false, 'Failed to send request');
?>