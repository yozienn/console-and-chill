<?php
// Set the current page for sidebar highlighting
$currentPage = 'bookings';
$pageTitle = 'Booking/Reservation Management';

// Include database and models
require_once __DIR__ . '/../../models/Database.php';
require_once __DIR__ . '/../../models/Booking.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Room.php';
require_once __DIR__ . '/../../models/Payment.php';
require_once __DIR__ . '/../../models/Branch.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize objects
$booking = new Booking($db);
$user = new User($db);
$room = new Room($db);
$payment = new Payment($db);
$branch = new Branch($db);

// Process form submissions for status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status') {
        $bookingId = $_POST['booking_id'] ?? 0;
        $newStatus = $_POST['booking_status'] ?? '';
        $failureReason = $_POST['failure_reason'] ?? '';
        
        if ($bookingId && $newStatus) {
            // Determine payment status based on booking status
            $newPaymentStatus = '';
            
            if ($newStatus === 'confirmed') {
                $newPaymentStatus = 'accepted';
            } elseif ($newStatus === 'failed') {
                $newPaymentStatus = 'failed';
                
                // Check if failure reason is provided
                if (empty($failureReason)) {
                    $errorMessage = "A failure reason is required when setting status to Failed.";
                    // Don't proceed with the update
                    $newStatus = '';
                    $newPaymentStatus = '';
                }
            } elseif ($newStatus === 'cancelled') {
                $newPaymentStatus = 'refunded';
                
                // Check if refund proof is provided
                if (!isset($_FILES['refund_proof']) || $_FILES['refund_proof']['error'] !== 0) {
                    $errorMessage = "A refund proof image is required when cancelling a booking.";
                    // Don't proceed with the update
                    $newStatus = '';
                    $newPaymentStatus = '';
                }
            }
            
            if ($newStatus && $newPaymentStatus) {
                // Update booking status
                $booking->updateStatus($bookingId, $newStatus);
                
                // Update booking payment status
                $booking->updatePaymentStatus($bookingId, $newPaymentStatus);
                
                // If there are payments for this booking, update their status too
                if ($payment) {
                    $bookingPayments = $payment->getBookingPayments($bookingId);
                    if ($bookingPayments && count($bookingPayments) > 0) {
                        foreach ($bookingPayments as $bookingPayment) {
                            $payment->updatePaymentStatus($bookingPayment['id'], $newPaymentStatus);
                            
                            // If payment status is failed, save the failure reason
                            if ($newPaymentStatus === 'failed' && !empty($failureReason)) {
                                $payment->updateFailureReason($bookingPayment['id'], $failureReason);
                            }
                        }
                    }
                    
                    // If payment status is refunded, handle refund proof upload
                    if ($newPaymentStatus === 'refunded') {
                        if (isset($_FILES['refund_proof']) && $_FILES['refund_proof']['error'] === 0) {
                            $allowed = ["jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png"];
                            $filename = $_FILES["refund_proof"]["name"];
                            $filetype = $_FILES["refund_proof"]["type"];
                            $filesize = $_FILES["refund_proof"]["size"];
                            
                            // Verify file extension
                            $ext = pathinfo($filename, PATHINFO_EXTENSION);
                            if (array_key_exists($ext, $allowed)) {
                                // Verify file size - 5MB maximum
                                $maxsize = 5 * 1024 * 1024;
                                if ($filesize <= $maxsize) {
                                    // Create directory if it doesn't exist
                                    $target_dir = __DIR__ . "/../../../images/refunds/";
                                    if (!is_dir($target_dir)) {
                                        mkdir($target_dir, 0777, true);
                                    }
                                    
                                    // Create a unique filename
                                    $new_filename = 'refund_' . $bookingId . '_' . uniqid() . '.' . $ext;
                                    $target_file = $target_dir . $new_filename;
                                    
                                    // Upload file
                                    if (move_uploaded_file($_FILES["refund_proof"]["tmp_name"], $target_file)) {
                                        // Save refund proof path to the most recent payment
                                        if (!empty($bookingPayments)) {
                                            $latestPayment = $bookingPayments[0]; // Assuming the first one is the most recent
                                            $payment->updateRefundProof($latestPayment['id'], 'images/refunds/' . $new_filename);
                                        } else {
                                            // Create a new payment record for the refund if no payments exist
                                            $bookingData = $booking->getBooking($bookingId);
                                            $payment->booking_id = $bookingId;
                                            $payment->amount = $bookingData['total_price'] ?? 0;
                                            $payment->payment_method = 'refund';
                                            $payment->payment_date = date('Y-m-d H:i:s');
                                            $payment->payment_status = 'refunded';
                                            $payment->payment_proof = 'images/refunds/' . $new_filename;
                                            $payment->transaction_id = 'REF-' . uniqid();
                                            $payment->create();
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                
                // Set success message
                $successMessage = "Booking #$bookingId has been updated successfully.";
            }
        }
    }
}

// Get all branches for the filter
$branches = $branch->readAll();
$branchList = [];
while ($branchRow = $branches->fetch(PDO::FETCH_ASSOC)) {
    $branchList[] = $branchRow;
}

// Branch filter
$branchFilter = isset($_GET['branch']) ? (int)$_GET['branch'] : 0;

// Status filter
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';

// Get all bookings for counting purposes
$allBookings = $booking->getRecentBookings(1000, $branchFilter, $statusFilter); // Using a large number to get all bookings

// Count bookings by status
$totalBookings = count($allBookings);
$confirmedBookings = 0;
$pendingBookings = 0;
$cancelledBookings = 0;

foreach ($allBookings as $bookingItem) {
    if (isset($bookingItem['status'])) {
        if (strtolower($bookingItem['status']) === 'confirmed') {
            $confirmedBookings++;
        } else if (strtolower($bookingItem['status']) === 'pending') {
            $pendingBookings++;
        } else if (strtolower($bookingItem['status']) === 'cancelled') {
            $cancelledBookings++;
        }
    }
}

// Pagination setup
$bookingsPerPage = 10;
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$currentPage = max(1, $currentPage); // Ensure page is at least 1
$totalPages = ceil($totalBookings / $bookingsPerPage);
$currentPage = min($currentPage, $totalPages); // Ensure page doesn't exceed total pages
$offset = ($currentPage - 1) * $bookingsPerPage;

// Get paginated bookings for display in the table
$recentBookings = $booking->getPaginatedBookings($bookingsPerPage, $offset, $branchFilter, $statusFilter);

// Include the header (which also includes the sidebar)
include_once __DIR__ . '../includes/header.php';
?>

<!-- View Booking Modal -->
<div id="viewBookingModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="flex justify-between items-center border-b pb-3 mb-4 border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Booking Details</h3>
            <button type="button" onclick="closeModal('viewBookingModal')" class="text-gray-400 hover:text-gray-500">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div id="bookingDetails" class="mt-4 overflow-y-auto max-h-[70vh]">
            <!-- Booking details will be loaded here via AJAX -->
            <div class="flex justify-center">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Status Modal -->
<div id="editStatusModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-2/5 shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="flex justify-between items-center border-b pb-3 mb-4 border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Update Booking Status</h3>
            <button type="button" onclick="closeModal('editStatusModal')" class="text-gray-400 hover:text-gray-500">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <form id="updateStatusForm" method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update_status">
            <input type="hidden" id="edit_booking_id" name="booking_id" value="">
            
            <div class="mb-4">
                <label for="booking_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Booking Status</label>
                <select id="booking_status" name="booking_status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
                    <option value="pending">Pending</option>
                    <option value="confirmed">Accepted</option>
                    <option value="failed">Failed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    <span class="font-medium text-green-600">Accepted</span>: Sets payment status to "Accepted"<br>
                    <span class="font-medium text-red-600">Failed</span>: Sets payment status to "Failed" (requires reason)<br>
                    <span class="font-medium text-blue-600">Cancelled</span>: Sets payment status to "Refunded" (requires refund proof)
                </p>
            </div>
            
            <!-- Conditional field for failed payment reason -->
            <div id="failedReasonContainer" class="mb-4 hidden">
                <label for="failure_reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Failure Reason <span class="text-red-500">*</span></label>
                <textarea id="failure_reason" name="failure_reason" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white" placeholder="Enter the reason why the booking failed"></textarea>
            </div>
            
            <!-- Conditional field for refund proof (hidden by default, only shown for cancelled status) -->
            <div id="refundProofContainer" class="mb-4 hidden">
                <label for="refund_proof" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Refund Proof <span class="text-red-500">*</span></label>
                <input type="file" id="refund_proof" name="refund_proof" accept="image/*" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Upload an image showing proof of refund (receipt, transaction screenshot, etc.)</p>
            </div>
            
            <!-- Error message display -->
            <?php if (isset($errorMessage)): ?>
            <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
                <?php echo $errorMessage; ?>
            </div>
            <?php endif; ?>
            
            <div class="flex justify-end">
                <button type="button" onclick="closeModal('editStatusModal')" class="mr-2 px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Update Status
                </button>
            </div>
        </form>
    </div>
</div>

<main class="flex-1">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <!-- Header with New Booking and Filter buttons -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Bookings</h1>
                <div class="flex space-x-2">
                    <button id="filterButton" class="flex items-center px-4 py-2 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd" />
                        </svg>
                        Filter
                    </button>
                </div>
            </div>

            <!-- Success Message -->
            <?php if (isset($successMessage)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                <span class="block sm:inline"><?php echo $successMessage; ?></span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <title>Close</title>
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </span>
            </div>
            <?php endif; ?>

            <!-- Filters -->
            <div id="filterPanel" class="bg-white dark:bg-gray-800 shadow rounded-lg p-4 mb-6 <?php echo isset($_GET['branch']) || isset($_GET['status']) ? '' : 'hidden'; ?>">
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
                            <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo $statusFilter === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="cancelled" <?php echo $statusFilter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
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

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-6">
                <!-- Total Bookings -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5 flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 dark:bg-blue-900 rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 dark:text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Bookings</p>
                            <p class="text-3xl font-semibold text-gray-900 dark:text-white"><?php echo $totalBookings; ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Confirmed -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5 flex items-center">
                        <div class="flex-shrink-0 bg-green-100 dark:bg-green-900 rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 dark:text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Confirmed</p>
                            <p class="text-3xl font-semibold text-gray-900 dark:text-white"><?php echo $confirmedBookings; ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Pending -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5 flex items-center">
                        <div class="flex-shrink-0 bg-yellow-100 dark:bg-yellow-900 rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600 dark:text-yellow-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Pending</p>
                            <p class="text-3xl font-semibold text-gray-900 dark:text-white"><?php echo $pendingBookings; ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Cancelled -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5 flex items-center">
                        <div class="flex-shrink-0 bg-red-100 dark:bg-red-900 rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600 dark:text-red-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cancelled</p>
                            <p class="text-3xl font-semibold text-gray-900 dark:text-white"><?php echo $cancelledBookings; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bookings Table -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-md">
                <div class="px-4 py-5 border-b border-gray-200 dark:border-gray-700 sm:px-6 flex justify-between items-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">Recent Bookings</h3>
                    <div class="relative">
                        <input type="text" id="search-input" placeholder="Search bookings..." class="w-64 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 pl-10">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Booking ID</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Guest</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Room</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Amount</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Payment Status</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <?php foreach ($recentBookings as $bookingItem):
                                $roomData = isset($bookingItem['room_id']) ? $room->getRoom($bookingItem['room_id']) : null;
                                
                                // Get guest initials for avatar
                                $initials = '?';
                                $guestName = trim(($bookingItem['first_name'] ?? '') . ' ' . ($bookingItem['last_name'] ?? ''));
                                
                                if (!empty($guestName)) {
                                    $nameParts = explode(' ', $guestName);
                                    if (count($nameParts) >= 2) {
                                        $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[count($nameParts) - 1], 0, 1));
                                    } elseif (count($nameParts) == 1 && !empty($nameParts[0])) {
                                        $initials = strtoupper(substr($nameParts[0], 0, 1));
                                    }
                                } elseif (!empty($bookingItem['guest_name'])) {
                                    $nameParts = explode(' ', trim($bookingItem['guest_name']));
                                    if (count($nameParts) >= 2) {
                                        $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[count($nameParts) - 1], 0, 1));
                                    } elseif (count($nameParts) == 1 && !empty($nameParts[0])) {
                                        $initials = strtoupper(substr($nameParts[0], 0, 1));
                                    }
                                }
                                
                                // Get email
                                $guestEmail = !empty($bookingItem['guest_email']) ? $bookingItem['guest_email'] : 
                                            (!empty($bookingItem['email']) ? $bookingItem['email'] : 'No email');
                            ?>
                            <tr class="booking-row">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">#<?php echo htmlspecialchars($bookingItem['booking_reference'] ?? 'BK-' . $bookingItem['id']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center text-gray-700 dark:text-gray-300 font-bold">
                                                <?php echo $initials; ?>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white guest-name">
                                                <?php 
                                                if (!empty($guestName)) {
                                                    echo htmlspecialchars($guestName);
                                                } elseif (!empty($bookingItem['guest_name'])) {
                                                    echo htmlspecialchars($bookingItem['guest_name']);
                                                } else {
                                                    echo 'Guest';
                                                }
                                                ?>
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                <?php echo htmlspecialchars($guestEmail); ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 room-name">
                                    <?php echo htmlspecialchars($bookingItem['room_name'] ?? ($roomData ? $roomData['name'] : 'Unknown')); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    ₱<?php echo number_format($bookingItem['total_price'] ?? 0, 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    <?php 
                                    if (isset($bookingItem['status'])) {
                                        if (strtolower($bookingItem['status']) === 'confirmed') {
                                            echo 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200';
                                        } elseif (strtolower($bookingItem['status']) === 'pending') {
                                            echo 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200';
                                        } elseif (strtolower($bookingItem['status']) === 'cancelled') {
                                            echo 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200';
                                        } else {
                                            echo 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
                                        }
                                    } else {
                                        echo 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
                                    }
                                    ?>">
                                        <?php echo ucfirst($bookingItem['status'] ?? 'Unknown'); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    <?php 
                                    if (isset($bookingItem['payment_status'])) {
                                        if (strtolower($bookingItem['payment_status']) === 'paid') {
                                            echo 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200';
                                        } elseif (strtolower($bookingItem['payment_status']) === 'pending') {
                                            echo 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200';
                                        } elseif (strtolower($bookingItem['payment_status']) === 'refunded') {
                                            echo 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200';
                                        } elseif (strtolower($bookingItem['payment_status']) === 'failed') {
                                            echo 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200';
                                        } else {
                                            echo 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
                                        }
                                    } else {
                                        echo 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
                                    }
                                    ?>">
                                        <?php echo ucfirst($bookingItem['payment_status'] ?? 'Unknown'); ?>
                                    </span>
                                </td>
                                <!--Action-->
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <button onclick="viewBookingDetails(<?php echo $bookingItem['id']; ?>)" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300" title="View Details">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                        <button onclick="editBookingStatus(<?php echo $bookingItem['id']; ?>, '<?php echo $bookingItem['status'] ?? ''; ?>')" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300" title="Edit Status">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="px-4 py-3 flex items-center justify-between border-t border-gray-200 dark:border-gray-700 sm:px-6">
                    <div class="text-sm text-gray-500 dark:text-gray-400">
                        Showing <?php echo ($currentPage - 1) * $bookingsPerPage + 1; ?> to <?php echo min($currentPage * $bookingsPerPage, $totalBookings); ?> of <?php echo $totalBookings; ?> bookings
                    </div>
                    <div class="flex-1 flex justify-end">
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            <?php if ($currentPage > 1): ?>
                            <a href="?page=<?php echo $currentPage - 1; ?><?php echo $branchFilter ? '&branch=' . $branchFilter : ''; ?><?php echo $statusFilter ? '&status=' . $statusFilter : ''; ?>" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <span class="sr-only">Previous</span>
                                Previous
                            </a>
                            <?php else: ?>
                            <span class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-sm font-medium text-gray-400 dark:text-gray-500 cursor-not-allowed">
                                <span class="sr-only">Previous</span>
                                Previous
                            </span>
                            <?php endif; ?>
                            
                            <?php
                            // Display page numbers
                            $startPage = max(1, $currentPage - 2);
                            $endPage = min($totalPages, $startPage + 4);
                            
                            if ($startPage > 1) {
                                echo '<a href="?page=1' . ($branchFilter ? '&branch=' . $branchFilter : '') . ($statusFilter ? '&status=' . $statusFilter : '') . '" class="relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700">1</a>';
                                if ($startPage > 2) {
                                    echo '<span class="relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400">...</span>';
                                }
                            }
                            
                            for ($i = $startPage; $i <= $endPage; $i++) {
                                if ($i == $currentPage) {
                                    echo '<a href="?page=' . $i . ($branchFilter ? '&branch=' . $branchFilter : '') . ($statusFilter ? '&status=' . $statusFilter : '') . '" aria-current="page" class="z-10 bg-indigo-50 dark:bg-indigo-900 border-indigo-500 dark:border-indigo-500 text-indigo-600 dark:text-white relative inline-flex items-center px-4 py-2 border text-sm font-medium">' . $i . '</a>';
                                } else {
                                    echo '<a href="?page=' . $i . ($branchFilter ? '&branch=' . $branchFilter : '') . ($statusFilter ? '&status=' . $statusFilter : '') . '" class="bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 relative inline-flex items-center px-4 py-2 border text-sm font-medium">' . $i . '</a>';
                                }
                            }
                            
                            if ($endPage < $totalPages) {
                                if ($endPage < $totalPages - 1) {
                                    echo '<span class="relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400">...</span>';
                                }
                                echo '<a href="?page=' . $totalPages . ($branchFilter ? '&branch=' . $branchFilter : '') . ($statusFilter ? '&status=' . $statusFilter : '') . '" class="relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700">' . $totalPages . '</a>';
                            }
                            ?>
                            
                            <?php if ($currentPage < $totalPages): ?>
                            <a href="?page=<?php echo $currentPage + 1; ?><?php echo $branchFilter ? '&branch=' . $branchFilter : ''; ?><?php echo $statusFilter ? '&status=' . $statusFilter : ''; ?>" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700">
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
            </div>
        </div>
    </div>
</main>

<!-- JavaScript for modal functionality -->
<script>
    // Function to open the view booking modal and load booking details
    function viewBookingDetails(bookingId) {
        // Show the modal
        document.getElementById('viewBookingModal').classList.remove('hidden');
        
        // Load booking details via AJAX
        fetch(`get_booking_details.php?id=${bookingId}`)
            .then(response => response.text())
            .then(data => {
                document.getElementById('bookingDetails').innerHTML = data;
            
            // Add event listener to the Update Status button in the modal
            const updateStatusBtn = document.getElementById('bookingDetails').querySelector('button');
            if (updateStatusBtn) {
                updateStatusBtn.addEventListener('click', function() {
                    // Close the view modal
                    document.getElementById('viewBookingModal').classList.add('hidden');
                });
            }
        })
            .catch(error => {
                document.getElementById('bookingDetails').innerHTML = `<div class="text-red-500">Error loading booking details: ${error.message}</div>`;
            });
    }
    
    // Function to open the edit status modal
    function editBookingStatus(bookingId, currentStatus) {
        // Set the booking ID in the form
        document.getElementById('edit_booking_id').value = bookingId;
        
        // Set current values in the dropdown
        if (currentStatus) {
            document.getElementById('booking_status').value = currentStatus.toLowerCase();
        }
        
        // Show/hide conditional fields based on current status
        toggleConditionalFields(currentStatus.toLowerCase());
        
        // Show the modal
        document.getElementById('editStatusModal').classList.remove('hidden');
    }
    
    // Function to toggle conditional fields based on booking status
    function toggleConditionalFields(status) {
        const failedReasonContainer = document.getElementById('failedReasonContainer');
        const refundProofContainer = document.getElementById('refundProofContainer');
        
        // Hide all conditional fields first
        failedReasonContainer.classList.add('hidden');
        refundProofContainer.classList.add('hidden');
        
        // Show relevant fields based on status
        if (status === 'failed') {
            failedReasonContainer.classList.remove('hidden');
        } else if (status === 'cancelled') {
            refundProofContainer.classList.remove('hidden');
        }
    }
    
    // Add event listeners to status dropdown
    document.addEventListener('DOMContentLoaded', function() {
        const bookingStatusSelect = document.getElementById('booking_status');
        
        if (bookingStatusSelect) {
            bookingStatusSelect.addEventListener('change', function() {
                toggleConditionalFields(this.value);
            });
        }
        
        // Form validation
        const updateStatusForm = document.getElementById('updateStatusForm');
        if (updateStatusForm) {
            updateStatusForm.addEventListener('submit', function(event) {
                const bookingStatus = document.getElementById('booking_status').value;
                
                if (bookingStatus === 'failed') {
                    const failureReason = document.getElementById('failure_reason').value.trim();
                    if (!failureReason) {
                        event.preventDefault();
                        alert('Please provide a failure reason when setting status to Failed.');
                        return false;
                    }
                } else if (bookingStatus === 'cancelled') {
                    const refundProof = document.getElementById('refund_proof').files;
                    if (refundProof.length === 0) {
                        event.preventDefault();
                        alert('Please upload a refund proof image when cancelling a booking.');
                        return false;
                    }
                }
                
                return true;
            });
        }
        
        // Set up search functionality
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                const bookingRows = document.querySelectorAll('.booking-row');
                
                bookingRows.forEach(function(row) {
                    const bookingId = row.querySelector('td:first-child').textContent.toLowerCase();
                    const guestName = row.querySelector('.guest-name').textContent.toLowerCase();
                    const roomName = row.querySelector('.room-name').textContent.toLowerCase();
                    
                    if (bookingId.includes(searchTerm) || 
                        guestName.includes(searchTerm) || 
                        roomName.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
    });
    
    // Function to close any modal
    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }
    
    // Close modals when clicking outside
    window.onclick = function(event) {
        const viewModal = document.getElementById('viewBookingModal');
        const editModal = document.getElementById('editStatusModal');
        
        if (event.target === viewModal) {
            viewModal.classList.add('hidden');
        }
        
        if (event.target === editModal) {
            editModal.classList.add('hidden');
        }
    }
    
    // Toggle filter panel
    document.getElementById('filterButton').addEventListener('click', function() {
        const filterPanel = document.getElementById('filterPanel');
        filterPanel.classList.toggle('hidden');
    });
</script>

<?php include_once __DIR__ . '../includes/footer.php'; ?>