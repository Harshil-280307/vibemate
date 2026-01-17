<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(false, 'Invalid request method');
}

$query = sanitize($_GET['q'] ?? '');
$mood_filter = sanitize($_GET['mood'] ?? '');
$current_user_id = get_current_user_id();

$conn = get_db();

// Build search query - MOOD FILTER WORKS INDEPENDENTLY
if (!empty($mood_filter)) {
    // Mood filter selected
    if (!empty($query)) {
        // Both mood and name search
        $sql = "
            SELECT user_id, username, gender, current_mood 
            FROM users 
            WHERE user_id != ? 
            AND is_active = 1 
            AND current_mood = ? 
            AND username LIKE ?
            ORDER BY username ASC 
            LIMIT 50
        ";
        $stmt = mysqli_prepare($conn, $sql);
        $search_param = '%' . $query . '%';
        mysqli_stmt_bind_param($stmt, "iss", $current_user_id, $mood_filter, $search_param);
    } else {
        // Only mood filter (NO NAME REQUIRED)
        $sql = "
            SELECT user_id, username, gender, current_mood 
            FROM users 
            WHERE user_id != ? 
            AND is_active = 1 
            AND current_mood = ?
            ORDER BY username ASC 
            LIMIT 50
        ";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "is", $current_user_id, $mood_filter);
    }
} else {
    // No mood filter - search by name only or show all
    if (!empty($query)) {
        $sql = "
            SELECT user_id, username, gender, current_mood 
            FROM users 
            WHERE user_id != ? 
            AND is_active = 1 
            AND username LIKE ?
            ORDER BY username ASC 
            LIMIT 50
        ";
        $stmt = mysqli_prepare($conn, $sql);
        $search_param = '%' . $query . '%';
        mysqli_stmt_bind_param($stmt, "is", $current_user_id, $search_param);
    } else {
        // Show all users (when "All" is selected)
        $sql = "
            SELECT user_id, username, gender, current_mood 
            FROM users 
            WHERE user_id != ? 
            AND is_active = 1 
            ORDER BY username ASC 
            LIMIT 50
        ";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $current_user_id);
    }
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

json_response(true, '', ['users' => $users]);
?>