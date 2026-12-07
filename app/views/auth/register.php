<?php
// Include database connection
require_once __DIR__ . '/../../config/db_connect.php';

// Include User model and AuthController
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

// Include Email Service
require_once __DIR__ . '/../../services/EmailService.php';

// Include Facebook authentication functions
if (file_exists(__DIR__ . '/../../config/facebook-auth.php')) {
    require_once __DIR__ . '/../../config/facebook-auth.php';
    // Get Facebook login URL
    $facebookLoginUrl = getFacebookLoginUrl();
} else {
    $facebookLoginUrl = "#";
}

// Include Google authentication functions if you have them
if (file_exists(__DIR__ . '/../../config/google-auth.php')) {
    require_once __DIR__ . '/../../config/google-auth.php';
    // Get Google login URL
    $googleLoginUrl = getGoogleLoginUrl();
} else {
    $googleLoginUrl = "#";
}

// Initialize variables
$firstName = $lastName = $email = $phone = "";
$errors = [];
$registrationSuccess = false;
$verificationSent = false;
$verificationToken = "";

// Create AuthController instance
$authController = new AuthController($conn);

// Form submission handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $registerData = [
        'firstName' => $_POST['firstName'] ?? '',
        'lastName' => $_POST['lastName'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'password' => $_POST['password'] ?? '',
        'confirmPassword' => $_POST['confirmPassword'] ?? ''
    ];
    
    // Process registration
    $result = $authController->register($registerData);
    
    if ($result['success']) {
        // Generate verification token (6-digit OTP)
        $verificationToken = sprintf("%06d", mt_rand(100000, 999999));
        
        // Set token expiry (24 hours from now)
        $expiry = date('Y-m-d H:i:s', strtotime('+24 hours'));
        
        try {
            // Store verification token in database
            $stmt = $conn->prepare("UPDATE users SET verification_token = :token, verification_token_expiry = :expiry, is_verified = 0 WHERE email = :email");
            $stmt->bindParam(':token', $verificationToken);
            $stmt->bindParam(':expiry', $expiry);
            $stmt->bindParam(':email', $registerData['email']);
            $stmt->execute();
            
            // Send verification email
            $emailService = new App\Services\EmailService();
            $userData = [
                'email' => $registerData['email'],
                'first_name' => $registerData['firstName'],
                'last_name' => $registerData['lastName']
            ];
            
            $emailSent = $emailService->sendVerificationEmail($userData, $verificationToken);
            
            if ($emailSent) {
                $verificationSent = true;
                $registrationSuccess = true;
            } else {
                // For testing purposes, show the verification token
                $verificationSent = true;
                $registrationSuccess = true;
            }
        } catch(PDOException $e) {
            $errors["email"] = "Error creating account. Please try again later.";
            error_log("Database error in registration verification: " . $e->getMessage());
        }
    } else {
        // Set error messages
        $errors = $result['errors'];
        $registrationError = $result['message'];
        
        // Preserve form data
        $firstName = $registerData['firstName'];
        $lastName = $registerData['lastName'];
        $email = $registerData['email'];
        $phone = $registerData['phone'];
    }
}

// Include the header
include __DIR__ . '/../../views/includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Console and Chill</title>
    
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
                        background: '#f1f1f1', // Background color
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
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
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f8f7f5;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%236a5d51' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .form-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        
        .input-field {
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }
        
        .input-field:focus {
            border-color: #6a5d51;
            box-shadow: 0 0 0 3px rgba(106, 93, 81, 0.2);
        }
        
        .btn-primary {
            background-color: #6a5d51;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #341f0e;
            transform: translateY(-2px);
        }
        
        .social-btn {
            transition: all 0.3s ease;
        }
        
        .social-btn:hover {
            transform: translateY(-2px);
        }
        
        .google-btn {
            background-color: #fff;
            color: #333;
            border: 1px solid #ddd;
        }
        
        .facebook-btn {
            background-color: #1877f2;
            color: white;
        }
        
        .facebook-btn:hover {
            background-color: #0e5fc0;
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }
        
        .form-container {
            animation: fadeIn 0.6s ease-out forwards;
        }
        
        /* Decorative elements */
        .decorative-circle {
            border-radius: 50%;
            position: absolute;
            z-index: -1;
            filter: blur(60px);
        }
        
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            overflow-y: auto;
        }
        
        .modal-content {
            background: white;
            margin: 2rem auto;
            max-width: 800px;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.3s ease-out forwards;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .modal-header {
            position: sticky;
            top: 0;
            background: white;
            z-index: 10;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-body h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
            color: #341f0e;
        }
        
        .modal-body h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-top: 1.25rem;
            margin-bottom: 0.5rem;
            color: #341f0e;
        }
        
        .modal-body p, .modal-body li {
            margin-bottom: 0.75rem;
            line-height: 1.6;
        }
        
        .modal-body ul {
            margin-left: 1.5rem;
            margin-bottom: 1.5rem;
            list-style-type: disc;
        }
    </style>
</head>
<body>
    <div class="min-h-screen pt-32 pb-16 px-4 flex items-center justify-center">
        <div class="form-container w-full max-w-xl rounded-2xl shadow-xl p-8 md:p-10">
            <?php if ($registrationSuccess && $verificationSent): ?>
                <!-- Verification Success Message -->
                <div class="text-center space-y-6">
                    <div class="mx-auto w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-primary">Account Created Successfully!</h2>
                    <p class="text-gray-600">We've sent a verification code to your email address. Please verify your account to continue.</p>
                    
                    <!-- For testing purposes, show the verification token -->
                    <?php if (!empty($verificationToken)): ?>
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg">
                        <p>For testing: Your verification code is <strong><?php echo $verificationToken; ?></strong></p>
                    </div>
                    <?php endif; ?>
                    
                    <div class="space-y-4 mt-6">
                        <a href="verify-account.php" class="btn-primary inline-block w-full text-center py-3 px-4 rounded-xl text-white font-medium">
                            Verify Your Account
                        </a>
                        <a href="https://mail.google.com" target="_blank" class="inline-block w-full text-center py-3 px-4 rounded-xl border border-gray-300 text-gray-700 font-medium hover:bg-gray-50">
                            Open Gmail
                        </a>
                    </div>
                    <p class="text-sm text-gray-500 mt-4">
                        Didn't receive the email? Check your spam folder or <a href="resend-verification.php" class="text-secondary hover:underline">resend verification email</a>.
                    </p>
                </div>
            <?php else: ?>
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-primary mb-2">Create an Account</h1>
                    <p class="text-gray-600">Join Console and Chill for the ultimate gaming staycation experience</p>
                </div>
                
                <!-- General Error Message (if any) -->
                <?php if (isset($registrationError)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <p><?php echo $registrationError; ?></p>
                    </div>
                <?php endif; ?>
                
                <!-- Registration Form -->
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="space-y-6">
                    <!-- Name Fields (Side by Side) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- First Name -->
                        <div>
                            <label for="firstName" class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                            <input 
                                type="text" 
                                id="firstName" 
                                name="firstName" 
                                value="<?php echo $firstName; ?>"
                                class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                placeholder="John"
                            >
                            <?php if (isset($errors["firstName"])): ?>
                                <p class="text-red-500 text-xs mt-1"><?php echo $errors["firstName"]; ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Last Name -->
                        <div>
                            <label for="lastName" class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                            <input 
                                type="text" 
                                id="lastName" 
                                name="lastName" 
                                value="<?php echo $lastName; ?>"
                                class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                placeholder="Doe"
                            >
                            <?php if (isset($errors["lastName"])): ?>
                                <p class="text-red-500 text-xs mt-1"><?php echo $errors["lastName"]; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="<?php echo $email; ?>"
                            class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                            placeholder="john.doe@example.com"
                        >
                        <?php if (isset($errors["email"])): ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo $errors["email"]; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Phone - Updated for Philippines format -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <div class="relative">
                           
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone" 
                                value="<?php echo $phone; ?>"
                                class="input-field w-full pl-4 pr-4 py-3 rounded-xl focus:outline-none"
                                placeholder="+63 (XX) YYY ZZZZ"
                                maxlength="13"
                            >
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Format: +63 followed by 10 digits</p>
                        <?php if (isset($errors["phone"])): ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo $errors["phone"]; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Password Fields (Side by Side) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    placeholder="••••••••"
                                >
                                <button 
                                    type="button" 
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 focus:outline-none"
                                    onclick="togglePasswordVisibility('password')"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                            <div id="passwordRequirements" class="mt-2 text-xs">
                                <p>Password must:</p>
                                <p>- Be at least 8 characters long</p>
                                <p>- Contain at least 1 special character</p>
                            </div>
                            <?php if (isset($errors["password"])): ?>
                                <p class="text-red-500 text-xs mt-1"><?php echo $errors["password"]; ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Confirm Password -->
                        <div>
                            <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="confirmPassword" 
                                    name="confirmPassword" 
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    placeholder="••••••••"
                                >
                                <button 
                                    type="button" 
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 focus:outline-none"
                                    onclick="togglePasswordVisibility('confirmPassword')"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                            <?php if (isset($errors["confirmPassword"])): ?>
                                <p class="text-red-500 text-xs mt-1"><?php echo $errors["confirmPassword"]; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Terms and Conditions Checkbox -->
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input
                                id="terms"
                                name="terms"
                                type="checkbox"
                                class="h-4 w-4 text-secondary focus:ring-secondary border-gray-300 rounded"
                                required
                            >
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="terms" class="text-gray-600">
                                I agree to the <a href="#" class="text-secondary hover:text-primary" onclick="openModal('termsModal'); return false;">Terms & Condition</a> and <a href="#" class="text-secondary hover:text-primary" onclick="openModal('privacyModal'); return false;">Data Privacy Policy</a>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Register Button -->
                    <button 
                        type="submit" 
                        class="btn-primary w-full py-3 px-4 rounded-xl text-white font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-secondary"
                    >
                        Create Account
                    </button>
                    
                    <!-- Divider -->
                    <div class="relative flex items-center justify-center mt-6">
                        <div class="border-t border-gray-300 absolute w-full"></div>
                        <div class="bg-white px-4 relative text-sm text-gray-500">or continue with</div>
                    </div>
                    
                    <!-- Social Login Buttons -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <button 
                            type="button" 
                            class="social-btn google-btn flex items-center justify-center py-3 px-4 rounded-xl shadow-sm"
                            onclick="window.location.href='<?php echo $googleLoginUrl; ?>'"
                        >
                            <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24">
                                <path fill="#EA4335" d="M5.266 9.765A7.077 7.077 0 0 1 12 4.909c1.69 0 3.218.6 4.418 1.582L19.91 3C17.782 1.145 15.055 0 12 0 7.27 0 3.198 2.698 1.24 6.65l4.026 3.115Z"/>
                                <path fill="#34A853" d="M16.04 18.013c-1.09.703-2.474 1.078-4.04 1.078a7.077 7.077 0 0 1-6.723-4.823l-4.04 3.067A11.965 11.965 0 0 0 12 24c2.933 0 5.735-1.043 7.834-3l-3.793-2.987Z"/>
                                <path fill="#4A90E2" d="M19.834 21c2.195-2.048 3.62-5.096 3.62-9 0-.71-.109-1.473-.272-2.182H12v4.637h6.436c-.317 1.559-1.17 2.766-2.395 3.558L19.834 21Z"/>
                                <path fill="#FBBC05" d="M5.277 14.268A7.12 7.12 0 0 1 4.909 12c0-.782.125-1.533.357-2.235L1.24 6.65A11.934 11.934 0 0 0 0 12c0 1.92.445 3.73 1.237 5.335l4.04-3.067Z"/>
                            </svg>
                            <span>Google</span>
                        </button>
                        
                        <button 
                            type="button" 
                            class="social-btn facebook-btn flex items-center justify-center py-3 px-4 rounded-xl shadow-sm"
                            onclick="window.location.href='<?php echo $facebookLoginUrl; ?>'"
                        >
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.325V1.325C24 .593 23.407 0 22.675 0z"/>
                            </svg>
                            <span>Facebook</span>
                        </button>
                    </div>
                    
                    <!-- Login Link -->
                    <div class="text-center mt-6">
                        <p class="text-gray-600">
                            Already have an account? 
                            <a href="login.php" class="text-secondary hover:text-primary font-medium">Log in</a>
                        </p>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Terms & Condition Modal -->
    <div id="termsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header p-4 flex justify-between items-center">
                <h2 class="text-2xl font-bold text-primary">Terms & Condition</h2>
                <button onclick="closeModal('termsModal')" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <h2>TERMS AND CONDITION OF CONSOLE AND CHILL STAYCATION</h2>
                
                <h3>Booking and Reservations</h3>
                <ul>
                    <li>All booking and reservation must be made in advance through our official system.</li>
                    <li>A confirmed booking and reservation guarantees that you have given a specific console and time slot.</li>
                </ul>
                
                <h3>Payment and Cancellation</h3>
                <ul>
                    <li>Payment can be only done using the payment methods in the system, such as Gcash and Bank Transfer.</li>
                    <li>Full payment is a requirement to complete your booking.</li>
                    <li>There is a 0% cancellation fee within 48 hours upon booking and reservation. However, after 48 hours, only 50% will be refundable.</li>
                </ul>
                
                <h3>Usage Rules</h3>
                <ul>
                    <li>Customers must treat equipment with care. Any damage caused by negligence will result in additional charge.</li>
                    <li>Only the number of people allowed per reservation are permitted to go inside the our console and chill staycation room.</li>
                    <li>Food and Drinks are only allowed in designated areas such as the kitchen and sitting room.</li>
                </ul>
                
                <h3>Liability and Limitations</h3>
                <ul>
                    <li>In case of injury caused by negligence on the part of the management (e.g., unsafe facilities), compensation may be considered depending on the damage.</li>
                    <li>Console and Chill Staycation shall not be held liable for any personal injury, accident, or loss arising from the misuse of facilities or failure to follow house rules.</li>
                    <li>Console and Chill is not responsible for any loss of personal items. Customers are responsible for taking care of their own belongings.</li>
                    <li>Guests are responsible for any damage caused to the property, furniture, or equipment during their stay.</li>
                </ul>
                
                <h3>Code of Conduct</h3>
                <ul>
                    <li>Be respectful to the owner, property staff and other guests within the property.</li>
                    <li>Abusive or disruptive behavior may result in removal from the property and ban from future booking and reservations.</li>
                </ul>
                
                <h3>Change of Terms</h3>
                <p>These terms may be updated from time to time. Rest assured that we will update you via email once there are some changes. However, users are also responsible to check it periodically to keep updated. Continued use of our system implies acceptance of the latest terms and conditions.</p>
            </div>
        </div>
    </div>
    
    <!-- Data Privacy Policy Modal -->
    <div id="privacyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header p-4 flex justify-between items-center">
                <h2 class="text-2xl font-bold text-primary">Data Privacy Policy</h2>
                <button onclick="closeModal('privacyModal')" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <h2>DATA PRIVACY POLICY</h2>
                
                <h3>Types of Data Collected</h3>
                
                <h4 class="font-semibold mt-4 mb-2">Customer Information:</h4>
                <ul>
                    <li>Name</li>
                    <li>Contact details (email, phone number, address)</li>
                    <li>Identification details (if required)</li>
                </ul>
                
                <h4 class="font-semibold mt-4 mb-2">Booking Details:</h4>
                <ul>
                    <li>Date and time of booking</li>
                    <li>Room type and number</li>
                    <li>Duration of stay</li>
                    <li>Number of guests</li>
                </ul>
                
                <h4 class="font-semibold mt-4 mb-2">Payment Information:</h4>
                <ul>
                    <li>Payment method (Gcash, bank transfer, etc.)</li>
                    <li>Payment status (paid, pending, cancelled)</li>
                </ul>
                
                <h4 class="font-semibold mt-4 mb-2">Additional Information:</h4>
                <ul>
                    <li>Special requests (e.g., extra beds, dietary requirements)</li>
                </ul>
                
                <h3>Purpose of Data Collection</h3>
                <p>The online booking and reservation system for Console and Chill Staycation collects personal data such as name, contact number, email address, ID, payment information, and booking details to facilitate a secure and efficient booking process. This information is used to create user profiles, confirm reservations, verify guest identity, and process payments. All collected data is strictly accessible only to the business owner and system administrator and is stored in a secure, password-protected database to ensure confidentiality and protection against unauthorized access. No data will be shared with third parties, and all user information is used solely for reservation and internal communication purposes.</p>
                
                <h3>How Data is Stored and Protected?</h3>
                
                <h4 class="font-semibold mt-4 mb-2">Your Data Is Stored</h4>
                <ul>
                    <li>All reservation data such as names, contact info, and booking details is stored in a secure database.</li>
                    <li>The database is hosted on infinityfree with built-in protections against data loss and unauthorized access.</li>
                    <li>Backups are performed regularly to prevent data loss.</li>
                </ul>
                
                <h4 class="font-semibold mt-4 mb-2">Your Data Is Protected</h4>
                <ul>
                    <li>Data is encrypted both in transit (when it's sent) and at rest (when it's stored).</li>
                    <li>Only authorized staff have access to your data.</li>
                    <li>We use secure logins, firewalls, and access controls to protect the system from unauthorized access.</li>
                    <li>All passwords are stored securely using industry-standard hashing we never store plain-text passwords.</li>
                </ul>
                
                <h3>Data Sharing</h3>
                <p><strong>We Do Not Sell or Share Your Data</strong><br>
                Your personal information is never sold or shared with third parties, unless required by law or with your consent.</p>
                
                <h3>User Rights</h3>
                <p>In a booking and reservation system, user rights might include:</p>
                <ul>
                    <li><strong>Viewing:</strong> Users can view their booking history, upcoming reservations, and personal details.</li>
                    <li><strong>Editing:</strong> Users can edit their personal details, such as name, email, or phone number.</li>
                    <li><strong>Cancel:</strong> Users can cancel bookings, but may not be able to delete them, depending on the system's policies.</li>
                </ul>
                
                <h3>Use of Cookies</h3>
                <p>As of the current version, the Console and Chill Staycation Online Reservation and Booking System does not use any cookies to collect or store any user data.</p>
                <p>Our system does not track browsing behavior, store login sessions via cookies. We also do not use any third-party tracking or analytics tools that require cookie storage. All user data provided is used only for the booking and reservation purposes as outlined in our Privacy Policy.</p>
                <p>Rest assured that if this policy changes in the future, we will update this section accordingly and notify users via email prior to implementing any cookie-related features.</p>
                
                <h3>Contact Information</h3>
                <p>If you have any questions, concerns, or requests regarding this Data Privacy Policy or how your personal data is handled, please contact us using the details below:</p>
                <p>
                    <strong>Console & Chill Staycation</strong><br>
                    Email: contact@example.com<br>
                    Phone: 09123456789<br>
                    Main Address: 123 La Joya Street, Imus City, Cavite 4103, Philippines
                </p>
                <p>You may also contact us for:</p>
                <ul>
                    <li>Accessing or correcting your personal data</li>
                    <li>Requesting deletion or restriction of data processing</li>
                    <li>Reporting any data privacy concerns or security incidents</li>
                </ul>
                <p>We aim to respond to all inquiries within 5–7 business days.</p>
                
                <h3>Effective Date and Policy Updates</h3>
                <p>This policy and system functionality are effective as of May 13, 2025.</p>
                <p>Modification, update and revision of the features, term of use, and policies of Online Booking and Reservation System of Console and Chill Staycation may be updated from time to time. Users will be notified of the significant changes via email and are advised to review this policy once there are changes to stay informed on how we protect their personal data and rights. However, it is also the user's responsibility to review the terms periodically to be updated. Continued access or use of the system after some changes will signify that you agree to the updated terms.</p>
            </div>
        </div>
    </div>
    
    <!-- Include the footer -->
    <?php include __DIR__ . '/../../views/includes/footer.php'; ?>
    
    <script>
        // Toggle password visibility
        function togglePasswordVisibility(inputId) {
            const input = document.getElementById(inputId);
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            
            // Toggle icon (optional enhancement)
            const button = input.nextElementSibling;
            const svg = button.querySelector('svg');
            
            if (type === 'text') {
                svg.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                `;
            } else {
                svg.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            }
        }
        
        // Modal functions
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevent scrolling behind modal
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            document.body.style.overflow = ''; // Restore scrolling
        }
        
        // Close modal when clicking outside of it
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
                document.body.style.overflow = '';
            }
        }
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal').forEach(modal => {
                    modal.style.display = 'none';
                });
                document.body.style.overflow = '';
            }
        });
        
        // Form validation enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], input[type="password"]');
            
            // Password validation
            const passwordInput = document.getElementById('password');
            const passwordFeedback = document.getElementById('passwordRequirements');
            
            if (passwordInput && passwordFeedback) {
                passwordInput.addEventListener('input', function() {
                    const password = this.value;
                    let feedback = '<p>Password must:</p>';
                    let isValid = true;
                    
                    // Check length
                    if (password.length < 8) {
                        feedback += '<p class="text-red-500">✗ Be at least 8 characters long</p>';
                        isValid = false;
                    } else {
                        feedback += '<p class="text-green-500">✓ Be at least 8 characters long</p>';
                    }
                    
                    // Check for special character
                    if (!/[^a-zA-Z0-9]/.test(password)) {
                        feedback += '<p class="text-red-500">✗ Contain at least 1 special character</p>';
                        isValid = false;
                    } else {
                        feedback += '<p class="text-green-500">✓ Contain at least 1 special character</p>';
                    }
                    
                    passwordFeedback.innerHTML = feedback;
                    
                    // Update visual feedback on the input
                    if (password.length > 0) {
                        if (isValid) {
                            passwordInput.classList.remove('border-red-500');
                            passwordInput.classList.add('border-green-500');
                        } else {
                            passwordInput.classList.remove('border-green-500');
                            passwordInput.classList.add('border-red-500');
                        }
                    } else {
                        passwordInput.classList.remove('border-red-500', 'border-green-500');
                    }
                });
            }
            
            // Phone number formatting
            const phoneInput = document.getElementById('phone');
            
            if (phoneInput) {
                // Format phone number on input
                phoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, ''); // Remove non-digits
                    
                    // Ensure it starts with 63
                    if (!value.startsWith('63')) {
                        if (value.length > 0) {
                            value = '63' + value;
                        }
                    }
                    
                    // Add the + sign
                    if (value.length > 0) {
                        value = '+' + value;
                    }
                    
                    // Limit to +63 followed by 10 digits
                    if (value.length > 13) {
                        value = value.substring(0, 13);
                    }
                    
                    e.target.value = value;
                });
                
                // Ensure +63 is always there when the field gets focus
                phoneInput.addEventListener('focus', function(e) {
                    if (!e.target.value || e.target.value.length === 0) {
                        e.target.value = '+63';
                    }
                });
            }
            
            inputs.forEach(input => {
                // Add focus styles
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add();
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove();
                    
                    // Simple validation on blur
                    if (this.value.trim() === '' && this.hasAttribute('required')) {
                        this.classList.add('border-red-500');
                    } else {
                        this.classList.remove('border-red-500');
                    }
                });
            });
        });
    </script>
</body>
</html>