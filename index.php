<?php 
// box_movie/admin/index.php
require_once '../common/config.php';
require_once 'common/header.php'; // Will redirect if not logged in

// --- Fetch Dashboard Stats ---
$stats = [
    'total_videos' => 0,
    'total_views' => 0,
    'last_upload_date' => 'N/A'
];

try {
    // Total Videos
    $stmt_videos = $pdo->query("SELECT COUNT(*) AS total FROM videos");
    $stats['total_videos'] = $stmt_videos->fetchColumn();

    // Total Views
    $stmt_views = $pdo->query("SELECT SUM(views) AS total FROM videos");
    $stats['total_views'] = $stmt_views->fetchColumn() ?? 0;

    // Last Upload Date
    $stmt_last = $pdo->query("SELECT upload_date FROM videos ORDER BY upload_date DESC LIMIT 1");
    $last_upload = $stmt_last->fetchColumn();
    if ($last_upload) {
        $stats['last_upload_date'] = date('Y-m-d H:i', strtotime($last_upload));
    }

} catch (PDOException $e) {
    // Basic error handling
    $error_message = "Could not fetch stats: " . $e->getMessage();
}

// Handle messages from redirects (e.g., from upload_video.php)
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
?>

<h1 class="text-4xl font-extrabold mb-8 text-red-500">Dashboard</h1>

<?php if ($message): ?>
    <div class="p-4 mb-6 rounded-lg bg-green-900/50 text-green-300 font-semibold shadow-lg">
        <i class="fas fa-check-circle mr-2"></i> <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<?php if (isset($error_message)): ?>
    <div class="p-4 mb-6 rounded-lg bg-red-900/50 text-red-300 font-semibold shadow-lg">
        <i class="fas fa-exclamation-triangle mr-2"></i> <?php echo htmlspecialchars($error_message); ?>
    </div>
<?php endif; ?>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    
    <!-- Total Videos Card -->
    <div class="bg-gray-800 p-6 rounded-xl shadow-xl border-t-4 border-red-500">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-300">Total Videos</h2>
            <i class="fas fa-video text-3xl text-red-500"></i>
        </div>
        <p class="text-4xl font-bold mt-2"><?php echo $stats['total_videos']; ?></p>
    </div>

    <!-- Total Views Card -->
    <div class="bg-gray-800 p-6 rounded-xl shadow-xl border-t-4 border-red-500">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-300">Total Views</h2>
            <i class="fas fa-eye text-3xl text-red-500"></i>
        </div>
        <p class="text-4xl font-bold mt-2"><?php echo number_format($stats['total_views']); ?></p>
    </div>

    <!-- Last Upload Card -->
    <div class="bg-gray-800 p-6 rounded-xl shadow-xl border-t-4 border-red-500">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-300">Last Upload</h2>
            <i class="fas fa-upload text-3xl text-red-500"></i>
        </div>
        <p class="text-xl font-bold mt-2"><?php echo $stats['last_upload_date']; ?></p>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
    <a href="upload_video.php" class="flex flex-col items-center justify-center p-8 bg-red-600 hover:bg-red-700 rounded-xl shadow-lg transition duration-200 transform hover:scale-[1.02] text-white">
        <i class="fas fa-cloud-upload-alt text-4xl mb-2"></i>
        <span class="text-xl font-semibold">Upload New Video</span>
    </a>
    <a href="manage_videos.php" class="flex flex-col items-center justify-center p-8 bg-gray-700 hover:bg-gray-600 rounded-xl shadow-lg transition duration-200 transform hover:scale-[1.02] text-white">
        <i class="fas fa-tasks text-4xl mb-2"></i>
        <span class="text-xl font-semibold">Manage Videos</span>
    </a>
</div>

<?php 
require_once 'common/footer.php';
?>