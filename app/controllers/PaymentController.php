<?php
// Include database connection
require_once __DIR__ . '/../config/db_connect.php';

// Include required models
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../models/Booking.php';

class PaymentController {
    private $conn;
    private $paymentModel;
    private $bookingModel;
    private $baseUrl;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
        $this->paymentModel = new Payment($this->conn);
        $this->bookingModel = new Booking($this->conn);
        $this->baseUrl = '/CAC';
    }
    
    /**
     * Process a payment
     */
    public function processPayment() {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Check if user is logged in
        if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
            $_SESSION['payment_error'] = "You must be logged in to process a payment.";
            header("Location: " . $this->baseUrl . "/app/views/auth/login.php");
            exit;
        }
        
        // Get form data
        $booking_id = $_POST['booking_id'] ?? null;
        $amount = $_POST['amount'] ?? 0;
        $payment_method = $_POST['payment_method'] ?? '';
        $payment_notes = $_POST['payment_notes'] ?? '';
        
        // Validate required fields
        if (!$booking_id || !$amount || !$payment_method) {
            $_SESSION['payment_error'] = "All required fields must be filled out.";
            header("Location: " . $this->baseUrl . "/app/views/booking/payment.php?id=" . $booking_id);
            exit;
        }
        
        // Get booking details
        $booking = $this->bookingModel->getBooking($booking_id);
        
        // Check if booking exists and belongs to the user
        if (!$booking || $booking['user_id'] != $_SESSION['id']) {
            $_SESSION['payment_error'] = "Invalid booking or you don't have permission to process this payment.";
            header("Location: " . $this->baseUrl . "/app/views/user/bookings.php");
            exit;
        }
        
        // Process payment based on payment method
        $payment_status = 'pending';
        $transaction_id = null;
        $payment_proof = null;

        switch ($payment_method) {
            case 'gcash':
            case 'bank_transfer':
                // Check if payment proof was uploaded
                if (!isset($_FILES['payment_proof']) || $_FILES['payment_proof']['error'] != 0 || empty($_FILES['payment_proof']['tmp_name'])) {
                    $_SESSION['payment_error'] = "Payment proof is required for " . ucfirst(str_replace('_', ' ', $payment_method)) . " payments.";
                    header("Location: " . $this->baseUrl . "/app/views/booking/payment.php?id=" . $booking_id);
                    exit;
                }
            
                // Handle file upload for payment proof
                $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
                $max_size = 5 * 1024 * 1024; // 5MB
                
                $file = $_FILES['payment_proof'];
                
                // Validate file type
                if (!in_array($file['type'], $allowed_types)) {
                    $_SESSION['payment_error'] = "Invalid file type. Please upload a JPG, PNG, or PDF file.";
                    header("Location: " . $this->baseUrl . "/app/views/booking/payment.php?id=" . $booking_id);
                    exit;
                }
                
                // Validate file size
                if ($file['size'] > $max_size) {
                    $_SESSION['payment_error'] = "File size exceeds 5MB. Please upload a smaller file.";
                    header("Location: " . $this->baseUrl . "/app/views/booking/payment.php?id=" . $booking_id);
                    exit;
                }
                
                // Generate unique filename
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'payment_' . $booking_id . '_' . time() . '.' . $ext;
                $upload_dir = __DIR__ . '/../../public/uploads/payments/';
                
                // Create directory if it doesn't exist
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                // Move uploaded file
                if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
                    $payment_proof = '/public/uploads/payments/' . $filename;
                } else {
                    $_SESSION['payment_error'] = "Failed to upload payment proof. Please try again.";
                    header("Location: " . $this->baseUrl . "/app/views/booking/payment.php?id=" . $booking_id);
                    exit;
                }
                break;
            
            case 'credit_card':
                // In a real application, this would integrate with a payment gateway
                // For this example, we'll simulate a successful credit card payment
                $payment_status = 'completed';
                $transaction_id = 'CC' . time() . rand(1000, 9999);
                break;
            
            case 'paypal':
                // In a real application, this would integrate with PayPal API
                // For this example, we'll simulate a successful PayPal payment
                $payment_status = 'completed';
                $transaction_id = 'PP' . time() . rand(1000, 9999);
                break;
            
            default:
                $_SESSION['payment_error'] = "Invalid payment method.";
                header("Location: " . $this->baseUrl . "/app/views/booking/payment.php?id=" . $booking_id);
                exit;
        }
        
        // Create payment data
        $this->paymentModel->booking_id = $booking_id;
        $this->paymentModel->payment_method = $payment_method;
        $this->paymentModel->amount = $amount;
        $this->paymentModel->transaction_id = $transaction_id;
        $this->paymentModel->payment_status = $payment_status;
        $this->paymentModel->payment_proof = $payment_proof;
        $this->paymentModel->payment_date = date('Y-m-d H:i:s');
        $this->paymentModel->notes = $payment_notes;
        
        // Create the payment record
        $result = $this->paymentModel->create();
        
        if ($result) {
            // Update booking payment status
            $this->bookingModel->updatePaymentStatus($booking_id, $payment_status);
            
            // Set success message
            $_SESSION['booking_success'] = "Your payment has been processed successfully!";
            
            if ($payment_status == 'pending') {
                $_SESSION['booking_success'] .= " We will review your payment proof and confirm your booking shortly.";
            } else {
                $_SESSION['booking_success'] .= " Your booking is now confirmed.";
            }
            
            // Redirect to booking confirmation page
            header("Location: " . $this->baseUrl . "/app/views/booking/confirmation.php?id=" . $booking_id);
            exit;
        } else {
            // Set error message
            $_SESSION['payment_error'] = "There was an error processing your payment. Please try again.";
            
            // Redirect back to payment page
            header("Location: " . $this->baseUrl . "/app/views/booking/payment.php?id=" . $booking_id);
            exit;
        }
    }
    
    /**
     * Get payment details by booking ID
     */
    public function getPaymentByBookingId($booking_id) {
        return $this->paymentModel->getPaymentByBookingId($booking_id);
    }
    
    /**
     * Process payment action
     */
    public function processAction() {
        // Check if action is set
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'process_payment':
                    $this->processPayment();
                    break;
                default:
                    // Invalid action
                    header("Location: " . $this->baseUrl . "/app/views/user/bookings.php");
                    exit;
            }
        } else {
            // No action specified
            header("Location: " . $this->baseUrl . "/app/views/user/bookings.php");
            exit;
        }
    }
}

// Process form submission if this file is accessed directly
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $paymentController = new PaymentController();
    $paymentController->processAction();
}
