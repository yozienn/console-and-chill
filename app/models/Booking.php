<?php
class Booking {
    // Database connection and table name
    private $conn;
    private $table_name = "bookings";

    // Object properties
    public $id;
    public $user_id;
    public $room_id;
    public $booking_reference;
    public $check_in;
    public $check_out;
    public $guests;
    public $total_price;
    public $status;
    public $payment_status;
    public $created_at;
    public $updated_at;

    // Constructor with DB connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Get recent bookings
    public function getRecentBookings($limit = 10, $branchFilter = 0, $statusFilter = '') {
        $query = "SELECT b.*, u.first_name, u.last_name, u.email, r.name as room_name, r.branch_id 
                  FROM " . $this->table_name . " b
                  LEFT JOIN users u ON b.user_id = u.id
                  LEFT JOIN rooms r ON b.room_id = r.id
                  WHERE 1=1";
        
        // Add branch filter if provided
        if ($branchFilter > 0) {
            $query .= " AND r.branch_id = :branch_id";
        }
        
        // Add status filter if provided
        if (!empty($statusFilter)) {
            $query .= " AND b.status = :status";
        }
        
        $query .= " ORDER BY b.created_at DESC LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        
        // Bind parameters
        if ($branchFilter > 0) {
            $stmt->bindParam(':branch_id', $branchFilter, PDO::PARAM_INT);
        }
        
        if (!empty($statusFilter)) {
            $stmt->bindParam(':status', $statusFilter);
        }
        
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $bookings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $bookings[] = $row;
        }
        
        return $bookings;
    }

    // Get paginated bookings
    public function getPaginatedBookings($limit = 10, $offset = 0, $branchFilter = 0, $statusFilter = '') {
        $query = "SELECT b.*, u.first_name, u.last_name, u.email, r.name as room_name, r.branch_id 
                  FROM " . $this->table_name . " b
                  LEFT JOIN users u ON b.user_id = u.id
                  LEFT JOIN rooms r ON b.room_id = r.id
                  WHERE 1=1";
        
        // Add branch filter if provided
        if ($branchFilter > 0) {
            $query .= " AND r.branch_id = :branch_id";
        }
        
        // Add status filter if provided
        if (!empty($statusFilter)) {
            $query .= " AND b.status = :status";
        }
        
        $query .= " ORDER BY b.created_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        
        // Bind parameters
        if ($branchFilter > 0) {
            $stmt->bindParam(':branch_id', $branchFilter, PDO::PARAM_INT);
        }
        
        if (!empty($statusFilter)) {
            $stmt->bindParam(':status', $statusFilter);
        }
        
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        $bookings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $bookings[] = $row;
        }
        
        return $bookings;
    }

    // Get booking by ID
    public function getBooking($id) {
        $query = "SELECT b.*, u.first_name, u.last_name, u.email, u.phone, r.name as room_name, r.price as room_price, r.image as room_image 
                  FROM " . $this->table_name . " b
                  LEFT JOIN users u ON b.user_id = u.id
                  LEFT JOIN rooms r ON b.room_id = r.id
                  WHERE b.id = :id
                  LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update booking status
    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    // Update payment status
    public function updatePaymentStatus($id, $payment_status) {
        $query = "UPDATE " . $this->table_name . " SET payment_status = :payment_status WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':payment_status', $payment_status);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    // Create booking
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET user_id = :user_id, room_id = :room_id, booking_reference = :booking_reference, 
                      check_in = :check_in, check_out = :check_out, guests = :guests, 
                      total_price = :total_price, status = :status, payment_status = :payment_status, 
                      created_at = NOW(), updated_at = NOW()";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->room_id = htmlspecialchars(strip_tags($this->room_id));
        $this->booking_reference = htmlspecialchars(strip_tags($this->booking_reference));
        $this->check_in = htmlspecialchars(strip_tags($this->check_in));
        $this->check_out = htmlspecialchars(strip_tags($this->check_out));
        $this->guests = htmlspecialchars(strip_tags($this->guests));
        $this->total_price = htmlspecialchars(strip_tags($this->total_price));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->payment_status = htmlspecialchars(strip_tags($this->payment_status));
        
        // Bind values
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':room_id', $this->room_id);
        $stmt->bindParam(':booking_reference', $this->booking_reference);
        $stmt->bindParam(':check_in', $this->check_in);
        $stmt->bindParam(':check_out', $this->check_out);
        $stmt->bindParam(':guests', $this->guests);
        $stmt->bindParam(':total_price', $this->total_price);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':payment_status', $this->payment_status);
        
        // Execute query
        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        
        return false;
    }

    // Update booking
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET user_id = :user_id, room_id = :room_id, booking_reference = :booking_reference, 
                      check_in = :check_in, check_out = :check_out, guests = :guests, 
                      total_price = :total_price, status = :status, payment_status = :payment_status, 
                      updated_at = NOW() 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->room_id = htmlspecialchars(strip_tags($this->room_id));
        $this->booking_reference = htmlspecialchars(strip_tags($this->booking_reference));
        $this->check_in = htmlspecialchars(strip_tags($this->check_in));
        $this->check_out = htmlspecialchars(strip_tags($this->check_out));
        $this->guests = htmlspecialchars(strip_tags($this->guests));
        $this->total_price = htmlspecialchars(strip_tags($this->total_price));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->payment_status = htmlspecialchars(strip_tags($this->payment_status));
        
        // Bind values
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':room_id', $this->room_id);
        $stmt->bindParam(':booking_reference', $this->booking_reference);
        $stmt->bindParam(':check_in', $this->check_in);
        $stmt->bindParam(':check_out', $this->check_out);
        $stmt->bindParam(':guests', $this->guests);
        $stmt->bindParam(':total_price', $this->total_price);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':payment_status', $this->payment_status);
        
        // Execute query
        if ($stmt->execute()) {
            return true;
        }
        
        return false;
    }

    // Delete booking
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        
        // Sanitize input
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind parameter
        $stmt->bindParam(1, $this->id);
        
        // Execute query
        if ($stmt->execute()) {
            return true;
        }
        
        return false;
    }

    // Get bookings for a specific user
    public function getUserBookings($user_id) {
        $query = "SELECT b.*, r.name as room_name, br.name as branch_name 
                  FROM " . $this->table_name . " b
                  LEFT JOIN rooms r ON b.room_id = r.id
                  LEFT JOIN branches br ON r.branch_id = br.id
                  WHERE b.user_id = :user_id
                  ORDER BY b.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        $bookings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $bookings[] = $row;
        }
        
        return $bookings;
    }
}
?>
