<?php
$host = 'localhost';
$dbname = 'attendance_db';
$dbuser = 'root';
$dbpass = ''; // Palitan kung may MySQL password ang setup mo.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Check config.php and make sure MySQL is running. Error: ' . htmlspecialchars($e->getMessage()));
}
