<?php

class BookingController {
    private $conn;
    private $baseUrl;
    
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
     * Get all bookings
     */
    public function getAllBookings() {
        $sql = "SELECT * FROM bookings";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get booking by ID
     */
    public function getBooking($booking_id) {
        $sql = "SELECT b.*, u.first_name, u.last_name, u.email, u.phone 
                FROM bookings b
                JOIN users u ON b.user_id = u.id
                WHERE b.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$booking_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Create a new booking
     */
    public function createBooking($room_id, $user_id, $check_in, $check_out, $adults, $children, $infants, $pets, $total_price, $payment_method) {
        // Start transaction
        $this->conn->beginTransaction();
        
        try {
            // Insert booking record
            $sql = "INSERT INTO bookings (room_id, user_id, check_in, check_out, adults, children, infants, pets, total_price, payment_method, status, payment_status, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'pending', NOW())";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $room_id, $user_id, $check_in, $check_out, 
                $adults, $children, $infants, $pets, $total_price, $payment_method
            ]);
            
            $booking_id = $this->conn->lastInsertId();
            
            // Generate booking reference
            $booking_reference = 'CC' . date('Ymd') . str_pad($booking_id, 4, '0', STR_PAD_LEFT);
            
            // Update booking with reference
            $sql = "UPDATE bookings SET booking_reference = ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$booking_reference, $booking_id]);
            
            // Commit transaction
            $this->conn->commit();
            
            // Redirect to payment page
            header("Location: " . $this->baseUrl . "/app/views/booking/payment.php?id=" . $booking_id);
            exit;
            
        } catch (Exception $e) {
            // Rollback transaction on error
            $this->conn->rollBack();
            
            // Set error message
            $_SESSION['booking_error'] = "There was an error creating your booking: " . $e->getMessage();
            
            // Redirect back to booking form
            header("Location: " . $this->baseUrl . "/app/views/booking/create.php?room_id=" . $room_id);
            exit;
        }
    }

    /**
     * Update an existing booking
     */
    public function updateBooking($booking_id, $room_id, $user_id, $check_in, $check_out, $adults, $children, $pets, $total_price) {
        $sql = "UPDATE bookings SET room_id = ?, user_id = ?, check_in = ?, check_out = ?, adults = ?, children = ?, pets = ?, total_price = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $room_id, $user_id, $check_in, $check_out, 
            $adults, $children, $pets, $total_price, $booking_id
        ]);
    }

    /**
     * Delete a booking
     */
    public function deleteBooking($booking_id) {
        $sql = "DELETE FROM bookings WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$booking_id]);
    }

    /**
     * Update booking payment status
     */
    public function updatePaymentStatus($booking_id, $status) {
        $sql = "UPDATE bookings SET payment_status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        // If payment is completed, also update booking status to confirmed
        if ($status == 'completed') {
            $this->updateBookingStatus($booking_id, 'confirmed');
        }
        
        return $stmt->execute([$status, $booking_id]);
    }
    
    /**
     * Update booking status
     */
    public function updateBookingStatus($booking_id, $status) {
        $sql = "UPDATE bookings SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$status, $booking_id]);
    }

    /**
     * Cancel a booking
     */
    public function cancelBooking($booking_id, $cancellation_reason, $cancellation_comments = '') {
        // Get booking details first
        $booking = $this->getBooking($booking_id);
        
        if (!$booking) {
            $_SESSION['booking_error'] = "Booking not found.";
            header("Location: /CAC/app/views/user/profile.php#orders");
            exit;
        }
        
        // Check if user is authorized to cancel this booking
        if ($_SESSION['id'] != $booking['user_id'] && $_SESSION['role'] != 'admin') {
            $_SESSION['booking_error'] = "You are not authorized to cancel this booking.";
            header("Location: /CAC/app/views/user/profile.php#orders");
            exit;
        }
        
        // Validate cancellation reason
        if (empty($cancellation_reason)) {
            $_SESSION['booking_error'] = "Please select a reason for cancellation.";
            header("Location: " . $this->baseUrl . "/app/views/user/cancel-booking.php?id=" . $booking_id);
            exit;
        }
        
        // Calculate refund amount based on cancellation policy
        $refundAmount = $this->calculateRefundAmount($booking);
        
        // Calculate cancellation fee (total price minus refund amount)
        $cancellationFee = $booking['total_price'] - $refundAmount;
        
        // Update booking status to cancelled and set all cancellation-related fields
        $sql = "UPDATE bookings SET 
            status = 'cancelled', 
            cancellation_fee = ?, 
            cancelled_at = NOW(), 
            refund_amount = ?, 
            cancellation_reason = ?, 
            cancellation_comments = ? 
            WHERE id = ?";
            
        $stmt = $this->conn->prepare($sql);
        $result = $stmt->execute([
            $cancellationFee, 
            $refundAmount, 
            $cancellation_reason, 
            $cancellation_comments, 
            $booking_id
        ]);
        
        if ($result) {
            $_SESSION['success_message'] = "Your booking has been cancelled successfully. ";
        
            // Add refund information if applicable
            if ($refundAmount > 0) {
                $_SESSION['success_message'] .= "A refund of ₱" . number_format($refundAmount, 2) . " will be processed according to your payment method.";
            } else {
                $_SESSION['success_message'] .= "No refund is applicable based on our cancellation policy.";
            }
        } else {
            $_SESSION['booking_error'] = "There was an error cancelling your booking. Please try again.";
        }
    
        // Redirect back to profile page
        header("Location: /CAC/app/views/user/profile.php#orders");
        exit;
    }
    
    /**
     * Calculate refund amount based on cancellation policy
     */
    private function calculateRefundAmount($booking) {
        // Get current date and booking check-in date
        $currentDate = new DateTime();
        $checkInDate = new DateTime($booking['check_in']);
        
        // Calculate difference in hours
        $interval = $currentDate->diff($checkInDate);
        $hoursDifference = $interval->days * 24 + $interval->h;
        
        // Get total price
        $totalPrice = $booking['total_price'];
        
        // Apply cancellation policy
        if ($hoursDifference >= 48) {
            // More than 48 hours before check-in: full refund
            return $totalPrice;
        } elseif ($hoursDifference >= 24) {
            // Between 24-48 hours: refund everything except first night
            // Calculate price for one night
            $roomModel = new Room($this->conn);
            $room = $roomModel->getRoom($booking['room_id']);
            $oneNightPrice = $room['price'];
            
            // Add extra fees for one night
            $baseCapacity = $room['capacity'];
            $totalGuests = $booking['adults'] + $booking['children'];
            $extraGuests = max(0, $totalGuests - $baseCapacity);
            $extraGuestFee = $extraGuests * 250;
            $petFee = $booking['pets'] * 300;
            
            $firstNightTotal = $oneNightPrice + $extraGuestFee + $petFee;
            
            return max(0, $totalPrice - $firstNightTotal);
        } else {
            // Less than 24 hours: 50% refund
            return $totalPrice * 0.5;
        }
    }

    /**
     * Get booking with additional details
     */
    public function getBookingWithDetails($booking_id) {
        // Get basic booking information
        $booking = $this->getBooking($booking_id);
        
        if (!$booking) {
            return false;
        }
        
        // Include required models if not already included
        if (!class_exists('Room')) {
            require_once __DIR__ . '/../models/Room.php';
        }
        if (!class_exists('Branch')) {
            require_once __DIR__ . '/../models/Branch.php';
        }
        
        // Get room details
        $roomModel = new Room($this->conn);
        $room = $roomModel->getRoom($booking['room_id']);
        
        // Get branch details
        $branchModel = new Branch($this->conn);
        $branch = $branchModel->getBranch($room['branch_id']);
        
        // Calculate nights
        $checkIn = new DateTime($booking['check_in']);
        $checkOut = new DateTime($booking['check_out']);
        $nights = $checkIn->diff($checkOut)->days;
        
        // Calculate fees
        $roomTotal = $room['price'] * $nights;
        $baseCapacity = $room['capacity'];
        $totalGuests = $booking['adults'] + $booking['children'];
        $extraGuests = max(0, $totalGuests - $baseCapacity);
        $extraGuestFee = $extraGuests * 250;
        $petFee = $booking['pets'] * 300;
        $serviceFee = 200;
        $cleaningFee = 0; // Included in the price
        
        // Add additional details to booking array
        $booking['room_name'] = $room['name'];
        $booking['room_image'] = $room['image'];
        $booking['room_price'] = $room['price'];
        $booking['branch_name'] = $branch['name'];
        $booking['branch_address'] = $branch['address'];
        $booking['nights'] = $nights;
        $booking['room_total'] = $roomTotal;
        $booking['extra_guest_fee'] = $extraGuestFee;
        $booking['pet_fee'] = $petFee;
        $booking['service_fee'] = $serviceFee;
        $booking['cleaning_fee'] = $cleaningFee;
        
        // If payment_status doesn't exist, set a default
        if (!isset($booking['payment_status'])) {
            $booking['payment_status'] = 'pending';
        }
        
        return $booking;
    }
    
    /**
     * Process booking form submission
     */
    public function processBookingForm() {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Check if user is logged in
        if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
            $_SESSION['booking_error'] = "You must be logged in to book a room.";
            header("Location: " . $this->baseUrl . "/app/views/auth/login.php");
            exit;
        }
        
        // Get form data
        $room_id = $_POST['room_id'] ?? null;
        $check_in = $_POST['check_in'] ?? null;
        $check_out = $_POST['check_out'] ?? null;
        $adults = $_POST['adults'] ?? 1;
        $children = $_POST['children'] ?? 0;
        $infants = $_POST['infants'] ?? 0;
        $pets = $_POST['pets'] ?? 0;
        $total_price = $_POST['total_price'] ?? 0;
        $payment_method = $_POST['payment_method'] ?? '';
        
        // Validate required fields
        if (!$room_id || !$check_in || !$check_out || !$payment_method) {
            $_SESSION['booking_error'] = "All required fields must be filled out.";
            header("Location: " . $this->baseUrl . "/app/views/booking/create.php?room_id=" . $room_id);
            exit;
        }
        
        // Create booking
        $user_id = $_SESSION['id'];
        $this->createBooking($room_id, $user_id, $check_in, $check_out, $adults, $children, $infants, $pets, $total_price, $payment_method);
    }
    
    /**
     * Check room availability for selected dates
     */
    public function checkAvailability() {
        // Check if this is an AJAX request
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'check_availability') {
            // Set content type to JSON
            header('Content-Type: application/json');
            
            // Get parameters
            $roomId = isset($_POST['room_id']) ? (int)$_POST['room_id'] : 0;
            $checkIn = isset($_POST['check_in']) ? $_POST['check_in'] : '';
            $checkOut = isset($_POST['check_out']) ? $_POST['check_out'] : '';
            
            // Validate input
            if (!$roomId || !$checkIn || !$checkOut) {
                echo json_encode(['error' => 'Missing required parameters']);
                exit;
            }
            
            try {
                // Check for overlapping bookings using PDO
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
                
                $stmt = $this->conn->prepare($query);
                $stmt->execute([
                    $roomId, 
                    $checkOut, 
                    $checkIn, 
                    $checkOut, 
                    $checkIn, 
                    $checkIn, 
                    $checkOut
                ]);
                
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $isAvailable = ($row['booking_count'] == 0);
                
                // Return JSON response
                echo json_encode([
                    'available' => $isAvailable,
                    'message' => $isAvailable ? 'Room is available' : 'Room is already booked'
                ]);
                exit;
            } catch (Exception $e) {
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
                exit;
            }
        }
    }

    /**
     * Get booked dates for a room
     * This method returns all dates that are already booked for a specific room
     */
    public function getBookedDates() {
        // Check if this is an AJAX request
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_booked_dates') {
            // Set content type to JSON
            header('Content-Type: application/json');
            
            // Get room ID
            $roomId = isset($_POST['room_id']) ? (int)$_POST['room_id'] : 0;
            
            // Validate input
            if (!$roomId) {
                echo json_encode(['error' => 'Missing room ID']);
                exit;
            }
            
            try {
                // Query to get all booked dates for this room
                $query = "
                    SELECT 
                        check_in,
                        check_out
                    FROM 
                        bookings
                    WHERE 
                        room_id = ? 
                        AND status != 'cancelled'
                ";
                
                $stmt = $this->conn->prepare($query);
                $stmt->execute([$roomId]);
                
                $bookedDates = [];
                
                // Process each booking to get all dates in the range
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $checkIn = new DateTime($row['check_in']);
                    $checkOut = new DateTime($row['check_out']);
                    
                    // Add all dates in the range to the bookedDates array
                    $currentDate = clone $checkIn;
                    while ($currentDate < $checkOut) {
                        $bookedDates[] = $currentDate->format('Y-m-d');
                        $currentDate->modify('+1 day');
                    }
                }
                
                // Return JSON response
                echo json_encode([
                    'success' => true,
                    'bookedDates' => $bookedDates
                ]);
                exit;
            } catch (Exception $e) {
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
                exit;
            }
        }
    }
}

// Process form submission if this file is accessed directly
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $bookingController = new BookingController();
    
    if ($_POST['action'] == 'create_booking') {
        $bookingController->processBookingForm();
    } 
    elseif ($_POST['action'] == 'cancel_booking') {
        $booking_id = $_POST['booking_id'] ?? null;
        $cancellation_reason = $_POST['cancellation_reason'] ?? '';
        $cancellation_comments = $_POST['cancellation_comments'] ?? '';
        
        if ($booking_id) {
            $bookingController->cancelBooking($booking_id, $cancellation_reason, $cancellation_comments);
        } else {
            $_SESSION['booking_error'] = "Invalid booking ID.";
            header("Location: /CAC/app/views/user/profile.php#orders");
            exit;
        }
    }
    elseif ($_POST['action'] == 'check_availability') {
        $bookingController->checkAvailability();
    }
    elseif ($_POST['action'] == 'get_booked_dates') {
        $bookingController->getBookedDates();
    }
}
?>