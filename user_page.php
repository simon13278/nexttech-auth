<?php
require 'config.php';
$user = require_role($conn, 'user');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NextTech Hub | My Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="center">
    <main class="card">
        <img src="assets/logo.png" alt="NextTech Hub" class="logo">
        <h2>Welcome, <?= e($user['name']) ?></h2>
        <p>Email: <?= e($user['email']) ?></p>
        <p>Member since: <?= date('d M Y', strtotime($user['created_at'])) ?></p>
        <form action="logout.php" method="post">
            <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
            <button type="submit">Logout</button>
        </form>
    </main>
</body>
</html>
