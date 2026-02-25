<?php
// Database Configuration
$host = 'localhost';
$dbname = 'hci_final'; // Make sure this perfectly matches your phpMyAdmin database name
$username = 'root'; // Default username for XAMPP/WAMP
$password = ''; // Default password for XAMPP is usually empty

// Set up the Data Source Name (DSN)
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

// Configure PDO Options for maximum security and stability
$options = [
    // Forces PDO to throw exceptions on errors (Crucial for your Rollback setup to work!)
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // Automatically fetches data as an associative array (e.g., $row['first_name'])
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // Disables emulated prepared statements, forcing the actual MySQL server to do it (Protects against SQL Injection)
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Attempt to connect to the database
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // If connection fails, stop everything and show a clean error message
    // Note: In a live production environment, you wouldn't print the raw error message to the screen for security reasons.
    die("Database connection failed. Please check your database settings. Error: " . $e->getMessage());
}
?> 