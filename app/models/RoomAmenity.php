<?php
require_once 'Database.php';

class RoomAmenity {
    // Database connection and table name
    private $conn;
    private $table_name = "room_amenities";

    // Object properties
    public $id;
    public $room_id;
    public $amenity_id;
    public $created_at;

    // Constructor with DB connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Read amenities by room
    public function readByRoom() {
        $query = "SELECT a.id, a.name, a.icon 
                  FROM " . $this->table_name . " ra
                  LEFT JOIN amenities a ON ra.amenity_id = a.id
                  WHERE ra.room_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->room_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Add amenity to room
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET room_id=:room_id, amenity_id=:amenity_id, created_at=:created_at";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->room_id = htmlspecialchars(strip_tags($this->room_id));
        $this->amenity_id = htmlspecialchars(strip_tags($this->amenity_id));
        
        // Get timestamp
        $this->created_at = date('Y-m-d H:i:s');
        
        // Bind values
        $stmt->bindParam(":room_id", $this->room_id);
        $stmt->bindParam(":amenity_id", $this->amenity_id);
        $stmt->bindParam(":created_at", $this->created_at);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }

    // Remove amenity from room
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " 
                  WHERE room_id = ? AND amenity_id = ?";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->room_id = htmlspecialchars(strip_tags($this->room_id));
        $this->amenity_id = htmlspecialchars(strip_tags($this->amenity_id));
        
        // Bind parameters
        $stmt->bindParam(1, $this->room_id);
        $stmt->bindParam(2, $this->amenity_id);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
}

