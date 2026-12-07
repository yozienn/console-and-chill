<?php
// Include database connection
require_once __DIR__ . '/../../config/db_connect.php';

// Include required controllers
require_once __DIR__ . '/../../controllers/BookingController.php';

// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: " . $config['base_url'] . "/app/views/auth/login.php");
    exit;
}

// Define baseUrl for consistent usage
$baseUrl = '/CAC';

// Get booking ID from URL parameter
$booking_id = isset($_GET['id']) ? $_GET['id'] : null;

// If no booking ID is provided, redirect to profile page
if (!$booking_id) {
    $_SESSION['booking_error'] = "No booking specified for cancellation.";
    header("Location: " . $baseUrl . "/app/views/user/profile.php#orders");
    exit;
}

// Create BookingController instance
$bookingController = new BookingController();

// Get booking details
$booking = $bookingController->getBookingWithDetails($booking_id);

// If booking doesn't exist or doesn't belong to the current user, redirect to profile page
if (!$booking || $booking['user_id'] != $_SESSION['id']) {
    $_SESSION['booking_error'] = "You don't have permission to cancel this booking.";
    header("Location: " . $baseUrl . "/app/views/user/profile.php#orders");
    exit;
}

// Check for error messages
$error_message = isset($_SESSION['booking_error']) ? $_SESSION['booking_error'] : '';
unset($_SESSION['booking_error']);

// Include the header
include_once __DIR__ . '/../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Booking - Console and Chill</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#341f0e', // Text color
                        secondary: '#6a5d51', // Button color
                        accent: '#6a5d51',    // Accent color
                        background: '#f1f1f1', // Background color
                        dark: '#1f1f1f',      // Dark color for contrast
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                        serif: ['Montserrat', 'serif'],
                    },
                    borderRadius: {
                        'xl': '1rem',
                        '2xl': '1.5rem',
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Background pattern */
        .bg-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%236a5d51' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }
    </style>
</head>
<body class="bg-pattern">
    <div class="min-h-screen pt-32 pb-16 px-4">
        <div class="container mx-auto max-w-3xl">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden animate-fade-in">
                <div class="p-6 bg-red-50 border-b border-red-100">
                    <h1 class="text-2xl font-bold text-red-700 mb-2">Cancel Booking</h1>
                    <p class="text-red-600">Please review the details below before cancelling your booking.</p>
                </div>
                
                <div class="p-6">
                    <!-- Error Message (if any) -->
                    <?php if (!empty($error_message)): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                            <p><?php echo $error_message; ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Booking Details -->
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold text-primary mb-4">Booking Details</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <p class="text-sm text-gray-500">Booking Reference</p>
                                <p class="font-medium"><?php echo htmlspecialchars($booking['booking_reference']); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Status</p>
                                <p class="font-medium"><?php echo ucfirst(htmlspecialchars($booking['status'])); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Room</p>
                                <p class="font-medium"><?php echo htmlspecialchars($booking['room_name']); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Branch</p>
                                <p class="font-medium"><?php echo htmlspecialchars($booking['branch_name']); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Check-in</p>
                                <p class="font-medium"><?php echo date('F j, Y', strtotime($booking['check_in'])); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Check-out</p>
                                <p class="font-medium"><?php echo date('F j, Y', strtotime($booking['check_out'])); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Guests</p>
                                <p class="font-medium">
                                    <?php 
                                    echo $booking['adults'] . ' adult' . ($booking['adults'] > 1 ? 's' : '');
                                    if ($booking['children'] > 0) {
                                        echo ', ' . $booking['children'] . ' child' . ($booking['children'] > 1 ? 'ren' : '');
                                    }
                                    if ($booking['infants'] > 0) {
                                        echo ', ' . $booking['infants'] . ' infant' . ($booking['infants'] > 1 ? 's' : '');
                                    }
                                    if ($booking['pets'] > 0) {
                                        echo ', ' . $booking['pets'] . ' pet' . ($booking['pets'] > 1 ? 's' : '');
                                    }
                                    ?>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Total Amount</p>
                                <p class="font-medium">₱<?php echo number_format($booking['total_price'], 2); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Cancellation Policy -->
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold text-primary mb-4">Cancellation Policy</h2>
                        
                        <?php
                        // Calculate hours until check-in
                        $currentDate = new DateTime();
                        $checkInDate = new DateTime($booking['check_in']);
                        $interval = $currentDate->diff($checkInDate);
                        $hoursDifference = $interval->days * 24 + $interval->h;
                        
                        // Determine refund policy based on time until check-in
                        if ($hoursDifference >= 48) {
                            $policyClass = "bg-green-50 border-green-200 text-green-800";
                            $policyText = "You are eligible for a full refund as you are cancelling more than 48 hours before check-in.";
                            $refundAmount = $booking['total_price'];
                            $refundPercentage = 100;
                        } elseif ($hoursDifference >= 24) {
                            $policyClass = "bg-yellow-50 border-yellow-200 text-yellow-800";
                            $policyText = "You are cancelling between 24-48 hours before check-in. The first night is non-refundable.";
                            
                            // Calculate price for one night
                            $oneNightPrice = $booking['room_price'];
                            
                            // Add extra fees for one night
                            $baseCapacity = isset($booking['capacity']) ? $booking['capacity'] : 2;
                            $totalGuests = $booking['adults'] + $booking['children'];
                            $extraGuests = max(0, $totalGuests - $baseCapacity);
                            $extraGuestFee = $extraGuests * 250;
                            $petFee = $booking['pets'] * 300;
                            
                            $firstNightTotal = $oneNightPrice + $extraGuestFee + $petFee;
                            $refundAmount = max(0, $booking['total_price'] - $firstNightTotal);
                            $refundPercentage = round(($refundAmount / $booking['total_price']) * 100);
                        } else {
                            $policyClass = "bg-red-50 border-red-200 text-red-800";
                            $policyText = "You are cancelling less than 24 hours before check-in. 50% of the total booking amount will be charged.";
                            $refundAmount = $booking['total_price'] * 0.5;
                            $refundPercentage = 50;
                        }
                        ?>
                        
                        <div class="border rounded-lg p-4 <?php echo $policyClass; ?>">
                            <p class="mb-2"><?php echo $policyText; ?></p>
                            <p class="font-semibold">Refund amount: ₱<?php echo number_format($refundAmount, 2); ?> (<?php echo $refundPercentage; ?>% of total)</p>
                        </div>
                    </div>
                    
                    <!-- Cancellation Form -->
                    <form method="POST" action="<?php echo $baseUrl; ?>/app/controllers/BookingController.php" onsubmit="return validateForm();">
                        <input type="hidden" name="action" value="cancel_booking">
                        <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">
                        
                        <div class="mb-6">
                            <label for="cancellation_reason" class="block text-sm font-medium text-gray-700 mb-1">Reason for Cancellation <span class="text-red-500">*</span></label>
                            <select id="cancellation_reason" name="cancellation_reason" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-300">
                                <option value="">Select a reason...</option>
                                <option value="change_of_plans">Change of plans</option>
                                <option value="found_alternative">Found an alternative</option>
                                <option value="emergency">Emergency</option>
                                <option value="weather">Weather concerns</option>
                                <option value="price">Price concerns</option>
                                <option value="other">Other</option>
                            </select>
                            <p id="reason-error" class="text-red-500 text-xs mt-1 hidden">Please select a reason for cancellation.</p>
                        </div>
                        
                        <div class="mb-6">
                            <label for="cancellation_comments" class="block text-sm font-medium text-gray-700 mb-1">Additional Comments (Optional)</label>
                            <textarea id="cancellation_comments" name="cancellation_comments" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-300"></textarea>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row justify-between gap-4">
                            <a href="<?php echo $baseUrl; ?>/app/views/user/profile.php#orders" class="px-6 py-3 border border-gray-300 rounded-lg text-center hover:bg-gray-50 transition-colors">
                                Back to Bookings
                            </a>
                            
                            <button type="submit" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                Confirm Cancellation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Include the footer -->
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    
    <script>
        // Form validation
        function validateForm() {
            const reasonSelect = document.getElementById('cancellation_reason');
            const reasonError = document.getElementById('reason-error');
            
            if (!reasonSelect.value) {
                reasonError.classList.remove('hidden');
                reasonSelect.classList.add('border-red-500');
                return false;
            } else {
                reasonError.classList.add('hidden');
                reasonSelect.classList.remove('border-red-500');
                return true;
            }
        }
    </script>
</body>
</html>
