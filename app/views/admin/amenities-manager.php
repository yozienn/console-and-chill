<?php
// Set page title
$pageTitle = 'Amenities & Services Manager';
$currentPage = 'amenities';

// Include database connection
require_once __DIR__ . '/../../models/Database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize variables
$successMessage = '';
$errorMessage = '';

// Handle amenity archiving
if (isset($_GET['archive_amenity']) && !empty($_GET['archive_amenity'])) {
    $id = $_GET['archive_amenity'];
    
    // Update the amenity to set it as archived
    $archiveQuery = "UPDATE amenities SET is_archived = 1 WHERE id = ?";
    $stmt = $db->prepare($archiveQuery);
    $stmt->bindParam(1, $id, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        $successMessage = "Amenity archived successfully.";
    } else {
        $errorMessage = "Error archiving amenity: " . $db->errorInfo()[2];
    }
}

// Handle service archiving
if (isset($_GET['archive_service']) && !empty($_GET['archive_service'])) {
    $id = $_GET['archive_service'];
    
    // Update the service to set it as archived
    $archiveQuery = "UPDATE services SET is_archived = 1 WHERE id = ?";
    $stmt = $db->prepare($archiveQuery);
    $stmt->bindParam(1, $id, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        $successMessage = "Service archived successfully.";
    } else {
        $errorMessage = "Error archiving service: " . $db->errorInfo()[2];
    }
}

// Handle amenity restoration
if (isset($_GET['restore_amenity']) && !empty($_GET['restore_amenity'])) {
    $id = $_GET['restore_amenity'];
    
    // Update the amenity to set it as not archived
    $restoreQuery = "UPDATE amenities SET is_archived = 0 WHERE id = ?";
    $stmt = $db->prepare($restoreQuery);
    $stmt->bindParam(1, $id, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        $successMessage = "Amenity restored successfully.";
    } else {
        $errorMessage = "Error restoring amenity: " . $db->errorInfo()[2];
    }
}

// Handle service restoration
if (isset($_GET['restore_service']) && !empty($_GET['restore_service'])) {
    $id = $_GET['restore_service'];
    
    // Update the service to set it as not archived
    $restoreQuery = "UPDATE services SET is_archived = 0 WHERE id = ?";
    $stmt = $db->prepare($restoreQuery);
    $stmt->bindParam(1, $id, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        $successMessage = "Service restored successfully.";
    } else {
        $errorMessage = "Error restoring service: " . $db->errorInfo()[2];
    }
}

// Determine if we're viewing archived items
$showArchived = isset($_GET['archived']) && $_GET['archived'] == 'true';

// Get total counts for analytics
// Total amenities count
$totalAmenitiesQuery = "SELECT COUNT(*) as total FROM amenities";
$stmtTotalAmenities = $db->prepare($totalAmenitiesQuery);
$stmtTotalAmenities->execute();
$totalAmenities = $stmtTotalAmenities->fetch(PDO::FETCH_ASSOC)['total'];

// Active amenities count
$activeAmenitiesQuery = "SELECT COUNT(*) as total FROM amenities WHERE is_archived = 0";
$stmtActiveAmenities = $db->prepare($activeAmenitiesQuery);
$stmtActiveAmenities->execute();
$activeAmenities = $stmtActiveAmenities->fetch(PDO::FETCH_ASSOC)['total'];

// Archived amenities count
$archivedAmenities = $totalAmenities - $activeAmenities;

// Total services count
$totalServicesQuery = "SELECT COUNT(*) as total FROM services";
$stmtTotalServices = $db->prepare($totalServicesQuery);
$stmtTotalServices->execute();
$totalServices = $stmtTotalServices->fetch(PDO::FETCH_ASSOC)['total'];

// Active services count
$activeServicesQuery = "SELECT COUNT(*) as total FROM services WHERE is_archived = 0";
$stmtActiveServices = $db->prepare($activeServicesQuery);
$stmtActiveServices->execute();
$activeServices = $stmtActiveServices->fetch(PDO::FETCH_ASSOC)['total'];

// Archived services count
$archivedServices = $totalServices - $activeServices;

// Fetch amenities based on archived status
$amenitiesQuery = "SELECT * FROM amenities WHERE is_archived = ? ORDER BY name ASC";
$stmtAmenities = $db->prepare($amenitiesQuery);
$archivedStatus = $showArchived ? 1 : 0;
$stmtAmenities->bindParam(1, $archivedStatus, PDO::PARAM_INT);
$stmtAmenities->execute();
$amenitiesResult = $stmtAmenities->fetchAll(PDO::FETCH_ASSOC);

// Fetch services based on archived status
$servicesQuery = "SELECT * FROM services WHERE is_archived = ? ORDER BY name ASC";
$stmtServices = $db->prepare($servicesQuery);
$stmtServices->bindParam(1, $archivedStatus, PDO::PARAM_INT);
$stmtServices->execute();
$servicesResult = $stmtServices->fetchAll(PDO::FETCH_ASSOC);

// Include header
include_once __DIR__ . '../includes/header.php';
?>

<div class="flex-1 p-6 overflow-hidden bg-gray-100 dark:bg-gray-900">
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

    <!-- Tabs -->
    <div class="mb-6 border-b border-gray-200 dark:border-gray-700">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center">
            <li class="mr-2">
                <a href="#" class="inline-block p-4 border-b-2 border-primary-600 rounded-t-lg active text-primary-600 dark:text-primary-500 dark:border-primary-500" id="amenities-tab" onclick="switchTab('amenities')">
                    Amenities
                </a>
            </li>
            <li class="mr-2">
                <a href="#" class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="services-tab" onclick="switchTab('services')">
                    Services
                </a>
            </li>
        </ul>
    </div>

    <!-- Amenities Tab Content -->
    <div id="amenities-content" class="tab-content">
        <!-- Analytics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Total Amenities</h3>
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 dark:bg-blue-900 mr-4">
                        <i class="fas fa-list text-blue-500 dark:text-blue-300 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white"><?php echo $totalAmenities; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Active Amenities</h3>
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 dark:bg-green-900 mr-4">
                        <i class="fas fa-check-circle text-green-500 dark:text-green-300 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white"><?php echo $activeAmenities; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Archived Amenities</h3>
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-amber-100 dark:bg-amber-900 mr-4">
                        <i class="fas fa-archive text-amber-500 dark:text-amber-300 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white"><?php echo $archivedAmenities; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">
                <?php echo $showArchived ? 'Archived Amenities' : 'Manage Amenities'; ?>
            </h2>
            <div class="flex space-x-3">
                <?php if ($showArchived): ?>
                    <a href="amenities-manager.php" class="flex items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                        <i class="fas fa-check-circle mr-2"></i> View Active Amenities
                    </a>
                <?php else: ?>
                    <a href="amenities-manager.php?archived=true" class="flex items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                        <i class="fas fa-archive mr-2"></i> View Archived Amenities
                    </a>
                <?php endif; ?>
                <a href="add-amenity.php" class="flex items-center px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                    <i class="fas fa-plus mr-2"></i> Add New Amenity
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                ID
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Name
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Icon
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Description
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Standard
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                        <?php if ($amenitiesResult && count($amenitiesResult) > 0): ?>
                            <?php foreach ($amenitiesResult as $amenity): ?>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        <?php echo $amenity['id']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                        <?php echo htmlspecialchars($amenity['name']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        <i class="fas fa-<?php echo htmlspecialchars($amenity['icon']); ?> text-primary-500 text-lg"></i>
                                        <span class="ml-2"><?php echo htmlspecialchars($amenity['icon']); ?></span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-300 max-w-xs truncate">
                                        <?php echo htmlspecialchars($amenity['description'] ?? 'No description'); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        <?php if ($amenity['is_standard']): ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                <i class="fas fa-check-circle mr-1"></i> Yes
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                                <i class="fas fa-times-circle mr-1"></i> No
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <?php if ($showArchived): ?>
                                            <button onclick="confirmRestore('amenity', <?php echo $amenity['id']; ?>)" class="inline-flex items-center text-green-600 hover:text-green-900 dark:text-green-500 dark:hover:text-green-400 mr-3">
                                                <i class="fas fa-trash-restore mr-1"></i> Restore
                                            </button>
                                        <?php else: ?>
                                            <a href="edit-amenity.php?id=<?php echo $amenity['id']; ?>" class="inline-flex items-center text-primary-600 hover:text-primary-900 dark:text-primary-500 dark:hover:text-primary-400 mr-3">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </a>
                                            <button onclick="confirmArchive('amenity', <?php echo $amenity['id']; ?>)" class="inline-flex items-center text-red-600 hover:text-red-900 dark:text-red-500 dark:hover:text-red-400">
                                                <i class="fas fa-archive mr-1"></i> Archive
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-300">
                                    <?php echo $showArchived ? 'No archived amenities found.' : 'No amenities found.'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Services Tab Content -->
    <div id="services-content" class="tab-content hidden">
        <!-- Analytics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Total Services</h3>
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 dark:bg-purple-900 mr-4">
                        <i class="fas fa-concierge-bell text-purple-500 dark:text-purple-300 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white"><?php echo $totalServices; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Active Services</h3>
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 dark:bg-green-900 mr-4">
                        <i class="fas fa-check-circle text-green-500 dark:text-green-300 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white"><?php echo $activeServices; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Archived Services</h3>
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-amber-100 dark:bg-amber-900 mr-4">
                        <i class="fas fa-archive text-amber-500 dark:text-amber-300 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white"><?php echo $archivedServices; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">
                <?php echo $showArchived ? 'Archived Services' : 'Manage Services'; ?>
            </h2>
            <div class="flex space-x-3">
                <?php if ($showArchived): ?>
                    <a href="amenities-manager.php" class="flex items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                        <i class="fas fa-check-circle mr-2"></i> View Active Services
                    </a>
                <?php else: ?>
                    <a href="amenities-manager.php?archived=true" class="flex items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                        <i class="fas fa-archive mr-2"></i> View Archived Services
                    </a>
                <?php endif; ?>
                <a href="add-service.php" class="flex items-center px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                    <i class="fas fa-plus mr-2"></i> Add New Service
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                ID
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Name
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Price
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Duration
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Icon
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Description
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                        <?php if ($servicesResult && count($servicesResult) > 0): ?>
                            <?php foreach ($servicesResult as $service): ?>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        <?php echo $service['id']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                        <?php echo htmlspecialchars($service['name']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                            ₱<?php echo number_format($service['price'], 2); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        <?php if (!empty($service['duration'])): ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                <i class="fas fa-clock mr-1"></i> <?php echo htmlspecialchars($service['duration']); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-gray-400 dark:text-gray-500">Not specified</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        <i class="fas fa-<?php echo htmlspecialchars($service['icon']); ?> text-primary-500 text-lg"></i>
                                        <span class="ml-2"><?php echo htmlspecialchars($service['icon']); ?></span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-300 max-w-xs truncate">
                                        <?php echo htmlspecialchars($service['description']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <?php if ($showArchived): ?>
                                            <button onclick="confirmRestore('service', <?php echo $service['id']; ?>)" class="inline-flex items-center text-green-600 hover:text-green-900 dark:text-green-500 dark:hover:text-green-400 mr-3">
                                                <i class="fas fa-trash-restore mr-1"></i> Restore
                                            </button>
                                        <?php else: ?>
                                            <a href="edit-service.php?id=<?php echo $service['id']; ?>" class="inline-flex items-center text-primary-600 hover:text-primary-900 dark:text-primary-500 dark:hover:text-primary-400 mr-3">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </a>
                                            <button onclick="confirmArchive('service', <?php echo $service['id']; ?>)" class="inline-flex items-center text-red-600 hover:text-red-900 dark:text-red-500 dark:hover:text-red-400">
                                                <i class="fas fa-archive mr-1"></i> Archive
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-300">
                                    <?php echo $showArchived ? 'No archived services found.' : 'No services found.'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Archive Confirmation Modal -->
<div id="archiveModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Confirm Archive</h3>
        <p class="text-gray-500 dark:text-gray-300 mb-6">Are you sure you want to archive this item? It will be moved to the archive section.</p>
        <div class="flex justify-end space-x-4">
            <button type="button" onclick="closeModal('archiveModal')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 dark:focus:ring-offset-gray-800">
                Cancel
            </button>
            <a href="#" id="confirmArchiveBtn" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                <i class="fas fa-archive mr-2"></i> Archive
            </a>
        </div>
    </div>
</div>

<!-- Restore Confirmation Modal -->
<div id="restoreModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Confirm Restore</h3>
        <p class="text-gray-500 dark:text-gray-300 mb-6">Are you sure you want to restore this item? It will be moved back to the active section.</p>
        <div class="flex justify-end space-x-4">
            <button type="button" onclick="closeModal('restoreModal')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 dark:focus:ring-offset-gray-800">
                Cancel
            </button>
            <a href="#" id="confirmRestoreBtn" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                <i class="fas fa-trash-restore mr-2"></i> Restore
            </a>
        </div>
    </div>
</div>

<script>
    // Tab switching functionality
    function switchTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.add('hidden');
        });
        
        // Show the selected tab content
        document.getElementById(tabName + '-content').classList.remove('hidden');
        
        // Update tab styles
        document.querySelectorAll('a[id$="-tab"]').forEach(tab => {
            tab.classList.remove('border-primary-600', 'text-primary-600', 'dark:text-primary-500', 'dark:border-primary-500', 'active');
            tab.classList.add('border-transparent', 'hover:text-gray-600', 'hover:border-gray-300', 'dark:hover:text-gray-300');
        });
        
        // Set active tab style
        const activeTab = document.getElementById(tabName + '-tab');
        activeTab.classList.remove('border-transparent', 'hover:text-gray-600', 'hover:border-gray-300', 'dark:hover:text-gray-300');
        activeTab.classList.add('border-primary-600', 'text-primary-600', 'dark:text-primary-500', 'dark:border-primary-500', 'active');
    }
    
    // Archive confirmation modal
    function confirmArchive(type, id) {
        const modal = document.getElementById('archiveModal');
        const confirmBtn = document.getElementById('confirmArchiveBtn');
        
        modal.classList.remove('hidden');
        confirmBtn.href = `?archive_${type}=${id}`;
    }
    
    // Restore confirmation modal
    function confirmRestore(type, id) {
        const modal = document.getElementById('restoreModal');
        const confirmBtn = document.getElementById('confirmRestoreBtn');
        
        modal.classList.remove('hidden');
        confirmBtn.href = `?restore_${type}=${id}`;
    }
    
    // Close modal
    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }
    
    // Close modals when clicking outside
    window.addEventListener('click', function(event) {
        const archiveModal = document.getElementById('archiveModal');
        const restoreModal = document.getElementById('restoreModal');
        
        if (event.target === archiveModal) {
            closeModal('archiveModal');
        }
        
        if (event.target === restoreModal) {
            closeModal('restoreModal');
        }
    });
</script>

<?php
// Include footer
include_once __DIR__ . '../includes/footer.php';
?>
