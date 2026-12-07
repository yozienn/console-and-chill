<?php
// IMPORTANT: Place this at the very top of your login.php file
// before ANY output or whitespace
ob_start();
session_start();


// Include Facebook authentication functions
if (file_exists(__DIR__ . '/../../config/facebook-auth.php')) {
    require_once __DIR__ . '/../../config/facebook-auth.php';
    // Get Facebook login URL
    $facebookLoginUrl = getFacebookLoginUrl();
} else {
    $facebookLoginUrl = "#";
}


// Debug session data
error_log('Login page - Session data: ' . json_encode($_SESSION));

// Include database connection
require_once __DIR__ . '/../../config/db_connect.php';

// Include User model and AuthController
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

// Include Google authentication functions if you have them
if (file_exists(__DIR__ . '/../../config/google-auth.php')) {
    require_once __DIR__ . '/../../config/google-auth.php';
    // Get Google login URL
    $googleLoginUrl = getGoogleLoginUrl();
} else {
    $googleLoginUrl = "#";
}

// Initialize variables
$email = "";
$errors = [];
$loginError = "";

// Create AuthController instance
$authController = new AuthController($conn);

// Check if user is already logged in
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    // Debug redirect for logged-in users
    error_log('User already logged in, redirecting to home page');
    header("Location: " . $config['base_url'] . "/public/index.php");
    exit;
}

// Check for error messages from other pages
if(isset($_SESSION['error'])) {
    $loginError = $_SESSION['error'];
    unset($_SESSION['error']); // Clear the error after displaying
}

// Form submission handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $loginData = [
        'email' => $_POST['email'] ?? '',
        'password' => $_POST['password'] ?? ''
    ];
    
    // Process login
    $result = $authController->login($loginData);
    
    if ($result['success']) {
        // Debug successful login
        error_log('Login successful via form, redirecting to home page');
        // Redirect to home page
        header("Location: " . $config['base_url'] . "/public/index.php");
        exit;
    } else {
        // Set error messages
        $errors = $result['errors'];
        $loginError = $result['message'];
        $email = $loginData['email']; // Preserve email for form
    }
}

// NOW include the header (after all potential redirects)
include __DIR__ . '/../../views/includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Console and Chill</title>
    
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
    </style>
</head>
<body>
    <div class="min-h-screen pt-32 pb-16 px-4 flex items-center justify-center">
        <div class="form-container w-full max-w-md rounded-2xl shadow-xl p-8 md:p-10">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-primary mb-2">Welcome Back</h1>
                <p class="text-gray-600">Sign in to your Console and Chill account</p>
            </div>
            
            <!-- Login Error Message (if any) -->
            <?php if (!empty($loginError)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <p><?php echo $loginError; ?></p>
                </div>
            <?php endif; ?>
            
            <!-- Registration Success Message -->
            <?php if (isset($_GET['registered']) && $_GET['registered'] == 'true'): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <p>Registration successful! Please login with your credentials.</p>
                </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="space-y-6">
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
                
                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <a href="forgot-password.php" class="text-sm text-secondary hover:text-primary">Forgot password?</a>
                    </div>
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
                    <?php if (isset($errors["password"])): ?>
                        <p class="text-red-500 text-xs mt-1"><?php echo $errors["password"]; ?></p>
                    <?php endif; ?>
                </div>
                
                <!-- Remember Me Checkbox -->
                <div class="flex items-center">
                    <input
                        id="remember_me"
                        name="remember_me"
                        type="checkbox"
                        class="h-4 w-4 text-secondary focus:ring-secondary border-gray-300 rounded"
                    >
                    <label for="remember_me" class="ml-2 block text-sm text-gray-700">
                        Remember me
                    </label>
                </div>
                
                <!-- Login Button -->
                <button 
                    type="submit" 
                    class="btn-primary w-full py-3 px-4 rounded-xl text-white font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-secondary"
                >
                    Sign In
                </button>
                
                <!-- Divider -->
                <div class="relative flex items-center justify-center mt-6">
                    <div class="border-t border-gray-300 absolute w-full"></div>
                    <div class="bg-white px-4 relative text-sm text-gray-500">or continue with</div>
                </div>
                
                <!-- Social Login Buttons -->
                <div class="grid grid-cols-2 gap-4">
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
                                onclick="window.location.href='<?php echo $facebookLoginUrl; ?>'">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.325V1.325C24 .593 23.407 0 22.675 0z"/>
                     </svg>
                     <span>Facebook</span>
                    </button>
                </div>
                
                <!-- Register Link -->
                <div class="text-center mt-6">
                    <p class="text-gray-600">
                        Don't have an account? 
                        <a href="register.php" class="text-secondary hover:text-primary font-medium">Sign up</a>
                    </p>
                </div>
            </form>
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
        
        // Form validation enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input[type="email"], input[type="password"]');
            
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

