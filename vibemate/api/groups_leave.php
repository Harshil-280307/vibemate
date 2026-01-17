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

// Check if user is member
$stmt = mysqli_prepare($conn, "SELECT is_admin FROM group_members WHERE group_id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $group_id, $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$member = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$member) {
    mysqli_close($conn);
    json_response(false, 'You are not a member of this group');
}

// Check if this is the last admin
if ($member['is_admin']) {
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) as admin_count FROM group_members WHERE group_id = ? AND is_admin = 1");
    mysqli_stmt_bind_param($stmt, "i", $group_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $count = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    
    if ($count['admin_count'] <= 1) {
        mysqli_close($conn);
        json_response(false, 'Cannot leave: You are the only admin. Delete the group or assign another admin first');
    }
}

// Remove member
$stmt = mysqli_prepare($conn, "DELETE FROM group_members WHERE group_id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $group_id, $current_user_id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(true, 'Left group successfully');
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
json_response(false, 'Failed to leave group');
?>