<?php session_start(); ?>


<!DOCTYPE html>
<html lang="uk">
<head><meta charset="UTF-8"><title>Лабораторна №6</title></head>
<body>
<h1>Лабораторна робота №6</h1>
<?php if (isset($_SESSION['username'])): ?>
    <p><a href="welcome.php">Welcome</a> | <a href="logout.php">Вийти</a></p>
<?php else: ?>
    <p><a href="register.php">Реєстрація</a> | <a href="login.php">Вхід</a></p>
<?php endif; ?>
</body>
</html>
