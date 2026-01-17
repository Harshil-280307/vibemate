<?php
require_once '../config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);

$email = validate_email($input['email'] ?? '');
$new_password = validate_password($input['new_password'] ?? '');
$confirm_password = $input['confirm_password'] ?? '';

if (!$email) json_response(false, 'Invalid email address');
if (!$new_password) json_response(false, 'Password must be at least 6 characters');
if ($new_password !== $confirm_password) json_response(false, 'Passwords do not match');

$conn = get_db();

// Check if email exists
$stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(false, 'Email not registered');
}
mysqli_stmt_close($stmt);

// Update password
$password_hash = hash_password($new_password);
$stmt = mysqli_prepare($conn, "UPDATE users SET password_hash = ? WHERE email = ?");
mysqli_stmt_bind_param($stmt, "ss", $password_hash, $email);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(true, 'Password reset successfully');
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
json_response(false, 'Failed to reset password');
?>