<?php 
// box_movie/watch.php
require_once 'common/config.php';

$video_id = $_GET['id'] ?? 0;

// Fetch video and increment view count
if ($video_id) {
    try {
        // 1. Increment views
        $stmt_update = $pdo->prepare("UPDATE videos SET views = views + 1 WHERE id = ?");
        $stmt_update->execute([$video_id]);

        // 2. Fetch video details
        $stmt_fetch = $pdo->prepare("SELECT title, description, file_path, views FROM videos WHERE id = ?");
        $stmt_fetch->execute([$video_id]);
        $video = $stmt_fetch->fetch();

    } catch (PDOException $e) {
        // Handle error
        $video = false;
    }
} else {
    $video = false;
}

require_once 'common/header.php';
?>

<div class="container mx-auto p-4 mt-16 pb-20 max-w-4xl">
    <?php if (!$video): ?>
        <div class="text-center p-10 bg-gray-800 rounded-lg shadow-xl">
            <h1 class="text-3xl font-bold text-red-500 mb-4">Video Not Found!</h1>
            <p class="text-gray-400">The video you are looking for does not exist or the ID is invalid.</p>
            <a href="index.php" class="mt-6 inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">Go to Homepage</a>
        </div>
    <?php else: ?>
        <div class="bg-gray-800 rounded-xl shadow-2xl p-4">
            
            <!-- Video Player -->
            <div class="relative w-full overflow-hidden rounded-lg mb-4">
                <video id="videoPlayer" 
                       class="w-full rounded-lg" 
                       poster="<?php echo htmlspecialchars($video['thumbnail'] ?? 'https://via.placeholder.com/1280x720?text=Box+Movie+Video'); ?>" 
                       controls 
                       playsinline>
                    <source src="<?php echo htmlspecialchars($video['file_path']); ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
            
            <!-- Custom Video Controls (for 2x speed and skip) -->
            <div class="flex justify-center space-x-4 mb-6 p-2 bg-gray-900 rounded-lg shadow-inner">
                
                <button id="skipBackward" class="p-3 bg-red-600 hover:bg-red-700 rounded-full text-white transition duration-200">
                    <i class="fas fa-backward"></i> <span class="text-sm ml-1 hidden sm:inline">10s</span>
                </button>
                
                <button id="togglePlayPause" class="p-3 bg-red-600 hover:bg-red-700 rounded-full text-white transition duration-200 w-12 h-12 flex items-center justify-center">
                    <i id="playPauseIcon" class="fas fa-pause"></i>
                </button>

                <button id="skipForward" class="p-3 bg-red-600 hover:bg-red-700 rounded-full text-white transition duration-200">
                    <span class="text-sm mr-1 hidden sm:inline">10s</span> <i class="fas fa-forward"></i>
                </button>

                <button id="speedControl" class="p-3 bg-gray-700 hover:bg-gray-600 rounded-full text-white transition duration-200 font-bold text-sm min-w-[50px]">
                    1x
                </button>
            </div>

            <!-- Video Info -->
            <h1 class="text-3xl font-bold mb-2 text-red-500"><?php echo htmlspecialchars($video['title']); ?></h1>
            <p class="text-sm text-gray-400 mb-4">Views: <?php echo number_format($video['views']); ?></p>
            <div class="p-4 bg-gray-900 rounded-lg">
                <h2 class="text-xl font-semibold mb-2">Description</h2>
                <p class="text-gray-300 whitespace-pre-wrap"><?php echo nl2br(htmlspecialchars($video['description'])); ?></p>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    const video = document.getElementById('videoPlayer');
    const speedControl = document.getElementById('speedControl');
    const skipForward = document.getElementById('skipForward');
    const skipBackward = document.getElementById('skipBackward');
    const togglePlayPause = document.getElementById('togglePlayPause');
    const playPauseIcon = document.getElementById('playPauseIcon');

    let currentSpeedIndex = 0;
    const speeds = [1.0, 1.5, 2.0];

    // Function to handle custom Play/Pause button
    togglePlayPause.addEventListener('click', () => {
        if (video.paused || video.ended) {
            video.play();
        } else {
            video.pause();
        }
    });

    // Update button icon on video state change
    video.addEventListener('play', () => {
        playPauseIcon.className = 'fas fa-pause';
    });
    video.addEventListener('pause', () => {
        playPauseIcon.className = 'fas fa-play';
    });
    
    // Initial state check for icon
    if (!video.paused && !video.ended) {
        playPauseIcon.className = 'fas fa-pause';
    } else {
        playPauseIcon.className = 'fas fa-play';
    }


    // Speed Control (1x -> 1.5x -> 2x)
    speedControl.addEventListener('click', () => {
        currentSpeedIndex = (currentSpeedIndex + 1) % speeds.length;
        const newSpeed = speeds[currentSpeedIndex];
        
        video.playbackRate = newSpeed;
        speedControl.textContent = newSpeed + 'x';

        // Add visual feedback
        speedControl.classList.add('ring-2', 'ring-red-500');
        setTimeout(() => {
            speedControl.classList.remove('ring-2', 'ring-red-500');
        }, 300);
    });

    // 10s Forward/Backward Skip
    skipForward.addEventListener('click', () => {
        video.currentTime += 10;
    });

    skipBackward.addEventListener('click', () => {
        video.currentTime -= 10;
    });
</script>

<?php 
require_once 'common/footer.php';
?>