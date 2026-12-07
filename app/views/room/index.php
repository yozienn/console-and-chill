<?php
require_once __DIR__ . '/../../controllers/RoomController.php';
require_once __DIR__ . '/../../controllers/BranchController.php';

// Create room controller instance
$roomController = new RoomController();
$branchController = new BranchController();

// Get branch ID from query string if available
$branch_id = isset($_GET['branch_id']) ? $_GET['branch_id'] : null;

// Get rooms (all or by branch)
if ($branch_id) {
    $rooms = $roomController->getRoomsByBranch($branch_id);
    $branch = $branchController->getBranch($branch_id);
    $title = "Rooms - " . $branch['name'] . " Branch";
} else {
    $rooms = $roomController->getAllRooms();
    $title = "All Rooms";
}

// Get all branches for filter dropdown
$branches = $branchController->getAllBranches();

// Include header
include_once __DIR__ . '/../includes/header.php'; 
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-primary"><?php echo $title; ?></h1>
        <a href="create.php" class="px-4 py-2 bg-secondary text-white rounded-md hover:bg-secondary/90 transition-all">Add New Room</a>
    </div>

    <!-- Branch Filter -->
    <div class="mb-6">
        <form action="" method="get" class="flex items-center space-x-4">
            <label for="branch_id" class="font-medium text-gray-700">Filter by Branch:</label>
            <select name="branch_id" id="branch_id" class="rounded-md border-gray-300 shadow-sm focus:border-secondary focus:ring focus:ring-secondary focus:ring-opacity-50">
                <option value="">All Branches</option>
                <?php foreach ($branches as $branch): ?>
                    <option value="<?php echo $branch['id']; ?>" <?php echo ($branch_id == $branch['id']) ? 'selected' : ''; ?>>
                        <?php echo $branch['name']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="px-4 py-2 bg-secondary text-white rounded-md hover:bg-secondary/90 transition-all">Filter</button>
        </form>
    </div>

    <?php if (empty($rooms)): ?>
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6" role="alert">
            <p>No rooms found. Please add a new room.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($rooms as $room): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="h-48 overflow-hidden">
                        <?php if ($room['image']): ?>
                            <img src="<?php echo $room['image']; ?>" alt="<?php echo $room['name']; ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-500">No Image</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-2">
                            <h2 class="text-xl font-semibold text-primary"><?php echo $room['name']; ?></h2>
                            <span class="text-secondary font-bold">₱<?php echo number_format($room['price'], 2); ?></span>
                        </div>
                        <p class="text-gray-600 mb-4"><?php echo substr($room['description'], 0, 100) . '...'; ?></p>
                        
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="text-xs bg-secondary/10 text-secondary px-2 py-1 rounded-full"><?php echo $room['branch_name']; ?></span>
                            <span class="text-xs bg-secondary/10 text-secondary px-2 py-1 rounded-full"><?php echo $room['capacity']; ?> Guests</span>
                            <?php if ($room['is_featured']): ?>
                                <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">Featured</span>
                            <?php endif; ?>
                            <?php if ($room['is_popular']): ?>
                                <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">Popular</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="flex space-x-2">
                            <a href="view.php?id=<?php echo $room['id']; ?>" class="px-3 py-1.5 bg-secondary text-white rounded-md hover:bg-secondary/90 transition-all text-sm">View</a>
                            <a href="edit.php?id=<?php echo $room['id']; ?>" class="px-3 py-1.5 bg-green-600 text-white rounded-md hover:bg-green-700 transition-all text-sm">Edit</a>
                            <a href="delete.php?id=<?php echo $room['id']; ?>" class="px-3 py-1.5 bg-red-600 text-white rounded-md hover:bg-red-700 transition-all text-sm" onclick="return confirm('Are you sure you want to delete this room?')">Delete</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
// Include footer
include_once __DIR__ . '/../includes/footer.php'; 
?>

