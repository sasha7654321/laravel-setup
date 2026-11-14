<?php
session_start();
require 'config.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = :u');
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if ($user && hash_equals($user['password'], md5($password))) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: welcome.php');
        exit;
    }
    $message = 'Невірне ім\'я користувача або пароль.';
}
?>

<!DOCTYPE html>
<html lang="uk">
<head><meta charset="UTF-8"><title>Вхід</title></head>
<body>
<h2>Вхід</h2>
<?php if ($message) echo '<p>' . htmlspecialchars($message) . '</p>'; ?>
<form method="POST">
    <p><input type="text" name="username" placeholder="Ім'я користувача" required></p>
    <p><input type="password" name="password" placeholder="Пароль" required></p>
    <button type="submit">Увійти</button>
</form>
<p><a href="register.php">Немає акаунта? Зареєструватись</a></p>
</body>
</html>
