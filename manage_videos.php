<?php 
// box_movie/admin/manage_videos.php
require_once '../common/config.php';
require_once 'common/header.php'; // Will redirect if not logged in

$message = '';
$message_type = '';

// --- Handle Form Submissions (Edit/Delete) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $video_id = $_POST['video_id'] ?? 0;

    if ($action === 'delete') {
        // --- DELETE Logic ---
        if ($video_id) {
            try {
                // 1. Get file path before deletion
                $stmt = $pdo->prepare("SELECT file_path FROM videos WHERE id = ?");
                $stmt->execute([$video_id]);
                $video = $stmt->fetch();
                
                if ($video) {
                    // 2. Delete DB record
                    $stmt_del = $pdo->prepare("DELETE FROM videos WHERE id = ?");
                    $stmt_del->execute([$video_id]);

                    // 3. Delete physical file (SIMULATION)
                    $file_to_delete = '../' . $video['file_path'];
                    if (file_exists($file_to_delete) && is_writable($file_to_delete)) {
                        // unlink($file_to_delete); // Real action
                        $message = "Video ID {$video_id} deleted successfully (File simulated).";
                    } else {
                        $message = "Video ID {$video_id} record deleted, but file not found or inaccessible at {$file_to_delete}.";
                    }
                    $message_type = 'success';
                } else {
                    $message = "Video not found.";
                    $message_type = 'error';
                }

            } catch (PDOException $e) {
                $message = "Database Error (Delete): " . $e->getMessage();
                $message_type = 'error';
            }
        }
    } elseif ($action === 'edit_save') {
        // --- EDIT Logic ---
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($video_id && !empty($title)) {
            try {
                $stmt = $pdo->prepare("UPDATE videos SET title = ?, description = ? WHERE id = ?");
                $stmt->execute([$title, $description, $video_id]);
                $message = "Video '{$title}' updated successfully!";
                $message_type = 'success';
            } catch (PDOException $e) {
                $message = "Database Error (Edit): " . $e->getMessage();
                $message_type = 'error';
            }
        } else {
            $message = "Title is required for editing.";
            $message_type = 'error';
        }
    }
}

// --- Fetch all videos for display ---
try {
    $stmt = $pdo->query("SELECT id, title, description, thumbnail, upload_date, views FROM videos ORDER BY upload_date DESC");
    $videos = $stmt->fetchAll();
} catch (PDOException $e) {
    $videos = [];
    $message = "Could not fetch videos: " . $e->getMessage();
    $message_type = 'error';
}

// Check for edit mode
$edit_video = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    try {
        $stmt_edit = $pdo->prepare("SELECT id, title, description FROM videos WHERE id = ?");
        $stmt_edit->execute([$_GET['id']]);
        $edit_video = $stmt_edit->fetch();
        if (!$edit_video) {
             redirect('manage_videos.php'); // Video not found, redirect to list
        }
    } catch (PDOException $e) {
        $message = "Error fetching video for edit: " . $e->getMessage();
        $message_type = 'error';
    }
}
?>

<h1 class="text-4xl font-extrabold mb-8 text-red-500">Manage Videos</h1>

<?php if ($message): ?>
    <div class="p-4 mb-6 rounded-lg font-semibold shadow-lg <?php echo $message_type === 'success' ? 'bg-green-900/50 text-green-300' : 'bg-red-900/50 text-red-300'; ?>">
        <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> mr-2"></i> <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<!-- Edit Form Modal/Section -->
<?php if ($edit_video): ?>
<div class="bg-gray-700 p-6 rounded-xl shadow-2xl max-w-3xl mx-auto mb-8 border border-red-500">
    <h2 class="text-3xl font-bold mb-4 text-red-400">Editing: <?php echo htmlspecialchars($edit_video['title']); ?> (ID: <?php echo $edit_video['id']; ?>)</h2>
    <form method="POST" action="manage_videos.php">
        <input type="hidden" name="action" value="edit_save">
        <input type="hidden" name="video_id" value="<?php echo $edit_video['id']; ?>">
        
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-300 mb-2">Video Title</label>
            <input type="text" id="title" name="title" required maxlength="255"
                   class="mt-1 block w-full p-3 border border-gray-600 rounded-md bg-gray-800 text-white focus:ring-red-500 focus:border-red-500"
                   value="<?php echo htmlspecialchars($edit_video['title']); ?>">
        </div>
        
        <div class="mb-6">
            <label for="description" class="block text-sm font-medium text-gray-300 mb-2">Short Description</label>
            <textarea id="description" name="description" required rows="3"
                      class="mt-1 block w-full p-3 border border-gray-600 rounded-md bg-gray-800 text-white focus:ring-red-500 focus:border-red-500"><?php echo htmlspecialchars($edit_video['description']); ?></textarea>
        </div>
        
        <div class="flex justify-end space-x-4">
            <a href="manage_videos.php" class="py-2 px-4 bg-gray-500 hover:bg-gray-600 rounded-md text-white transition duration-200">Cancel</a>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-md transition duration-200">
                <i class="fas fa-save mr-2"></i> Save Changes
            </button>
        </div>
    </form>
</div>
<?php endif; ?>
<!-- End Edit Form -->


<?php if (empty($videos)): ?>
    <div class="text-center p-10 bg-gray-800 rounded-lg shadow-xl">
        <p class="text-gray-400 text-lg">No videos uploaded yet. <a href="upload_video.php" class="text-red-500 hover:text-red-400 font-semibold">Upload one now!</a></p>
    </div>
<?php else: ?>
    <!-- Videos Table -->
    <div class="bg-gray-800 rounded-xl shadow-2xl overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-700">
            <thead class="bg-gray-700">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">#</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Thumbnail</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Title / Views</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Upload Date</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                <?php $i = 1; foreach ($videos as $video): ?>
                <tr class="hover:bg-gray-700 transition duration-150">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-400"><?php echo $i++; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <img src="<?php echo htmlspecialchars($video['thumbnail'] ?? 'https://via.placeholder.com/100x50?text=Thumb'); ?>" 
                             alt="Thumb" class="h-10 w-20 object-cover rounded" 
                             onerror="this.onerror=null;this.src='https://via.placeholder.com/100x50?text=Thumb'">
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-semibold text-white"><?php echo htmlspecialchars($video['title']); ?></div>
                        <div class="text-xs text-gray-400"><i class="fas fa-eye mr-1"></i> <?php echo number_format($video['views']); ?> views</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                        <?php echo date('Y-m-d', strtotime($video['upload_date'])); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                        <a href="manage_videos.php?action=edit&id=<?php echo $video['id']; ?>" 
                           class="text-indigo-400 hover:text-indigo-300 transition duration-150">
                           <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                        
                        <form method="POST" action="manage_videos.php" class="inline-block"
                              onsubmit="return confirm('Are you sure you want to permanently delete the video: <?php echo addslashes($video['title']); ?>? This action cannot be undone.');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="video_id" value="<?php echo $video['id']; ?>">
                            <button type="submit" class="text-red-500 hover:text-red-400 transition duration-150 ml-2">
                                <i class="fas fa-trash-alt mr-1"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php 
require_once 'common/footer.php';
?>