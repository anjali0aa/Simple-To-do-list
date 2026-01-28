<?php
$host = 'localhost';
$port = 3306;        // Your custom MySQL port
$db   = 'todo_saas';
$user = 'root';
$pass = '';          // empty password for root in XAMPP
$charset = 'utf8mb4';

// Include port in DSN
$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
