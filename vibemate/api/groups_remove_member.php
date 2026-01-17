<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);
$group_id = intval($input['group_id'] ?? 0);
$user_id = intval($input['user_id'] ?? 0);
$current_user_id = get_current_user_id();

if (!$group_id || !$user_id) {
    json_response(false, 'Invalid input');
}

if ($user_id === $current_user_id) {
    json_response(false, 'Cannot remove yourself');
}

$conn = get_db();

// Check if group is private and user is admin
$stmt = mysqli_prepare($conn, "
    SELECT gt.group_type, gm.is_admin
    FROM groups_table gt
    INNER JOIN group_members gm ON gt.group_id = gm.group_id
    WHERE gt.group_id = ? AND gm.user_id = ?
");
mysqli_stmt_bind_param($stmt, "ii", $group_id, $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$group_data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$group_data) {
    mysqli_close($conn);
    json_response(false, 'Group not found or access denied');
}

// ONLY PRIVATE GROUPS ALLOW ADMIN REMOVE
if ($group_data['group_type'] !== 'private') {
    mysqli_close($conn);
    json_response(false, 'Only private group admins can remove members');
}

if (!$group_data['is_admin']) {
    mysqli_close($conn);
    json_response(false, 'Only admins can remove members');
}

// Check if target user is also admin
$stmt = mysqli_prepare($conn, "SELECT is_admin FROM group_members WHERE group_id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $group_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$target_user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$target_user) {
    mysqli_close($conn);
    json_response(false, 'User not found in group');
}

if ($target_user['is_admin']) {
    mysqli_close($conn);
    json_response(false, 'Cannot remove another admin');
}

// Remove user from group
$stmt = mysqli_prepare($conn, "DELETE FROM group_members WHERE group_id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $group_id, $user_id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(true, 'Member removed successfully');
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
json_response(false, 'Failed to remove member');
?>