<?php
require 'config.php';
$admin = require_role($conn, 'admin');

// Delete a user (admins cannot be deleted here)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $id = (int) ($_POST['delete_id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'user'");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    redirect('admin_page.php');
}

$users = $conn->query('SELECT id, name, email, role, created_at FROM users ORDER BY id DESC')
              ->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NextTech Hub | Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card wide">
        <header>
            <div>
                <h2>Admin Dashboard</h2>
                <p>Welcome, <?= e($admin['name']) ?>. Total accounts: <?= count($users) ?></p>
            </div>
            <form action="logout.php" method="post">
                <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
                <button type="submit">Logout</button>
            </form>
        </header>

        <div class="table-wrap">
            <table>
                <tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Action</th></tr>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= e($u['name']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e($u['role']) ?></td>
                    <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <?php if ($u['role'] === 'user'): ?>
                        <form method="post" onsubmit="return confirm('Delete this user?')">
                            <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
                            <input type="hidden" name="delete_id" value="<?= (int) $u['id'] ?>">
                            <button type="submit" class="danger">Delete</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </main>
</body>
</html>
