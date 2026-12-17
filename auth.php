<?php
// Receives the login and register forms
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
check_token();

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// ---------- REGISTER ----------
if (isset($_POST['register'])) {
    $name = trim($_POST['name'] ?? '');
    $_SESSION['form'] = 'register';

    if ($name === '' || strlen($name) > 100 || strlen($email) > 150
        || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Please enter a valid name and email.';
    } elseif (strlen($password) < 8) {
        $_SESSION['error'] = 'Password must be at least 8 characters.';
    } elseif ($password !== ($_POST['confirm'] ?? '')) {
        $_SESSION['error'] = 'Passwords do not match.';
    } elseif (!isset($_POST['commercial_consent']) || $_POST['commercial_consent'] !== '1') {
        $_SESSION['error'] = 'Please agree to receive commercial communications.';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            $_SESSION['error'] = 'That email is already registered.';
        } else {
            // Never store the real password, only its hash.
            // Role is not taken from the form, so nobody can sign up as admin.
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $name, $email, $hash);
            $stmt->execute();

            $_SESSION['success'] = 'Account created. You can now log in.';
            $_SESSION['form'] = 'login';
        }
    }
    redirect('index.php');
}

// ---------- LOGIN ----------
if (isset($_POST['login'])) {
    $stmt = $conn->prepare('SELECT id, password, role FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);    // new session ID after login
        $_SESSION['user_id'] = $user['id'];
        redirect($user['role'] === 'admin' ? 'admin_page.php' : 'user_page.php');
    }

    $_SESSION['error'] = 'Wrong email or password.';
    $_SESSION['form'] = 'login';
}
redirect('index.php');
