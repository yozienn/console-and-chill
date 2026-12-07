<?php
class RoomGalleryImage {
    private $conn;
    
    // Table properties
    public $id;
    public $room_id;
    public $image_path;
    public $alt_text;
    public $description;
    public $is_main;
    public $display_order;
    public $created_at;
    public $updated_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Get all images for a specific room
    public function getByRoom($room_id) {
        $query = "SELECT * FROM room_gallery_images 
                  WHERE room_id = ? 
                  ORDER BY is_main DESC, display_order ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $room_id);
        $stmt->execute();
        
        return $stmt;
    }
    
    // Get main image for a room
    public function getMainImage($room_id) {
        $query = "SELECT * FROM room_gallery_images 
                  WHERE room_id = ? AND is_main = 1 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $room_id);
        $stmt->execute();
        
        return $stmt;
    }
    
    // Create new gallery image
    public function create() {
        $query = "INSERT INTO room_gallery_images 
                  (room_id, image_path, alt_text, description, is_main, display_order) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->room_id = htmlspecialchars(strip_tags($this->room_id));
        $this->image_path = htmlspecialchars(strip_tags($this->image_path));
        $this->alt_text = htmlspecialchars(strip_tags($this->alt_text));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->is_main = htmlspecialchars(strip_tags($this->is_main));
        $this->display_order = htmlspecialchars(strip_tags($this->display_order));
        
        // Bind parameters
        $stmt->bindParam(1, $this->room_id);
        $stmt->bindParam(2, $this->image_path);
        $stmt->bindParam(3, $this->alt_text);
        $stmt->bindParam(4, $this->description);
        $stmt->bindParam(5, $this->is_main);
        $stmt->bindParam(6, $this->display_order);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    // Update gallery image
    public function update() {
        $query = "UPDATE room_gallery_images 
                  SET image_path = ?, alt_text = ?, description = ?, 
                      is_main = ?, display_order = ? 
                  WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->image_path = htmlspecialchars(strip_tags($this->image_path));
        $this->alt_text = htmlspecialchars(strip_tags($this->alt_text));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->is_main = htmlspecialchars(strip_tags($this->is_main));
        $this->display_order = htmlspecialchars(strip_tags($this->display_order));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind parameters
        $stmt->bindParam(1, $this->image_path);
        $stmt->bindParam(2, $this->alt_text);
        $stmt->bindParam(3, $this->description);
        $stmt->bindParam(4, $this->is_main);
        $stmt->bindParam(5, $this->display_order);
        $stmt->bindParam(6, $this->id);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    // Delete gallery image
    public function delete() {
        $query = "DELETE FROM room_gallery_images WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize input
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind parameter
        $stmt->bindParam(1, $this->id);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    // Set a specific image as the main image for a room
    public function setAsMain() {
        // First, unset any existing main image for this room
        $query = "UPDATE room_gallery_images 
                  SET is_main = 0 
                  WHERE room_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->room_id);
        $stmt->execute();
        
        // Then set the current image as main
        $query = "UPDATE room_gallery_images 
                  SET is_main = 1 
                  WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
}
?>