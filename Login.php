<?php 
// box_movie/login.php
header('Refresh: 3; URL=index.php'); // Redirect after 3 seconds
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - Box Movie</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>/* Custom style for font if needed */</style>
</head>
<body class="bg-gray-900 text-white flex items-center justify-center min-h-screen">
    <div class="text-center p-8 bg-gray-800 rounded-lg shadow-xl">
        <h1 class="text-4xl font-bold text-red-500 mb-4">🎬 box movie</h1>
        <p class="text-xl mb-6">Welcome to Box Movie – No login required, just watch your favorite shows!</p>
        <p class="text-gray-400">You will be redirected to the homepage shortly...</p>
        <div class="mt-6 w-8 h-8 border-4 border-t-4 border-red-500 border-opacity-50 border-t-red-500 rounded-full animate-spin mx-auto"></div>
    </div>
</body>
</html>