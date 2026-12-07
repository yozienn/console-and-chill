<?php
// Set the current page for sidebar highlighting
$currentPage = 'rooms';
$pageTitle = 'Room Management';

// Include database and models
require_once __DIR__ . '/../../models/Database.php';
require_once __DIR__ . '/../../models/Room.php';
require_once __DIR__ . '/../../models/RoomGalleryImage.php';
require_once __DIR__ . '/../../models/Branch.php';
require_once __DIR__ . '/../../controllers/RoomController.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize objects
$room = new Room($db);
$roomGalleryImage = new RoomGalleryImage($db);
$roomController = new RoomController();
$branch = new Branch($db);

// Check if we're in gallery management mode
$galleryMode = isset($_GET['gallery']) && $_GET['gallery'] == 'true';
$selectedRoomId = isset($_GET['room_id']) ? $_GET['room_id'] : null;

// Handle gallery image actions
if ($galleryMode && $selectedRoomId) {
    // Get the selected room with its gallery images
    $selectedRoom = $roomController->getRoom($selectedRoomId);
    
    // Check if we've reached the maximum number of gallery images (4)
    $galleryImages = $selectedRoom['gallery_images'];
    $currentImageCount = count($galleryImages);
    $maxGalleryImages = 4;
    $canUploadMore = $currentImageCount < $maxGalleryImages;
    
    // Handle image upload
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['upload'])) {
        // Check if we've reached the maximum number of gallery images
        if (!$canUploadMore) {
            $upload_error = "Error: Maximum of {$maxGalleryImages} gallery images allowed per room. Please delete an existing image before uploading a new one.";
        }
        // Only proceed with upload if we haven't reached the limit
        else if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
            // Rest of the existing upload code remains the same
            $allowed = ["jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png"];
            $filename = $_FILES["image"]["name"];
            $filetype = $_FILES["image"]["type"];
            $filesize = $_FILES["image"]["size"];
            
            // Verify file extension
            $ext = pathinfo($filename, PATHINFO_EXTENSION);
            if (!array_key_exists($ext, $allowed)) {
                $upload_error = "Error: Please select a valid file format.";
            }
            
            // Verify file size - 5MB maximum
            $maxsize = 5 * 1024 * 1024;
            if ($filesize > $maxsize) {
                $upload_error = "Error: File size is larger than the allowed limit (5MB).";
            }
            
            // Verify MIME type of the file
            if (in_array($filetype, $allowed)) {
                // Check if file exists before uploading it
                $target_dir = __DIR__ . "/../../../images/rooms/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                
                // Create a unique filename
                $new_filename = uniqid() . "." . $ext;
                $target_file = $target_dir . $new_filename;
                
                // Upload file
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    // File uploaded successfully, now save to database
                    $roomGalleryImage->room_id = $selectedRoomId;
                    $roomGalleryImage->image_path = "images/rooms/" . $new_filename;
                    $roomGalleryImage->alt_text = $_POST['alt_text'] ?? $selectedRoom['name'] . " - Gallery Image";
                    $roomGalleryImage->description = $_POST['description'] ?? "";
                    $roomGalleryImage->is_main = isset($_POST['is_main']) ? 1 : 0;
                    
                    // Get the highest display order for this room
                    $stmt = $roomGalleryImage->getByRoom($selectedRoomId);
                    $max_order = 0;
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        if ($row['display_order'] > $max_order) {
                            $max_order = $row['display_order'];
                        }
                    }
                    $roomGalleryImage->display_order = $max_order + 1;
                    
                    if ($roomGalleryImage->create()) {
                        // If this is set as main image, update other images
                        if ($roomGalleryImage->is_main) {
                            $roomGalleryImage->id = $db->lastInsertId();
                            $roomGalleryImage->setAsMain();
                        }
                        
                        $upload_success = "Image uploaded successfully.";
                        
                        // Redirect to refresh the page and show the new image
                        header("Location: " . $_SERVER['PHP_SELF'] . "?gallery=true&room_id=" . $selectedRoomId . "&success=1");
                        exit;
                    } else {
                        $upload_error = "Error: Failed to save image information to database.";
                    }
                } else {
                    $upload_error = "Error: There was an error uploading your file.";
                }
            } else {
                $upload_error = "Error: There was a problem with the file type. Allowed types: JPG, JPEG, PNG, GIF.";
            }
        } else if ($_FILES["image"]["error"] > 0) {
            $upload_error = "Error: " . $_FILES["image"]["error"];
        }
    }
    
    // Handle set as main image
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['set_main'])) {
        $image_id = $_POST['image_id'];
        $roomGalleryImage->id = $image_id;
        $roomGalleryImage->room_id = $selectedRoomId;
        
        if ($roomGalleryImage->setAsMain()) {
            $action_success = "Main image updated successfully.";
            
            // Redirect to refresh the page
            header("Location: " . $_SERVER['PHP_SELF'] . "?gallery=true&room_id=" . $selectedRoomId . "&success=1");
            exit;
        } else {
            $action_error = "Error: Failed to update main image.";
        }
    }
    
    // Handle delete image
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
        $image_id = $_POST['image_id'];
        $roomGalleryImage->id = $image_id;
        
        // Get image path before deleting
        $stmt = $db->prepare("SELECT image_path FROM room_gallery_images WHERE id = ?");
        $stmt->bindParam(1, $image_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $image_path = $row['image_path'];
        
        if ($roomGalleryImage->delete()) {
            // Delete the file from the server
            $file_path = __DIR__ . "/../../../" . $image_path;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            
            $action_success = "Image deleted successfully.";
            
            // Redirect to refresh the page
            header("Location: " . $_SERVER['PHP_SELF'] . "?gallery=true&room_id=" . $selectedRoomId . "&success=1");
            exit;
        } else {
            $action_error = "Error: Failed to delete image.";
        }
    }
    
    // Handle update display order
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_order'])) {
        $image_id = $_POST['image_id'];
        $new_order = $_POST['display_order'];
        
        $roomGalleryImage->id = $image_id;
        
        // Get current image data
        $stmt = $db->prepare("SELECT * FROM room_gallery_images WHERE id = ?");
        $stmt->bindParam(1, $image_id);
        $stmt->execute();
        $current_image = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $roomGalleryImage->image_path = $current_image['image_path'];
        $roomGalleryImage->alt_text = $current_image['alt_text'];
        $roomGalleryImage->description = $current_image['description'];
        $roomGalleryImage->is_main = $current_image['is_main'];
        $roomGalleryImage->display_order = $new_order;
        
        if ($roomGalleryImage->update()) {
            $action_success = "Display order updated successfully.";
            
            // Redirect to refresh the page
            header("Location: " . $_SERVER['PHP_SELF'] . "?gallery=true&room_id=" . $selectedRoomId . "&success=1");
            exit;
        } else {
            $action_error = "Error: Failed to update display order.";
        }
    }
}

// Get all rooms for the main view
if (!$galleryMode) {
    // Get all branches for the filter
    $branches = $branch->readAll();
    $branchList = [];
    while ($branchRow = $branches->fetch(PDO::FETCH_ASSOC)) {
        $branchList[] = $branchRow;
    }
    
    // Pagination settings
    $recordsPerPage = 5;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $recordsPerPage;
    
    // Branch filter
    $branchFilter = isset($_GET['branch']) ? (int)$_GET['branch'] : 0;
    
    // Status filter
    $statusFilter = isset($_GET['status']) ? $_GET['status'] : '';
    
    // Get rooms with pagination and filters
    if ($branchFilter > 0) {
        // Filter by branch
        $totalRooms = $roomController->countRoomsByBranch($branchFilter, $statusFilter);
        $rooms = $roomController->getRoomsByBranchPaginated($branchFilter, $offset, $recordsPerPage, $statusFilter);
    } else {
        // Get all rooms
        $totalRooms = $roomController->countRooms($statusFilter);
        $rooms = $roomController->getAllRoomsPaginated($offset, $recordsPerPage, $statusFilter);
    }
    
    // Calculate total pages
    $totalPages = ceil($totalRooms / $recordsPerPage);
    
    // Count available rooms and rooms under maintenance
    $availableRooms = $roomController->countRoomsByStatus('available');
    $underMaintenance = $roomController->countRoomsByStatus('maintenance');
}

// Include the header (which also includes the sidebar)
include_once __DIR__ . '../includes/header.php';
?>

<main class="flex-1">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <?php if ($galleryMode && $selectedRoomId): ?>
                <!-- Gallery Management Mode -->
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                        Gallery Images for <?php echo htmlspecialchars($selectedRoom['name']); ?>
                    </h1>
                    <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="flex items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        Back to Rooms
                    </a>
                </div>
                
                <?php if (isset($upload_success) || (isset($_GET['success']) && $_GET['success'] == 1)): ?>
                    <div class="bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-200 px-4 py-3 rounded mb-4">
                        <?php echo $upload_success ?? "Operation completed successfully."; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($upload_error)): ?>
                    <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-200 px-4 py-3 rounded mb-4">
                        <?php echo $upload_error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($action_error)): ?>
                    <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-200 px-4 py-3 rounded mb-4">
                        <?php echo $action_error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!$canUploadMore): ?>
                    <div class="bg-yellow-100 dark:bg-yellow-900 border border-yellow-400 dark:border-yellow-700 text-yellow-700 dark:text-yellow-200 px-4 py-3 rounded mb-4">
                        <p>You have reached the maximum of <?php echo $maxGalleryImages; ?> gallery images for this room. Please delete an existing image before uploading a new one.</p>
                    </div>
                <?php endif; ?>
                
                <!-- Upload New Image Form -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Upload New Image</h2>
                    
                    <form action="<?php echo $_SERVER['PHP_SELF'] . "?gallery=true&room_id=" . $selectedRoomId; ?>" method="POST" enctype="multipart/form-data">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Image File</label>
                                <input type="file" id="image" name="image" accept="image/*" required
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Allowed formats: JPG, JPEG, PNG, GIF. Max size: 5MB</p>
                            </div>
                            
                            <div>
                                <label for="alt_text" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alt Text</label>
                                <input type="text" id="alt_text" name="alt_text" placeholder="Brief description of the image"
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            
                            <div class="md:col-span-2">
                                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description (Optional)</label>
                                <textarea id="description" name="description" rows="3" placeholder="Detailed description of the image"
                                          class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                            </div>
                            
                            <div class="md:col-span-2">
                            </div>
                            
                            <div class="md:col-span-2">
                                <button type="submit" name="upload" value="1" 
                                        class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 <?php echo !$canUploadMore ? 'opacity-50 cursor-not-allowed' : ''; ?>"
                                        <?php echo !$canUploadMore ? 'disabled' : ''; ?>>
                                    Upload Image
                                </button>
                                <?php if (!$canUploadMore): ?>
                                    <span class="ml-2 text-sm text-gray-500">Maximum of <?php echo $maxGalleryImages; ?> images reached</span>
                                <?php else: ?>
                                    <span class="ml-2 text-sm text-gray-500"><?php echo $maxGalleryImages - $currentImageCount; ?> of <?php echo $maxGalleryImages; ?> uploads remaining</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Gallery Images List -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Current Gallery Images</h2>
                    
                    <?php 
                    $galleryImages = $selectedRoom['gallery_images'];
                    if (empty($galleryImages)): 
                    ?>
                        <p class="text-gray-500 dark:text-gray-400">No gallery images found for this room.</p>
                    <?php else: ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <?php foreach ($galleryImages as $image): ?>
                                <div class="border dark:border-gray-700 rounded-lg overflow-hidden">
                                    <div class="relative h-48">
                                        <img src="<?php echo '../../../' . htmlspecialchars($image['image_path']); ?>" 
                                             alt="<?php echo htmlspecialchars($image['alt_text']); ?>" 
                                             class="w-full h-full object-cover">
                                        
                                        <?php if ($image['is_main']): ?>
                                            <div class="absolute top-2 right-2 bg-indigo-600 text-white text-xs px-2 py-1 rounded">
                                                Main Image
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="p-4">
                                        <p class="font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($image['alt_text']); ?></p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Order: <?php echo htmlspecialchars($image['display_order']); ?></p>
                                        
                                        <?php if ($image['description']): ?>
                                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-2"><?php echo htmlspecialchars($image['description']); ?></p>
                                        <?php endif; ?>
                                        
                                        <div class="mt-4 flex flex-wrap gap-2">
                                            <?php if (!$image['is_main']): ?>
                                                <form action="<?php echo $_SERVER['PHP_SELF'] . "?gallery=true&room_id=" . $selectedRoomId; ?>" method="POST">
                                                    <input type="hidden" name="image_id" value="<?php echo $image['id']; ?>">
                                                </form>
                                            <?php endif; ?>
                                            
                                            <form action="<?php echo $_SERVER['PHP_SELF'] . "?gallery=true&room_id=" . $selectedRoomId; ?>" method="POST" class="flex items-center">
                                                <input type="hidden" name="image_id" value="<?php echo $image['id']; ?>">
                                                <input type="number" name="display_order" value="<?php echo $image['display_order']; ?>" min="1" 
                                                       class="w-16 px-2 py-1 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md text-sm">
                                                <button type="submit" name="update_order" value="1" class="bg-gray-500 hover:bg-gray-600 text-white text-sm py-1 px-2 rounded ml-1">
                                                    Update
                                                </button>
                                            </form>
                                            
                                            <form action="<?php echo $_SERVER['PHP_SELF'] . "?gallery=true&room_id=" . $selectedRoomId; ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this image?');">
                                                <input type="hidden" name="image_id" value="<?php echo $image['id']; ?>">
                                                <button type="submit" name="delete" value="1" class="bg-red-500 hover:bg-red-600 text-white text-sm py-1 px-3 rounded">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <!-- Regular Room Management Mode -->
                <!-- Header with Add New Room button -->
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Rooms</h1>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 mb-6">
                    <!-- Total Rooms -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                        <div class="p-5 flex items-center">
                            <div class="flex-shrink-0 bg-purple-100 dark:bg-purple-900 rounded-full p-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600 dark:text-purple-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                            </div>
                            <div class="ml-5">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Rooms</p>
                                <p class="text-3xl font-semibold text-gray-900 dark:text-white"><?php echo $totalRooms; ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Available Rooms -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                        <div class="p-5 flex items-center">
                            <div class="flex-shrink-0 bg-green-100 dark:bg-green-900 rounded-full p-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 dark:text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div class="ml-5">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Available Rooms</p>
                                <p class="text-3xl font-semibold text-gray-900 dark:text-white"><?php echo $availableRooms; ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Under Maintenance -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                        <div class="p-5 flex items-center">
                            <div class="flex-shrink-0 bg-red-100 dark:bg-red-900 rounded-full p-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600 dark:text-red-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </div>
                            <div class="ml-5">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Under Maintenance</p>
                                <p class="text-3xl font-semibold text-gray-900 dark:text-white"><?php echo $underMaintenance; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4 mb-6">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="GET" class="flex flex-wrap gap-4 items-end">
                        <!-- Branch Filter -->
                        <div class="w-full sm:w-auto">
                            <label for="branch" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Branch</label>
                            <select id="branch" name="branch" class="w-full sm:w-48 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="0">All Branches</option>
                                <?php foreach ($branchList as $branchItem): ?>
                                <option value="<?php echo $branchItem['id']; ?>" <?php echo $branchFilter == $branchItem['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($branchItem['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Status Filter -->
                        <div class="w-full sm:w-auto">
                            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                            <select id="status" name="status" class="w-full sm:w-48 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">All Statuses</option>
                                <option value="available" <?php echo $statusFilter === 'available' ? 'selected' : ''; ?>>Available</option>
                                <option value="maintenance" <?php echo $statusFilter === 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                            </select>
                        </div>
                        
                        <!-- Search Button -->
                        <div>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Filter
                            </button>
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="ml-2 bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Room List Section -->
                <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-md">
                    <div class="px-4 py-5 border-b border-gray-200 dark:border-gray-700 sm:px-6 flex justify-between items-center">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">All Rooms</h3>
                        <div class="relative">
                        </div>
                    </div>
                    
                    <?php if (empty($rooms)): ?>
                    <div class="px-4 py-5 sm:px-6 text-center">
                        <p class="text-gray-500 dark:text-gray-400">No rooms found matching your criteria.</p>
                    </div>
                    <?php else: ?>
                        <?php foreach ($rooms as $roomItem): ?>
                        <!-- Room Item -->
                        <div class="border-b border-gray-200 dark:border-gray-700 px-4 py-5 sm:px-6">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                <div class="flex items-start space-x-4">
                                    <img src="<?php echo '../../../' . htmlspecialchars($roomItem['image'] ?? 'placeholder.svg?height=80&width=120'); ?>" alt="<?php echo htmlspecialchars($roomItem['name']); ?>" class="h-20 w-30 object-cover rounded-md">
                                    <div>
                                        <h4 class="text-lg font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($roomItem['name']); ?></h4>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Room #<?php echo htmlspecialchars($roomItem['id']); ?> - <?php echo htmlspecialchars($roomItem['branch_name']); ?></p>
                                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1"><?php echo htmlspecialchars($roomItem['description']); ?></p>
                                        <div class="flex space-x-2 mt-2">
                                            <?php foreach ($roomItem['amenities'] as $amenity): ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200"><?php echo htmlspecialchars($amenity['name']); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center mt-4 md:mt-0">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                            <?php echo (isset($roomItem['status']) && $roomItem['status'] === 'maintenance') 
                                ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' 
                                : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'; ?> mr-4">
                            <?php echo (isset($roomItem['status']) && $roomItem['status'] === 'maintenance') ? 'Maintenance' : 'Available'; ?>
                        </span>
                                    <div class="flex space-x-2">
                                        <!-- Gallery Button -->
                                        <a href="<?php echo $_SERVER['PHP_SELF'] . '?gallery=true&room_id=' . $roomItem['id']; ?>" class="p-2 text-yellow-600 hover:text-yellow-900 dark:text-yellow-400 dark:hover:text-yellow-300" title="Manage Gallery">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </a>
                                        <!-- Edit Button -->
                                        <a href="edit-room.php?id=<?php echo $roomItem['id']; ?>" class="p-2 text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                    <div class="px-4 py-3 flex items-center justify-between border-t border-gray-200 dark:border-gray-700 sm:px-6">
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            Showing <?php echo ($page - 1) * $recordsPerPage + 1; ?> to <?php echo min($page * $recordsPerPage, $totalRooms); ?> of <?php echo $totalRooms; ?> rooms
                        </div>
                        <div class="flex-1 flex justify-end">
                            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                                <!-- Previous Page Link -->
                                <?php if ($page > 1): ?>
                                <a href="<?php echo $_SERVER['PHP_SELF'] . '?page=' . ($page - 1) . ($branchFilter ? '&branch=' . $branchFilter : '') . ($statusFilter ? '&status=' . $statusFilter : ''); ?>" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <span class="sr-only">Previous</span>
                                    Previous
                                </a>
                                <?php else: ?>
                                <span class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-sm font-medium text-gray-400 dark:text-gray-500 cursor-not-allowed">
                                    <span class="sr-only">Previous</span>
                                    Previous
                                </span>
                                <?php endif; ?>
                                
                                <!-- Page Numbers -->
                                <?php 
                                $startPage = max(1, $page - 2);
                                $endPage = min($totalPages, $startPage + 4);
                                if ($endPage - $startPage < 4) {
                                    $startPage = max(1, $endPage - 4);
                                }
                                
                                for ($i = $startPage; $i <= $endPage; $i++): 
                                ?>
                                <a href="<?php echo $_SERVER['PHP_SELF'] . '?page=' . $i . ($branchFilter ? '&branch=' . $branchFilter : '') . ($statusFilter ? '&status=' . $statusFilter : ''); ?>" 
                                   class="<?php echo $i === $page ? 'z-10 bg-indigo-50 dark:bg-indigo-900 border-indigo-500 dark:border-indigo-500 text-indigo-600 dark:text-white' : 'bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700'; ?> relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                    <?php echo $i; ?>
                                </a>
                                <?php endfor; ?>
                                
                                <!-- Next Page Link -->
                                <?php if ($page < $totalPages): ?>
                                <a href="<?php echo $_SERVER['PHP_SELF'] . '?page=' . ($page + 1) . ($branchFilter ? '&branch=' . $branchFilter : '') . ($statusFilter ? '&status=' . $statusFilter : ''); ?>" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <span class="sr-only">Next</span>
                                    Next
                                </a>
                                <?php else: ?>
                                <span class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-sm font-medium text-gray-400 dark:text-gray-500 cursor-not-allowed">
                                    <span class="sr-only">Next</span>
                                    Next
                                </span>
                                <?php endif; ?>
                            </nav>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<!-- Client-side search functionality -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const roomItems = document.querySelectorAll('.border-b.border-gray-200');
            
            roomItems.forEach(function(item) {
                const roomName = item.querySelector('h4').textContent.toLowerCase();
                const roomDescription = item.querySelector('p.mt-1').textContent.toLowerCase();
                
                if (roomName.includes(searchTerm) || roomDescription.includes(searchTerm)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
});
</script>

<?php include_once __DIR__ . '../includes/footer.php'; ?>
