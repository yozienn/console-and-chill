<?php
// This file contains functions for the review system

// Function to check if a booking is eligible for review
function isBookingEligibleForReview($booking) {
    // Check if booking is completed and checkout date has passed
    $today = date('Y-m-d');
    $checkoutDate = isset($booking['check_out']) ? $booking['check_out'] : (isset($booking['end_date']) ? $booking['end_date'] : null);
    
    return ($booking['status'] == 'completed' && $checkoutDate && $checkoutDate <= $today);
}

// Function to check if user has already reviewed this booking
function hasUserReviewedBooking($conn, $bookingId, $userId) {
    $sql = "SELECT id FROM reviews WHERE booking_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $bookingId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->num_rows > 0;
}

// Function to add a review
function addReview($conn, $bookingId, $userId, $roomId, $rating, $comment) {
    $sql = "INSERT INTO reviews (booking_id, user_id, room_id, rating, comment, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiiis", $bookingId, $userId, $roomId, $rating, $comment);
    
    return $stmt->execute();
}

// Function to get reviews for a room
function getRoomReviews($conn, $roomId) {
    $sql = "SELECT r.*, u.first_name, u.last_name 
            FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.room_id = ? 
            ORDER BY r.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $roomId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reviews = [];
    while ($row = $result->fetch_assoc()) {
        $reviews[] = $row;
    }
    
    return $reviews;
}

// Function to get average rating for a room
function getRoomAverageRating($conn, $roomId) {
    $sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as review_count 
            FROM reviews 
            WHERE room_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $roomId);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    return [
        'avg_rating' => round($data['avg_rating'], 1),
        'review_count' => $data['review_count']
    ];
}
?>