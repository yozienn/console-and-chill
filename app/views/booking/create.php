<?php
// Include database connection
require_once __DIR__ . '/../../config/db_connect.php';

// Include required controllers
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
    $_SESSION['login_required'] = "You must be logged in to book a room.";
    header("Location: " . $baseUrl . "/app/views/auth/login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// Check if user has completed their profile (address information)
$hasCompleteProfile = false;
if ($isLoggedIn) {
    require_once __DIR__ . '/../../models/User.php';
    $userModel = new User($conn);
    $user = $userModel->getUserById($_SESSION["id"]);
    $hasCompleteProfile = !empty($user['city']) && !empty($user['province']);
}

// Get room ID from URL parameterrules 
$room_id = isset($_GET['room_id']) ? $_GET['room_id'] : null;

// If no room ID is provided, redirect to rooms page
if (!$room_id) {
    header("Location: " . $baseUrl . "/app/views/branches/branch-page.php");
    exit;
}

// Create controller instances
$roomController = new RoomController();
$branchController = new BranchController();

// Get room details
$room = $roomController->getRoom($room_id);

// If room doesn't exist, redirect to rooms page
if (!$room) {
    header("Location: " . $baseUrl . "/app/views/branches/branch-page.php");
    exit;
}

// Get branch details
$branch = $branchController->getBranch($room['branch_id']);

// Include the header
include_once __DIR__ . '/../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book <?php echo $room['name']; ?> - Console and Chill</title>
    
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
        }
        
        .stagger-animation > *:nth-child(1) { animation-delay: 0.1s; }
        .stagger-animation > *:nth-child(2) { animation-delay: 0.2s; }
        .stagger-animation > *:nth-child(3) { animation-delay: 0.3s; }
        .stagger-animation > *:nth-child(4) { animation-delay: 0.4s; }
        .stagger-animation > *:nth-child(5) { animation-delay: 0.5s; }
        
        /* Guest counter styles */
        .guest-counter {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .counter-btn {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            border: 1px solid #e5e7eb;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .counter-btn:hover:not(:disabled) {
            background-color: #f9fafb;
            border-color: #d1d5db;
        }
        
        .counter-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .counter-value {
            font-size: 1rem;
            font-weight: 500;
            width: 2rem;
            text-align: center;
        }
        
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
                        <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold mb-2 z-10">3</div>
                        <span class="text-sm text-gray-500">Payment</span>
                    </div>
                    
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold mb-2 z-10">4</div>
                        <span class="text-sm text-gray-500">Confirmation</span>
                    </div>
                </div>
            </div>
            
            <!-- Error Message -->
            <?php if (isset($_SESSION['booking_error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 animate-fade-in">
                    <p><?php echo $_SESSION['booking_error']; ?></p>
                </div>
                <?php unset($_SESSION['booking_error']); ?>
            <?php endif; ?>
            
            <!-- Main Content -->
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Left Column - Booking Form --> 
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-lg p-8 animate-fade-in">
                        <h1 class="text-2xl font-bold text-primary mb-6">Book Your Stay</h1>
                        
                        <form id="bookingForm" action="<?php echo $baseUrl; ?>/app/controllers/BookingController.php" method="POST">
                            <input type="hidden" name="action" value="create_booking">
                            <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
                            <input type="hidden" name="redirect_to" value="payment">
                            
                            <!-- Room Details Section -->
                            <div class="mb-8">
                                <h2 class="text-lg font-semibold text-primary mb-4 pb-2 border-b border-gray-200">Room Details</h2>
                                
                                <div class="flex flex-col md:flex-row gap-6 mb-6">
                                    <!-- Room Image -->
                                    <div class="md:w-1/3">
                                        <?php if ($room['image']): ?>
                                            <img src="../../..<?php echo $room['image']; ?>" alt="<?php echo $room['name']; ?>" class="w-full h-48 object-cover rounded-lg">
                                        <?php else: ?>
                                            <img src="<?php echo $baseUrl; ?>/images/room-placeholder.jpg" alt="<?php echo $room['name']; ?>" class="w-full h-48 object-cover rounded-lg">
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Room Info -->
                                    <div class="md:w-2/3">
                                        <h3 class="text-xl font-bold text-primary mb-2"><?php echo $room['name']; ?></h3>
                                        <p class="text-gray-600 mb-4"><?php echo $branch['name']; ?> Branch</p>
                                        
                                        <div class="flex items-center gap-2 mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <span class="text-gray-600"><?php echo $branch['location']; ?></span>
                                        </div>
                                        
                                        <div class="flex items-center gap-2 mb-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                            <span class="text-gray-600">Up to <?php echo $room['capacity']; ?> guests</span>
                                        </div>
                                        
                                        <div class="text-xl font-bold text-secondary">₱<?php echo number_format($room['price'], 0); ?> <span class="text-sm font-normal text-gray-500">per night</span></div>
                                    </div>
                                </div>
                                
                                <!-- Date Selection -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                    <div>
                                        <label for="check_in" class="block text-sm font-medium text-gray-600 mb-1">Check-in Date</label>
                                        <input type="date" id="check_in" name="check_in" 
                                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-300"
                                               required min="<?php echo date('Y-m-d'); ?>"
                                               value="<?php echo isset($_GET['check_in']) ? $_GET['check_in'] : ''; ?>">
                                    </div>
                                    
                                    <div>
                                        <label for="check_out" class="block text-sm font-medium text-gray-600 mb-1">Check-out Date</label>
                                        <input type="date" id="check_out" name="check_out" 
                                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-300"
                                               required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                                               value="<?php echo isset($_GET['check_out']) ? $_GET['check_out'] : ''; ?>">
                                    </div>
                                </div>
                                
                                <!-- Guest Selection -->
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Guests</label>
                                    
                                    <div class="border border-gray-200 rounded-xl p-4 space-y-4">
                                        <!-- Adults -->
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <h4 class="font-medium text-gray-800">Adults</h4>
                                                <p class="text-xs text-gray-500">Ages 13+</p>
                                            </div>
                                            <div class="guest-counter">
                                                <button type="button" class="counter-btn" id="adultsDecrement">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </button>
                                                <span class="counter-value" id="adultsCount">1</span>
                                                <button type="button" class="counter-btn" id="adultsIncrement">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Children -->
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <h4 class="font-medium text-gray-800">Children</h4>
                                                <p class="text-xs text-gray-500">Ages 2-12</p>
                                            </div>
                                            <div class="guest-counter">
                                                <button type="button" class="counter-btn" id="childrenDecrement">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </button>
                                                <span class="counter-value" id="childrenCount">0</span>
                                                <button type="button" class="counter-btn" id="childrenIncrement">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Infants -->
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <h4 class="font-medium text-gray-800">Infants</h4>
                                                <p class="text-xs text-gray-500">Under 2</p>
                                            </div>
                                            <div class="guest-counter">
                                                <button type="button" class="counter-btn" id="infantsDecrement">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </button>
                                                <span class="counter-value" id="infantsCount">0</span>
                                                <button type="button" class="counter-btn" id="infantsIncrement">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Pets -->
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <h4 class="font-medium text-gray-800">Pets</h4>
                                                <p class="text-xs text-gray-500">Service animals always allowed</p>
                                            </div>
                                            <div class="guest-counter">
                                                <button type="button" class="counter-btn" id="petsDecrement">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </button>
                                                <span class="counter-value" id="petsCount">0</span>
                                                <button type="button" class="counter-btn" id="petsIncrement">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <input type="hidden" name="adults" id="adultsInput" value="1">
                                        <input type="hidden" name="children" id="childrenInput" value="0">
                                        <input type="hidden" name="infants" id="infantsInput" value="0">
                                        <input type="hidden" name="pets" id="petsInput" value="0">
                                        
                                        <div class="text-sm text-gray-600 pt-2 border-t border-gray-100">
                                            This property can accommodate a maximum of 4 guests (adults + children), 2 infants, and 2 pets.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Guest Information Section -->
                            <div class="mb-8">
                                <h2 class="text-lg font-semibold text-primary mb-4 pb-2 border-b border-gray-200">Guest Information</h2>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                    <div>
                                        <label for="guest_name" class="block text-sm font-medium text-gray-600 mb-1">Full Name</label>
                                        <input type="text" id="guest_name" name="guest_name" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-300" required
                                            <?php if ($isLoggedIn): ?>
                                            value="<?php echo $user['first_name'] . ' ' . $user['last_name']; ?>"
                                            <?php endif; ?>>
                                    </div>
                                    <div>
                                        <label for="guest_phone" class="block text-sm font-medium text-gray-600 mb-1">Contact Number</label>
                                        <input type="tel" id="guest_phone" name="guest_phone" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-300" required
                                            <?php if ($isLoggedIn && !empty($user['phone'])): ?>
                                            value="<?php echo $user['phone']; ?>"
                                            <?php endif; ?>>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label for="guest_email" class="block text-sm font-medium text-gray-600 mb-1">Email Address</label>
                                        <input type="email" id="guest_email" name="guest_email" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-300" required
                                            <?php if ($isLoggedIn): ?>
                                            value="<?php echo $user['email']; ?>"
                                            <?php endif; ?>>
                                    </div>
                                </div>
                                
                                <div class="mb-6">
                                    <label for="special_requests" class="block text-sm font-medium text-gray-600 mb-1">Special Requests (Optional)</label>
                                    <textarea id="special_requests" name="special_requests" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-300"></textarea>
                                </div>
                            </div>
                            
                            <!-- Payment Method Section -->
                            <div class="mb-8">
                                <h2 class="text-lg font-semibold text-primary mb-4 pb-2 border-b border-gray-200">Payment Method</h2>
                                
                                <div class="grid grid-cols-2 gap-3 mb-6">
                                    <label class="border rounded-lg p-3 flex items-center gap-3 cursor-pointer hover:bg-gray-50">
                                        <input type="radio" name="payment_method" value="gcash" class="text-secondary" required>
                                        <span>GCash</span>
                                    </label>
                                    <label class="border rounded-lg p-3 flex items-center gap-3 cursor-pointer hover:bg-gray-50">
                                        <input type="radio" name="payment_method" value="bank_transfer" class="text-secondary">
                                        <span>Bank Transfer</span>
                                    </label>
                                    
                                </div>
                                
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-sm text-yellow-800">
                                    <p class="flex items-start gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>
                                            Payment instructions will be provided after booking confirmation. You'll need to upload proof of payment to complete your reservation.
                                        </span>
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Terms and Conditions -->
                            <div class="mb-8">
                                <div class="flex items-start">
                                    <input type="checkbox" id="terms_agree" name="terms_agree" class="mt-1" required>
                                    <label for="terms_agree" class="ml-2 text-sm text-gray-600">
                                        I agree to the <a href="<?php echo $baseUrl; ?>/app/views/terms.php" class="text-secondary hover:underline" target="_blank">Terms and Conditions</a> and <a href="<?php echo $baseUrl; ?>/app/views/privacy.php" class="text-secondary hover:underline" target="_blank">Privacy Policy</a>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="flex justify-between items-center">
                                <a href="<?php echo $baseUrl; ?>/app/views/room/view.php?id=<?php echo $room_id; ?>" class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                    Back to Room
                                </a>
                                
                                <button type="submit" class="px-6 py-3 bg-secondary text-white rounded-lg hover:bg-secondary/90 transition-colors" <?php echo (!$isLoggedIn || !$hasCompleteProfile) ? 'disabled' : ''; ?>>
                                    Complete Booking
                                </button>
                            </div>
                            
                            <?php if (!$isLoggedIn): ?>
                            <div class="text-center mt-4 text-sm text-gray-600">
                                <p>You need to <a href="<?php echo $baseUrl; ?>/app/views/auth/login.php" class="text-secondary font-medium hover:underline">log in</a> to book a room.</p>
                            </div>
                            <?php elseif (!$hasCompleteProfile): ?>
                            <div class="text-center mt-4 text-sm text-gray-600">
                                <p>Please <a href="<?php echo $baseUrl; ?>/app/views/user/profile.php" class="text-secondary font-medium hover:underline">complete your profile</a> before booking.</p>
                            </div>
                            <?php endif; ?>
                            
                            <input type="hidden" name="total_price" id="totalPriceInput" value="<?php echo isset($_GET['total_price']) ? $_GET['total_price'] : '0'; ?>">
                        </form>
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
                                        <span class="text-gray-800" id="dateRangeSummary">Select dates</span>
                                    </div>
                                    
                                    <div class="flex justify-between items-center mb-4">
                                        <span class="text-gray-600">Guests</span>
                                        <span class="text-gray-800" id="guestsSummary">1 guest</span>
                                    </div>
                                </div>
                                
                                <!-- Price Breakdown -->
                                <div class="border-t border-gray-100 pt-4 pb-2">
                                    <div id="priceBreakdown" class="space-y-2 mb-3">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">₱<?php echo number_format($room['price'], 0); ?> × <span id="nightsCount">0</span> night<span id="nightsPlural">s</span></span>
                                            <span class="text-gray-800" id="roomPriceTotal">₱0</span>
                                        </div>
                                        
                                        <div class="flex justify-between" id="extraGuestFeeRow" style="display: none;">
                                            <span class="text-gray-600">Extra guest fee</span>
                                            <span class="text-gray-800" id="extraGuestFee">₱0</span>
                                        </div>
                                        
                                        <div class="flex justify-between" id="petFeeRow" style="display: none;">
                                            <span class="text-gray-600">Pet fee</span>
                                            <span class="text-gray-800" id="petFee">₱0</span>
                                        </div>
                                        
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Cleaning fee</span>
                                            <span class="text-gray-800">Included</span>
                                        </div>
                                        </div>
                                        
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Service fee</span>
                                            <span class="text-gray-800">₱200</span>
                                        </div>
                                    </div>
                                    
                                    <div class="border-t border-gray-200 pt-3 flex justify-between font-bold">
                                        <span class="text-gray-800">Total</span>
                                        <span class="text-primary" id="totalPrice">₱0</span>
                                    </div>
                                </div>
                                
                                <!-- Rules and Guidelines -->
                                <div class="mt-6 pt-4 border-t border-gray-100 p-5" >
                                    <h3 class="font-medium text-gray-800 mb-3">Rules & Guidelines</h3>
                                    
                                    <ul class="text-sm text-gray-600 space-y-2 px-2 py-2">
                                        <li class="flex items-start gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>Check-in: 2:00 PM - 10:00 PM</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>Check-out: 12:00 PM</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                            </svg>
                                            <span>No smoking</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                            <span>No parties or events</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11" />
                                            </svg>
                                            <span>Pets allowed (additional fee)</span>
                                        </li>
                                    </ul>
                                </div>
                                
                                <!-- Cancellation Policy -->
                                <div class="mt-6 pt-4 border-t border-gray-100">
                                    <h3 class="font-medium text-gray-800 mb-3">Cancellation Policy</h3>
                                    
                                    <p class="text-sm text-gray-600 px-2 py-2">
                                        Free cancellation until 48 hours before check-in. After that, the first night is non-refundable. If you cancel within 24 hours of check-in, 50% of the total booking amount will be charged.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Location Notification Modal -->
    <?php if ($isLoggedIn && !$hasCompleteProfile): ?>
    <div id="locationModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6">
            <div class="text-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-yellow-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <h3 class="text-xl font-bold text-gray-900">Complete Your Profile</h3>
            </div>
            
            <p class="text-gray-600 mb-6">
                Please complete your location information in your profile before booking. This helps us provide better service and delivery options.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-3">
                <button type="button" id="closeLocationModal" class="flex-1 px-4 py-3 border border-gray-300 rounded-lg text-center hover:bg-gray-50 transition-colors">
                    Later
                </button>
                
                <a href="<?php echo $baseUrl; ?>/app/views/user/profile.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="flex-1 px-4 py-3 bg-secondary text-white rounded-lg text-center hover:bg-secondary/90 transition-colors">
                    Complete Profile
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <script>
        // Guest counter functionality
        function setupCounter(incrementId, decrementId, countId, inputId, min, max, type) {
            const increment = document.getElementById(incrementId);
            const decrement = document.getElementById(decrementId);
            const count = document.getElementById(countId);
            const input = document.getElementById(inputId);
            
            if (!increment || !decrement || !count || !input) return;
            
            let value = parseInt(count.textContent);
            
            // Update counter display and hidden input
            function updateCounter() {
                count.textContent = value;
                input.value = value;
                
                // Disable decrement button if at minimum
                if (value <= min) {
                    decrement.disabled = true;
                } else {
                    decrement.disabled = false;
                }
                
                // Calculate total guests for capacity check (adults + children)
                const adultsCount = parseInt(document.getElementById('adultsCount').textContent);
                const childrenCount = parseInt(document.getElementById('childrenCount').textContent);
                const totalCapacityGuests = adultsCount + childrenCount;
                const roomCapacity = 4; // Hardcoded to allow 4 guests total (adults + children)
                
                // Disable increment buttons based on guest type and total capacity
                if (type === 'adults') {
                    // For adults, check if adding one more would exceed capacity with current children
                    if (value >= max || (value + childrenCount >= roomCapacity)) {
                        increment.disabled = true;
                    } else {
                        increment.disabled = false;
                    }
                    
                    // Update children increment button state
                    const childrenIncrement = document.getElementById('childrenIncrement');
                    if (childrenIncrement && (totalCapacityGuests >= roomCapacity)) {
                        childrenIncrement.disabled = true;
                    } else if (childrenIncrement && childrenCount < 2) { // Max 2 children
                        childrenIncrement.disabled = false;
                    }
                } 
                else if (type === 'children') {
                    // For children, check if adding one more would exceed capacity with current adults
                    if (value >= 2 || (adultsCount + value >= roomCapacity)) {
                        increment.disabled = true;
                    } else {
                        increment.disabled = false;
                    }
                    
                    // Update adults increment button state
                    const adultsIncrement = document.getElementById('adultsIncrement');
                    if (adultsIncrement && (totalCapacityGuests >= roomCapacity)) {
                        adultsIncrement.disabled = true;
                    } else if (adultsIncrement && adultsCount < 4) { // Max 4 adults
                        adultsIncrement.disabled = false;
                    }
                }
                else if (type === 'infants') {
                    // For infants, max is 2
                    if (value >= 2) {
                        increment.disabled = true;
                    } else {
                        increment.disabled = false;
                    }
                }
                else if (type === 'pets') {
                    // For pets, max is 2
                    if (value >= 2) {
                        increment.disabled = true;
                    } else {
                        increment.disabled = false;
                    }
                }
                
                // Update booking summary
                updateBookingSummary();
            }
            
            // Initialize counter
            updateCounter();
            
            // Add event listeners
            increment.addEventListener('click', function() {
                if (value < max) {
                    value++;
                    updateCounter();
                }
            });
            
            decrement.addEventListener('click', function() {
                if (value > min) {
                    value--;
                    updateCounter();
                }
            });
        }
        
        // Setup all counters with their respective types
        setupCounter('adultsIncrement', 'adultsDecrement', 'adultsCount', 'adultsInput', 1, 4, 'adults');
        setupCounter('childrenIncrement', 'childrenDecrement', 'childrenCount', 'childrenInput', 0, 2, 'children');
        setupCounter('infantsIncrement', 'infantsDecrement', 'infantsCount', 'infantsInput', 0, 2, 'infants');
        setupCounter('petsIncrement', 'petsDecrement', 'petsCount', 'petsInput', 0, 2, 'pets');
        
        // Date selection functionality
        const checkInInput = document.getElementById('check_in');
        const checkOutInput = document.getElementById('check_out');
        
        if (checkInInput && checkOutInput) {
            // Set minimum check-out date based on check-in date
            checkInInput.addEventListener('change', function() {
                const checkInDate = new Date(this.value);
                const nextDay = new Date(checkInDate);
                nextDay.setDate(nextDay.getDate() + 1);
                
                // Format date as YYYY-MM-DD
                const year = nextDay.getFullYear();
                const month = String(nextDay.getMonth() + 1).padStart(2, '0');
                const day = String(nextDay.getDate()).padStart(2, '0');
                
                checkOutInput.min = `${year}-${month}-${day}`;
                
                // If check-out date is before new minimum, update it
                if (checkOutInput.value && new Date(checkOutInput.value) < nextDay) {
                    checkOutInput.value = `${year}-${month}-${day}`;
                }
                
                updateBookingSummary();
            });
            
            checkOutInput.addEventListener('change', updateBookingSummary);
        }
        
        // Update booking summary
        function updateBookingSummary() {
            const checkInDate = document.getElementById('check_in').value;
            const checkOutDate = document.getElementById('check_out').value;
            const adultsCount = parseInt(document.getElementById('adultsCount').textContent);
            const childrenCount = parseInt(document.getElementById('childrenCount').textContent);
            const infantsCount = parseInt(document.getElementById('infantsCount').textContent);
            const petsCount = parseInt(document.getElementById('petsCount').textContent);
            
            // Update date range summary
            const dateRangeSummary = document.getElementById('dateRangeSummary');
            if (checkInDate && checkOutDate) {
                const checkIn = new Date(checkInDate);
                const checkOut = new Date(checkOutDate);
                
                // Format dates
                const options = { month: 'short', day: 'numeric' };
                const formattedCheckIn = checkIn.toLocaleDateString('en-US', options);
                const formattedCheckOut = checkOut.toLocaleDateString('en-US', options);
                
                dateRangeSummary.textContent = `${formattedCheckIn} - ${formattedCheckOut}`;
                
                // Calculate number of nights
                const nights = Math.round((checkOut - checkIn) / (1000 * 60 * 60 * 24));
                document.getElementById('nightsCount').textContent = nights;
                document.getElementById('nightsPlural').textContent = nights === 1 ? '' : 's';
                
                // Calculate room price total
                const roomPrice = <?php echo $room['price']; ?>;
                const roomPriceTotal = roomPrice * nights;
                document.getElementById('roomPriceTotal').textContent = `₱${roomPriceTotal.toLocaleString()}`;
                
                // Calculate extra guest fee
                const baseCapacity = <?php echo $room['capacity']; ?>;
                const totalGuests = adultsCount + childrenCount;
                const extraGuests = Math.max(0, totalGuests - baseCapacity);
                const extraGuestFee = extraGuests * 250;
                
                const extraGuestFeeRow = document.getElementById('extraGuestFeeRow');
                const extraGuestFeeElement = document.getElementById('extraGuestFee');
                
                if (extraGuests > 0) {
                    extraGuestFeeRow.style.display = 'flex';
                    extraGuestFeeElement.textContent = `₱${extraGuestFee.toLocaleString()}`;
                } else {
                    extraGuestFeeRow.style.display = 'none';
                }
                
                // Calculate pet fee
                const petFee = petsCount * 300;
                
                const petFeeRow = document.getElementById('petFeeRow');
                const petFeeElement = document.getElementById('petFee');
                
                if (petsCount > 0) {
                    petFeeRow.style.display = 'flex';
                    petFeeElement.textContent = `₱${petFee.toLocaleString()}`;
                } else {
                    petFeeRow.style.display = 'none';
                }
                
                // Calculate total price
                const serviceFee = 200;
                const totalPrice = roomPriceTotal + extraGuestFee + petFee + serviceFee;
                
                document.getElementById('totalPrice').textContent = `₱${totalPrice.toLocaleString()}`;
                document.getElementById('totalPriceInput').value = totalPrice;
            } else {
                dateRangeSummary.textContent = 'Select dates';
                document.getElementById('nightsCount').textContent = '0';
                document.getElementById('nightsPlural').textContent = 's';
                document.getElementById('roomPriceTotal').textContent = '₱0';
                document.getElementById('totalPrice').textContent = '₱0';
                document.getElementById('totalPriceInput').value = '0';
            }
            
            // Update guests summary
            const guestsSummary = document.getElementById('guestsSummary');
            const totalGuests = adultsCount + childrenCount;
            
            let guestText = `${totalGuests} guest${totalGuests !== 1 ? 's' : ''}`;
            
            if (infantsCount > 0) {
                guestText += `, ${infantsCount} infant${infantsCount !== 1 ? 's' : ''}`;
            }
            
            if (petsCount > 0) {
                guestText += `, ${petsCount} pet${petsCount !== 1 ? 's' : ''}`;
            }
            
            guestsSummary.textContent = guestText;
        }
        
        // Initialize booking summary
        updateBookingSummary();
        
        // Location modal functionality
        const locationModal = document.getElementById('locationModal');
        const closeLocationModal = document.getElementById('closeLocationModal');
        
        if (locationModal && closeLocationModal) {
            closeLocationModal.addEventListener('click', function() {
                locationModal.classList.add('hidden');
            });
        }
        
        // Initialize guest counters from URL parameters
        window.addEventListener('DOMContentLoaded', function() {
            // Get values from URL parameters
            const urlParams = new URLSearchParams(window.location.search);
            const adultsParam = urlParams.get('adults');
            const childrenParam = urlParams.get('children');
            const infantsParam = urlParams.get('infants');
            const petsParam = urlParams.get('pets');
            const totalPriceParam = urlParams.get('total_price');
            
            // Set initial values if parameters exist
            if (adultsParam) {
                document.getElementById('adultsCount').textContent = adultsParam;
                document.getElementById('adultsInput').value = adultsParam;
            }
            
            if (childrenParam) {
                document.getElementById('childrenCount').textContent = childrenParam;
                document.getElementById('childrenInput').value = childrenParam;
            }
            
            if (infantsParam) {
                document.getElementById('infantsCount').textContent = infantsParam;
                document.getElementById('infantsInput').value = infantsParam;
            }
            
            if (petsParam) {
                document.getElementById('petsCount').textContent = petsParam;
                document.getElementById('petsInput').value = petsParam;
            }
            
            if (totalPriceParam) {
                document.getElementById('totalPriceInput').value = totalPriceParam;
            }
            
            // Update booking summary
            updateBookingSummary();
            
            // Restore payment method
            const paymentMethodParam = urlParams.get('payment_method');
            if (paymentMethodParam) {
                const paymentRadio = document.querySelector('input[name="payment_method"][value="' + paymentMethodParam + '"]');
                if (paymentRadio) {
                    paymentRadio.checked = true;
                    paymentRadio.dispatchEvent(new Event('change'));
                }
            }
        });
    </script>
</body>
</html>
