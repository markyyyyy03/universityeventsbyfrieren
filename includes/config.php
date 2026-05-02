<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('APP_NAME', 'University Events');
define('BASE_URL', '/university-events');
define('UPLOAD_DIR', __DIR__ . '/../uploads/gallery');
define('UPLOAD_URL', BASE_URL . '/uploads/gallery');

$host = 'localhost';
$database = 'university_events';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$database};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Please check includes/config.php and import the SQL schema.');
}

