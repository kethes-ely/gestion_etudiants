<?php
require_once 'config.php';

function db_connect() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function password_hash_custom($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function generate_matricule() {
    return 'ET' . date('Y') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
}
?>
