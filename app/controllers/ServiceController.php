<?php
require_once __DIR__. '/../models/Database.php';

class ServiceController {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Get all services
     * 
     * @return array Array of all services
     */
    public function getAllServices() {
        $query = "SELECT * FROM services ORDER BY name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Add this new method after getAllServices() method

    // Get all active services (not archived)
    public function getAllActiveServices() {
        $query = "SELECT * FROM services WHERE is_archived = 0 ORDER BY name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get a service by ID
     * 
     * @param int $id Service ID
     * @return array|false Service data or false if not found
     */
    public function getServiceById($id) {
        $query = "SELECT * FROM services WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Add a new service
     * 
     * @param array $serviceData Service data
     * @return int|false The ID of the newly created service or false on failure
     */
    public function addService($serviceData) {
        $query = "INSERT INTO services (name, description, price, duration, icon, is_archived) 
                  VALUES (?, ?, ?, ?, ?, 0)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $serviceData['name'], PDO::PARAM_STR);
        $stmt->bindParam(2, $serviceData['description'], PDO::PARAM_STR);
        $stmt->bindParam(3, $serviceData['price'], PDO::PARAM_STR);
        $stmt->bindParam(4, $serviceData['duration'], PDO::PARAM_STR);
        $stmt->bindParam(5, $serviceData['icon'], PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Update a service
     * 
     * @param int $id Service ID
     * @param array $serviceData Service data
     * @return bool Success or failure
     */
    public function updateService($id, $serviceData) {
        $query = "UPDATE services 
                  SET name = ?, description = ?, price = ?, duration = ?, icon = ? 
                  WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $serviceData['name'], PDO::PARAM_STR);
        $stmt->bindParam(2, $serviceData['description'], PDO::PARAM_STR);
        $stmt->bindParam(3, $serviceData['price'], PDO::PARAM_STR);
        $stmt->bindParam(4, $serviceData['duration'], PDO::PARAM_STR);
        $stmt->bindParam(5, $serviceData['icon'], PDO::PARAM_STR);
        $stmt->bindParam(6, $id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    /**
     * Archive a service
     * 
     * @param int $id Service ID
     * @return bool Success or failure
     */
    public function archiveService($id) {
        $query = "UPDATE services SET is_archived = 1 WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Restore a service from archive
     * 
     * @param int $id Service ID
     * @return bool Success or failure
     */
    public function restoreService($id) {
        $query = "UPDATE services SET is_archived = 0 WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}