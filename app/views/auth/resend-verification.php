<?php
// Include database connection
require_once __DIR__ . '/../../config/db_connect.php';

// Include Email Service
require_once __DIR__ . '/../../services/EmailService.php';

// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize variables
$errors = [];
$successMessage = "";
$email = "";

// Form submission handling for resending verification
if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
    
    // If no validation errors, check if email exists and account is not verified
    if (empty($errors)) {
        try {
            // Check if user exists and is not verified
            $stmt = $conn->prepare("SELECT id, first_name, last_name, is_verified FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($user['is_verified'] == 1) {
                    $errors["email"] = "This account is already verified. Please login.";
                } else {
                    // Generate a new verification token (6-digit OTP)
                    $verificationToken = sprintf("%06d", mt_rand(100000, 999999));
                    
                    // Set token expiry (24 hours from now)
                    $expiry = date('Y-m-d H:i:s', strtotime('+24 hours'));
                    
                    // Update verification token in database
                    $updateStmt = $conn->prepare("UPDATE users SET verification_token = :token, verification_token_expiry = :expiry WHERE email = :email");
                    $updateStmt->bindParam(':token', $verificationToken);
                    $updateStmt->bindParam(':expiry', $expiry);
                    $updateStmt->bindParam(':email', $email);
                    $updateStmt->execute();
                    
                    // Send verification email
                    $emailService = new App\Services\EmailService();
                    $userData = [
                        'email' => $email,
                        'first_name' => $user['first_name'],
                        'last_name' => $user['last_name']
                    ];
                    
                    $emailSent = $emailService->sendVerificationEmail($userData, $verificationToken);
                    
                    if ($emailSent) {
                        $successMessage = "A new verification code has been sent to your email address.";
                    } else {
                        // For testing purposes, show the verification token
                        $successMessage = "Email sending failed. For testing purposes, your verification code is: " . $verificationToken;
                    }
                }
            } else {
                $errors["email"] = "No account found with that email address.";
            }
        } catch(PDOException $e) {
            $errors["email"] = "Oops! Something went wrong. Please try again later.";
            error_log("Database error in resend verification: " . $e->getMessage());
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
    <title>Resend Verification - Console and Chill</title>
    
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
            <h1 class="text-3xl font-bold text-center text-[#341f0e] mb-2">Resend Verification Code</h1>
            <p class="text-center text-gray-600 mb-6">Enter your email to receive a new verification code</p>
            
            <!-- Success Message (if any) -->
            <?php if (!empty($successMessage)): ?>
                <div class="alert-success mb-6">
                    <p><?php echo $successMessage; ?></p>
                    <div class="mt-4 text-center">
                        <a href="verify-account.php" class="btn-primary inline-block py-2 px-4 rounded-lg text-white font-medium">
                            Verify Account
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Resend Form -->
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
                    
                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="btn-primary"
                    >
                        Resend Verification Code
                    </button>
                    
                    <!-- Back Links -->
                    <div class="text-center mt-4 space-y-2">
                        <p class="text-gray-600">
                            <a href="verify-account.php" class="text-[#6a5d51] font-medium">Back to Verification</a>
                        </p>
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
