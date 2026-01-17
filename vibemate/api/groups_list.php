<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(false, 'Invalid request method');
}

$current_user_id = get_current_user_id();
$conn = get_db();

// Get user's groups
$stmt = mysqli_prepare($conn, "
    SELECT 
        g.group_id,
        g.group_name,
        g.group_type,
        gm.is_admin,
        (SELECT COUNT(*) FROM group_members WHERE group_id = g.group_id) AS member_count
    FROM groups_table g
    INNER JOIN group_members gm ON g.group_id = gm.group_id
    WHERE gm.user_id = ?
    ORDER BY g.created_at DESC
");
mysqli_stmt_bind_param($stmt, "i", $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$my_groups = [];
while ($row = mysqli_fetch_assoc($result)) {
    $my_groups[] = $row;
}
mysqli_stmt_close($stmt);

// Get public groups user is not in
$stmt = mysqli_prepare($conn, "
    SELECT 
        g.group_id,
        g.group_name,
        g.group_type,
        (SELECT COUNT(*) FROM group_members WHERE group_id = g.group_id) AS member_count
    FROM groups_table g
    WHERE g.group_type = 'public'
    AND g.group_id NOT IN (
        SELECT group_id FROM group_members WHERE user_id = ?
    )
    ORDER BY g.created_at DESC
    LIMIT 20
");
mysqli_stmt_bind_param($stmt, "i", $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$public_groups = [];
while ($row = mysqli_fetch_assoc($result)) {
    $public_groups[] = $row;
}
mysqli_stmt_close($stmt);

// Get pending join requests for user's admin groups
$stmt = mysqli_prepare($conn, "
    SELECT 
        gjr.request_id,
        gjr.group_id,
        gjr.user_id,
        gjr.created_at,
        u.username,
        u.gender,
        u.current_mood,
        g.group_name
    FROM group_join_requests gjr
    INNER JOIN users u ON gjr.user_id = u.user_id
    INNER JOIN groups_table g ON gjr.group_id = g.group_id
    INNER JOIN group_members gm ON g.group_id = gm.group_id
    WHERE gm.user_id = ? AND gm.is_admin = 1 AND gjr.status = 'pending'
    ORDER BY gjr.created_at DESC
");
mysqli_stmt_bind_param($stmt, "i", $current_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$join_requests = [];
while ($row = mysqli_fetch_assoc($result)) {
    $join_requests[] = $row;
}
mysqli_stmt_close($stmt);
mysqli_close($conn);

json_response(true, '', [
    'my_groups' => $my_groups,
    'public_groups' => $public_groups,
    'join_requests' => $join_requests
]);
?>