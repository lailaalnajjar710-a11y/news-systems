<?php
// includes/db.php
$host = 'localhost';
$db   = 'news_system';
$user = 'root';
$pass = ''; // عدّل بيانات الاتصال هنا إذا لزم
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Exception $e) {
    exit('فشل الاتصال بقاعدة البيانات: ' . $e->getMessage());
}
