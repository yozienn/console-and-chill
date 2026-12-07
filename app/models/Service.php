<?php
class Service {
    // Database connection and table name
    private $conn;
    private $table_name = "services";

    // Object properties
    public $id;
    public $name;
    public $description;
    public $price;
    public $duration;
    public $icon;
    public $is_archived;
    public $created_at;
    public $updated_at;

    // Constructor with DB
    public function __construct($db) {
        $this->conn = $db;
    }

    // Read all services
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read all active services (not archived)
    public function readAllActive() {
        // Check if is_archived column exists
        $checkQuery = "SHOW COLUMNS FROM " . $this->table_name . " LIKE 'is_archived'";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            $query = "SELECT * FROM " . $this->table_name . " WHERE is_archived = 0 ORDER BY name";
        } else {
            // Fallback to get all services if is_archived column doesn't exist
            $query = "SELECT * FROM " . $this->table_name . " ORDER BY name";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }

    // Read single service
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->price = $row['price'];
            $this->duration = $row['duration'];
            $this->icon = $row['icon'];
            
            // Check if is_archived column exists
            if(array_key_exists('is_archived', $row)) {
                $this->is_archived = $row['is_archived'];
            }
            
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }
        
        return false;
    }

    // Create service
    public function create() {
        // Check if is_archived column exists
        $checkQuery = "SHOW COLUMNS FROM " . $this->table_name . " LIKE 'is_archived'";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute();
        $hasArchivedColumn = $checkStmt->rowCount() > 0;
        
        $query = "INSERT INTO " . $this->table_name . " 
              SET name=:name, description=:description, price=:price, 
                  duration=:duration, icon=:icon";
        
        if ($hasArchivedColumn) {
            $query .= ", is_archived=:is_archived";
        }
        
        $query .= ", created_at=:created_at, updated_at=:updated_at";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->duration = htmlspecialchars(strip_tags($this->duration));
        $this->icon = htmlspecialchars(strip_tags($this->icon));
        
        // Get timestamp
        $this->created_at = date('Y-m-d H:i:s');
        $this->updated_at = date('Y-m-d H:i:s');
        
        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":duration", $this->duration);
        $stmt->bindParam(":icon", $this->icon);
        
        if ($hasArchivedColumn) {
            $isArchived = 0; // Default to not archived for new services
            $stmt->bindParam(":is_archived", $isArchived);
        }
        
        $stmt->bindParam(":created_at", $this->created_at);
        $stmt->bindParam(":updated_at", $this->updated_at);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }

    // Update service
    public function update() {
        // Check if is_archived column exists
        $checkQuery = "SHOW COLUMNS FROM " . $this->table_name . " LIKE 'is_archived'";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute();
        $hasArchivedColumn = $checkStmt->rowCount() > 0;
        
        $query = "UPDATE " . $this->table_name . " 
              SET name=:name, description=:description, price=:price, 
                  duration=:duration, icon=:icon";
        
        if ($hasArchivedColumn && isset($this->is_archived)) {
            $query .= ", is_archived=:is_archived";
        }
        
        $query .= ", updated_at=:updated_at WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->duration = htmlspecialchars(strip_tags($this->duration));
        $this->icon = htmlspecialchars(strip_tags($this->icon));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Get timestamp
        $this->updated_at = date('Y-m-d H:i:s');
        
        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":duration", $this->duration);
        $stmt->bindParam(":icon", $this->icon);
        
        if ($hasArchivedColumn && isset($this->is_archived)) {
            $stmt->bindParam(":is_archived", $this->is_archived);
        }
        
        $stmt->bindParam(":updated_at", $this->updated_at);
        $stmt->bindParam(":id", $this->id);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }

    // Archive service
    public function archive() {
        // Check if is_archived column exists
        $checkQuery = "SHOW COLUMNS FROM " . $this->table_name . " LIKE 'is_archived'";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            $query = "UPDATE " . $this->table_name . " SET is_archived = 1, updated_at = :updated_at WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            
            // Get timestamp
            $this->updated_at = date('Y-m-d H:i:s');
            
            // Bind values
            $stmt->bindParam(":updated_at", $this->updated_at);
            $stmt->bindParam(":id", $this->id);
            
            // Execute query
            if($stmt->execute()) {
                return true;
            }
        }
        
        return false;
    }

    // Restore service
    public function restore() {
        // Check if is_archived column exists
        $checkQuery = "SHOW COLUMNS FROM " . $this->table_name . " LIKE 'is_archived'";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            $query = "UPDATE " . $this->table_name . " SET is_archived = 0, updated_at = :updated_at WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            
            // Get timestamp
            $this->updated_at = date('Y-m-d H:i:s');
            
            // Bind values
            $stmt->bindParam(":updated_at", $this->updated_at);
            $stmt->bindParam(":id", $this->id);
            
            // Execute query
            if($stmt->execute()) {
                return true;
            }
        }
        
        return false;
    }

    // Delete service
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        
        if ($stmt->execute()) {
            return true;
        }
        
        return false;
    }
}
