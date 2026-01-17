<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);
$group_id = intval($input['group_id'] ?? 0);
$current_user_id = get_current_user_id();

if (!$group_id) {
    json_response(false, 'Invalid group ID');
}

$conn = get_db();

// Verify user is admin
$stmt = mysqli_prepare($conn, "SELECT is_admin FROM group_members WHERE group_id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $group_id, $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$member = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$member || !$member['is_admin']) {
    mysqli_close($conn);
    json_response(false, 'Only admins can delete groups');
}

// Delete group (cascade will delete members and messages)
$stmt = mysqli_prepare($conn, "DELETE FROM groups_table WHERE group_id = ?");
mysqli_stmt_bind_param($stmt, "i", $group_id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(true, 'Group deleted successfully');
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
json_response(false, 'Failed to delete group');
?>