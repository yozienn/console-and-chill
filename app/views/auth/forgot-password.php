<?php
// Include database connection
require_once __DIR__ . '/../../config/db_connect.php';

// Include User model and AuthController
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize variables
$email = "";
$errors = [];
$successMessage = "";
$showOtpForm = false;
$showResetForm = false;
$otpCode = ""; // To store the OTP for display

// Create AuthController instance
$authController = new AuthController($conn);

// Form submission handling for email verification
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["verify_email"])) {
    $email = $_POST["email"] ?? '';
    
    // Validate email
    if (empty($email)) {
        $errors["email"] = "Email is required";
    } else {
        $email = trim(stripslashes(htmlspecialchars($email)));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email format";
        }
    }
    
    // If no validation errors, check if email exists in database
    if (empty($errors)) {
        try {
            // Check if user exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                // Generate a 6-digit OTP
                $otp = sprintf("%06d", mt_rand(100000, 999999));
                $otpCode = $otp; // Store for display
                
                // Set OTP expiry (15 minutes from now)
                $expiry = date('Y-m-d H:i:s', strtotime('+15 minutes'));
                
                // Store OTP in database
                $updateStmt = $conn->prepare("UPDATE users SET reset_token = :otp, reset_token_expiry = :expiry WHERE email = :email");
                $updateStmt->bindParam(':otp', $otp);
                $updateStmt->bindParam(':expiry', $expiry);
                $updateStmt->bindParam(':email', $email);
                $updateStmt->execute();
                
                // Store email in session for verification
                $_SESSION["reset_email"] = $email;
                $showOtpForm = true;
                
                // For testing purposes, show the OTP directly
                $successMessage = "Email sending failed. For testing purposes, here is your OTP: " . $otpCode;
            } else {
                $errors["email"] = "No account found with that email address.";
            }
        } catch(PDOException $e) {
            $errors["email"] = "Oops! Something went wrong. Please try again later.";
            error_log("Database error in password reset: " . $e->getMessage());
        }
    }
}


try {
    // Create instance of EmailService
    require_once __DIR__ . '/../../services/EmailService.php';
    $emailService = new App\Services\EmailService();
    
    // Prepare user data for email
    $userData = [
        'email' => $email,
        'first_name' => '', // You might want to fetch this from the database
        'last_name' => ''   // You might want to fetch this from the database
    ];
    
    // Send OTP email
    $emailSent = $emailService->sendPasswordResetEmail($userData, $otp);
    
    if ($emailSent) {
        $successMessage = "An OTP has been sent to your email address. Please check your inbox and spam folder.";
    } else {
        // Fallback for testing if email sending fails
        $successMessage = "Email sending failed. For testing purposes, here is your OTP: " . $otpCode;
    }
} catch (Exception $e) {
    error_log("Error sending OTP email: " . $e->getMessage());
    // Fallback for testing
    $successMessage = "Email sending failed. For testing purposes, here is your OTP: " . $otpCode;
}



// Form submission handling for OTP verification
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["verify_otp"])) {
    $otp = $_POST["otp"] ?? '';
    
    // Check if email is stored in session
    if (isset($_SESSION["reset_email"])) {
        $email = $_SESSION["reset_email"];
        
        try {
            // Get current date and time
            $now = date('Y-m-d H:i:s');
            
            // Verify OTP
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email AND reset_token = :otp AND reset_token_expiry > :now");
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':otp', $otp);
            $stmt->bindParam(':now', $now);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                // OTP is valid, show reset password form
                $showResetForm = true;
                $showOtpForm = false;
            } else {
                $errors["otp"] = "Invalid or expired OTP. Please try again.";
                $showOtpForm = true;
            }
        } catch(PDOException $e) {
            $errors["otp"] = "Oops! Something went wrong. Please try again later.";
            error_log("Database error in OTP verification: " . $e->getMessage());
            $showOtpForm = true;
        }
    } else {
        $errors["otp"] = "Session expired. Please restart the password reset process.";
    }
}

// Form submission handling for password reset
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["reset_password"])) {
    $password = $_POST["password"] ?? '';
    $confirmPassword = $_POST["confirm_password"] ?? '';
    
    // Check if email is stored in session
    if (isset($_SESSION["reset_email"])) {
        $email = $_SESSION["reset_email"];
        
        // Validate password - Updated to require 8 characters and 1 special character
        if (empty($password)) {
            $errors["password"] = "Password is required";
        } else {
            // Check password length
            if (strlen($password) < 8) {
                $errors["password"] = "Password must be at least 8 characters";
            }
            
            // Check for at least one special character
            if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
                $errors["password"] = "Password must contain at least one special character";
            }
        }
        
        // Validate password confirmation
        if (empty($confirmPassword)) {
            $errors["confirm_password"] = "Please confirm your password";
        } else if ($password != $confirmPassword) {
            $errors["confirm_password"] = "Passwords do not match";
        }
        
        // If no validation errors, update password in database
        if (empty($errors)) {
            try {
                // Hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Update password and clear reset token
                $stmt = $conn->prepare("UPDATE users SET password = :password, reset_token = NULL, reset_token_expiry = NULL WHERE email = :email");
                $stmt->bindParam(':password', $hashed_password);
                $stmt->bindParam(':email', $email);
                
                if ($stmt->execute()) {
                    // Password updated successfully
                    $successMessage = "Your password has been reset successfully. You can now login with your new password.";
                    
                    // Clear session data
                    unset($_SESSION["reset_email"]);
                    $showResetForm = false;
                } else {
                    $errors["password"] = "Failed to update password. Please try again.";
                    $showResetForm = true;
                }
            } catch(PDOException $e) {
                $errors["password"] = "Oops! Something went wrong. Please try again later.";
                error_log("Database error in password reset: " . $e->getMessage());
                $showResetForm = true;
            }
        } else {
            $showResetForm = true;
        }
    } else {
        $errors["password"] = "Session expired. Please restart the password reset process.";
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
    <title>Forgot Password - Console and Chill</title>
    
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
        }
        
        .form-container {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            max-width: 450px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .input-field {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            font-size: 1rem;
        }
        
        .input-field:focus {
            outline: none;
            border-color: #6a5d51;
        }
        
        .btn-primary {
            background-color: #6a5d51;
            color: white;
            font-weight: 500;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            width: 100%;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .btn-primary:hover {
            background-color: #5a4d41;
        }
        
        .alert-success {
            background-color: #d1fae5;
            border: 1px solid #10b981;
            color: #065f46;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .alert-error {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="min-h-screen pt-32 pb-16 px-4 flex items-center justify-center">
        <div class="form-container w-full">
            <h1 class="text-3xl font-bold text-center text-[#341f0e] mb-2">Forgot Password</h1>
            
            <?php if (!$showOtpForm && !$showResetForm): ?>
                <p class="text-center text-gray-600 mb-6">Enter your email to receive an OTP code</p>
                
                <!-- Email Form -->
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="space-y-6">
                    <!-- Email -->
                    <div>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="<?php echo $email; ?>"
                            class="input-field"
                            placeholder="Email address"
                            required
                        >
                        <?php if (isset($errors["email"])): ?>
                            <p class="alert-error"><?php echo $errors["email"]; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        name="verify_email"
                        class="btn-primary"
                    >
                        Send OTP
                    </button>
                    
                    <!-- Back to Login Link -->
                    <div class="text-center mt-4">
                        <p class="text-gray-600">
                            Remember your password? 
                            <a href="login.php" class="text-[#6a5d51] font-medium">Back to Login</a>
                        </p>
                    </div>
                </form>
            <?php endif; ?>
            
            <!-- OTP Verification Form -->
            <?php if ($showOtpForm): ?>
                <p class="text-center text-gray-600 mb-6">Enter the OTP sent to your email</p>
                
                <?php if (!empty($successMessage)): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                        <p><?php echo $successMessage; ?></p>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="space-y-6">
                    <div>
                        <input 
                            type="text" 
                            id="otp" 
                            name="otp" 
                            class="input-field text-center text-xl tracking-widest"
                            placeholder="123456"
                            maxlength="6"
                            pattern="[0-9]{6}"
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            required
                        >
                        <?php if (isset($errors["otp"])): ?>
                            <p class="alert-error"><?php echo $errors["otp"]; ?></p>
                        <?php endif; ?>
                        <p class="text-sm text-gray-500 mt-2 text-center">
                            Didn't receive the code? 
                            <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="text-[#6a5d51] font-medium">Resend OTP</a>
                        </p>
                    </div>
                    
                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        name="verify_otp"
                        class="btn-primary"
                    >
                        Verify OTP
                    </button>
                </form>
            <?php endif; ?>
            
            <!-- Reset Password Form -->
            <?php if ($showResetForm): ?>
                <p class="text-center text-gray-600 mb-6">Create a new password for your account</p>
                
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="space-y-6">
                    <!-- New Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                class="input-field pr-10"
                                placeholder="••••••••"
                                required
                            >
                            <button 
                                type="button" 
                                class="password-toggle"
                                onclick="togglePasswordVisibility('password')"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        <div class="mt-2 text-sm text-gray-600">
                            <p>Password must:</p>
                            <p>- Be at least 8 characters long</p>
                            <p>- Contain at least 1 special character</p>
                        </div>
                        <?php if (isset($errors["password"])): ?>
                            <p class="alert-error"><?php echo $errors["password"]; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Confirm Password -->
                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="confirm_password" 
                                name="confirm_password" 
                                class="input-field pr-10"
                                placeholder="••••••••"
                                required
                            >
                            <button 
                                type="button" 
                                class="password-toggle"
                                onclick="togglePasswordVisibility('confirm_password')"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        <?php if (isset($errors["confirm_password"])): ?>
                            <p class="alert-error"><?php echo $errors["confirm_password"]; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        name="reset_password"
                        class="btn-primary"
                    >
                        Reset Password
                    </button>
                </form>
            <?php endif; ?>
            
            <!-- Success Message (if any) -->
            <?php if (!empty($successMessage) && !$showOtpForm && !$showResetForm): ?>
                <div class="alert-success">
                    <p><?php echo $successMessage; ?></p>
                    <div class="mt-4 text-center">
                        <a href="login.php" class="btn-primary inline-block py-2 px-4 rounded-lg text-white font-medium">
                            Go to Login
                        </a>
                    </div>
                </div>
            <?php endif; ?>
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
    </script>
</body>
</html>