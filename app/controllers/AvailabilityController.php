<?php
// CAC/app/controllers/AvailabilityController.php

class AvailabilityController {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function checkAvailability() {
        // Set content type to JSON
        header('Content-Type: application/json');
        
        // Get the data from the request
        $location = isset($_POST['location']) ? $_POST['location'] : '';
        $checkIn = isset($_POST['checkIn']) ? $_POST['checkIn'] : '';
        $checkOut = isset($_POST['checkOut']) ? $_POST['checkOut'] : '';
        $adults = isset($_POST['adults']) ? (int)$_POST['adults'] : 1;
        $children = isset($_POST['children']) ? (int)$_POST['children'] : 0;
        $infants = isset($_POST['infants']) ? (int)$_POST['infants'] : 0;
        $pets = isset($_POST['pets']) ? (int)$_POST['pets'] : 0;
        
        // Validate required fields
        if (empty($checkIn) || empty($checkOut)) {
            echo json_encode([
                'success' => false,
                'message' => 'Check-in and check-out dates are required'
            ]);
            exit;
        }
        
        try {
            // Get branch ID from location
            $branchId = null;
            if (!empty($location)) {
                $branchQuery = "SELECT id FROM branches WHERE LOWER(name) LIKE ? OR LOWER(location) LIKE ?";
                $stmt = $this->conn->prepare($branchQuery);
                $locationParam = '%' . strtolower($location) . '%';
                $stmt->bind_param('ss', $locationParam, $locationParam);
                $stmt->execute();
                $branchResult = $stmt->get_result();
                
                if ($branchResult->num_rows > 0) {
                    $branchRow = $branchResult->fetch_assoc();
                    $branchId = $branchRow['id'];
                }
            }
            
            // Find available rooms
            $query = "
                SELECT r.* 
                FROM rooms r
                WHERE 1=1 ";
            
            $params = [];
            $types = "";
            
            // Filter by branch if specified
            if ($branchId) {
                $query .= "AND r.branch_id = ? ";
                $params[] = $branchId;
                $types .= "i";
            }
            
            // Filter by capacity (adults + children)
            $totalGuests = $adults + $children;
            if ($totalGuests > 0) {
                $query .= "AND r.capacity >= ? ";
                $params[] = $totalGuests;
                $types .= "i";
            }
            
            // Exclude rooms that are already booked for the selected dates
            $query .= "
                AND r.id NOT IN (
                    SELECT b.room_id 
                    FROM bookings b 
                    WHERE 
                        (b.check_in <= ? AND b.check_out >= ?) 
                        OR (b.check_in <= ? AND b.check_out >= ?) 
                        OR (b.check_in >= ? AND b.check_out <= ?)
                        AND b.status != 'cancelled'
                )";
            
            $params[] = $checkOut;
            $params[] = $checkIn;
            $params[] = $checkIn;
            $params[] = $checkIn;
            $params[] = $checkIn;
            $params[] = $checkOut;
            $types .= "ssssss";
            
            $stmt = $this->conn->prepare($query);
            
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            
            $stmt->execute();
            $result = $stmt->get_result();
            
            $availableRooms = [];
            while ($row = $result->fetch_assoc()) {
                // Get amenities for each room
                $amenitiesQuery = "
                    SELECT a.name, a.icon 
                    FROM amenities a 
                    JOIN room_amenities ra ON a.id = ra.amenity_id 
                    WHERE ra.room_id = ?";
                
                $amenitiesStmt = $this->conn->prepare($amenitiesQuery);
                $amenitiesStmt->bind_param('i', $row['id']);
                $amenitiesStmt->execute();
                $amenitiesResult = $amenitiesStmt->get_result();
                
                $amenities = [];
                while ($amenityRow = $amenitiesResult->fetch_assoc()) {
                    $amenities[] = $amenityRow;
                }
                
                $row['amenities'] = $amenities;
                $availableRooms[] = $row;
            }
            
            // Return the response
            echo json_encode([
                'success' => true,
                'availableRooms' => $availableRooms,
                'message' => count($availableRooms) > 0 
                    ? 'Available rooms found!' 
                    : 'No available rooms for the selected dates.'
            ]);
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error checking availability: ' . $e->getMessage()
            ]);
        }
    }
}