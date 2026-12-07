<?php
// Set the current page for sidebar highlighting
$currentPage = 'rooms';
$pageTitle = 'Edit Room';

// Include database and models
require_once __DIR__ . '/../../models/Database.php';
require_once __DIR__ . '/../../models/Room.php';
require_once __DIR__ . '/../../models/RoomGalleryImage.php';
require_once __DIR__ . '/../../controllers/RoomController.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize Room object
$room = new Room($db);
$roomController = new RoomController();

// Check if room ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect to rooms manager if no ID provided
    header("Location: rooms_manager.php");
    exit;
}

$roomId = $_GET['id'];
$roomData = $roomController->getRoom($roomId);

// If room doesn't exist, redirect
if (!$roomData) {
    header("Location: rooms_manager.php");
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_room'])) {
    // Get form data
    $updateData = [
        'name' => $_POST['name'],
        'description' => $_POST['description'],
        'price' => $_POST['price'],
        'status' => $_POST['availability']
    ];
    
    // Update room
    if ($roomController->updateRoom($roomId, $updateData)) {
        $success_message = "Room updated successfully.";
    } else {
        $error_message = "Error updating room.";
    }
    
    // Refresh room data
    $roomData = $roomController->getRoom($roomId);
}

// Include the header (which also includes the sidebar)
include_once __DIR__ . '../includes/header.php';
?>

<main class="flex-1">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <!-- Header with Back button -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                    Edit Room: <?php echo htmlspecialchars($roomData['name']); ?>
                </h1>
                <a href="rooms_manager.php" class="flex items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Back to Rooms
                </a>
            </div>
            
            <?php if (isset($success_message)): ?>
                <div class="bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-200 px-4 py-3 rounded mb-4">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-200 px-4 py-3 rounded mb-4">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <!-- Room Edit Form -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                <form action="<?php echo $_SERVER['PHP_SELF'] . '?id=' . $roomId; ?>" method="POST">
                    <div class="px-4 py-5 sm:p-6">
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <!-- Room Name -->
                            <div class="col-span-1 sm:col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Room Name</label>
                                <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($roomData['name']); ?>" required
                                       class="mt-1 block w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            
                            <!-- Room Description -->
                            <div class="col-span-1 sm:col-span-2">
                                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                                <textarea name="description" id="description" rows="4" required
                                          class="mt-1 block w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"><?php echo htmlspecialchars($roomData['description']); ?></textarea>
                            </div>
                            
                            <!-- Room Price -->
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Price per Night (PHP)</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 dark:text-gray-400 sm:text-sm">₱</span>
                                    </div>
                                    <input type="number" name="price" id="price" min="0" step="0.01" value="<?php echo htmlspecialchars($roomData['price']); ?>" required
                                           class="pl-7 mt-1 block w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                            </div>
                            
                            <!-- Room Availability -->
                            <div>
                                <label for="availability" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Availability</label>
                                <select name="availability" id="availability" 
                                        class="mt-1 block w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="available" <?php echo (isset($roomData['status']) && $roomData['status'] === 'available') ? 'selected' : ''; ?>>Available</option>
                                    <option value="maintenance" <?php echo (isset($roomData['status']) && $roomData['status'] === 'maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 text-right sm:px-6">
                        <button type="submit" name="update_room" value="1"
                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Room Preview Card -->
            <div class="mt-8">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Room Preview</h2>
                <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 border-b border-gray-200 dark:border-gray-700 sm:px-6">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <div class="flex items-start space-x-4">
                                <?php if (!empty($roomData['image'])): ?>
                                <img src="<?php echo '../../../' . htmlspecialchars($roomData['image']); ?>" alt="<?php echo htmlspecialchars($roomData['name']); ?>" class="h-20 w-30 object-cover rounded-md">
                                <?php else: ?>
                                <div class="h-20 w-30 bg-gray-200 dark:bg-gray-700 rounded-md flex items-center justify-center">
                                    <span class="text-gray-500 dark:text-gray-400">No Image</span>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <h4 class="text-lg font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($roomData['name']); ?></h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Room #<?php echo htmlspecialchars($roomData['id']); ?></p>
                                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1"><?php echo htmlspecialchars($roomData['description']); ?></p>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white mt-1">₱<?php echo number_format($roomData['price'], 2); ?> per night</p>
                                    <div class="flex space-x-2 mt-2">
                                        <?php foreach ($roomData['amenities'] as $amenity): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200"><?php echo htmlspecialchars($amenity['name']); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center mt-4 md:mt-0">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                    <?php echo (isset($roomData['status']) && $roomData['status'] === 'maintenance') 
                                        ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' 
                                        : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'; ?> mr-4">
                                    <?php echo (isset($roomData['status']) && $roomData['status'] === 'maintenance') ? 'Maintenance' : 'Available'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Gallery Management Link -->
            <div class="mt-8 flex justify-end">
                <a href="rooms_manager.php?gallery=true&room_id=<?php echo $roomId; ?>" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-yellow-600 hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Manage Gallery Images
                </a>
            </div>
        </div>
    </div>
</main>

<?php include_once __DIR__ . '../includes/footer.php'; ?>
