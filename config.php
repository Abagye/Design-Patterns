<?php
// config.php

$host = 'localhost';      // Host (usually localhost)
$dbname = 'login_system'; // Your database name
$user = 'root';           // Your DB username (adjust if using different user)
$pass = '';               // Your DB password (set accordingly)

try {
    // Create a PDO database connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    
    // Set error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // If connection fails, show error
    die("Database connection failed: " . $e->getMessage());
}
?>
