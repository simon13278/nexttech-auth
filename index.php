<?php
require 'config.php';

// Already logged in? user_page.php sends admins on to their own page
if (!empty($_SESSION['user_id'])) {
    redirect('user_page.php');
}

// Read messages once, then forget them
$error   = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';
$form    = $_SESSION['form'] ?? 'login';
unset($_SESSION['error'], $_SESSION['success'], $_SESSION['form']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NextTech Hub | Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="center">
    <main class="card">
        <img src="assets/logo.png" alt="NextTech Hub" class="logo">

        <?php if ($error): ?><p class="msg error"><?= e($error) ?></p><?php endif; ?>
        <?php if ($success): ?><p class="msg success"><?= e($success) ?></p><?php endif; ?>

        <form action="auth.php" method="post" id="login" <?= $form === 'login' ? '' : 'hidden' ?>>
            <h2>Login</h2>
            <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
            <p>Don't have an account? <a href="#" data-show="register">Register</a></p>
        </form>

        <form action="auth.php" method="post" id="register" <?= $form === 'register' ? '' : 'hidden' ?>>
            <h2>Create account</h2>
            <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
            <input type="text" name="name" placeholder="Full name" maxlength="100" required>
            <input type="email" name="email" placeholder="Email" maxlength="150" required>
            <input type="password" name="password" placeholder="Password (8+ characters)" minlength="8" required>
            <input type="password" name="confirm" placeholder="Confirm password" minlength="8" required>
            <label class="consent">
                <input type="checkbox" name="commercial_consent" value="1" required>
                <span>I agree to receive commercial communications from NEXTECH HUB though all available channels and may opt out at any time.</span>
            </label>
            <button type="submit" name="register">Register</button>
            <p>Are you already have an account? <a href="#" data-show="login">Login</a></p>
        </form>
    </main>
    <script src="script.js"></script>
</body>
</html>
