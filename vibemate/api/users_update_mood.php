<?php
require_once '../config.php';
header('Content-Type: application/json');
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);
$mood = $input['mood'] ?? '';

if (!validate_mood($mood)) {
    json_response(false, 'Invalid mood selection');
}

$user_id = get_current_user_id();
$conn = get_db();

$stmt = mysqli_prepare($conn, "UPDATE users SET current_mood = ? WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "si", $mood, $user_id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(true, 'Mood updated successfully');
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
json_response(false, 'Failed to update mood');
?>