<?php 
// box_movie/admin/login.php
require_once '../common/config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $message = "Please enter both username and password.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT password FROM admin WHERE username = ?");
            $stmt->execute([$username]);
            $admin_user = $stmt->fetch();

            if ($admin_user && password_verify($password, $admin_user['password'])) {
                // Login successful
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['username'] = $username;
                redirect('index.php');
            } else {
                $message = "Invalid Credentials.";
            }
        } catch (PDOException $e) {
            $message = "Login error: " . $e->getMessage();
        }
    }
}

// Since header.php handles auth, we only need to include it here for the HTML structure
require_once 'common/header.php';
?>

<div class="flex items-center justify-center min-h-[calc(100vh-100px)]">
    <div class="w-full max-w-md bg-gray-800 p-8 rounded-lg shadow-2xl">
        <h2 class="text-3xl font-bold text-center mb-6 text-red-500">Admin Login</h2>

        <?php if ($message): ?>
            <p class="p-3 mb-4 rounded-lg text-center <?php echo strpos($message, 'Invalid') !== false ? 'bg-red-900 text-red-300' : 'bg-green-900 text-green-300'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-4">
                <label for="username" class="block text-sm font-medium text-gray-300">Username</label>
                <input type="text" id="username" name="username" required
                       class="mt-1 block w-full p-3 border border-gray-600 rounded-md bg-gray-700 text-white focus:ring-red-500 focus:border-red-500"
                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
            </div>
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                <input type="password" id="password" name="password" required
                       class="mt-1 block w-full p-3 border border-gray-600 rounded-md bg-gray-700 text-white focus:ring-red-500 focus:border-red-500">
            </div>
            <div>
                <button type="submit" 
                        class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-md transition duration-200 shadow-lg shadow-red-500/50">
                    <i class="fas fa-sign-in-alt mr-2"></i> Log In
                </button>
            </div>
        </form>
    </div>
</div>

<?php 
require_once 'common/footer.php';
?>