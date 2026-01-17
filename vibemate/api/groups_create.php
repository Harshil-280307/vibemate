<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);
$group_name = sanitize($input['group_name'] ?? '');
$group_type = sanitize($input['group_type'] ?? '');
$current_user_id = get_current_user_id();

if (empty($group_name) || strlen($group_name) > 100) {
    json_response(false, 'Group name must be between 1-100 characters');
}

if (!in_array($group_type, ['public', 'private'])) {
    json_response(false, 'Invalid group type');
}

$conn = get_db();

// Create group
$stmt = mysqli_prepare($conn, "INSERT INTO groups_table (group_name, group_type, created_by) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssi", $group_name, $group_type, $current_user_id);

if (mysqli_stmt_execute($stmt)) {
    $group_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    
    // Add creator as admin member
    $stmt = mysqli_prepare($conn, "INSERT INTO group_members (group_id, user_id, is_admin) VALUES (?, ?, 1)");
    mysqli_stmt_bind_param($stmt, "ii", $group_id, $current_user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    mysqli_close($conn);
    json_response(true, 'Group created successfully', ['group_id' => $group_id]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
json_response(false, 'Failed to create group');
?>