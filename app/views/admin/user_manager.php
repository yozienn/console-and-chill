<?php
// Set the current page for sidebar highlighting
$currentPage = 'users';
$pageTitle = 'User Management';

// Include database and model
require_once __DIR__ . '/../../models/Database.php';
require_once __DIR__ . '/../../models/User.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize User object
$user = new User($db);

// Get all users (this is a placeholder - you would need to implement this method in your User class)
$stmt = $db->prepare("SELECT * FROM users ORDER BY created_at DESC");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count users by role
$totalUsers = count($users);
$adminUsers = 0;
$activeUsers = 0;

foreach ($users as $userData) {
    if (isset($userData['role']) && $userData['role'] === 'admin') {
        $adminUsers++;
    }
    // This is just an example - you might have a status field or other logic to determine active users
    $activeUsers++;
}

// Handle user deletion
if (isset($_POST['delete_user']) && isset($_POST['user_id'])) {
    $userId = $_POST['user_id'];
    try {
        $deleteStmt = $db->prepare("DELETE FROM users WHERE id = ?");
        $result = $deleteStmt->execute([$userId]);
        if ($result) {
            $successMessage = "User successfully deleted.";
            // Refresh the users list
            $stmt = $db->prepare("SELECT * FROM users ORDER BY created_at DESC");
            $stmt->execute();
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $totalUsers = count($users);
        } else {
            $errorMessage = "Failed to delete user.";
        }
    } catch (PDOException $e) {
        $errorMessage = "Database error: " . $e->getMessage();
    }
}

// Include the header (which also includes the sidebar)
include_once __DIR__ . '../includes/header.php';

// Function to get initials from name
function getInitials($firstName, $lastName) {
    $firstInitial = !empty($firstName) ? strtoupper(substr($firstName, 0, 1)) : '';
    $lastInitial = !empty($lastName) ? strtoupper(substr($lastName, 0, 1)) : '';
    return $firstInitial . $lastInitial;
}

// Function to generate a background color based on user ID
function getBackgroundColor($userId) {
    $colors = [
        'bg-purple-500', 'bg-blue-500', 'bg-green-500', 
        'bg-yellow-500', 'bg-red-500', 'bg-pink-500', 
        'bg-indigo-500', 'bg-teal-500'
    ];
    return $colors[$userId % count($colors)];
}
?>

<main class="flex-1">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <!-- Header with Add New User button -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Users</h1>
            </div>

            <!-- Display success/error messages if any -->
            <?php if (isset($successMessage)): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?php echo $successMessage; ?></span>
                </div>
            <?php endif; ?>
            
            <?php if (isset($errorMessage)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?php echo $errorMessage; ?></span>
                </div>
            <?php endif; ?>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 mb-6">
                <!-- Total Users -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5 flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 dark:bg-purple-900 rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600 dark:text-purple-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Users</p>
                            <p class="text-3xl font-semibold text-gray-900 dark:text-white"><?php echo $totalUsers; ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Admins -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5 flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 dark:bg-blue-900 rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 dark:text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Admins</p>
                            <p class="text-3xl font-semibold text-gray-900 dark:text-white"><?php echo $adminUsers; ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Active Users -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5 flex items-center">
                        <div class="flex-shrink-0 bg-green-100 dark:bg-green-900 rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 dark:text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z" />
                            </svg>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Active Users</p>
                            <p class="text-3xl font-semibold text-gray-900 dark:text-white"><?php echo $activeUsers; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Grid -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 mb-6">
                <?php foreach ($users as $userData): ?>
                <!-- User Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex flex-col items-center">
                            <!-- Initials-based avatar instead of image -->
                            <div class="h-24 w-24 rounded-full flex items-center justify-center text-white text-2xl font-bold mb-3 <?php echo getBackgroundColor($userData['id']); ?>">
                                <?php echo getInitials($userData['first_name'], $userData['last_name']); ?>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']); ?></h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo htmlspecialchars($userData['email']); ?></p>
                            <span class="mt-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            <?php echo ($userData['role'] === 'admin') ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'; ?>">
                                <?php echo ucfirst($userData['role']); ?>
                            </span>
                        </div>
                        <div class="mt-4 grid grid-cols-1 gap-4 border-t border-gray-200 dark:border-gray-700 pt-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Joined</p>
                                <p class="text-sm text-gray-900 dark:text-white"><?php echo date('M d, Y', strtotime($userData['created_at'])); ?></p>
                            </div>
                        </div>
                        <div class="mt-4 border-t border-gray-200 dark:border-gray-700 pt-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400">ID: USR-<?php echo $userData['id']; ?></p>
                            <div class="mt-2 flex justify-end space-x-2">
                                <!-- View User Info Button -->
                                <button type="button" onclick="viewUserInfo(<?php echo $userData['id']; ?>, '<?php echo addslashes(htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name'])); ?>', '<?php echo addslashes(htmlspecialchars($userData['email'])); ?>', '<?php echo addslashes(htmlspecialchars($userData['role'])); ?>', '<?php echo addslashes(htmlspecialchars($userData['phone'])); ?>', '<?php echo addslashes(htmlspecialchars($userData['created_at'])); ?>')" class="p-1 text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>

                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <div class="bg-white dark:bg-gray-800 px-4 py-3 flex items-center justify-between border border-gray-200 dark:border-gray-700 sm:px-6 rounded-md">
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    Showing 1 to <?php echo min(6, $totalUsers); ?> of <?php echo $totalUsers; ?> users
                </div>
                <div class="flex-1 flex justify-end">
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <span class="sr-only">Previous</span>
                            Previous
                        </a>
                        <a href="#" aria-current="page" class="z-10 bg-indigo-50 dark:bg-indigo-900 border-indigo-500 dark:border-indigo-500 text-indigo-600 dark:text-white relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                            1
                        </a>
                        <a href="#" class="bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                            2
                        </a>
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <span class="sr-only">Next</span>
                            Next
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- User Info Modal -->
    <div id="userInfoModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">User Information</h3>
                    <button type="button" onclick="closeUserInfoModal()" class="text-gray-400 hover:text-gray-500">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="px-6 py-4">
                <div class="space-y-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Name</p>
                        <p id="userName" class="text-sm text-gray-900 dark:text-white"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</p>
                        <p id="userEmail" class="text-sm text-gray-900 dark:text-white"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Role</p>
                        <p id="userRole" class="text-sm text-gray-900 dark:text-white"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Phone</p>
                        <p id="userPhone" class="text-sm text-gray-900 dark:text-white"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Password</p>
                        <p class="text-sm text-gray-900 dark:text-white">••••••••••• (hashed for security)</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Joined</p>
                        <p id="userJoined" class="text-sm text-gray-900 dark:text-white"></p>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                <button type="button" onclick="closeUserInfoModal()" class="px-4 py-2 bg-gray-200 text-gray-800 dark:bg-gray-700 dark:text-white rounded-md hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                    Close
                </button>
            </div>
        </div>
    </div>
    <script>
        // Function to view user info
        function viewUserInfo(id, name, email, role, phone, joined) {
            document.getElementById('userName').textContent = name;
            document.getElementById('userEmail').textContent = email;
            document.getElementById('userRole').textContent = role;
            document.getElementById('userPhone').textContent = phone || 'Not provided';
            document.getElementById('userJoined').textContent = formatDate(joined);
            document.getElementById('userInfoModal').classList.remove('hidden');
        }

        // Function to close user info modal
        function closeUserInfoModal() {
            document.getElementById('userInfoModal').classList.add('hidden');
        }

        // Function to confirm delete
        function confirmDelete(id, name) {
            document.getElementById('deleteUserName').textContent = name;
            document.getElementById('deleteUserId').value = id;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        // Function to close delete modal
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Function to format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
        }
    </script>
</main>

<?php include_once __DIR__ . '../includes/footer.php'; ?>
