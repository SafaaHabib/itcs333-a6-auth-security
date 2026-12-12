<?php
declare(strict_types=1);

session_start();

if (!isset($_SESSION['user_id']) || (int) $_SESSION['user_id'] <= 0) {
    header('Location: login.php', true, 302);
    exit;
}

require_once __DIR__ . '/../src/users.php';

$userId = (int) $_SESSION['user_id'];

$stmt = users_pdo()->prepare(
    'SELECT username FROM users WHERE id = ?'
);
$stmt->execute([$userId]);

$user = $stmt->fetch();

if (!$user) {
    $_SESSION = [];
    session_destroy();

    header('Location: login.php', true, 302);
    exit;
}

$username = $user['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>

    <p>
        Welcome,
        <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>!
    </p>

    <p><a href="logout.php">Logout</a></p>
</body>
</html>
