<?php
$host = 'localhost';
$dbname = 'developer_portfolio';
$username = 'root';
$password = ''; // Default XAMPP MySQL password is often blank. Update if yours is different.
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, $options);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Check includes/db.php and import database.sql. Details: ' . htmlspecialchars($e->getMessage()));
}
