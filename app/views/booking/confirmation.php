<?php
// Include database connection
require_once __DIR__ . '/../../config/db_connect.php';

// Include required controllers
require_once __DIR__ . '/../../controllers/BookingController.php';
require_once __DIR__ . '/../../controllers/PaymentController.php';
require_once __DIR__ . '/../../controllers/RoomController.php';
require_once __DIR__ . '/../../controllers/BranchController.php';

// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define baseUrl for consistent usage
$baseUrl = '/CAC';

// Check if user is logged in
$isLoggedIn = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;

// If not logged in, redirect to login page
if (!$isLoggedIn) {
    $_SESSION['login_required'] = "You must be logged in to view booking details.";
    header("Location: " . $baseUrl . "/app/views/auth/login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// Get booking ID from URL parameter
$booking_id = isset($_GET['id']) ? $_GET['id'] : null;

// If no booking ID is provided, redirect to bookings page
if (!$booking_id) {
    header("Location: " . $baseUrl . "/app/views/user/bookings.php");
    exit;
}

// Create controller instances
$bookingController = new BookingController();
$paymentController = new PaymentController();
$roomController = new RoomController();
$branchController = new BranchController();

// Get booking details
$booking = $bookingController->getBooking($booking_id);

// If booking doesn't exist or doesn't belong to the current user, redirect
if (!$booking || $booking['user_id'] != $_SESSION['id']) {
    $_SESSION['booking_error'] = "Invalid booking or you don't have permission to view it.";
    header("Location: " . $baseUrl . "/app/views/user/bookings.php");
    exit;
}

// Get payment details if available
$payment = $paymentController->getPaymentByBookingId($booking_id);

// Get room details
$room = $roomController->getRoom($booking['room_id']);

// Get branch details
$branch = $branchController->getBranch($room['branch_id']);

// Calculate booking details
$checkIn = new DateTime($booking['check_in']);
$checkOut = new DateTime($booking['check_out']);
$nights = $checkIn->diff($checkOut)->days;

// Calculate fees
$roomTotal = $room['price'] * $nights;
$baseCapacity = $room['capacity'];
$totalGuests = $booking['adults'] + $booking['children'];
$extraGuests = max(0, $totalGuests - $baseCapacity);
$extraGuestFee = $extraGuests * 250;
$petFee = $booking['pets'] * 300;
$serviceFee = 200;
$cleaningFee = 0; // Included in the price
$totalPrice = $roomTotal + $extraGuestFee + $petFee + $serviceFee;

// Set page title and content based on booking status
$pageTitle = "Booking Details";
$headerIcon = "check";
$headerBgColor = "bg-green-100";
$headerIconColor = "text-green-600";

if ($booking['status'] == 'confirmed' || $booking['status'] == 'completed') {
    $pageTitle = "Thank you for Booking";
    $headerTitle = "Booking Confirmed!";
    $headerSubtitle = "Your booking has been successfully processed.";
    $headerIcon = "check";
    $headerBgColor = "bg-green-100";
    $headerIconColor = "text-green-600";
} elseif ($booking['status'] == 'cancelled') {
    $pageTitle = "You've cancelled this booking";
    $headerTitle = "Booking Cancelled";
    $headerSubtitle = "This booking has been cancelled.";
    $headerIcon = "x";
    $headerBgColor = "bg-red-100";
    $headerIconColor = "text-red-600";
} elseif ($booking['status'] == 'pending') {
    $pageTitle = "Booking Pending";
    $headerTitle = "Booking Pending";
    $headerSubtitle = "Your booking is awaiting confirmation.";
    $headerIcon = "clock";
    $headerBgColor = "bg-yellow-100";
    $headerIconColor = "text-yellow-600";
} elseif ($booking['payment_status'] == 'failed') {
    $pageTitle = "There's a problem with your booking";
    $headerTitle = "Payment Failed";
    $headerSubtitle = "There was an issue with your payment.";
    $headerIcon = "alert-triangle";
    $headerBgColor = "bg-red-100";
    $headerIconColor = "text-red-600";
}

// Include the header
include_once __DIR__ . '/../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Console and Chill</title>
    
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
        /* Animation keyframes */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Apply animations */
        .animate-fade-in {
            opacity: 0;
            animation: fadeIn 0.8s ease-out forwards;
        }
        
        /* Stagger animations for children */
        .stagger-animation > * {
            opacity: 0;
            animation: fadeIn 0.8s ease-out forwards;
        }
        
        .stagger-animation > *:nth-child(1) { animation-delay: 0.1s; }
        .stagger-animation > *:nth-child(2) { animation-delay: 0.2s; }
        .stagger-animation > *:nth-child(3) { animation-delay: 0.3s; }
        .stagger-animation > *:nth-child(4) { animation-delay: 0.4s; }
        .stagger-animation > *:nth-child(5) { animation-delay: 0.5s; }
        
        /* Background pattern */
        .bg-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%236a5d51' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-pattern">
    <div class="min-h-screen pt-32 pb-16 px-4">
        <div class="container mx-auto max-w-6xl">
            <!-- Booking Steps -->
            <div class="mb-8">
                <div class="flex justify-between items-center relative">
                    <div class="absolute left-0 right-0 top-1/2 h-1 bg-gray-200 -z-10"></div>
                    
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full bg-secondary text-white flex items-center justify-center font-bold mb-2 z-10">1</div>
                        <span class="text-sm font-medium">Room Details</span>
                    </div>
                    
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full bg-secondary text-white flex items-center justify-center font-bold mb-2 z-10">2</div>
                        <span class="text-sm font-medium">Guest Information</span>
                    </div>
                    
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full bg-secondary text-white flex items-center justify-center font-bold mb-2 z-10">3</div>
                        <span class="text-sm font-medium">Payment</span>
                    </div>
                    
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full bg-secondary text-white flex items-center justify-center font-bold mb-2 z-10">4</div>
                        <span class="text-sm font-medium">Confirmation</span>
                    </div>
                </div>
            </div>
            
            <!-- Success Message -->
            <?php if (isset($_SESSION['booking_success'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 animate-fade-in">
                    <p><?php echo $_SESSION['booking_success']; ?></p>
                </div>
                <?php unset($_SESSION['booking_success']); ?>
            <?php endif; ?>
            
            <!-- Main Content -->
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Left Column - Confirmation Details --> 
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-lg p-8 animate-fade-in">
                        <div class="text-center mb-8">
                            <div class="inline-flex items-center justify-center w-16 h-16 <?php echo $headerBgColor; ?> rounded-full mb-4">
                                <?php if ($headerIcon == 'check'): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 <?php echo $headerIconColor; ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <?php elseif ($headerIcon == 'x'): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 <?php echo $headerIconColor; ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <?php elseif ($headerIcon == 'clock'): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 <?php echo $headerIconColor; ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <?php elseif ($headerIcon == 'alert-triangle'): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 <?php echo $headerIconColor; ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <?php endif; ?>
                            </div>
                            <h1 class="text-2xl font-bold text-primary mb-2"><?php echo $headerTitle; ?></h1>
                            <p class="text-gray-600"><?php echo $headerSubtitle; ?></p>
                        </div>
                        
                        <?php if ($booking['payment_status'] == 'failed' && isset($payment['failure_reason'])): ?>
                        <!-- Payment Failure Reason -->
                        <div class="mb-8 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">Payment Failed</h3>
                                    <div class="mt-2 text-sm text-red-700">
                                        <p><?php echo htmlspecialchars($payment['failure_reason']); ?></p>
                                    </div>
                                    <div class="mt-4">
                                        <div class="-mx-2 -my-1.5 flex">
                                            <a href="<?php echo $baseUrl; ?>/app/views/contact.php" class="ml-3 bg-red-100 px-2 py-1.5 rounded-md text-sm font-medium text-red-800 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                                Contact Support
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($booking['status'] == 'cancelled'): ?>
                        <!-- Cancellation Information -->
                        <div class="mb-8 bg-gray-50 border-l-4 border-gray-500 p-4 rounded-r-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-gray-800">Cancellation Information</h3>
                                    <div class="mt-2 text-sm text-gray-700">
                                        <p>This booking was cancelled on <?php echo date('F j, Y', strtotime($booking['updated_at'] ?? $booking['created_at'])); ?>.</p>
                                        <?php if (isset($booking['cancellation_reason']) && !empty($booking['cancellation_reason'])): ?>
                                        <p class="mt-2">Reason: <?php echo htmlspecialchars($booking['cancellation_reason']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="mt-4">
                                        <div class="-mx-2 -my-1.5 flex">
                                            <a href="<?php echo $baseUrl; ?>/public/rooms.php" class="bg-gray-100 px-2 py-1.5 rounded-md text-sm font-medium text-gray-800 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                                                Browse Rooms
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Booking Details -->
                        <div class="mb-8">
                            <h2 class="text-lg font-semibold text-primary mb-4 pb-2 border-b border-gray-200">Booking Details</h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <!-- Room Image -->
                                <div>
                                    <?php if ($room['image']): ?>
                                        <img src="../../..<?php echo $room['image']; ?>" alt="<?php echo $room['name']; ?>" class="w-full h-48 object-cover rounded-lg">
                                    <?php else: ?>
                                        <img src="<?php echo $baseUrl; ?>/public/images/room-placeholder.jpg" alt="<?php echo $room['name']; ?>" class="w-full h-48 object-cover rounded-lg">
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Room Info -->
                                <div>
                                    <h3 class="text-xl font-bold text-primary mb-2"><?php echo $room['name']; ?></h3>
                                    <p class="text-gray-600 mb-4"><?php echo $branch['name']; ?> Branch</p>
                                    
                                    <div class="flex items-center gap-2 mb-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-gray-600">
                                            <?php 
                                                echo date('M j', strtotime($booking['check_in'])) . ' - ' . 
                                                     date('M j, Y', strtotime($booking['check_out'])); 
                                            ?> 
                                            (<?php echo $nights; ?> night<?php echo $nights > 1 ? 's' : ''; ?>)
                                        </span>
                                    </div>
                                    
                                    <div class="flex items-center gap-2 mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        <span class="text-gray-600">
                                            <?php 
                                                $guestText = $booking['adults'] . ' Adult' . ($booking['adults'] > 1 ? 's' : '');
                                                if ($booking['children'] > 0) {
                                                    $guestText .= ', ' . $booking['children'] . ' Child' . ($booking['children'] > 1 ? 'ren' : '');
                                                }
                                                if (isset($booking['infants']) && $booking['infants'] > 0) {
                                                    $guestText .= ', ' . $booking['infants'] . ' Infant' . ($booking['infants'] > 1 ? 's' : '');
                                                }
                                                if ($booking['pets'] > 0) {
                                                    $guestText .= ', ' . $booking['pets'] . ' Pet' . ($booking['pets'] > 1 ? 's' : '');
                                                }
                                                echo $guestText;
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Booking Reference -->
                            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Booking Reference:</span>
                                    <span class="font-medium text-gray-800"><?php echo $booking['booking_reference']; ?></span>
                                </div>
                            </div>
                            
                            <!-- Guest Information -->
                            <div class="mb-6">
                                <h3 class="font-medium text-gray-800 mb-3">Guest Information</h3>
                                
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <span class="block text-sm text-gray-500">Name</span>
                                            <span class="text-gray-800 font-medium"><?php echo htmlspecialchars($booking['first_name'] . ' ' . $booking['last_name']); ?></span>
                                        </div>
                                        
                                        <div>
                                            <span class="block text-sm text-gray-500">Email</span>
                                            <span class="text-gray-800 font-medium"><?php echo htmlspecialchars($booking['email']); ?></span>
                                        </div>
                                        
                                        <div>
                                            <span class="block text-sm text-gray-500">Phone</span>
                                            <span class="text-gray-800 font-medium"><?php echo htmlspecialchars($booking['phone']); ?></span>
                                        </div>
                                        
                                        <div>
                                            <span class="block text-sm text-gray-500">Payment Method</span>
                                            <span class="text-gray-800 font-medium"><?php echo ucfirst(str_replace('_', ' ', $booking['payment_method'])); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Special Requests -->
                            <?php if (!empty($booking['special_requests'])): ?>
                            <div class="mb-6">
                                <h3 class="font-medium text-gray-800 mb-3">Special Requests</h3>
                                <p class="text-gray-600"><?php echo $booking['special_requests']; ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Payment Status -->
                            <div class="mb-6">
                                <h3 class="font-medium text-gray-800 mb-3">Payment Status</h3>
                                
                                <?php if ($booking['payment_status'] == 'accepted' || $booking['payment_status'] == 'completed'): ?>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        Paid
                                    </span>
                                    <span class="text-gray-600">Your payment has been completed.</span>
                                </div>
                                <?php elseif ($booking['payment_status'] == 'pending'): ?>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                    <span class="text-gray-600">Your payment is being processed. We'll update you once it's confirmed.</span>
                                </div>
                                <?php elseif ($booking['payment_status'] == 'refunded'): ?>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                        Refunded
                                    </span>
                                    <span class="text-gray-600">Your payment has been refunded.</span>
                                </div>
                                
                                <?php if (isset($payment['refund_proof']) && !empty($payment['refund_proof'])): ?>
                                <div class="mt-4 bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-medium text-blue-800 mb-2">Refund Proof</h4>
                                    <div class="flex flex-col items-center">
                                        <img src="../../..<?php echo $payment['refund_proof']; ?>" alt="Refund Proof" class="max-w-full h-auto rounded-lg mb-2 max-h-64 cursor-pointer" onclick="openLightbox('../../..<?php echo $payment['refund_proof']; ?>')">
                                        <span class="text-sm text-blue-600">Click image to view full size</span>
                                    </div>
                                </div>
                                <?php endif; ?>
                                
                                <?php elseif ($booking['payment_status'] == 'failed'): ?>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                        Failed
                                    </span>
                                    <span class="text-gray-600">There was an issue with your payment. Please contact support.</span>
                                </div>
                                
                                <?php if (isset($payment['failure_reason']) && !empty($payment['failure_reason'])): ?>
                                <div class="mt-2 text-sm text-red-600">
                                    <span class="font-medium">Reason:</span> <?php echo htmlspecialchars($payment['failure_reason']); ?>
                                </div>
                                <?php endif; ?>
                                
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- What's Next Section -->
                        <div class="mb-8">
                            <h2 class="text-lg font-semibold text-primary mb-4 pb-2 border-b border-gray-200">What's Next?</h2>
                            
                            <div class="space-y-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-green-600 font-medium">1</span>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-gray-800 mb-1">Booking Confirmation Email</h3>
                                        <p class="text-gray-600">We've sent a confirmation email to your registered email address with all the details of your booking.</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-green-600 font-medium">2</span>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-gray-800 mb-1">Prepare for Your Stay</h3>
                                        <p class="text-gray-600">Get ready for an amazing gaming experience! Don't forget to bring any personal items you might need.</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-green-600 font-medium">3</span>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-gray-800 mb-1">Check-in Process</h3>
                                        <p class="text-gray-600">On your arrival date, please check in at the reception with your booking reference and a valid ID.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="<?php echo $baseUrl; ?>/app/views/user/profile.php#orders" class="flex-1 px-6 py-3 bg-secondary text-white rounded-lg hover:bg-secondary/90 transition-colors text-center">
                                View My Bookings
                            </a>
                            
                            <a href="<?php echo $baseUrl; ?>/public/index.php" class="flex-1 px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-center">
                                Return to Home
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Booking Summary -->
                <div class="lg:w-1/3">
                    <div class="sticky top-24">
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden animate-fade-in" style="animation-delay: 0.2s;">
                            <div class="p-6 bg-secondary text-white">
                                <h2 class="text-xl font-bold">Booking Summary</h2>
                            </div>
                            
                            <div class="p-6">
                                <div class="mb-6">
                                    <h3 class="font-medium text-gray-800 mb-3"><?php echo $room['name']; ?></h3>
                                    <p class="text-sm text-gray-600"><?php echo $branch['name']; ?> Branch</p>
                                </div>
                                
                                <div class="border-t border-gray-100 pt-4 pb-2">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-gray-600">Dates</span>
                                        <span class="text-gray-800">
                                            <?php 
                                                echo date('M j', strtotime($booking['check_in'])) . ' - ' . 
                                                     date('M j, Y', strtotime($booking['check_out'])); 
                                            ?>
                                        </span>
                                    </div>
                                    
                                    <div class="flex justify-between items-center mb-4">
                                        <span class="text-gray-600">Guests</span>
                                        <span class="text-gray-800">
                                            <?php echo $guestText; ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Price Breakdown -->
                                <div class="border-t border-gray-100 pt-4 pb-2">
                                    <div class="space-y-2 mb-3">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">₱<?php echo number_format($room['price'], 0); ?> × <?php echo $nights; ?> night<?php echo $nights > 1 ? 's' : ''; ?></span>
                                            <span class="text-gray-800">₱<?php echo number_format($roomTotal, 0); ?></span>
                                        </div>
                                        
                                        <?php if ($extraGuestFee > 0): ?>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Extra guest fee</span>
                                            <span class="text-gray-800">₱<?php echo number_format($extraGuestFee, 0); ?></span>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($petFee > 0): ?>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Pet fee</span>
                                            <span class="text-gray-800">₱<?php echo number_format($petFee, 0); ?></span>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Cleaning fee</span>
                                            <span class="text-gray-800">Included</span>
                                        </div>
                                        
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Service fee</span>
                                            <span class="text-gray-800">₱<?php echo number_format($serviceFee, 0); ?></span>
                                        </div>
                                    </div>
                                    
                                    <div class="border-t border-gray-200 pt-3 flex justify-between font-bold">
                                        <span class="text-gray-800">Total</span>
                                        <span class="text-primary">₱<?php echo number_format($totalPrice, 0); ?></span>
                                    </div>
                                </div>
                                
                                <!-- Booking Status -->
                                <div class="mt-6 pt-4 border-t border-gray-100">
                                    <h3 class="font-medium text-gray-800 mb-3">Booking Status</h3>
                                    
                                    <?php
                                    $statusClass = '';
                                    $statusText = '';
                                    
                                    switch($booking['status']) {
                                        case 'pending':
                                            $statusClass = 'bg-yellow-100 text-yellow-800';
                                            $statusText = 'Pending';
                                            break;
                                        case 'confirmed':
                                            $statusClass = 'bg-green-100 text-green-800';
                                            $statusText = 'Confirmed';
                                            break;
                                        case 'cancelled':
                                            $statusClass = 'bg-red-100 text-red-800';
                                            $statusText = 'Cancelled';
                                            break;
                                        case 'completed':
                                            $statusClass = 'bg-blue-100 text-blue-800';
                                            $statusText = 'Completed';
                                            break;
                                        default:
                                            $statusClass = 'bg-gray-100 text-gray-800';
                                            $statusText = ucfirst($booking['status']);
                                    }
                                    ?>
                                    
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium <?php echo $statusClass; ?>">
                                        <?php echo $statusText; ?>
                                    </span>
                                </div>
                                
                                <!-- Need Help Section -->
                                <div class="mt-6 pt-4 border-t border-gray-100">
                                    <h3 class="font-medium text-gray-800 mb-3">Need Help?</h3>
                                    
                                    <div class="space-y-3">
                                        <a href="<?php echo $baseUrl; ?>/app/views/contact.php" class="flex items-center gap-2 text-secondary hover:underline">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                            <span>Email Us</span>
                                        </a>
                                        
                                        <a href="tel:+639171234567" class="flex items-center gap-2 text-secondary hover:underline">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            <span>Call Us</span>
                                        </a>
                                        
                                        <a href="<?php echo $baseUrl; ?>/app/views/faq.php" class="flex items-center gap-2 text-secondary hover:underline">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>FAQ</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Lightbox for viewing full-size images -->
    <div id="lightbox" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden flex items-center justify-center p-4" onclick="closeLightbox()">
        <div class="relative max-w-4xl max-h-full">
            <img id="lightbox-img" src="/placeholder.svg" alt="Full size image" class="max-w-full max-h-[90vh] object-contain">
            <button class="absolute top-4 right-4 text-white bg-black bg-opacity-50 rounded-full p-2" onclick="closeLightbox()">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
    
    <script>
        function openLightbox(imgSrc) {
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            
            lightboxImg.src = imgSrc;
            lightbox.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            lightbox.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        
        // Close lightbox when pressing Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });
    </script>
</body>
</html>
