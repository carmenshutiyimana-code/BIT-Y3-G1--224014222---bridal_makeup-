<?php
$host = '127.0.0.1';
$port = '3306';
$database = 'bridal_makeup_booking';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $database . ';charset=utf8mb4',
        $username,
        $password,
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        )
    );
    return $pdo;
} catch (PDOException $exception) {
    http_response_code(500);
    exit('Database connection failed. Import database/schema.sql and update config/database.php.');
}
