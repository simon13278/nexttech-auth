<?php
session_start();

// Default XAMPP settings: user "root" with an empty password
$conn = new mysqli('localhost', 'root', '', 'nexttech_db');
$conn->set_charset('utf8mb4');

// Escape text before showing it in HTML (stops XSS)
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

function check_token() {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        die('Invalid request. Go back, refresh the page and try again.');
    }
}

function redirect($page) {
    header("Location: $page");
    exit;
}

// Protect a page: the visitor must be logged in and have the right role
function require_role($conn, $role) {
    if (empty($_SESSION['user_id'])) {
        redirect('index.php');
    }

    $stmt = $conn->prepare('SELECT id, name, email, role, created_at FROM users WHERE id = ?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) {                       // account was deleted
        session_destroy();
        redirect('index.php');
    }
    if ($user['role'] !== $role) {      // wrong page for this role
        redirect($user['role'] === 'admin' ? 'admin_page.php' : 'user_page.php');
    }
    return $user;
}
