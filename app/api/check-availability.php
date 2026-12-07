<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize autoloader
require_once dirname(__DIR__) . '/core/Autoloader.php';
Autoloader::register();

// Include database connection
require_once dirname(__DIR__) . '/config/database.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the data from the request
    $roomId = isset($_POST['room_id']) ? (int)$_POST['room_id'] : 0;
    $checkIn = isset($_POST['check_in']) ? $_POST['check_in'] : '';
    $checkOut = isset($_POST['check_out']) ? $_POST['check_out'] : '';
    
    // Validate required fields
    if (!$roomId || empty($checkIn) || empty($checkOut)) {
        echo json_encode([
            'success' => false,
            'message' => 'Room ID, check-in and check-out dates are required'
        ]);
        exit;
    }
    
    try {
        // Check if room exists
        $roomQuery = "SELECT * FROM rooms WHERE id = ?";
        $stmt = $conn->prepare($roomQuery);
        $stmt->bind_param('i', $roomId);
        $stmt->execute();
        $roomResult = $stmt->get_result();
        
        if ($roomResult->num_rows === 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Room not found'
            ]);
            exit;
        }
        
        // Check for overlapping bookings
        $query = "
            SELECT COUNT(*) as booking_count
            FROM bookings 
            WHERE room_id = ? 
            AND status != 'cancelled'
            AND (
                (check_in <= ? AND check_out > ?) OR
                (check_in < ? AND check_out >= ?) OR
                (check_in >= ? AND check_out <= ?)
            )";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('issssss', $roomId, $checkOut, $checkIn, $checkOut, $checkIn, $checkIn, $checkOut);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        $isAvailable = ($row['booking_count'] == 0);
        
        // Return the response
        echo json_encode([
            'success' => true,
            'available' => $isAvailable,
            'message' => $isAvailable 
                ? 'Room is available for the selected dates!' 
                : 'Room is already booked for the selected dates.'
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error checking availability: ' . $e->getMessage()
        ]);
    }
    
} else {
    // Not a POST request
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>