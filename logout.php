<?php 
// box_movie/admin/logout.php
// Requires the common config file to start/manage the session and access the redirect function.
require_once '../common/config.php';

// 1. Clear all session variables
$_SESSION = [];

// 2. Destroy the session cookie by setting its expiration time to the past.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Destroy the session data on the server
session_destroy();

// 4. Redirect the user back to the admin login page
redirect('login.php');
?>