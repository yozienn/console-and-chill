<?php
require_once __DIR__ . '/../models/Database.php';

class AmenityController {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Get all amenities
     * 
     * @return array Array of all amenities
     */
    public function getAllAmenities() {
        $query = "SELECT * FROM amenities ORDER BY name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get all active amenities (not archived)
     * 
     * @return array Array of active amenities
     */
   

    // Modify the getStandardAmenities() method to accept a limit parameter

    // Get standard amenities (for the standard amenities section)
    public function getStandardAmenities($limit = null) {
        $query = "SELECT * FROM amenities WHERE is_standard = 1 AND is_archived = 0 ORDER BY name ASC";
        
        if ($limit !== null && is_numeric($limit)) {
            $query .= " LIMIT " . intval($limit);
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $amenities = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $amenity_item = [
                "id" => $id,
                "name" => $name,
                "icon" => $icon,
                "description" => $description ?? '',
                "created_at" => $created_at,
                "updated_at" => $updated_at
            ];
            
            array_push($amenities, $amenity_item);
        }
        
        return $amenities;
    }

    /**
     * Get an amenity by ID
     * 
     * @param int $id Amenity ID
     * @return array|false Amenity data or false if not found
     */
    public function getAmenityById($id) {
        $query = "SELECT * FROM amenities WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get amenities for a specific room
     * 
     * @param int $roomId Room ID
     * @return array Array of amenities for the room
     */
    public function getAmenitiesByRoomId($roomId) {
        $query = "SELECT a.* FROM amenities a
                  JOIN room_amenities ra ON a.id = ra.amenity_id
                  WHERE ra.room_id = ? AND a.is_archived = 0
                  ORDER BY a.name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $roomId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Add a new amenity
     * 
     * @param array $amenityData Amenity data
     * @return int|false The ID of the newly created amenity or false on failure
     */
    public function addAmenity($amenityData) {
        $query = "INSERT INTO amenities (name, description, icon, is_standard, is_archived) 
                  VALUES (?, ?, ?, ?, 0)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $amenityData['name'], PDO::PARAM_STR);
        $stmt->bindParam(2, $amenityData['description'], PDO::PARAM_STR);
        $stmt->bindParam(3, $amenityData['icon'], PDO::PARAM_STR);
        $stmt->bindParam(4, $amenityData['is_standard'], PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Update an amenity
     * 
     * @param int $id Amenity ID
     * @param array $amenityData Amenity data
     * @return bool Success or failure
     */
    public function updateAmenity($id, $amenityData) {
        $query = "UPDATE amenities 
                  SET name = ?, description = ?, icon = ?, is_standard = ? 
                  WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $amenityData['name'], PDO::PARAM_STR);
        $stmt->bindParam(2, $amenityData['description'], PDO::PARAM_STR);
        $stmt->bindParam(3, $amenityData['icon'], PDO::PARAM_STR);
        $stmt->bindParam(4, $amenityData['is_standard'], PDO::PARAM_INT);
        $stmt->bindParam(5, $id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    /**
     * Archive an amenity
     * 
     * @param int $id Amenity ID
     * @return bool Success or failure
     */
    public function archiveAmenity($id) {
        $query = "UPDATE amenities SET is_archived = 1 WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Restore an amenity from archive
     * 
     * @param int $id Amenity ID
     * @return bool Success or failure
     */
    public function restoreAmenity($id) {
        $query = "UPDATE amenities SET is_archived = 0 WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
