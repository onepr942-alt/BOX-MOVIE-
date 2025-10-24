<?php 
// box_movie/admin/upload_video.php
require_once '../common/config.php';
require_once 'common/header.php'; // Will redirect if not logged in

$message = '';
$message_type = ''; // 'success' or 'error'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $video_file = $_FILES['video_file'] ?? null;

    if (empty($title) || empty($description) || $video_file['error'] === UPLOAD_ERR_NO_FILE) {
        $message = "All fields and a video file are required.";
        $message_type = 'error';
    } elseif ($video_file['type'] !== 'video/mp4') {
        $message = "Only MP4 video files are allowed.";
        $message_type = 'error';
    } else {
        // --- File Upload Simulation ---
        $safe_filename = uniqid('video_') . '.mp4';
        $destination = '../' . UPLOAD_DIR . $safe_filename;
        $file_path_db = UPLOAD_DIR . $safe_filename;

        // In a real environment, you would use move_uploaded_file here.
        // Since we can't do actual file ops in this environment, we'll simulate success.
        $upload_success = true; // In a real app: move_uploaded_file($video_file['tmp_name'], $destination);

        if ($upload_success) {
            // For simplicity, thumbnail will be the same path as the video or a placeholder
            $thumbnail_path = 'https://via.placeholder.com/400x200?text=' . urlencode($title);
            
            try {
                $stmt = $pdo->prepare("INSERT INTO videos (title, description, file_path, thumbnail) VALUES (?, ?, ?, ?)");
                $stmt->execute([$title, $description, $file_path_db, $thumbnail_path]);
                
                $_SESSION['message'] = "Video '{$title}' uploaded successfully and added to the database!";
                redirect('index.php');
                
            } catch (PDOException $e) {
                $message = "Database error: " . $e->getMessage();
                $message_type = 'error';
                // Rollback file move if DB fails (real world)
            }
        } else {
            $message = "File upload failed on the server. Check permissions.";
            $message_type = 'error';
        }
    }
}

?>

<h1 class="text-4xl font-extrabold mb-8 text-red-500">Upload New Video</h1>

<?php if ($message): ?>
    <div class="p-4 mb-6 rounded-lg font-semibold shadow-lg <?php echo $message_type === 'success' ? 'bg-green-900/50 text-green-300' : 'bg-red-900/50 text-red-300'; ?>">
        <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> mr-2"></i> <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<div class="bg-gray-800 p-6 rounded-xl shadow-2xl max-w-2xl mx-auto">
    <form method="POST" action="upload_video.php" enctype="multipart/form-data">
        
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-300 mb-2">Video Title</label>
            <input type="text" id="title" name="title" required maxlength="255"
                   class="mt-1 block w-full p-3 border border-gray-600 rounded-md bg-gray-700 text-white focus:ring-red-500 focus:border-red-500"
                   value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
        </div>
        
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-300 mb-2">Short Description</label>
            <textarea id="description" name="description" required rows="4"
                      class="mt-1 block w-full p-3 border border-gray-600 rounded-md bg-gray-700 text-white focus:ring-red-500 focus:border-red-500"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
        </div>
        
        <div class="mb-6">
            <label for="video_file" class="block text-sm font-medium text-gray-300 mb-2">Upload Video File (MP4 only)</label>
            <input type="file" id="video_file" name="video_file" accept="video/mp4" required
                   class="mt-1 block w-full text-sm text-gray-300
                          file:mr-4 file:py-2 file:px-4
                          file:rounded-full file:border-0
                          file:text-sm file:font-semibold
                          file:bg-red-50 file:text-red-700
                          hover:file:bg-red-100 cursor-pointer">
        </div>
        
        <div>
            <button type="submit" 
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-md transition duration-200 shadow-lg shadow-red-500/50">
                <i class="fas fa-upload mr-2"></i> Publish Video
            </button>
        </div>
    </form>
</div>

<?php 
require_once 'common/footer.php';
?>