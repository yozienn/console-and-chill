<?php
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

// Check if booking ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo '<div class="text-red-500 p-4">Error: No booking ID provided.</div>';
    exit;
}

$bookingId = $_GET['id'];
$bookingData = $booking->getBooking($bookingId);

if (!$bookingData) {
    echo '<div class="text-red-500 p-4">Error: Booking not found.</div>';
    exit;
}

// Get room data
$roomData = null;
if (isset($bookingData['room_id'])) {
    $roomData = $room->getRoom($bookingData['room_id']);
}

// Get branch data if room has branch_id
$branchData = null;
if ($roomData && isset($roomData['branch_id'])) {
    $branch->id = $roomData['branch_id'];
    if ($branch->readOne()) {
        $branchData = [
            'id' => $branch->id,
            'name' => $branch->name,
            'location' => $branch->location
        ];
    }
}

// Get payment data
$paymentData = [];
if ($payment) {
    $paymentData = $payment->getBookingPayments($bookingId);
}

// Format dates
$checkInDate = isset($bookingData['check_in']) ? $bookingData['check_in'] : 
              (isset($bookingData['start_date']) ? $bookingData['start_date'] : null);

$checkOutDate = isset($bookingData['check_out']) ? $bookingData['check_out'] : 
               (isset($bookingData['end_date']) ? $bookingData['end_date'] : null);

// Calculate nights
$nights = 0;
if ($checkInDate && $checkOutDate) {
    $nights = floor((strtotime($checkOutDate) - strtotime($checkInDate)) / (60 * 60 * 24));
}

// Get guest name
$guestName = trim(($bookingData['first_name'] ?? '') . ' ' . ($bookingData['last_name'] ?? ''));
if (empty($guestName) && !empty($bookingData['guest_name'])) {
    $guestName = $bookingData['guest_name'];
}

// Get guest email
$guestEmail = !empty($bookingData['email']) ? $bookingData['email'] : 
             (!empty($bookingData['guest_email']) ? $bookingData['guest_email'] : '');

// Get guest phone
$guestPhone = !empty($bookingData['phone']) ? $bookingData['phone'] : 
             (!empty($bookingData['guest_phone']) ? $bookingData['guest_phone'] : '');

// Get booking status class
$statusClass = 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
if (isset($bookingData['status'])) {
    if (strtolower($bookingData['status']) === 'confirmed') {
        $statusClass = 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200';
    } elseif (strtolower($bookingData['status']) === 'pending') {
        $statusClass = 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200';
    } elseif (strtolower($bookingData['status']) === 'cancelled') {
        $statusClass = 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200';
    }
}

// Get payment status class
$paymentStatusClass = 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
if (isset($bookingData['payment_status'])) {
    if (strtolower($bookingData['payment_status']) === 'paid') {
        $paymentStatusClass = 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200';
    } elseif (strtolower($bookingData['payment_status']) === 'pending') {
        $paymentStatusClass = 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200';
    } elseif (strtolower($bookingData['payment_status']) === 'refunded') {
        $paymentStatusClass = 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200';
    } elseif (strtolower($bookingData['payment_status']) === 'failed') {
        $paymentStatusClass = 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200';
    }
}
?>

<div class="bg-white dark:bg-gray-800 rounded-lg overflow-hidden">
    <!-- Booking Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-800 dark:to-purple-800 p-6 text-white">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center">
            <div>
                <h2 class="text-2xl font-bold"><?php echo htmlspecialchars($bookingData['booking_reference'] ?? 'BK-' . $bookingData['id']); ?></h2>
                <p class="text-indigo-100 mt-1">Booking ID: <?php echo htmlspecialchars($bookingData['id']); ?></p>
            </div>
            <div class="mt-4 md:mt-0 flex items-center">
                <span class="px-3 py-1 rounded-full text-sm font-semibold <?php echo $statusClass; ?>">
                    <?php echo ucfirst($bookingData['status'] ?? 'Unknown'); ?>
                </span>
                <span class="ml-3 px-3 py-1 rounded-full text-sm font-semibold <?php echo $paymentStatusClass; ?>">
                    <?php echo ucfirst($bookingData['payment_status'] ?? 'Unknown'); ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Booking Content -->
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div>
                <!-- Guest Information -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Guest Information
                    </h3>
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                        <div class="flex items-center mb-3">
                            <div class="h-12 w-12 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-indigo-600 dark:text-indigo-300 font-bold text-lg">
                                <?php 
                                $initials = '?';
                                if (!empty($guestName)) {
                                    $nameParts = explode(' ', $guestName);
                                    if (count($nameParts) >= 2) {
                                        $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[count($nameParts) - 1], 0, 1));
                                    } elseif (count($nameParts) == 1 && !empty($nameParts[0])) {
                                        $initials = strtoupper(substr($nameParts[0], 0, 1));
                                    }
                                }
                                echo $initials;
                                ?>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-medium text-gray-900 dark:text-white">
                                    <?php echo htmlspecialchars($guestName ?: 'Guest'); ?>
                                </h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    <?php echo htmlspecialchars($bookingData['user_id'] ? 'Registered User' : 'Guest Booking'); ?>
                                </p>
                            </div>
                        </div>
                        
                        <div class="space-y-2">
                            <?php if (!empty($guestEmail)): ?>
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span class="text-gray-700 dark:text-gray-300"><?php echo htmlspecialchars($guestEmail); ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($guestPhone)): ?>
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span class="text-gray-700 dark:text-gray-300"><?php echo htmlspecialchars($guestPhone); ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (isset($bookingData['guests']) && $bookingData['guests'] > 0): ?>
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span class="text-gray-700 dark:text-gray-300"><?php echo htmlspecialchars($bookingData['guests']); ?> Guests</span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Booking Details -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Booking Details
                    </h3>
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                        <div class="space-y-3">
                            <?php if ($checkInDate && $checkOutDate): ?>
                            <div class="flex justify-between">
                                <div class="flex flex-col">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Check-in</span>
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">
                                        <?php echo date('M d, Y', strtotime($checkInDate)); ?>
                                    </span>
                                </div>
                                <div class="flex items-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </div>
                                <div class="flex flex-col text-right">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Check-out</span>
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">
                                        <?php echo date('M d, Y', strtotime($checkOutDate)); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-center py-2 border-t border-b border-gray-200 dark:border-gray-600">
                                <span class="text-indigo-600 dark:text-indigo-400 font-medium">
                                    <?php echo $nights; ?> Night<?php echo $nights !== 1 ? 's' : ''; ?>
                                </span>
                            </div>
                            <?php endif; ?>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 dark:text-gray-400">Created</span>
                                <span class="text-gray-700 dark:text-gray-300">
                                    <?php echo isset($bookingData['created_at']) ? date('M d, Y H:i', strtotime($bookingData['created_at'])) : 'N/A'; ?>
                                </span>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 dark:text-gray-400">Last Updated</span>
                                <span class="text-gray-700 dark:text-gray-300">
                                    <?php echo isset($bookingData['updated_at']) ? date('M d, Y H:i', strtotime($bookingData['updated_at'])) : 'N/A'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column -->
            <div>
                <!-- Room Information -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Room Information
                    </h3>
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg overflow-hidden">
                        <?php if ($roomData && isset($roomData['image'])): ?>
                        <div class="h-48 overflow-hidden">
                            <img src="<?php echo '../../../' . htmlspecialchars($roomData['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($roomData['name'] ?? 'Room Image'); ?>" 
                                 class="w-full h-full object-cover">
                        </div>
                        <?php endif; ?>
                        
                        <div class="p-4">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-2">
                                <?php echo htmlspecialchars($roomData['name'] ?? $bookingData['room_name'] ?? 'Unknown Room'); ?>
                            </h4>
                            
                            <?php if ($branchData): ?>
                            <div class="flex items-center mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="text-gray-700 dark:text-gray-300">
                                    <?php echo htmlspecialchars($branchData['name']); ?> - <?php echo htmlspecialchars($branchData['location']); ?>
                                </span>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (isset($roomData['description'])): ?>
                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-3">
                                <?php echo htmlspecialchars($roomData['description']); ?>
                            </p>
                            <?php endif; ?>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 dark:text-gray-400">Room Price</span>
                                <span class="text-gray-700 dark:text-gray-300 font-medium">
                                    ₱<?php echo number_format($roomData['price'] ?? 0, 2); ?> / night
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Information -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Payment Information
                    </h3>
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 dark:text-gray-400">Room Rate</span>
                                <span class="text-gray-700 dark:text-gray-300">
                                    ₱<?php echo number_format($roomData['price'] ?? 0, 2); ?> x <?php echo $nights; ?> nights
                                </span>
                            </div>
                            
                            <?php if (isset($bookingData['total_price'])): ?>
                            <div class="flex justify-between items-center pt-3 border-t border-gray-200 dark:border-gray-600">
                                <span class="text-gray-900 dark:text-white font-medium">Total Amount</span>
                                <span class="text-gray-900 dark:text-white font-bold">
                                    ₱<?php echo number_format($bookingData['total_price'], 2); ?>
                                </span>
                            </div>
                            <?php endif; ?>
                            
                            <div class="pt-3 border-t border-gray-200 dark:border-gray-600">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-900 dark:text-white font-medium">Payment Status</span>
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold <?php echo $paymentStatusClass; ?>">
                                        <?php echo ucfirst($bookingData['payment_status'] ?? 'Unknown'); ?>
                                    </span>
                                </div>
                                
                                <?php if (!empty($paymentData)): ?>
                                <div class="mt-3">
                                    <h5 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment History</h5>
                                    <div class="space-y-2">
                                        <?php foreach ($paymentData as $paymentItem): ?>
                                        <div class="flex justify-between items-center text-sm">
                                            <div>
                                                <span class="text-gray-600 dark:text-gray-400">
                                                    <?php echo date('M d, Y', strtotime($paymentItem['payment_date'])); ?>
                                                </span>
                                                <span class="text-gray-500 dark:text-gray-400 ml-2">
                                                    (<?php echo ucfirst($paymentItem['payment_method'] ?? 'Unknown'); ?>)
                                                </span>
                                            </div>
                                            <span class="text-gray-700 dark:text-gray-300 font-medium">
                                                ₱<?php echo number_format($paymentItem['amount'], 2); ?>
                                            </span>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php if (!empty($paymentData)): ?>
                                <!-- Payment Proof Section -->
                                <div class="mt-4 pt-3 border-t border-gray-200 dark:border-gray-600">
                                    <h5 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment Proof</h5>
                                    
                                    <?php
                                    $hasPaymentProof = false;
                                    foreach ($paymentData as $paymentItem):
                                        if (!empty($paymentItem['payment_proof'])):
                                            $hasPaymentProof = true;
                                    ?>
                                    <div class="mb-3">
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">
                                            <?php echo date('M d, Y', strtotime($paymentItem['payment_date'])); ?> - 
                                            <?php echo ucfirst($paymentItem['payment_method'] ?? 'Unknown'); ?> - 
                                            ₱<?php echo number_format($paymentItem['amount'], 2); ?>
                                        </p>
                                        <div class="mt-2 border border-gray-200 dark:border-gray-600 rounded-lg overflow-hidden">
                                            <a href="<?php echo '../../../' . htmlspecialchars($paymentItem['payment_proof']); ?>" target="_blank" class="block">
                                                <img src="<?php echo '../../../' . htmlspecialchars($paymentItem['payment_proof']); ?>" 
                                                     alt="Payment Proof" 
                                                     class="w-full h-auto max-h-48 object-contain bg-white dark:bg-gray-900 p-1">
                                            </a>
                                            <div class="bg-gray-50 dark:bg-gray-700 p-2 text-center">
                                                <a href="<?php echo '../../../' . htmlspecialchars($paymentItem['payment_proof']); ?>" 
                                                   target="_blank" 
                                                   class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline">
                                                    View Full Image
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    
                                    if (!$hasPaymentProof):
                                    ?>
                                    <div class="text-center py-4 text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p>No payment proof available</p>
                                    </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Refund Proof Section (if applicable) -->
                                <?php 
                                $hasRefundProof = false;
                                foreach ($paymentData as $paymentItem):
                                    if (!empty($paymentItem['refund_proof']) && strtolower($paymentItem['payment_status']) === 'refunded'):
                                        $hasRefundProof = true;
                                ?>
                                <div class="mt-4 pt-3 border-t border-gray-200 dark:border-gray-600">
                                    <h5 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Refund Proof</h5>
                                    <div class="mb-3">
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">
                                            <?php echo date('M d, Y', strtotime($paymentItem['payment_date'])); ?> - 
                                            Refunded Amount: ₱<?php echo number_format($paymentItem['amount'], 2); ?>
                                        </p>
                                        <div class="mt-2 border border-gray-200 dark:border-gray-600 rounded-lg overflow-hidden">
                                            <a href="<?php echo '../../../' . htmlspecialchars($paymentItem['refund_proof']); ?>" target="_blank" class="block">
                                                <img src="<?php echo '../../../' . htmlspecialchars($paymentItem['refund_proof']); ?>" 
                                                     alt="Refund Proof" 
                                                     class="w-full h-auto max-h-48 object-contain bg-white dark:bg-gray-900 p-1">
                                            </a>
                                            <div class="bg-gray-50 dark:bg-gray-700 p-2 text-center">
                                                <a href="<?php echo '../../../' . htmlspecialchars($paymentItem['refund_proof']); ?>" 
                                                   target="_blank" 
                                                   class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline">
                                                    View Full Image
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                                        break; // Show only the first refund proof
                                    endif;
                                endforeach; 
                                ?>

                                <!-- Payment Failure Reason (if applicable) -->
                                <?php 
                                $hasFailureReason = false;
                                foreach ($paymentData as $paymentItem):
                                    if (!empty($paymentItem['failure_reason']) && strtolower($paymentItem['payment_status']) === 'failed'):
                                        $hasFailureReason = true;
                                ?>
                                <div class="mt-4 pt-3 border-t border-gray-200 dark:border-gray-600">
                                    <h5 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment Failure Reason</h5>
                                    <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg p-3">
                                        <p class="text-sm text-red-800 dark:text-red-200">
                                            <?php echo nl2br(htmlspecialchars($paymentItem['failure_reason'])); ?>
                                        </p>
                                        <p class="text-xs text-red-600 dark:text-red-300 mt-2">
                                            Failed on: <?php echo date('M d, Y', strtotime($paymentItem['payment_date'])); ?>
                                        </p>
                                    </div>
                                </div>
                                <?php 
                                        break; // Show only the first failure reason
                                    endif;
                                endforeach; 
                                ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Actions Footer -->
    <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 flex justify-end">
        <button onclick="editBookingStatus(<?php echo $bookingData['id']; ?>, '<?php echo $bookingData['status'] ?? ''; ?>', '<?php echo $bookingData['payment_status'] ?? ''; ?>')" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            Update Status
        </button>
    </div>
</div>
