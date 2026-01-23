<?php
// Database configuration
$host = 'localhost';
$dbname = 'relog database';
$username = 'root';
$password = 'YES';

try {
    // Create a new PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // Set error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Success message for debugging (optional, remove in production)
    // echo "Database connected successfully.";
} catch (PDOException $e) {
    // Handle connection errors
    die("Database connection failed: " . $e->getMessage());
}
?>