<?php
require_once __DIR__ . '/../services/EmailService.php';

class ContactController {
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
     * Process contact form submission
     */
    public function processContactForm() {
        // Get form data
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $subject = $_POST['subject'] ?? '';
        $message = $_POST['message'] ?? '';
        
        // Validate input
        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
            $_SESSION['contact_error'] = "All fields are required.";
            header("Location: " . $this->baseUrl . "/app/views/contact.php");
            exit;
        }
        
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['contact_error'] = "Please enter a valid email address.";
            header("Location: " . $this->baseUrl . "/app/views/contact.php");
            exit;
        }
        
        // Save contact form submission to database
        $sql = "INSERT INTO contact_submissions (name, email, subject, message, created_at) 
                VALUES (?, ?, ?, ?, NOW())";
        
        $stmt = $this->conn->prepare($sql);
        $result = $stmt->execute([$name, $email, $subject, $message]);
        
        if ($result) {
            // Send email notification
            $formData = [
                'name' => $name,
                'email' => $email,
                'subject' => $subject,
                'message' => $message
            ];
            
            $emailSent = $this->emailService->sendContactFormEmail($formData);
            
            if ($emailSent) {
                $_SESSION['contact_success'] = "Thank you for your message. We'll get back to you soon!";
            } else {
                // Still show success even if email fails, since the submission was saved to the database
                $_SESSION['contact_success'] = "Thank you for your message. We'll get back to you soon!";
                // Log the email error
                error_log("Failed to send contact form email notification for submission from: $email");
            }
        } else {
            $_SESSION['contact_error'] = "There was an error submitting your message. Please try again later.";
        }
        
        header("Location: " . $this->baseUrl . "/app/views/contact.php");
        exit;
    }
}

// Process form submission if this file is accessed directly
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'contact_form') {
    $contactController = new ContactController();
    $contactController->processContactForm();
}
?>