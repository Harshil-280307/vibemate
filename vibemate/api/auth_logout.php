<?php
require_once '../config.php';
header('Content-Type: application/json');

session_unset();
session_destroy();

json_response(true, 'Logged out successfully');
?>