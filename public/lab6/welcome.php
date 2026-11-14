<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="uk">
<head><meta charset="UTF-8"><title>Welcome</title></head>
<body>
<h2>Вітаємо, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
<p>Ця сторінка доступна тільки після входу.</p>
<p><a href="logout.php">Вийти</a></p>
</body>
</html>
