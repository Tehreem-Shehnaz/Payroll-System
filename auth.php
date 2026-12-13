<?php
require_once __DIR__ . '/db.php';

session_start();

function current_user() {
    if (empty($_SESSION['user_id'])) return null;
    $db = get_db();
    $stmt = $db->prepare('SELECT id, name, email FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    return $user ?: null;
}

function require_login() {
    $user = current_user();
    if (!$user) {
        header('Location: login.php');
        exit;
    }
    return $user;
}

function redirect_if_logged_in($to = 'dashboard.php') {
    if (current_user()) {
        header('Location: ' . $to);
        exit;
    }
}

function find_user_by_email($email) {
    $db = get_db();
    $stmt = $db->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([strtolower(trim($email))]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function create_user($name, $email, $password) {
    $db = get_db();
    $stmt = $db->prepare('INSERT INTO users (name, email, password_hash, created_at) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, strtolower(trim($email)), password_hash($password, PASSWORD_DEFAULT), date('c')]);
    return (int) $db->lastInsertId();
}

function log_in_as($userId) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
}

function log_out() {
    $_SESSION = [];
    session_destroy();
}
