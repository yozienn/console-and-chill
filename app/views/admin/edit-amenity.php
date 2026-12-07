<?php
// Set page title
$pageTitle = 'Edit Amenity';
$currentPage = 'amenities';

// Include database connection
require_once __DIR__ . '/../../models/Database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize variables
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$name = '';
$icon = '';
$description = '';
$isStandard = 0;
$successMessage = '';
$errorMessage = '';

// Check if ID is valid
if ($id <= 0) {
    header('Location: amenities-manager.php');
    exit;
}

// Fetch amenity data
$query = "SELECT * FROM amenities WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $id, PDO::PARAM_INT);
$stmt->execute();

if ($stmt->rowCount() === 0) {
    header('Location: amenities-manager.php');
    exit;
}

$amenity = $stmt->fetch(PDO::FETCH_ASSOC);
$name = $amenity['name'];
$icon = $amenity['icon'];
$description = $amenity['description'];
$isStandard = $amenity['is_standard'];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $name = trim($_POST['name']);
    $icon = trim($_POST['icon']);
    $description = trim($_POST['description']);
    $isStandard = isset($_POST['is_standard']) ? 1 : 0;
    
    // Validate required fields
    if (empty($name)) {
        $errorMessage = "Amenity name is required.";
    } else {
        // Update amenity
        $query = "UPDATE amenities SET name = ?, icon = ?, description = ?, is_standard = ? WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $name, PDO::PARAM_STR);
        $stmt->bindParam(2, $icon, PDO::PARAM_STR);
        $stmt->bindParam(3, $description, PDO::PARAM_STR);
        $stmt->bindParam(4, $isStandard, PDO::PARAM_INT);
        $stmt->bindParam(5, $id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            $successMessage = "Amenity updated successfully.";
        } else {
            $errorMessage = "Error updating amenity: " . $db->errorInfo()[2];
        }
    }
}

// Include header
include_once __DIR__ . '../includes/header.php';
?>

<div class="flex-1 p-6 overflow-hidden bg-gray-100 dark:bg-gray-900">
    <div class="mb-6">
        <a href="amenities-manager.php" class="flex items-center text-primary-600 hover:text-primary-700 dark:text-primary-500 dark:hover:text-primary-400">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Amenities
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-6">Edit Amenity</h2>
        
        <?php if (!empty($successMessage)): ?>
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-md dark:bg-green-800 dark:text-green-100">
                <?php echo $successMessage; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errorMessage)): ?>
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-md dark:bg-red-800 dark:text-red-100">
                <?php echo $errorMessage; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Amenity Name <span class="text-red-600">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                
                <div>
                    <label for="icon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Icon (Font Awesome class)
                    </label>
                    <div class="relative">
                        <input type="text" id="icon" name="icon" value="<?php echo htmlspecialchars($icon); ?>"
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                            oninput="updateIconPreview()">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i id="icon-preview" class="fas fa-<?php echo htmlspecialchars($icon); ?> text-primary-500"></i>
                        </div>
                    </div>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Enter a Font Awesome icon name (e.g., "wifi", "tv", "coffee")
                    </p>
                </div>
                
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Description
                    </label>
                    <textarea id="description" name="description" rows="4"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"><?php echo htmlspecialchars($description); ?></textarea>
                </div>
                
                <div class="md:col-span-2">
                    <div class="flex items-center">
                        <input type="checkbox" id="is_standard" name="is_standard" <?php echo $isStandard ? 'checked' : ''; ?>
                            class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600">
                        <label for="is_standard" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                            Standard Amenity (included in all rooms by default)
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end">
                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                    Update Amenity
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Function to update icon preview
    function updateIconPreview() {
        const iconInput = document.getElementById('icon');
        const iconPreview = document.getElementById('icon-preview');
        
        if (iconInput.value.trim() !== '') {
            // Remove any existing classes
            iconPreview.className = '';
            // Add the new icon class
            iconPreview.classList.add('fas', 'fa-' + iconInput.value.trim(), 'text-primary-500');
        } else {
            // Reset to default
            iconPreview.className = 'fas fa-question text-gray-400';
        }
    }
    
    // Initialize icon preview
    document.addEventListener('DOMContentLoaded', function() {
        updateIconPreview();
    });
</script>

<?php
// Include footer
include_once __DIR__ . '../includes/footer.php';
?>
