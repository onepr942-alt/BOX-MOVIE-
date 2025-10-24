<?php 
// box_movie/admin/common/header.php
// Note: config.php is included in each admin file before calling header/footer

// Check if admin is logged in (excluding the login page itself)
if (basename($_SERVER['PHP_SELF']) !== 'login.php' && basename($_SERVER['PHP_SELF']) !== 'logout.php' && (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true)) {
    redirect('login.php');
}

// Minimal JS for admin panel UX/security
$admin_js = "
    <script>
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.addEventListener('selectstart', e => e.preventDefault());
        document.addEventListener('dragstart', e => e.preventDefault());
    </script>
";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin - Box Movie</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <?php echo $admin_js; ?>
</head>
<body class="bg-gray-900 text-white min-h-screen">

<!-- Admin Top Navigation Bar -->
<header class="bg-gray-800 shadow-xl p-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <a href="index.php" class="text-2xl font-extrabold text-red-500 flex items-center">
            <i class="fas fa-user-shield mr-2"></i> Admin Panel
        </a>
        
        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
            <nav class="space-x-4">
                <a href="index.php" class="text-gray-300 hover:text-red-500 transition duration-200">Dashboard</a>
                <a href="upload_video.php" class="text-gray-300 hover:text-red-500 transition duration-200">Upload</a>
                <a href="manage_videos.php" class="text-gray-300 hover:text-red-500 transition duration-200">Manage</a>
                <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white font-bold py-1 px-3 rounded-md transition duration-200">Logout</a>
            </nav>
        <?php endif; ?>
    </div>
</header>

<main class="max-w-7xl mx-auto p-4">