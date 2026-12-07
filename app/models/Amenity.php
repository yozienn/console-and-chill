<?php
class Amenity {
    // Database connection and table name
    private $conn;
    private $table_name = "amenities";

    // Object properties
    public $id;
    public $name;
    public $icon;
    public $description;
    public $is_standard;
    public $is_archived;
    public $created_at;
    public $updated_at;

    // Constructor with DB
    public function __construct($db) {
        $this->conn = $db;
    }

    // Read all amenities
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read all standard amenities
    public function readStandard($limit = null) {
        // Check if is_standard column exists
        $checkQuery = "SHOW COLUMNS FROM " . $this->table_name . " LIKE 'is_standard'";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute();
        $hasStdColumn = $checkStmt->rowCount() > 0;
        
        // Check if is_archived column exists
        $checkArchivedQuery = "SHOW COLUMNS FROM " . $this->table_name . " LIKE 'is_archived'";
        $checkArchivedStmt = $this->conn->prepare($checkArchivedQuery);
        $checkArchivedStmt->execute();
        $hasArchivedColumn = $checkArchivedStmt->rowCount() > 0;
        
        if ($hasStdColumn) {
            if ($hasArchivedColumn) {
                $query = "SELECT * FROM " . $this->table_name . " WHERE is_standard = 1 AND is_archived = 0 ORDER BY name";
            } else {
                $query = "SELECT * FROM " . $this->table_name . " WHERE is_standard = 1 ORDER BY name";
            }
        } else {
            // Fallback to get all amenities if is_standard column doesn't exist
            if ($hasArchivedColumn) {
                $query = "SELECT * FROM " . $this->table_name . " WHERE is_archived = 0 ORDER BY name";
            } else {
                $query = "SELECT * FROM " . $this->table_name . " ORDER BY name";
            }
        }
        
        // Add limit if specified
        if ($limit !== null && is_numeric($limit)) {
            $query .= " LIMIT " . intval($limit);
        } else if (!$hasStdColumn) {
            // Default limit if no is_standard column
            $query .= " LIMIT 8";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }

    // Read single amenity
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->name = $row['name'];
            $this->icon = $row['icon'];
            
            // Check if description column exists
            if(array_key_exists('description', $row)) {
                $this->description = $row['description'];
            }
            
            // Check if is_standard column exists
            if(array_key_exists('is_standard', $row)) {
                $this->is_standard = $row['is_standard'];
            }
            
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

    // Create amenity
    public function create() {
        // Check if description and is_standard columns exist
        $checkDescQuery = "SHOW COLUMNS FROM " . $this->table_name . " LIKE 'description'";
        $checkDescStmt = $this->conn->prepare($checkDescQuery);
        $checkDescStmt->execute();
        $hasDescColumn = $checkDescStmt->rowCount() > 0;
        
        $checkStdQuery = "SHOW COLUMNS FROM " . $this->table_name . " LIKE 'is_standard'";
        $checkStdStmt = $this->conn->prepare($checkStdQuery);
        $checkStdStmt->execute();
        $hasStdColumn = $checkStdStmt->rowCount() > 0;
        
        // Check if is_archived column exists
        $checkArchivedQuery = "SHOW COLUMNS FROM " . $this->table_name . " LIKE 'is_archived'";
        $checkArchivedStmt = $this->conn->prepare($checkArchivedQuery);
        $checkArchivedStmt->execute();
        $hasArchivedColumn = $checkArchivedStmt->rowCount() > 0;
        
        // Build query based on available columns
        $query = "INSERT INTO " . $this->table_name . " SET name=:name, icon=:icon";
        
        if ($hasDescColumn) {
            $query .= ", description=:description";
        }
        
        if ($hasStdColumn) {
            $query .= ", is_standard=:is_standard";
        }
        
        if ($hasArchivedColumn) {
            $query .= ", is_archived=:is_archived";
        }
        
        $query .= ", created_at=:created_at, updated_at=:updated_at";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->icon = htmlspecialchars(strip_tags($this->icon));
        
        if ($hasDescColumn && $this->description) {
            $this->description = htmlspecialchars(strip_tags($this->description));
        }
        
        // Get timestamp
        $this->created_at = date('Y-m-d H:i:s');
        $this->updated_at = date('Y-m-d H:i:s');
        
        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":icon", $this->icon);
        
        if ($hasDescColumn) {
            $stmt->bindParam(":description", $this->description);
        }
        
        if ($hasStdColumn) {
            $stmt->bindParam(":is_standard", $this->is_standard);
        }
        
        if ($hasArchivedColumn) {
            $isArchived = 0; // Default to not archived for new amenities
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

    // Update amenity
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET name = ?, icon = ?, description = ?, is_standard = ? 
                  WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->icon = $this->icon ? htmlspecialchars(strip_tags($this->icon)) : null;
        $this->description = $this->description ? htmlspecialchars(strip_tags($this->description)) : null;
        
        // Bind parameters
        $stmt->bindParam(1, $this->name);
        $stmt->bindParam(2, $this->icon);
        $stmt->bindParam(3, $this->description);
        $stmt->bindParam(4, $this->is_standard);
        $stmt->bindParam(5, $this->id);
        
        // Execute query
        if ($stmt->execute()) {
            return true;
        }
        
        return false;
    }

    // Archive amenity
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

    // Restore amenity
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

    // Delete amenity
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        
        if ($stmt->execute()) {
            return true;
        }
        
        return false;
    }

    // Add a readAllActive method to get only non-archived amenities
    public function readAllActive() {
        // Check if is_archived column exists
        $checkQuery = "SHOW COLUMNS FROM " . $this->table_name . " LIKE 'is_archived'";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            $query = "SELECT * FROM " . $this->table_name . " WHERE is_archived = 0 ORDER BY name";
        } else {
            // Fallback to get all amenities if is_archived column doesn't exist
            $query = "SELECT * FROM " . $this->table_name . " ORDER BY name";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
}
