<?php
// db.php - Database connection using PDO

$host = 'sdb-86.hosting.stackcp.net';          // Your database host
$db   = 'sih2025-353130306d15'; // Your database name
$user = 'sih2025';       // Your database username
$pass = 'pm3h5fqxux';   // Your database password
$charset = 'utf8mb4';         // Charset

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Use native prepared statements
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Handle connection error (you can log this error instead of displaying)
    die('Database connection failed: ' . $e->getMessage());
}
