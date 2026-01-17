<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);
$request_id = intval($input['request_id'] ?? 0);
$action = sanitize($input['action'] ?? '');
$current_user_id = get_current_user_id();

if (!$request_id || !in_array($action, ['accept', 'reject'])) {
    json_response(false, 'Invalid input');
}

$conn = get_db();

// Get request details
$stmt = mysqli_prepare($conn, "SELECT sender_id, receiver_id FROM chat_requests WHERE request_id = ? AND receiver_id = ? AND status = 'pending'");
mysqli_stmt_bind_param($stmt, "ii", $request_id, $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$request = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$request) {
    mysqli_close($conn);
    json_response(false, 'Request not found');
}

$new_status = $action === 'accept' ? 'accepted' : 'rejected';

// Update request status
$stmt = mysqli_prepare($conn, "UPDATE chat_requests SET status = ?, responded_at = NOW() WHERE request_id = ?");
mysqli_stmt_bind_param($stmt, "si", $new_status, $request_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// If accepted, create chat
$chat_id = null;
if ($action === 'accept') {
    $user1_id = min($request['sender_id'], $request['receiver_id']);
    $user2_id = max($request['sender_id'], $request['receiver_id']);
    
    $stmt = mysqli_prepare($conn, "INSERT INTO chats (user1_id, user2_id) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ii", $user1_id, $user2_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $chat_id = mysqli_insert_id($conn);
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

if ($action === 'accept' && $chat_id) {
    json_response(true, 'Request accepted', ['chat_id' => $chat_id]);
} else if ($action === 'reject') {
    json_response(true, 'Request rejected');
} else {
    json_response(false, 'Failed to process request');
}
?>