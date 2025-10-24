<?php
// box_movie/install.php

// --- DB Connection Details ---
$host = '127.0.0.1';
$user = 'root';
$pass = 'root';
$db_name = 'box_movie';

// Create a new PDO instance for initial connection (without DB name)
try {
    $pdo_conn = new PDO("mysql:host=$host", $user, $pass);
    $pdo_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>Box Movie Setup Wizard</h1>";

    // 1. Create Database (if not exists)
    $pdo_conn->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    echo "<p>✅ Database <strong>`$db_name`</strong> created or already exists.</p>";

    // Re-establish connection with the specific database
    $pdo_conn->exec("USE `$db_name`;");

    // 2. Create Tables
    
    // admin table
    $pdo_conn->exec("
        CREATE TABLE IF NOT EXISTS `admin` (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "<p>✅ Table <strong>`admin`</strong> created or already exists.</p>";

    // videos table
    $pdo_conn->exec("
        CREATE TABLE IF NOT EXISTS `videos` (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            file_path VARCHAR(255) NOT NULL,
            thumbnail VARCHAR(255),
            views INT DEFAULT 0,
            upload_date DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "<p>✅ Table <strong>`videos`</strong> created or already exists.</p>";

    // 3. Insert Default Admin User
    $admin_username = 'admin';
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);

    // Check if admin user already exists
    $stmt = $pdo_conn->prepare("SELECT id FROM `admin` WHERE username = ?");
    $stmt->execute([$admin_username]);
    
    if ($stmt->rowCount() == 0) {
        $stmt = $pdo_conn->prepare("INSERT INTO `admin` (username, password) VALUES (?, ?)");
        $stmt->execute([$admin_username, $admin_password]);
        echo "<p>✅ Default Admin User created. Username: <strong>admin</strong>, Password: <strong>admin123</strong></p>";
    } else {
        echo "<p>✅ Default Admin User already exists.</p>";
    }

    echo "<hr><p>🎉 Setup complete! Redirecting to Admin Login...</p>";
    
    // Redirect to admin login page after a short delay
    echo '<meta http-equiv="refresh" content="3;url=admin/login.php">';

} catch (PDOException $e) {
    die("❌ DB Setup failed: " . $e->getMessage());
}

?>