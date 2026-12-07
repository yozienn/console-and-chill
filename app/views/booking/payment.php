<?php
// Include database connection
require_once __DIR__ . '/../../config/db_connect.php';

// Include required controllers
require_once __DIR__ . '/../../controllers/BookingController.php';
require_once __DIR__ . '/../../controllers/RoomController.php';
require_once __DIR__ . '/../../controllers/BranchController.php';

// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// At the top of the file, add this line after starting the session:
$baseUrl = '/CAC';

// Check if user is logged in
$isLoggedIn = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;

// If not logged in, redirect to login page
if (!$isLoggedIn) {
    $_SESSION['login_required'] = "You must be logged in to complete payment.";
    header("Location: " . $baseUrl . "/app/views/auth/login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// Get booking ID from URL parameter
$booking_id = isset($_GET['id']) ? $_GET['id'] : null;

// If no booking ID is provided, redirect to bookings page
if (!$booking_id) {
    header("Location: " . $baseUrl . "/app/views/booking/create.php");
    exit;
}

// Create controller instances
$bookingController = new BookingController();
$roomController = new RoomController();
$branchController = new BranchController();

// Get booking details
$booking = $bookingController->getBooking($booking_id);

// If booking doesn't exist or doesn't belong to the current user, redirect
if (!$booking || $booking['user_id'] != $_SESSION['id']) {
    $_SESSION['booking_error'] = "Invalid booking or you don't have permission to access it.";
    header("Location: " . $baseUrl . "/app/views/booking/create.php");
    exit;
}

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

// Include the header
include_once __DIR__ . '/../includes/header.php';

$backToCreateUrl = $baseUrl . "/app/views/booking/create.php?"
    . "room_id=" . urlencode($booking['room_id'])
    . "&check_in=" . urlencode($booking['check_in'])
    . "&check_out=" . urlencode($booking['check_out'])
    . "&adults=" . urlencode($booking['adults'])
    . "&children=" . urlencode($booking['children'])
    . "&infants=" . urlencode($booking['infants'])
    . "&pets=" . urlencode($booking['pets'])
    . "&total_price=" . urlencode($totalPrice)
    . "&payment_method=" . urlencode($booking['payment_method']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Console and Chill</title>
    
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
        
        /* Background pattern */
        .bg-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%236a5d51' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        /* Payment method styles */
        .payment-method-card {
            transition: all 0.3s ease;
        }
        
        .payment-method-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        .payment-method-card.selected {
            border-color: #6a5d51;
            background-color: #f8f7f6;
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
                        <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold mb-2 z-10">4</div>
                        <span class="text-sm text-gray-500">Confirmation</span>
                    </div>
                </div>
            </div>
            
            <!-- Error Message -->
            <?php if (isset($_SESSION['payment_error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 animate-fade-in">
                    <p><?php echo $_SESSION['payment_error']; ?></p>
                </div>
                <?php unset($_SESSION['payment_error']); ?>
            <?php endif; ?>
            
            <!-- Main Content -->
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Left Column - Payment Form --> 
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-lg p-8 animate-fade-in">
                        <h1 class="text-2xl font-bold text-primary mb-6">Complete Your Payment</h1>
                        
                        <!-- Fix the form submission and add validation for payment proof -->

                        <!-- Update the form tag to ensure proper submission -->
                        <form id="paymentForm" action="<?php echo $baseUrl; ?>/app/controllers/PaymentController.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                            <input type="hidden" name="action" value="process_payment">
                            <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">
                            <input type="hidden" name="amount" value="<?php echo $totalPrice; ?>">
                            <input type="hidden" name="payment_method" value="<?php echo $booking['payment_method']; ?>">
                            
                            <!-- Payment Method Section -->
                            <div class="mb-8">
                                <h2 class="text-lg font-semibold text-primary mb-4 pb-2 border-b border-gray-200">Payment Method</h2>
                                
                                <div class="mb-4">
                                    <p class="text-gray-600 mb-4">You selected <span class="font-medium"><?php echo ucfirst(str_replace('_', ' ', $booking['payment_method'])); ?></span> as your payment method.</p>
                                    
                                    <?php if ($booking['payment_method'] == 'gcash'): ?>
                                    <div class="bg-blue-50 rounded-xl p-6 mb-6">
                                        <div class="flex items-center gap-4 mb-4">
                                            <img src="<?php echo $baseUrl; ?>/images/gcash-logo.svg" alt="GCash" class="h-10">
                                            <h3 class="text-lg font-semibold text-blue-800">GCash Payment Instructions</h3>
                                        </div>
                                        
                                        <ol class="list-decimal pl-5 text-blue-800 space-y-2 mb-4">
                                            <li>Open your GCash app on your mobile device</li>
                                            <li>Tap on "Send Money"</li>
                                            <li>Select "Send to GCash Account"</li>
                                            <li>Enter the mobile number: <span class="font-medium">0917-123-4567</span> or use my 
                                                <button type="button" id="showQrCode" class="ml-1 text-blue-600 underline hover:text-blue-800">QR code</button>
                                            </li>
                                            <li>Enter the amount: <span class="font-medium">₱<?php echo number_format($totalPrice, 2); ?></span></li>
                                            <li>In the message field, enter your booking reference: <span class="font-medium"><?php echo $booking['booking_reference']; ?></span></li>
                                            <li>Review the details and tap "Send"</li>
                                            <li>Take a screenshot of the successful transaction</li>
                                        </ol>

                                        <!-- QR Code Modal -->
                                        <div id="qrCodeModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4 hidden">
                                            <div class="bg-white rounded-xl max-w-md w-full p-6">
                                                <div class="text-center mb-4">
                                                    <h3 class="text-xl font-bold text-gray-900 mb-4">GCash QR Code</h3>
                                                    <img src="<?php echo $baseUrl; ?>/images/gpay.jpg" alt="GCash QR Code" class="mx-auto max-w-full h-auto rounded-lg">
                                                </div>
                                                <div class="flex justify-center mt-4">
                                                    <button type="button" id="closeQrModal" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                                        Close
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center gap-2 text-blue-800">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <p class="text-sm">Account Name: <span class="font-medium">Console and Chill Inc.</span></p>
                                        </div>
                                    </div>
                                    <?php elseif ($booking['payment_method'] == 'bank_transfer'): ?>
                                    <div class="bg-green-50 rounded-xl p-6 mb-6">
                                        <div class="flex items-center gap-4 mb-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                                            </svg>
                                            <h3 class="text-lg font-semibold text-green-800">Bank Transfer Instructions</h3>
                                        </div>
                                        
                                        <div class="space-y-3 mb-4 text-green-800">
                                            <p>Please transfer the payment to one of the following bank accounts:</p>
                                            
                                            <div class="bg-white rounded-lg p-3">
                                                <p class="font-medium">BDO (Banco de Oro)</p>
                                                <p>Account Number: <span class="font-medium">1234-5678-9012</span></p>
                                                <p>Account Name: <span class="font-medium">Console and Chill Inc.</span></p>
                                            </div>
                                            
                                            <div class="bg-white rounded-lg p-3">
                                                <p class="font-medium">BPI (Bank of the Philippine Islands)</p>
                                                <p>Account Number: <span class="font-medium">9876-5432-1098</span></p>
                                                <p>Account Name: <span class="font-medium">Console and Chill Inc.</span></p>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center gap-2 text-green-800">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <p class="text-sm">Please include your booking reference <span class="font-medium"><?php echo $booking['booking_reference']; ?></span> in the payment reference/notes.</p>
                                        </div>
                                    </div>
                                    <?php elseif ($booking['payment_method'] == 'credit_card'): ?>
                                    <div class="bg-purple-50 rounded-xl p-6 mb-6">
                                        <div class="flex items-center gap-4 mb-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-purple-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                            </svg>
                                            <h3 class="text-lg font-semibold text-purple-800">Credit Card Payment</h3>
                                        </div>
                                        
                                        <div class="space-y-4 mb-4">
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label for="card_number" class="block text-sm font-medium text-purple-800 mb-1">Card Number</label>
                                                    <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" class="w-full px-4 py-3 rounded-xl border border-purple-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all duration-300" required>
                                                </div>
                                                <div>
                                                    <label for="card_name" class="block text-sm font-medium text-purple-800 mb-1">Name on Card</label>
                                                    <input type="text" id="card_name" name="card_name" placeholder="John Doe" class="w-full px-4 py-3 rounded-xl border border-purple-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all duration-300" required>
                                                </div>
                                            </div>
                                            
                                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                                <div class="col-span-1">
                                                    <label for="expiry_month" class="block text-sm font-medium text-purple-800 mb-1">Expiry Month</label>
                                                    <select id="expiry_month" name="expiry_month" class="w-full px-4 py-3 rounded-xl border border-purple-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all duration-300" required>
                                                        <?php for ($i = 1; $i <= 12; $i++): ?>
                                                            <option value="<?php echo sprintf('%02d', $i); ?>"><?php echo sprintf('%02d', $i); ?></option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                                <div class="col-span-1">
                                                    <label for="expiry_year" class="block text-sm font-medium text-purple-800 mb-1">Expiry Year</label>
                                                    <select id="expiry_year" name="expiry_year" class="w-full px-4 py-3 rounded-xl border border-purple-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all duration-300" required>
                                                        <?php $currentYear = date('Y'); ?>
                                                        <?php for ($i = $currentYear; $i <= $currentYear + 10; $i++): ?>
                                                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                                <div class="col-span-1">
                                                    <label for="cvv" class="block text-sm font-medium text-purple-800 mb-1">CVV</label>
                                                    <input type="text" id="cvv" name="cvv" placeholder="123" class="w-full px-4 py-3 rounded-xl border border-purple-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all duration-300" required>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center gap-2 text-purple-800">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                            </svg>
                                            <p class="text-sm">Your payment information is secure and encrypted.</p>
                                        </div>
                                    </div>
                                    <?php elseif ($booking['payment_method'] == 'paypal'): ?>
                                    <div class="bg-indigo-50 rounded-xl p-6 mb-6">
                                        <div class="flex items-center gap-4 mb-4">
                                            <img src="<?php echo $baseUrl; ?>/public/images/paypal-logo.png" alt="PayPal" class="h-10">
                                            <h3 class="text-lg font-semibold text-indigo-800">PayPal Payment</h3>
                                        </div>
                                        
                                        <p class="text-indigo-800 mb-6">Click the button below to proceed to PayPal and complete your payment.</p>
                                        
                                        <button type="button" id="paypalButton" class="w-full bg-indigo-600 text-white py-3 px-4 rounded-xl hover:bg-indigo-700 transition-colors">
                                            Pay with PayPal
                                        </button>
                                        
                                        <div class="flex items-center gap-2 mt-4 text-indigo-800">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <p class="text-sm">You will be redirected to PayPal to complete your payment securely.</p>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- Payment Proof Upload Section -->
                            <?php if (in_array($booking['payment_method'], ['gcash', 'bank_transfer'])): ?>
                            <div class="mb-8">
                                <h2 class="text-lg font-semibold text-primary mb-4 pb-2 border-b border-gray-200">Upload Payment Proof</h2>
                                
                                <div class="mb-6">
                                    <p class="text-gray-600 mb-4">After completing your payment, please upload a screenshot or photo of your payment receipt.</p>
                                    
                                    <div id="upload-container" class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center">
                                        <div id="uploadPreview" class="hidden mb-4">
                                            <img id="previewImage" src="#" alt="Payment Proof Preview" class="max-h-48 mx-auto rounded-lg">
                                        </div>
                                        
                                        <label for="payment_proof" class="block cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span class="text-gray-600">Click to upload payment proof</span>
                                            <span class="block text-sm text-gray-500 mt-1">Supported formats: JPG, PNG, PDF (Max 5MB)</span>
                                            <input type="file" id="payment_proof" name="payment_proof" class="hidden" accept=".jpg,.jpeg,.png,.pdf">
                                        </label>
                                        <div id="payment_proof_error" class="text-red-500 mt-2 hidden">Please upload your payment proof before proceeding.</div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Additional Notes Section -->
                            <div class="mb-8">
                                <h2 class="text-lg font-semibold text-primary mb-4 pb-2 border-b border-gray-200">Additional Notes</h2>
                                
                                <div class="mb-6">
                                    <label for="payment_notes" class="block text-sm font-medium text-gray-600 mb-1">Notes (Optional)</label>
                                    <textarea id="payment_notes" name="payment_notes" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-300" placeholder="Any additional information about your payment..."></textarea>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="flex justify-between items-center">
                                <a href="<?php echo $backToCreateUrl; ?>" class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                    Back
                                </a>
                                
                                <button type="submit" class="px-6 py-3 bg-secondary text-white rounded-lg hover:bg-secondary/90 transition-colors">
                                    <?php if (in_array($booking['payment_method'], ['gcash', 'bank_transfer'])): ?>
                                        Submit Payment Proof
                                    <?php elseif ($booking['payment_method'] == 'credit_card'): ?>
                                        Pay Now
                                    <?php else: ?>
                                        Complete Payment
                                    <?php endif; ?>
                                </button>
                            </div>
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
                                            <?php 
                                                $guestText = $booking['adults'] . ' Adult' . ($booking['adults'] > 1 ? 's' : '');
                                                if ($booking['children'] > 0) {
                                                    $guestText .= ', ' . $booking['children'] . ' Child' . ($booking['children'] > 1 ? 'ren' : '');
                                                }
                                                if ($booking['infants'] > 0) {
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
                                
                                <!-- Booking Reference -->
                                <div class="mt-6 pt-4 border-t border-gray-100">
                                    <h3 class="font-medium text-gray-800 mb-3">Booking Reference</h3>
                                    <p class="text-gray-800 font-medium"><?php echo $booking['booking_reference']; ?></p>
                                </div>
                                
                                <!-- Payment Status -->
                                <div class="mt-6 pt-4 border-t border-gray-100">
                                    <h3 class="font-medium text-gray-800 mb-3">Payment Status</h3>
                                    <p class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                        Pending
                                    </p>
                                </div>
                                
                                <!-- Cancellation Policy -->
                                <div class="mt-6 pt-4 border-t border-gray-100">
                                    <h3 class="font-medium text-gray-800 mb-3">Cancellation Policy</h3>
                                    
                                    <p class="text-sm text-gray-600">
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
    
    <script>
    // Add this function to validate the form before submission
    function validateForm() {
    // For GCash and bank transfer, require payment proof
    const paymentMethod = "<?php echo $booking['payment_method']; ?>";
    const paymentProofInput = document.getElementById('payment_proof');
    const paymentProofError = document.getElementById('payment_proof_error');
    const uploadContainer = document.getElementById('upload-container');
    
    if ((paymentMethod === 'gcash' || paymentMethod === 'bank_transfer') && paymentProofInput) {
        if (!paymentProofInput.files || !paymentProofInput.files[0]) {
            // Show error message
            if (paymentProofError) {
                paymentProofError.classList.remove('hidden');
            }
            
            // Highlight the upload area
            if (uploadContainer) {
                uploadContainer.classList.add('border-red-500');
                uploadContainer.classList.add('border-2');
                uploadContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            
            // Show alert for better visibility
            alert('Please upload your payment proof before proceeding.');
            return false;
        } else {
            // Hide error message if it was previously shown
            if (paymentProofError) {
                paymentProofError.classList.add('hidden');
            }
            
            // Remove highlight
            if (uploadContainer) {
                uploadContainer.classList.remove('border-red-500');
            }
        }
    }
    
    // For credit card, validate card details
    if (paymentMethod === 'credit_card') {
        const cardNumber = document.getElementById('card_number');
        const cardName = document.getElementById('card_name');
        const cvv = document.getElementById('cvv');
        
        if (cardNumber && cardNumber.value.replace(/\s/g, '').length < 16) {
            alert('Please enter a valid card number.');
            cardNumber.focus();
            return false;
        }
        
        if (cardName && cardName.value.trim() === '') {
            alert('Please enter the name on your card.');
            cardName.focus();
            return false;
        }
        
        if (cvv && cvv.value.length < 3) {
            alert('Please enter a valid CVV code.');
            cvv.focus();
            return false;
        }
    }
    
    return true;
}
    
    // File upload preview
    const paymentProofInput = document.getElementById('payment_proof');
    const uploadPreview = document.getElementById('uploadPreview');
    const previewImage = document.getElementById('previewImage');
    const paymentProofError = document.getElementById('payment_proof_error');
    
    if (paymentProofInput) {
        paymentProofInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                
                // Check file size (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size exceeds 5MB. Please choose a smaller file.');
                    this.value = '';
                    uploadPreview.classList.add('hidden');
                    return;
                }
                
                // Hide error message if it was previously shown
                if (paymentProofError) {
                    paymentProofError.classList.add('hidden');
                }
                
                // Remove highlight
                this.parentElement.parentElement.classList.remove('border-red-500');
                
                // Only show preview for image files
                if (file.type.match('image.*')) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        uploadPreview.classList.remove('hidden');
                    }
                    
                    reader.readAsDataURL(file);
                } else {
                    // For non-image files (like PDF), just show the file name
                    uploadPreview.classList.add('hidden');
                    // Show file name
                    const fileName = document.createElement('p');
                    fileName.textContent = 'Selected file: ' + file.name;
                    fileName.className = 'mt-2 text-sm text-gray-600';
                    uploadPreview.innerHTML = '';
                    uploadPreview.appendChild(fileName);
                    uploadPreview.classList.remove('hidden');
                }
            }
        });
    }
    
    // PayPal button functionality (mock)
    const paypalButton = document.getElementById('paypalButton');
    
    if (paypalButton) {
        paypalButton.addEventListener('click', function() {
            alert('This would redirect to PayPal in a production environment.');
            // In a real implementation, this would redirect to PayPal
        });
    }
    
    // Credit card form validation
    const cardNumberInput = document.getElementById('card_number');
    const cvvInput = document.getElementById('cvv');
    
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function(e) {
            // Remove non-digit characters
            let value = this.value.replace(/\D/g, '');
            
            // Add spaces after every 4 digits
            value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
            
            // Limit to 19 characters (16 digits + 3 spaces)
            value = value.substring(0, 19);
            
            this.value = value;
        });
    }
    
    if (cvvInput) {
        cvvInput.addEventListener('input', function(e) {
            // Remove non-digit characters
            let value = this.value.replace(/\D/g, '');
            
            // Limit to 4 digits
            value = value.substring(0, 4);
            
            this.value = value;
        });
    }

    // QR Code Modal functionality
    const showQrCodeBtn = document.getElementById('showQrCode');
    const qrCodeModal = document.getElementById('qrCodeModal');
    const closeQrModalBtn = document.getElementById('closeQrModal');

    if (showQrCodeBtn && qrCodeModal && closeQrModalBtn) {
        showQrCodeBtn.addEventListener('click', function() {
            qrCodeModal.classList.remove('hidden');
        });
        
        closeQrModalBtn.addEventListener('click', function() {
            qrCodeModal.classList.add('hidden');
        });
        
        // Close modal when clicking outside
        qrCodeModal.addEventListener('click', function(e) {
            if (e.target === qrCodeModal) {
                qrCodeModal.classList.add('hidden');
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !qrCodeModal.classList.contains('hidden')) {
                qrCodeModal.classList.add('hidden');
            }
        });
    }
</script>
</body>
</html>
