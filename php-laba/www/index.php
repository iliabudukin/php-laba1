<?php
echo "<h1>Лабораторная 1: Docker работает!</h1>";

// Информация о PHP
echo "<h2>PHP Info:</h2>";
phpinfo();

// Проверка подключения к MySQL
$host = 'mysql';
$db = 'lab_db';
$user = 'user';
$pass = 'user123';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color:green'>✅ Подключение к MySQL успешно!</p>";
} catch(PDOException $e) {
    echo "<p style='color:red'>❌ Ошибка подключения: " . $e->getMessage() . "</p>";
}
?>