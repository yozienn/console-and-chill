<?php
// Include database connection
require_once __DIR__ . '/../../config/db_connect.php';

// Start the session
session_start();

// Initialize variables
$token = "";
$errors = [];
$successMessage = "";
$validToken = false;
$userEmail = "";

// Check if token is provided in URL
if (isset($_GET["token"]) && !empty($_GET["token"])) {
    $token = $_GET["token"];
    
    // Verify token
    try {
        // Get current date and time
        $now = date('Y-m-d H:i:s');
        
        // Prepare a select statement
        $stmt = $conn->prepare("SELECT id, email FROM users WHERE reset_token = :token AND reset_token_expiry > :now");
        
        // Bind parameters
        $stmt->bindParam(":token", $token);
        $stmt->bindParam(":now", $now);
        
        // Execute the prepared statement
        $stmt->execute();
        
        // Check if token is valid and not expired
        if ($stmt->rowCount() == 1) {
            $validToken = true;
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $userEmail = $user["email"];
        } else {
            $errors["token"] = "Invalid or expired reset link. Please request a new one.";
        }
    } catch(PDOException $e) {
        $errors["token"] = "Oops! Something went wrong. Please try again later.";
        error_log("Database error in reset password: " . $e->getMessage());
    }
} else {
    $errors["token"] = "Reset token is missing. Please use the link provided in your email.";
}

// Form submission handling for password reset
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["reset_password"]) && $validToken) {
    // Validate password - Updated to require 8 characters and 1 special character
    if (empty($_POST["password"])) {
        $errors["password"] = "Password is required";
    } else {
        $password = $_POST["password"];
        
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
    if (empty($_POST["confirm_password"])) {
        $errors["confirm_password"] = "Please confirm your password";
    } else {
        $confirm_password = $_POST["confirm_password"];
        if ($password != $confirm_password) {
            $errors["confirm_password"] = "Passwords do not match";
        }
    }
    
    // If no validation errors, update password in database
    if (empty($errors)) {
        try {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Prepare an update statement
            $stmt = $conn->prepare("UPDATE users SET password = :password, reset_token = NULL, reset_token_expiry = NULL WHERE reset_token = :token");
            
            // Bind parameters
            $stmt->bindParam(":password", $hashed_password);
            $stmt->bindParam(":token", $token);
            
            // Execute the prepared statement
            if ($stmt->execute()) {
                // Password updated successfully
                $successMessage = "Your password has been reset successfully. You can now login with your new password.";
                
                // Clear token from URL to prevent reuse
                $token = "";
                $validToken = false;
            } else {
                $errors["password"] = "Failed to update password. Please try again.";
            }
        } catch(PDOException $e) {
            $errors["password"] = "Oops! Something went wrong. Please try again later.";
            error_log("Database error in reset password: " . $e->getMessage());
        }
    }
}

// Helper function to sanitize input data
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Console and Chill</title>
    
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
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include 'Components/header.php'; ?>
    
    <div class="min-h-screen pt-32 pb-16 px-4 flex items-center justify-center">
        <div class="form-container w-full max-w-md rounded-2xl shadow-xl p-8 md:p-10">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-primary mb-2">Reset Password</h1>
                <?php if ($validToken): ?>
                    <p class="text-gray-600">Create a new password for your account</p>
                <?php else: ?>
                    <p class="text-gray-600">Reset your password</p>
                <?php endif; ?>
            </div>
            
            <!-- Success Message (if any) -->
            <?php if (!empty($successMessage)): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <p><?php echo $successMessage; ?></p>
                    <div class="mt-4 text-center">
                        <a href="login.php" class="btn-primary inline-block py-2 px-4 rounded-xl text-white font-medium">
                            Go to Login
                        </a>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Error Message (if token is invalid) -->
            <?php if (isset($errors["token"])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <p><?php echo $errors["token"]; ?></p>
                    <div class="mt-4 text-center">
                        <a href="forgot-password.php" class="btn-primary inline-block py-2 px-4 rounded-xl text-white font-medium">
                            Request New Link
                        </a>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Reset Password Form -->
            <?php if ($validToken && empty($successMessage)): ?>
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?token=" . $token); ?>" class="space-y-6">
                    <!-- User Email (readonly) -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input 
                            type="email" 
                            id="email" 
                            value="<?php echo $userEmail; ?>"
                            class="input-field w-full px-4 py-3 rounded-xl focus:outline-none bg-gray-100"
                            readonly
                        >
                    </div>
                    
                    <!-- New Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                placeholder="••••••••"
                                required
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
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="confirm_password" 
                                name="confirm_password" 
                                class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                placeholder="••••••••"
                                required
                            >
                            <button 
                                type="button" 
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 focus:outline-none"
                                onclick="togglePasswordVisibility('confirm_password')"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        <?php if (isset($errors["confirm_password"])): ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo $errors["confirm_password"]; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        name="reset_password"
                        class="btn-primary w-full py-3 px-4 rounded-xl text-white font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-secondary"
                    >
                        Reset Password
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
 
    <!-- Include the footer -->
    <?php include './Components/Footer.php'; ?>
    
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12   stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            }
        }
        
        // Password validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            if (form) {
                const inputs = form.querySelectorAll('input');
                
                // Password validation
                const passwordInput = document.getElementById('password');
                const passwordFeedback = document.getElementById('passwordRequirements');
                
                if (passwordInput) {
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
                
                // Check password match
                const confirmPasswordInput = document.getElementById('confirm_password');
                if (confirmPasswordInput && passwordInput) {
                    confirmPasswordInput.addEventListener('input', function() {
                        if (this.value === passwordInput.value) {
                            this.classList.remove('border-red-500');
                            this.classList.add('border-green-500');
                        } else {
                            this.classList.remove('border-green-500');
                            this.classList.add('border-red-500');
                        }
                    });
                }
                
                inputs.forEach(input => {
                    // Add focus styles
                    input.addEventListener('focus', function() {
                        this.classList.add('border-secondary');
                    });
                    
                    input.addEventListener('blur', function() {
                        this.classList.remove('border-secondary');
                        
                        // Simple validation on blur
                        if (this.value.trim() === '' && this.hasAttribute('required')) {
                            this.classList.add('border-red-500');
                        } else {
                            this.classList.remove('border-red-500');
                        }
                    });
                });
            }
        });
    </script>
</body>
</html> 