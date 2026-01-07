<?php
// Database connection TEMPLATE
// Replace values or use environment variables in production

$host = getenv('DB_HOST') ?: 'localhost';
$db   = getenv('DB_NAME') ?: 'your_database_name';
$user = getenv('DB_USER') ?: 'your_db_user';
$pass = getenv('DB_PASS') ?: 'your_db_password';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
} catch (Exception $e) {
    die(json_encode([
        "error" => "Database connection failed",
        "message" => $e->getMessage()
    ]));
}
