<?php
// Include database connection
require_once __DIR__ . '/../../config/db_connect.php';

// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize variables
$errors = [];
$successMessage = "";
$email = "";
$verificationComplete = false;

// Form submission handling for OTP verification
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["verify_otp"])) {
    $email = $_POST["email"] ?? '';
    $otp = $_POST["otp"] ?? '';
    
    // Validate email
    if (empty($email)) {
        $errors["email"] = "Email is required";
    } else {
        $email = trim(stripslashes(htmlspecialchars($email)));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email format";
        }
    }
    
    // Validate OTP
    if (empty($otp)) {
        $errors["otp"] = "Verification code is required";
    }
    
    // If no validation errors, verify OTP
    if (empty($errors)) {
        try {
            // Get current date and time
            $now = date('Y-m-d H:i:s');
            
            // Verify OTP
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email AND verification_token = :otp AND verification_token_expiry > :now");
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':otp', $otp);
            $stmt->bindParam(':now', $now);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                // OTP is valid, mark account as verified
                $updateStmt = $conn->prepare("UPDATE users SET is_verified = 1, verification_token = NULL, verification_token_expiry = NULL WHERE email = :email");
                $updateStmt->bindParam(':email', $email);
                
                if ($updateStmt->execute()) {
                    $verificationComplete = true;
                    $successMessage = "Your account has been verified successfully! You can now login.";
                } else {
                    $errors["otp"] = "Failed to verify account. Please try again.";
                }
            } else {
                $errors["otp"] = "Invalid or expired verification code. Please try again.";
            }
        } catch(PDOException $e) {
            $errors["otp"] = "Oops! Something went wrong. Please try again later.";
            error_log("Database error in account verification: " . $e->getMessage());
        }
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
    <title>Verify Account - Console and Chill</title>
    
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
    </style>
</head>
<body>
    <div class="min-h-screen pt-32 pb-16 px-4 flex items-center justify-center">
        <div class="form-container w-full">
            <h1 class="text-3xl font-bold text-center text-[#341f0e] mb-2">Verify Your Account</h1>
            
            <?php if ($verificationComplete): ?>
                <!-- Verification Success Message -->
                <div class="text-center space-y-6">
                    <div class="mx-auto w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <p class="text-gray-600"><?php echo $successMessage; ?></p>
                    <div class="mt-6">
                        <a href="login.php" class="btn-primary inline-block text-center py-3 px-4 rounded-xl text-white font-medium">
                            Go to Login
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <p class="text-center text-gray-600 mb-6">Enter the verification code sent to your email</p>
                
                <!-- Verification Form -->
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="space-y-6">
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="<?php echo $email; ?>"
                            class="input-field"
                            placeholder="Enter your email address"
                            required
                        >
                        <?php if (isset($errors["email"])): ?>
                            <p class="alert-error"><?php echo $errors["email"]; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Verification Code -->
                    <div>
                        <label for="otp" class="block text-sm font-medium text-gray-700 mb-1">Verification Code</label>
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
                    </div>
                    
                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        name="verify_otp"
                        class="btn-primary"
                    >
                        Verify Account
                    </button>
                    
                    <!-- Resend Link -->
                    <p class="text-sm text-gray-500 text-center">
                        Didn't receive the code? 
                        <a href="resend-verification.php" class="text-[#6a5d51] font-medium">Resend verification code</a>
                    </p>
                    
                    <!-- Back to Login Link -->
                    <div class="text-center mt-4">
                        <p class="text-gray-600">
                            <a href="login.php" class="text-[#6a5d51] font-medium">Back to Login</a>
                        </p>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Include the footer -->
    <?php include __DIR__ . '/../../views/includes/footer.php'; ?>
</body>
</html>
