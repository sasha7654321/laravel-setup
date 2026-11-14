<?php
$host = getenv('DB_HOST') ?: 'postgres';
$port = getenv('DB_PORT') ?: '5432';
$name = 'users_db'; 
$user = getenv('DB_USERNAME') ?: 'laravel-getting-started-user';
$pass = getenv('DB_PASSWORD') ?: 'laravel-getting-started-password';

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$name", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Помилка підключення: " . htmlspecialchars($e->getMessage()));
}