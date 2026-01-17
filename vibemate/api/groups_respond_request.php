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

if (!$request_id || !in_array($action, ['approve', 'reject'])) {
    json_response(false, 'Invalid input');
}

$conn = get_db();

// Get request and verify admin status
$stmt = mysqli_prepare($conn, "
    SELECT gjr.group_id, gjr.user_id
    FROM group_join_requests gjr
    INNER JOIN group_members gm ON gjr.group_id = gm.group_id
    WHERE gjr.request_id = ? AND gjr.status = 'pending' AND gm.user_id = ? AND gm.is_admin = 1
");
mysqli_stmt_bind_param($stmt, "ii", $request_id, $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$request = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$request) {
    mysqli_close($conn);
    json_response(false, 'Request not found or you are not an admin');
}

$new_status = $action === 'approve' ? 'approved' : 'rejected';

// Update request status
$stmt = mysqli_prepare($conn, "UPDATE group_join_requests SET status = ?, responded_at = NOW() WHERE request_id = ?");
mysqli_stmt_bind_param($stmt, "si", $new_status, $request_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// If approved, add to group
if ($action === 'approve') {
    $stmt = mysqli_prepare($conn, "INSERT INTO group_members (group_id, user_id, is_admin) VALUES (?, ?, 0)");
    mysqli_stmt_bind_param($stmt, "ii", $request['group_id'], $request['user_id']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
json_response(true, $action === 'approve' ? 'Request approved' : 'Request rejected');
?>