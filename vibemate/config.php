<?php
session_start();

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'vibemate');

// Application Constants
define('MIN_USERNAME_LENGTH', 3);
define('MAX_USERNAME_LENGTH', 50);
define('MIN_AGE', 18);
define('MAX_MESSAGE_LENGTH', 5000);

// Valid Moods
$VALID_MOODS = ['Normal', 'Happy', 'Sad', 'Stressed', 'Lonely'];

// Database Connection
function get_db() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$conn) {
        http_response_code(500);
        die(json_encode(['success' => false, 'message' => 'Database connection failed']));
    }
    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}

// Session Management
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['email']);
}

function require_login() {
    if (!is_logged_in()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Authentication required']);
        exit;
    }
}

function get_current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function regenerate_session() {
    session_regenerate_id(true);
}

// Security Functions
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function validate_username($username) {
    $username = sanitize($username);
    if (strlen($username) < MIN_USERNAME_LENGTH || strlen($username) > MAX_USERNAME_LENGTH) return false;
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) return false;
    return $username;
}

function validate_email($email) {
    $email = sanitize($email);
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : false;
}

function validate_password($password) {
    return strlen($password) >= 6 ? $password : false;
}

function validate_gender($gender) {
    $valid_genders = ['male', 'female', 'other'];
    return in_array(strtolower($gender), $valid_genders) ? strtolower($gender) : false;
}

function validate_dob($dob) {
    $date = DateTime::createFromFormat('Y-m-d', $dob);
    if (!$date || $date->format('Y-m-d') !== $dob) return false;
    
    $today = new DateTime();
    $age = $today->diff($date)->y;
    
    if ($age < MIN_AGE) return false;
    
    return $dob;
}

function validate_message($msg) {
    $msg = trim($msg);
    if (empty($msg) || strlen($msg) > MAX_MESSAGE_LENGTH) return false;
    return $msg;
}

function validate_mood($mood) {
    global $VALID_MOODS;
    return in_array($mood, $VALID_MOODS);
}

function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

function json_response($success, $message = '', $data = []) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// CSRF Protection
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>