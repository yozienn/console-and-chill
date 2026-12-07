<?php
require_once 'Database.php';

class Room {
    // Database connection and table name
    private $conn;
    private $table_name = "rooms";

    // Object properties
    public $id;
    public $branch_id;
    public $name;
    public $description;
    public $price;
    public $capacity;
    public $image;
    public $is_featured;
    public $is_popular;
    public $status;
    public $created_at;
    public $updated_at;

    // Constructor with DB connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Read all rooms
    public function readAll() {
        $query = "SELECT r.*, b.name as branch_name 
                  FROM " . $this->table_name . " r
                  LEFT JOIN branches b ON r.branch_id = b.id
                  ORDER BY r.name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
    
    // Read all rooms with pagination
    public function readAllPaginated($offset, $limit, $status = '') {
        $query = "SELECT r.*, b.name as branch_name 
                  FROM " . $this->table_name . " r
                  LEFT JOIN branches b ON r.branch_id = b.id";
        
        // Add status filter if provided
        if (!empty($status)) {
            $query .= " WHERE r.status = :status";
        }
        
        $query .= " ORDER BY r.name
                   LIMIT :offset, :limit";
        
        $stmt = $this->conn->prepare($query);
        
        // Bind parameters
        if (!empty($status)) {
            $stmt->bindParam(':status', $status);
        }
        
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt;
    }
    
    // Count all rooms
    public function countAll($status = '') {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        
        // Add status filter if provided
        if (!empty($status)) {
            $query .= " WHERE status = :status";
        }
        
        $stmt = $this->conn->prepare($query);
        
        // Bind parameters
        if (!empty($status)) {
            $stmt->bindParam(':status', $status);
        }
        
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total'];
    }
    
    // Count rooms by status
    public function countByStatus($status) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE status = :status";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total'];
    }
    
    // Count rooms by branch
    public function countByBranch($branch_id, $status = '') {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE branch_id = :branch_id";
        
        // Add status filter if provided
        if (!empty($status)) {
            $query .= " AND status = :status";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':branch_id', $branch_id);
        
        // Bind status parameter if provided
        if (!empty($status)) {
            $stmt->bindParam(':status', $status);
        }
        
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total'];
    }

    // Read rooms by branch
    public function readByBranch() {
        $query = "SELECT r.*, b.name as branch_name 
                  FROM " . $this->table_name . " r
                  LEFT JOIN branches b ON r.branch_id = b.id
                  WHERE r.branch_id = ?
                  ORDER BY r.name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->branch_id);
        $stmt->execute();
        
        return $stmt;
    }
    
    // Read rooms by branch with pagination
    public function readByBranchPaginated($branch_id, $offset, $limit, $status = '') {
        $query = "SELECT r.*, b.name as branch_name 
                  FROM " . $this->table_name . " r
                  LEFT JOIN branches b ON r.branch_id = b.id
                  WHERE r.branch_id = :branch_id";
        
        // Add status filter if provided
        if (!empty($status)) {
            $query .= " AND r.status = :status";
        }
        
        $query .= " ORDER BY r.name
                   LIMIT :offset, :limit";
        
        $stmt = $this->conn->prepare($query);
        
        // Bind parameters
        $stmt->bindParam(':branch_id', $branch_id);
        
        if (!empty($status)) {
            $stmt->bindParam(':status', $status);
        }
        
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt;
    }

    // Read single room
    public function readOne() {
        $query = "SELECT r.*, b.name as branch_name 
                  FROM " . $this->table_name . " r
                  LEFT JOIN branches b ON r.branch_id = b.id
                  WHERE r.id = ? 
                  LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->branch_id = $row['branch_id'];
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->price = $row['price'];
            $this->capacity = $row['capacity'];
            $this->image = $row['image'];
            $this->is_featured = $row['is_featured'];
            $this->is_popular = $row['is_popular'];
            $this->status = $row['status'] ?? 'available';
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }
        
        return false;
    }

    // Create room
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET branch_id=:branch_id, name=:name, description=:description, 
                      price=:price, capacity=:capacity, image=:image, 
                      is_featured=:is_featured, is_popular=:is_popular, 
                      status=:status, created_at=:created_at, updated_at=:updated_at";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->branch_id = htmlspecialchars(strip_tags($this->branch_id));
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->capacity = htmlspecialchars(strip_tags($this->capacity));
        $this->image = htmlspecialchars(strip_tags($this->image));
        $this->is_featured = htmlspecialchars(strip_tags($this->is_featured));
        $this->is_popular = htmlspecialchars(strip_tags($this->is_popular));
        $this->status = htmlspecialchars(strip_tags($this->status ?? 'available'));
        
        // Get timestamp
        $this->created_at = date('Y-m-d H:i:s');
        $this->updated_at = date('Y-m-d H:i:s');
        
        // Bind values
        $stmt->bindParam(":branch_id", $this->branch_id);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":capacity", $this->capacity);
        $stmt->bindParam(":image", $this->image);
        $stmt->bindParam(":is_featured", $this->is_featured);
        $stmt->bindParam(":is_popular", $this->is_popular);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":created_at", $this->created_at);
        $stmt->bindParam(":updated_at", $this->updated_at);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }

    // Update room
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET name=:name, description=:description, 
                      price=:price, status=:status, 
                      updated_at=:updated_at 
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->status = htmlspecialchars(strip_tags($this->status ?? 'available'));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Get timestamp
        $this->updated_at = date('Y-m-d H:i:s');
        
        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":updated_at", $this->updated_at);
        $stmt->bindParam(":id", $this->id);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }

    // Full update room (all fields)
    public function updateFull() {
        $query = "UPDATE " . $this->table_name . " 
                  SET branch_id=:branch_id, name=:name, description=:description, 
                      price=:price, capacity=:capacity, image=:image, 
                      is_featured=:is_featured, is_popular=:is_popular, 
                      status=:status, updated_at=:updated_at 
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->branch_id = htmlspecialchars(strip_tags($this->branch_id));
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->capacity = htmlspecialchars(strip_tags($this->capacity));
        $this->image = htmlspecialchars(strip_tags($this->image));
        $this->is_featured = htmlspecialchars(strip_tags($this->is_featured));
        $this->is_popular = htmlspecialchars(strip_tags($this->is_popular));
        $this->status = htmlspecialchars(strip_tags($this->status ?? 'available'));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Get timestamp
        $this->updated_at = date('Y-m-d H:i:s');
        
        // Bind values
        $stmt->bindParam(":branch_id", $this->branch_id);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":capacity", $this->capacity);
        $stmt->bindParam(":image", $this->image);
        $stmt->bindParam(":is_featured", $this->is_featured);
        $stmt->bindParam(":is_popular", $this->is_popular);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":updated_at", $this->updated_at);
        $stmt->bindParam(":id", $this->id);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }

    // Delete room
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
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

    // Get featured rooms
    public function readFeatured() {
        $query = "SELECT r.*, b.name as branch_name 
                  FROM " . $this->table_name . " r
                  LEFT JOIN branches b ON r.branch_id = b.id
                  WHERE r.is_featured = 1
                  ORDER BY r.name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }

    // Get popular rooms
    public function readPopular() {
        $query = "SELECT r.*, b.name as branch_name 
                  FROM " . $this->table_name . " r
                  LEFT JOIN branches b ON r.branch_id = b.id
                  WHERE r.is_popular = 1
                  ORDER BY r.name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }

    // Get room by ID
    public function getRoom($room_id) {
        $query = "SELECT * FROM rooms WHERE id = :room_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':room_id', $room_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get available rooms
    public function readAvailable() {
        $query = "SELECT r.*, b.name as branch_name 
                  FROM " . $this->table_name . " r
                  LEFT JOIN branches b ON r.branch_id = b.id
                  WHERE r.status = 'available'
                  ORDER BY r.name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
    
    // Get rooms under maintenance
    public function readMaintenance() {
        $query = "SELECT r.*, b.name as branch_name 
                  FROM " . $this->table_name . " r
                  LEFT JOIN branches b ON r.branch_id = b.id
                  WHERE r.status = 'maintenance'
                  ORDER BY r.name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
}
?>
