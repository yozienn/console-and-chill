<?php
class Payment {
    // Database connection
    private $conn;
    
    // Payment properties
    public $id;
    public $booking_id;
    public $payment_method;
    public $amount;
    public $transaction_id;
    public $payment_status;
    public $payment_proof;
    public $payment_date;
    public $notes;
    public $failure_reason;
    public $refund_proof;
    public $created_at;
    public $updated_at;
    
    // Constructor
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Create a new payment record
     */
    public function create() {
        // Create query
        $query = "INSERT INTO payments 
                  (booking_id, payment_method, amount, transaction_id, payment_status, payment_proof, payment_date, notes) 
                  VALUES 
                  (:booking_id, :payment_method, :amount, :transaction_id, :payment_status, :payment_proof, :payment_date, :notes)";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Sanitize data
        $this->booking_id = htmlspecialchars(strip_tags($this->booking_id));
        $this->payment_method = htmlspecialchars(strip_tags($this->payment_method));
        $this->amount = htmlspecialchars(strip_tags($this->amount));
        $this->transaction_id = $this->transaction_id ? htmlspecialchars(strip_tags($this->transaction_id)) : null;
        $this->payment_status = htmlspecialchars(strip_tags($this->payment_status));
        $this->payment_proof = $this->payment_proof ? htmlspecialchars(strip_tags($this->payment_proof)) : null;
        $this->payment_date = htmlspecialchars(strip_tags($this->payment_date));
        $this->notes = $this->notes ? htmlspecialchars(strip_tags($this->notes)) : null;
        
        // Bind data
        $stmt->bindParam(':booking_id', $this->booking_id);
        $stmt->bindParam(':payment_method', $this->payment_method);
        $stmt->bindParam(':amount', $this->amount);
        $stmt->bindParam(':transaction_id', $this->transaction_id);
        $stmt->bindParam(':payment_status', $this->payment_status);
        $stmt->bindParam(':payment_proof', $this->payment_proof);
        $stmt->bindParam(':payment_date', $this->payment_date);
        $stmt->bindParam(':notes', $this->notes);
        
        // Execute query
        if ($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Update payment status
     */
    public function updateStatus($id, $status, $failure_reason = null, $refund_proof = null) {
        // Create query
        $query = "UPDATE payments 
                  SET payment_status = :status";
        
        // Add failure reason if provided
        if ($failure_reason !== null) {
            $query .= ", failure_reason = :failure_reason";
        }
        
        // Add refund proof if provided
        if ($refund_proof !== null) {
            $query .= ", refund_proof = :refund_proof";
        }
        
        $query .= " WHERE id = :id";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Sanitize data
        $id = htmlspecialchars(strip_tags($id));
        $status = htmlspecialchars(strip_tags($status));
        
        // Bind data
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':status', $status);
        
        // Bind failure reason if provided
        if ($failure_reason !== null) {
            $failure_reason = htmlspecialchars(strip_tags($failure_reason));
            $stmt->bindParam(':failure_reason', $failure_reason);
        }
        
        // Bind refund proof if provided
        if ($refund_proof !== null) {
            $refund_proof = htmlspecialchars(strip_tags($refund_proof));
            $stmt->bindParam(':refund_proof', $refund_proof);
        }
        
        // Execute query
        if ($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Get payment by ID
     */
    public function getPayment($id) {
        // Create query
        $query = "SELECT * FROM payments WHERE id = :id";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Sanitize data
        $id = htmlspecialchars(strip_tags($id));
        
        // Bind data
        $stmt->bindParam(':id', $id);
        
        // Execute query
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get payment by booking ID
     */
    public function getPaymentByBookingId($booking_id) {
        // Create query
        $query = "SELECT * FROM payments WHERE booking_id = :booking_id ORDER BY created_at DESC LIMIT 1";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Sanitize data
        $booking_id = htmlspecialchars(strip_tags($booking_id));
        
        // Bind data
        $stmt->bindParam(':booking_id', $booking_id);
        
        // Execute query
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get all payments by booking ID
     */
    public function getBookingPayments($booking_id) {
        // Create query
        $query = "SELECT * FROM payments WHERE booking_id = :booking_id ORDER BY created_at DESC";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Sanitize data
        $booking_id = htmlspecialchars(strip_tags($booking_id));
        
        // Bind data
        $stmt->bindParam(':booking_id', $booking_id);
        
        // Execute query
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus($id, $status) {
        // Create query
        $query = "UPDATE payments SET payment_status = :status WHERE id = :id";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Sanitize data
        $id = htmlspecialchars(strip_tags($id));
        $status = htmlspecialchars(strip_tags($status));
        
        // Bind data
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':status', $status);
        
        // Execute query
        if ($stmt->execute()) {
            return true;
        }
        
        return false;
    }

    /**
     * Update failure reason
     */
    public function updateFailureReason($id, $reason) {
        // Create query
        $query = "UPDATE payments SET failure_reason = :reason WHERE id = :id";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Sanitize data
        $id = htmlspecialchars(strip_tags($id));
        $reason = htmlspecialchars(strip_tags($reason));
        
        // Bind data
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':reason', $reason);
        
        // Execute query
        if ($stmt->execute()) {
            return true;
        }
        
        return false;
    }

    /**
     * Update refund proof
     */
    public function updateRefundProof($id, $proof_path) {
        // Create query
        $query = "UPDATE payments SET refund_proof = :proof_path WHERE id = :id";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Sanitize data
        $id = htmlspecialchars(strip_tags($id));
        $proof_path = htmlspecialchars(strip_tags($proof_path));
        
        // Bind data
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':proof_path', $proof_path);
        
        // Execute query
        if ($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Get all payments
     */
    public function getPayments() {
        // Create query
        $query = "SELECT * FROM payments ORDER BY created_at DESC";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Execute query
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Delete payment
     */
    public function delete($id) {
        // Create query
        $query = "DELETE FROM payments WHERE id = :id";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Sanitize data
        $id = htmlspecialchars(strip_tags($id));
        
        // Bind data
        $stmt->bindParam(':id', $id);
        
        // Execute query
        if ($stmt->execute()) {
            return true;
        }
        
        return false;
    }
}
