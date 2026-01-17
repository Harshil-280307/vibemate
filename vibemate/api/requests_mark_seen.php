<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$current_user_id = get_current_user_id();
$conn = get_db();

// Mark all chat requests as seen
$stmt = mysqli_prepare($conn, "UPDATE chat_requests SET is_seen = 1 WHERE receiver_id = ? AND is_seen = 0");
mysqli_stmt_bind_param($stmt, "i", $current_user_id);
mysqli_stmt_execute($stmt);
$chat_requests_marked = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

// Mark all group join requests as seen (for admin's groups)
$stmt = mysqli_prepare($conn, "
    UPDATE group_join_requests gjr
    INNER JOIN group_members gm ON gjr.group_id = gm.group_id
    SET gjr.is_seen = 1
    WHERE gm.user_id = ? 
    AND gm.is_admin = 1 
    AND gjr.is_seen = 0
");
mysqli_stmt_bind_param($stmt, "i", $current_user_id);
mysqli_stmt_execute($stmt);
$group_requests_marked = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

mysqli_close($conn);

json_response(true, 'Requests marked as seen', [
    'chat_requests' => $chat_requests_marked,
    'group_requests' => $group_requests_marked
]);
?>