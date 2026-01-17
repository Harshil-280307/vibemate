<?php
require_once '../config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);

$email = validate_email($input['email'] ?? '');
$password = $input['password'] ?? '';

if (!$email) json_response(false, 'Invalid email address');
if (!$password) json_response(false, 'Password is required');

$conn = get_db();

$stmt = mysqli_prepare($conn, "SELECT user_id, username, email, password_hash, is_active FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
mysqli_close($conn);

if (!$user) {
    json_response(false, 'Invalid email or password');
}

if (!$user['is_active']) {
    json_response(false, 'Account is deactivated');
}

if (!verify_password($password, $user['password_hash'])) {
    json_response(false, 'Invalid email or password');
}

// Set session
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['username'] = $user['username'];
$_SESSION['email'] = $user['email'];
regenerate_session();

json_response(true, 'Login successful', [
    'user_id' => $user['user_id'],
    'username' => $user['username'],
    'email' => $user['email']
]);
?>