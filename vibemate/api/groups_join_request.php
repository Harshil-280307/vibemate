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

// Check if group exists and get type
$stmt = mysqli_prepare($conn, "SELECT group_type FROM groups_table WHERE group_id = ?");
mysqli_stmt_bind_param($stmt, "i", $group_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$group = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$group) {
    mysqli_close($conn);
    json_response(false, 'Group not found');
}

// Check if already a member
$stmt = mysqli_prepare($conn, "SELECT member_id FROM group_members WHERE group_id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $group_id, $current_user_id);
mysqli_stmt_execute($stmt);
if (mysqli_stmt_get_result($stmt)->num_rows > 0) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(false, 'Already a member of this group');
}
mysqli_stmt_close($stmt);

// If public group, add directly
if ($group['group_type'] === 'public') {
    $stmt = mysqli_prepare($conn, "INSERT INTO group_members (group_id, user_id, is_admin) VALUES (?, ?, 0)");
    mysqli_stmt_bind_param($stmt, "ii", $group_id, $current_user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        json_response(true, 'Joined group successfully');
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(false, 'Failed to join group');
}

// If private group, create join request
$stmt = mysqli_prepare($conn, "SELECT request_id, status FROM group_join_requests WHERE group_id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $group_id, $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$existing = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($existing) {
    if ($existing['status'] === 'pending') {
        mysqli_close($conn);
        json_response(false, 'Join request already sent');
    }
    if ($existing['status'] === 'rejected') {
        mysqli_close($conn);
        json_response(false, 'Your join request was rejected');
    }
}

$stmt = mysqli_prepare($conn, "INSERT INTO group_join_requests (group_id, user_id, status) VALUES (?, ?, 'pending')");
mysqli_stmt_bind_param($stmt, "ii", $group_id, $current_user_id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(true, 'Join request sent');
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
json_response(false, 'Failed to send join request');
?>