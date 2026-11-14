<?php
require 'config.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $message = 'Заповніть усі поля.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Некоректний email.';
    } else {
        $hash = md5($password);

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, email, password) VALUES (:u, :e, :p)'
            );
            $stmt->execute([':u' => $username, ':e' => $email, ':p' => $hash]);
            $message = 'Реєстрація успішна! <a href="login.php">Увійти</a>';
        } catch (PDOException $e) {
            $message = ($e->getCode() === '23505')
                ? 'Таке ім\'я користувача або email вже існує.'
                : 'Помилка: ' . htmlspecialchars($e->getMessage());
        }
    }
}
?>


<!DOCTYPE html>
<html lang="uk">
<head><meta charset="UTF-8"><title>Реєстрація</title></head>
<body>
<h2>Реєстрація</h2>
<?php if ($message) echo "<p>$message</p>"; ?>
<form method="POST">
    <p><input type="text" name="username" placeholder="Ім'я користувача" maxlength="50" required></p>
    <p><input type="email" name="email" placeholder="Email" maxlength="100" required></p>
    <p><input type="password" name="password" placeholder="Пароль" required></p>
    <button type="submit">Зареєструватись</button>
</form>
<p><a href="login.php">Вже є акаунт? Увійти</a></p>
</body>
</html>
