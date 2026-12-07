<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../services/EmailService.php';

class PasswordController {
    private $conn;
    private $baseUrl;
    private $emailService;
    
    public function __construct() {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Define database credentials directly
        $dbHost = getenv('DB_HOST') ?: '127.0.0.1';
        $dbName = getenv('DB_NAME') ?: 'consoleandchill';
        $dbUser = getenv('DB_USER') ?: 'root';
        $dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
        $this->baseUrl = '/CAC';
        
        // Initialize email service
        $this->emailService = new App\Services\EmailService();
        
        // Try to get connection from global scope first
        global $conn;
        if (isset($conn) && $conn instanceof PDO) {
            $this->conn = $conn;
        } else {
            // Create a new connection if global connection is not available
            try {
                $this->conn = new PDO(
                    "mysql:host={$dbHost};dbname={$dbName}", 
                    $dbUser, 
                    $dbPass,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }
        }
    }
    
    /**
     * Process forgot password form submission
     */
    public function processForgotPassword() {
        // Get email from form
        $email = $_POST['email'] ?? '';
        
        if (empty($email)) {
            $_SESSION['error'] = "Please enter your email address.";
            header("Location: " . $this->baseUrl . "/app/views/auth/forgot-password.php");
            exit;
        }
        
        // Create user model
        $userModel = new User($this->conn);
        
        // Check if user exists
        $user = $userModel->findByEmail($email);
        
        if (!$user) {
            // Don't reveal that the email doesn't exist for security reasons
            $_SESSION['success'] = "If your email is registered, you will receive password reset instructions shortly.";
            header("Location: " . $this->baseUrl . "/app/views/auth/forgot-password.php");
            exit;
        }
        
        // Generate password reset token
        $tokenData = $userModel->createPasswordResetToken($email);
        
        if ($tokenData) {
            // Token created successfully, email is sent from within createPasswordResetToken method
            $_SESSION['success'] = "Password reset instructions have been sent to your email.";
        } else {
            $_SESSION['error'] = "There was an error processing your request. Please try again later.";
        }
        
        header("Location: " . $this->baseUrl . "/app/views/auth/forgot-password.php");
        exit;
    }
    
    /**
     * Process reset password form submission
     */
    public function processResetPassword() {
        // Get form data
        $token = $_POST['token'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validate input
        if (empty($token) || empty($email) || empty($password) || empty($confirmPassword)) {
            $_SESSION['error'] = "All fields are required.";
            header("Location: " . $this->baseUrl . "/app/views/auth/reset-password.php?token=" . urlencode($token) . "&email=" . urlencode($email));
            exit;
        }
        
        if ($password !== $confirmPassword) {
            $_SESSION['error'] = "Passwords do not match.";
            header("Location: " . $this->baseUrl . "/app/views/auth/reset-password.php?token=" . urlencode($token) . "&email=" . urlencode($email));
            exit;
        }
        
        // Validate password strength
        if (strlen($password) < 8) {
            $_SESSION['error'] = "Password must be at least 8 characters long.";
            header("Location: " . $this->baseUrl . "/app/views/auth/reset-password.php?token=" . urlencode($token) . "&email=" . urlencode($email));
            exit;
        }
        
        // Create user model
        $userModel = new User($this->conn);
        
        // Verify token
        if (!$userModel->verifyPasswordResetToken($email, $token)) {
            $_SESSION['error'] = "Invalid or expired token. Please request a new password reset link.";
            header("Location: " . $this->baseUrl . "/app/views/auth/forgot-password.php");
            exit;
        }
        
        // Reset password
        if ($userModel->resetPassword($email, $token, $password)) {
            $_SESSION['success'] = "Your password has been reset successfully. You can now log in with your new password.";
            header("Location: " . $this->baseUrl . "/app/views/auth/login.php");
            exit;
        } else {
            $_SESSION['error'] = "There was an error resetting your password. Please try again.";
            header("Location: " . $this->baseUrl . "/app/views/auth/reset-password.php?token=" . urlencode($token) . "&email=" . urlencode($email));
            exit;
        }
    }
    
    /**
     * Verify token validity
     */
    public function verifyToken($token, $email) {
        // Create user model
        $userModel = new User($this->conn);
        
        // Verify token
        return $userModel->verifyPasswordResetToken($email, $token);
    }
}

// Process form submission if this file is accessed directly
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $passwordController = new PasswordController();
    
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'forgot_password') {
            $passwordController->processForgotPassword();
        } elseif ($_POST['action'] == 'reset_password') {
            $passwordController->processResetPassword();
        }
    }
}
?>