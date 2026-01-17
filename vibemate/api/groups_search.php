<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(false, 'Invalid request method');
}

$query = sanitize($_GET['q'] ?? '');
$current_user_id = get_current_user_id();

if (strlen($query) < 2) {
    json_response(false, 'Search query must be at least 2 characters');
}

$conn = get_db();

$search_pattern = "%{$query}%";
$stmt = mysqli_prepare($conn, "
    SELECT 
        g.group_id,
        g.group_name,
        g.group_type,
        (SELECT COUNT(*) FROM group_members WHERE group_id = g.group_id) AS member_count,
        CASE 
            WHEN gm.member_id IS NOT NULL THEN 1
            ELSE 0
        END AS is_member
    FROM groups_table g
    LEFT JOIN group_members gm ON g.group_id = gm.group_id AND gm.user_id = ?
    WHERE g.group_name LIKE ?
    ORDER BY g.created_at DESC
    LIMIT 50
");
mysqli_stmt_bind_param($stmt, "is", $current_user_id, $search_pattern);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$groups = [];
while ($row = mysqli_fetch_assoc($result)) {
    $groups[] = $row;
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

json_response(true, '', ['groups' => $groups]);
?>