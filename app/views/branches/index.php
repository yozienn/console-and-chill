<?php
require_once __DIR__ . '/../../controllers/BranchController.php';

// Create branch controller instance
$branchController = new BranchController();

// Get all branches
$branches = $branchController->getAllBranches();

// Include header
include_once __DIR__ . '/../includes/header.php'; 
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-primary">Branches</h1>
        <a href="create.php" class="px-4 py-2 bg-secondary text-white rounded-md hover:bg-secondary/90 transition-all">Add New Branch</a>
    </div>

    <?php if (empty($branches)): ?>
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6" role="alert">
            <p>No branches found. Please add a new branch.</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg overflow-hidden">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="py-3 px-4 text-left">ID</th>
                        <th class="py-3 px-4 text-left">Name</th>
                        <th class="py-3 px-4 text-left">Location</th>
                        <th class="py-3 px-4 text-left">Description</th>
                        <th class="py-3 px-4 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($branches as $branch): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4"><?php echo $branch['id']; ?></td>
                            <td class="py-3 px-4"><?php echo $branch['name']; ?></td>
                            <td class="py-3 px-4"><?php echo $branch['location']; ?></td>
                            <td class="py-3 px-4"><?php echo substr($branch['description'], 0, 50) . '...'; ?></td>
                            <td class="py-3 px-4">
                                <div class="flex space-x-2">
                                    <a href="view.php?id=<?php echo $branch['id']; ?>" class="text-blue-500 hover:text-blue-700">View</a>
                                    <a href="edit.php?id=<?php echo $branch['id']; ?>" class="text-green-500 hover:text-green-700">Edit</a>
                                    <a href="delete.php?id=<?php echo $branch['id']; ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure you want to delete this branch?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php
// Include footer
include_once __DIR__ . '/../includes/footer.php'; 
?>

