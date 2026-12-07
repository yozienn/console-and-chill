<?php
// Include database connection
require_once __DIR__ . '/../config/db_connect.php';

// Include review system functions
require_once __DIR__ . '/../helpers/review-system.php';

class ReviewController {
    private $conn;
    
    public function __construct($conn = null) {
        if ($conn === null) {
            global $conn;
        }
        $this->conn = $conn;
    }
    
    public function addReview($bookingId, $userId, $roomId, $rating, $comment) {
        // Validate input
        if (empty($bookingId) || empty($userId) || empty($roomId) || empty($rating) || empty($comment)) {
            return [
                'success' => false,
                'message' => 'All fields are required'
            ];
        }
        
        // Check if user has already reviewed this booking
        if (hasUserReviewedBooking($this->conn, $bookingId, $userId)) {
            return [
                'success' => false,
                'message' => 'You have already reviewed this booking'
            ];
        }
        
        // Add the review
        $result = addReview($this->conn, $bookingId, $userId, $roomId, $rating, $comment);
        
        if ($result) {
            return [
                'success' => true,
                'message' => 'Review submitted successfully'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to submit review. Please try again.'
            ];
        }
    }
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    
    // Check if user is logged in
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'You must be logged in to submit a review']);
        exit;
    }
    
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_review') {
        $reviewController = new ReviewController($conn);
        
        $bookingId = $_POST['booking_id'] ?? '';
        $userId = $_POST['user_id'] ?? '';
        $roomId = $_POST['room_id'] ?? '';
        $rating = $_POST['rating'] ?? '';
        $comment = $_POST['comment'] ?? '';
        $redirectUrl = $_POST['redirect_url'] ?? '';
        
        $result = $reviewController->addReview($bookingId, $userId, $roomId, $rating, $comment);
        
        if ($redirectUrl) {
            // Add success/error message to session for display after redirect
            $_SESSION['review_message'] = $result['message'];
            $_SESSION['review_success'] = $result['success'];
            
            // Redirect back to the page
            header("Location: $redirectUrl");
            exit;
        } else {
            // Return JSON response for AJAX requests
            header('Content-Type: application/json');
            echo json_encode($result);
            exit;
        }
    }
}
?>