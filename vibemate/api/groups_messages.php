<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(false, 'Invalid request method');
}

$group_id = intval($_GET['group_id'] ?? 0);
$current_user_id = get_current_user_id();

if (!$group_id) {
    json_response(false, 'Invalid group ID');
}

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

// Get messages
$stmt = mysqli_prepare($conn, "
    SELECT gm.message_id, gm.sender_id, gm.message_text, gm.sent_at, u.username
    FROM group_messages gm
    INNER JOIN users u ON gm.sender_id = u.user_id
    WHERE gm.group_id = ?
    ORDER BY gm.sent_at ASC
");
mysqli_stmt_bind_param($stmt, "i", $group_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$messages = [];
while ($row = mysqli_fetch_assoc($result)) {
    $messages[] = $row;
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

json_response(true, '', ['messages' => $messages]);
?>