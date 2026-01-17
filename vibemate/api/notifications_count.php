<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(false, 'Invalid request method');
}

$current_user_id = get_current_user_id();
$conn = get_db();

// Count UNSEEN chat requests
$stmt = mysqli_prepare($conn, "SELECT COUNT(*) as count FROM chat_requests WHERE receiver_id = ? AND status = 'pending' AND is_seen = 0");
mysqli_stmt_bind_param($stmt, "i", $current_user_id);
mysqli_stmt_execute($stmt);
$chat_requests = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['count'];
mysqli_stmt_close($stmt);

// Count UNSEEN group join requests (for admin groups only)
$stmt = mysqli_prepare($conn, "
    SELECT COUNT(*) as count 
    FROM group_join_requests gjr
    INNER JOIN group_members gm ON gjr.group_id = gm.group_id
    WHERE gm.user_id = ? 
    AND gm.is_admin = 1 
    AND gjr.status = 'pending'
    AND gjr.is_seen = 0
");
mysqli_stmt_bind_param($stmt, "i", $current_user_id);
mysqli_stmt_execute($stmt);
$group_requests = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['count'];
mysqli_stmt_close($stmt);

// Count UNREAD messages in chats
$stmt = mysqli_prepare($conn, "
    SELECT COUNT(*) as count
    FROM messages m
    INNER JOIN chats c ON m.chat_id = c.chat_id
    WHERE (c.user1_id = ? OR c.user2_id = ?)
    AND m.sender_id != ?
    AND m.is_read = 0
    AND m.is_deleted = 0
");
mysqli_stmt_bind_param($stmt, "iii", $current_user_id, $current_user_id, $current_user_id);
mysqli_stmt_execute($stmt);
$unread_chats = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['count'];
mysqli_stmt_close($stmt);

// Count UNREAD group messages
$stmt = mysqli_prepare($conn, "
    SELECT COUNT(*) as count
    FROM group_messages gm
    INNER JOIN group_members gmem ON gm.group_id = gmem.group_id
    WHERE gmem.user_id = ? 
    AND gm.sender_id != ?
    AND gm.is_read = 0
    AND gm.sent_at > gmem.joined_at
");
mysqli_stmt_bind_param($stmt, "ii", $current_user_id, $current_user_id);
mysqli_stmt_execute($stmt);
$unread_groups = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['count'];
mysqli_stmt_close($stmt);

mysqli_close($conn);

json_response(true, '', [
    'chat_requests' => $chat_requests,
    'group_requests' => $group_requests,
    'unread_chats' => $unread_chats,
    'unread_groups' => $unread_groups,
    'total_requests' => $chat_requests + $group_requests
]);
?>