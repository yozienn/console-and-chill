<?php
require_once __DIR__ . '/../../app/models/Branch.php';
require_once __DIR__ . '/../../app/models/Database.php';

class BranchController {
    private $db;
    private $branch;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->branch = new Branch($this->db);
    }

    // Get all branches
    public function getAllBranches() {
        $stmt = $this->branch->readAll();
        $branches = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $branch_item = [
                "id" => $id,
                "name" => $name,
                "location" => $location,
                "description" => $description,
                "image" => $image,
                "created_at" => $created_at,
                "updated_at" => $updated_at
            ];
            
            array_push($branches, $branch_item);
        }
        
        return $branches;
    }

    // Get single branch
    public function getBranch($id) {
        $this->branch->id = $id;
        
        if ($this->branch->readOne()) {
            return [
                "id" => $this->branch->id,
                "name" => $this->branch->name,
                "location" => $this->branch->location,
                "description" => $this->branch->description,
                "image" => $this->branch->image,
                "created_at" => $this->branch->created_at,
                "updated_at" => $this->branch->updated_at
            ];
        }
        
        return null;
    }

    // Create branch
    public function createBranch($data) {
        $this->branch->name = $data['name'];
        $this->branch->location = $data['location'];
        $this->branch->description = $data['description'];
        $this->branch->image = $data['image'] ?? null;
        
        if ($this->branch->create()) {
            return true;
        }
        
        return false;
    }

    // Update branch
    public function updateBranch($id, $data) {
        $this->branch->id = $id;
        
        // Check if branch exists
        if (!$this->branch->readOne()) {
            return false;
        }
        
        $this->branch->name = $data['name'] ?? $this->branch->name;
        $this->branch->location = $data['location'] ?? $this->branch->location;
        $this->branch->description = $data['description'] ?? $this->branch->description;
        $this->branch->image = $data['image'] ?? $this->branch->image;
        
        if ($this->branch->update()) {
            return true;
        }
        
        return false;
    }

    // Delete branch
    public function deleteBranch($id) {
        $this->branch->id = $id;
        
        if ($this->branch->delete()) {
            return true;
        }
        
        return false;
    }
}

