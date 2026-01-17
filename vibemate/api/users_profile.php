<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(false, 'Invalid request method');
}

$user_id = get_current_user_id();
$conn = get_db();

$stmt = mysqli_prepare($conn, "SELECT user_id, username, email, gender, date_of_birth, current_mood, created_at FROM users WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
mysqli_close($conn);

if ($user) {
    json_response(true, '', ['user' => $user]);
}

json_response(false, 'User not found');
?>