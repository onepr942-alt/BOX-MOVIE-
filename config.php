<?php
// box_movie/common/config.php

// Start session for admin panel
session_start();

// --- DB Connection Details ---
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'box_movie');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // In a production environment, you would log this error and show a generic message.
    die("Database Connection Failed: " . $e->getMessage());
}

// Function for secure redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Placeholder path for video storage
define('UPLOAD_DIR', 'uploads/');

// Base URL for simplicity (optional, but good practice)
// define('BASE_URL', 'http://localhost/box_movie/');

?>