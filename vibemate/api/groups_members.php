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
$stmt = mysqli_prepare($conn, "SELECT is_admin FROM group_members WHERE group_id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $group_id, $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$current_member = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$current_member) {
    mysqli_close($conn);
    json_response(false, 'Access denied');
}

// Get all members
$stmt = mysqli_prepare($conn, "
    SELECT u.user_id, u.username, u.gender, u.current_mood, gm.is_admin, gm.joined_at
    FROM group_members gm
    INNER JOIN users u ON gm.user_id = u.user_id
    WHERE gm.group_id = ?
    ORDER BY gm.is_admin DESC, gm.joined_at ASC
");
mysqli_stmt_bind_param($stmt, "i", $group_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$members = [];
while ($row = mysqli_fetch_assoc($result)) {
    $members[] = $row;
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

json_response(true, '', [
    'members' => $members,
    'is_admin' => $current_member['is_admin']
]);
?>