<?php
/**
 * Test Database Connection
 * Run this file to test if MySQL is running and accessible
 */

echo "Testing MySQL Connection...\n\n";

$config = require __DIR__ . '/config/db.php';

$host = 'localhost';
$port = 3306;
$username = $config['username'] ?? 'root';
$password = $config['password'] ?? '';

// Extract host and port from DSN
if (preg_match('/host=([^;]+)/', $config['dsn'], $matches)) {
    $hostParts = explode(':', $matches[1]);
    $host = $hostParts[0];
    $port = isset($hostParts[1]) ? $hostParts[1] : 3306;
}

echo "Attempting to connect to MySQL...\n";
echo "Host: $host\n";
echo "Port: $port\n";
echo "Username: $username\n\n";

try {
    $dsn = "mysql:host=$host;port=$port";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ Connection successful!\n";
    echo "MySQL is running and accessible.\n\n";
    
    // Check if database exists
    $dbName = 'bestway_facade';
    $stmt = $pdo->query("SHOW DATABASES LIKE '$dbName'");
    if ($stmt->rowCount() > 0) {
        echo "✓ Database '$dbName' exists.\n";
    } else {
        echo "✗ Database '$dbName' does NOT exist.\n";
        echo "\nTo create it, run this SQL in phpMyAdmin:\n";
        echo "CREATE DATABASE bestway_facade CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\n";
    }
    
} catch (PDOException $e) {
    echo "✗ Connection failed!\n";
    echo "Error: " . $e->getMessage() . "\n\n";
    echo "Possible solutions:\n";
    echo "1. Make sure XAMPP MySQL is running\n";
    echo "2. Check XAMPP Control Panel - MySQL should show 'Running'\n";
    echo "3. If using XAMPP, start MySQL from XAMPP Control Panel\n";
    echo "4. Check if MySQL port 3306 is correct\n";
}

