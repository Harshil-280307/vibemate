<?php
require_once '../config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);

$username = validate_username($input['username'] ?? '');
$email = validate_email($input['email'] ?? '');
$password = validate_password($input['password'] ?? '');
$confirm_password = $input['confirm_password'] ?? '';
$gender = validate_gender($input['gender'] ?? '');
$dob = validate_dob($input['date_of_birth'] ?? '');

// Validation
if (!$username) json_response(false, 'Invalid username (3-50 alphanumeric/underscore characters)');
if (!$email) json_response(false, 'Invalid email address');
if (!$password) json_response(false, 'Password must be at least 6 characters');
if ($password !== $confirm_password) json_response(false, 'Passwords do not match');
if (!$gender) json_response(false, 'Invalid gender selection');
if (!$dob) json_response(false, 'You must be 18 years or older to use VibeMate');

$conn = get_db();

// Check if username exists
$stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
if (mysqli_stmt_get_result($stmt)->num_rows > 0) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(false, 'Username already taken');
}
mysqli_stmt_close($stmt);

// Check if email exists
$stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
if (mysqli_stmt_get_result($stmt)->num_rows > 0) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(false, 'Email already registered');
}
mysqli_stmt_close($stmt);

// Hash password and insert user
$password_hash = hash_password($password);
$stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password_hash, gender, date_of_birth, current_mood) VALUES (?, ?, ?, ?, ?, 'Normal')");
mysqli_stmt_bind_param($stmt, "sssss", $username, $email, $password_hash, $gender, $dob);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    json_response(true, 'Account created successfully');
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
json_response(false, 'Failed to create account');
?>