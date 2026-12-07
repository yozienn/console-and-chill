<?php
require_once __DIR__ . '/../../app/models/Room.php';
require_once __DIR__ . '/../../app/models/RoomAmenity.php';
require_once __DIR__ . '/../../app/models/RoomGalleryImage.php';
require_once __DIR__ . '/../../app/models/Database.php';

class RoomController {
    private $db;
    private $room;
    private $roomAmenity;
    private $roomGalleryImage;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->room = new Room($this->db);
        $this->roomAmenity = new RoomAmenity($this->db);
        $this->roomGalleryImage = new RoomGalleryImage($this->db);
    }

    // Get all rooms
    public function getAllRooms() {
        $stmt = $this->room->readAll();
        $rooms = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $room_item = [
                "id" => $id,
                "branch_id" => $branch_id,
                "branch_name" => $branch_name,
                "name" => $name,
                "description" => $description,
                "price" => $price,
                "capacity" => $capacity,
                "image" => $image,
                "is_featured" => $is_featured,
                "is_popular" => $is_popular,
                "status" => $status ?? 'available',
                "created_at" => $created_at,
                "updated_at" => $updated_at,
                "amenities" => $this->getRoomAmenities($id),
                "gallery_images" => $this->getRoomGalleryImages($id)
            ];
            
            array_push($rooms, $room_item);
        }
        
        return $rooms;
    }
    
    // Get all rooms with pagination
    public function getAllRoomsPaginated($offset, $limit, $status = '') {
        $stmt = $this->room->readAllPaginated($offset, $limit, $status);
        $rooms = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $room_item = [
                "id" => $id,
                "branch_id" => $branch_id,
                "branch_name" => $branch_name,
                "name" => $name,
                "description" => $description,
                "price" => $price,
                "capacity" => $capacity,
                "image" => $image,
                "is_featured" => $is_featured,
                "is_popular" => $is_popular,
                "status" => $status ?? 'available',
                "created_at" => $created_at,
                "updated_at" => $updated_at,
                "amenities" => $this->getRoomAmenities($id),
                "gallery_images" => $this->getRoomGalleryImages($id)
            ];
            
            array_push($rooms, $room_item);
        }
        
        return $rooms;
    }
    
    // Count total rooms
    public function countRooms($status = '') {
        return $this->room->countAll($status);
    }
    
    // Count rooms by status
    public function countRoomsByStatus($status) {
        return $this->room->countByStatus($status);
    }
    
    // Count rooms by branch
    public function countRoomsByBranch($branch_id, $status = '') {
        return $this->room->countByBranch($branch_id, $status);
    }

    // Get rooms by branch
    public function getRoomsByBranch($branch_id) {
        $this->room->branch_id = $branch_id;
        $stmt = $this->room->readByBranch();
        $rooms = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $room_item = [
                "id" => $id,
                "branch_id" => $branch_id,
                "branch_name" => $branch_name,
                "name" => $name,
                "description" => $description,
                "price" => $price,
                "capacity" => $capacity,
                "image" => $image,
                "is_featured" => $is_featured,
                "is_popular" => $is_popular,
                "status" => $status ?? 'available',
                "created_at" => $created_at,
                "updated_at" => $updated_at,
                "amenities" => $this->getRoomAmenities($id)
            ];
            
            array_push($rooms, $room_item);
        }
        
        return $rooms;
    }
    
    // Get rooms by branch with pagination
    public function getRoomsByBranchPaginated($branch_id, $offset, $limit, $status = '') {
        $stmt = $this->room->readByBranchPaginated($branch_id, $offset, $limit, $status);
        $rooms = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $room_item = [
                "id" => $id,
                "branch_id" => $branch_id,
                "branch_name" => $branch_name,
                "name" => $name,
                "description" => $description,
                "price" => $price,
                "capacity" => $capacity,
                "image" => $image,
                "is_featured" => $is_featured,
                "is_popular" => $is_popular,
                "status" => $status ?? 'available',
                "created_at" => $created_at,
                "updated_at" => $updated_at,
                "amenities" => $this->getRoomAmenities($id)
            ];
            
            array_push($rooms, $room_item);
        }
        
        return $rooms;
    }

    // Get single room
    public function getRoom($id) {
        $this->room->id = $id;
        
        if ($this->room->readOne()) {
            $room = [
                "id" => $this->room->id,
                "branch_id" => $this->room->branch_id,
                "name" => $this->room->name,
                "description" => $this->room->description,
                "price" => $this->room->price,
                "capacity" => $this->room->capacity,
                "image" => $this->room->image,
                "is_featured" => $this->room->is_featured,
                "is_popular" => $this->room->is_popular,
                "status" => $this->room->status,
                "created_at" => $this->room->created_at,
                "updated_at" => $this->room->updated_at,
                "amenities" => $this->getRoomAmenities($id),
                "gallery_images" => $this->getRoomGalleryImages($id)
            ];
            
            return $room;
        }
        
        return null;
    }

    // Get room amenities
    private function getRoomAmenities($room_id) {
        $this->roomAmenity->room_id = $room_id;
        $stmt = $this->roomAmenity->readByRoom();
        $amenities = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $amenity_item = [
                "id" => $id,
                "name" => $name,
                "icon" => $icon
            ];
            
            array_push($amenities, $amenity_item);
        }
        
        return $amenities;
    }

    // Get room gallery images
    public function getRoomGalleryImages($room_id) {
        $stmt = $this->roomGalleryImage->getByRoom($room_id);
        $images = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $image_item = [
                "id" => $id,
                "room_id" => $room_id,
                "image_path" => $image_path,
                "alt_text" => $alt_text,
                "description" => $description,
                "is_main" => $is_main,
                "display_order" => $display_order,
                "created_at" => $created_at,
                "updated_at" => $updated_at
            ];
            
            array_push($images, $image_item);
        }
        
        return $images;
    }

    // Get main image for a room
    public function getRoomMainImage($room_id) {
        $stmt = $this->roomGalleryImage->getMainImage($room_id);
        
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            return [
                "id" => $id,
                "room_id" => $room_id,
                "image_path" => $image_path,
                "alt_text" => $alt_text,
                "description" => $description,
                "is_main" => $is_main,
                "display_order" => $display_order,
                "created_at" => $created_at,
                "updated_at" => $updated_at
            ];
        }
        
        return null;
    }

    // Create room
    public function createRoom($data) {
        $this->room->branch_id = $data['branch_id'];
        $this->room->name = $data['name'];
        $this->room->description = $data['description'];
        $this->room->price = $data['price'];
        $this->room->capacity = $data['capacity'];
        $this->room->image = $data['image'] ?? null;
        $this->room->is_featured = $data['is_featured'] ?? 0;
        $this->room->is_popular = $data['is_popular'] ?? 0;
        $this->room->status = $data['status'] ?? 'available';
        
        if ($this->room->create()) {
            // Get the last inserted ID
            $room_id = $this->db->lastInsertId();
            
            // Add amenities if provided
            if (isset($data['amenities']) && is_array($data['amenities'])) {
                foreach ($data['amenities'] as $amenity_id) {
                    $this->roomAmenity->room_id = $room_id;
                    $this->roomAmenity->amenity_id = $amenity_id;
                    $this->roomAmenity->create();
                }
            }
            
            return true;
        }
        
        return false;
    }

    // Update room
    public function updateRoom($id, $data) {
        $this->room->id = $id;
        
        // Check if room exists
        if (!$this->room->readOne()) {
            return false;
        }
        
        // Update only specific fields for edit page
        if (isset($data['name'])) $this->room->name = $data['name'];
        if (isset($data['description'])) $this->room->description = $data['description'];
        if (isset($data['price'])) $this->room->price = $data['price'];
        if (isset($data['status'])) $this->room->status = $data['status'];
        
        if ($this->room->update()) {
            return true;
        }
        
        return false;
    }

    // Update full room details
    public function updateFullRoom($id, $data) {
        $this->room->id = $id;
        
        // Check if room exists
        if (!$this->room->readOne()) {
            return false;
        }
        
        $this->room->branch_id = $data['branch_id'] ?? $this->room->branch_id;
        $this->room->name = $data['name'] ?? $this->room->name;
        $this->room->description = $data['description'] ?? $this->room->description;
        $this->room->price = $data['price'] ?? $this->room->price;
        $this->room->capacity = $data['capacity'] ?? $this->room->capacity;
        $this->room->image = $data['image'] ?? $this->room->image;
        $this->room->is_featured = $data['is_featured'] ?? $this->room->is_featured;
        $this->room->is_popular = $data['is_popular'] ?? $this->room->is_popular;
        $this->room->status = $data['status'] ?? $this->room->status;
        
        if ($this->room->updateFull()) {
            // Update amenities if provided
            if (isset($data['amenities']) && is_array($data['amenities'])) {
                // First, remove all existing amenities
                $this->roomAmenity->room_id = $id;
                $stmt = $this->roomAmenity->readByRoom();
                
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $this->roomAmenity->amenity_id = $row['id'];
                    $this->roomAmenity->delete();
                }
                
                // Then add new amenities
                foreach ($data['amenities'] as $amenity_id) {
                    $this->roomAmenity->room_id = $id;
                    $this->roomAmenity->amenity_id = $amenity_id;
                    $this->roomAmenity->create();
                }
            }
            
            return true;
        }
        
        return false;
    }

    // Delete room
    public function deleteRoom($id) {
        $this->room->id = $id;
        
        if ($this->room->delete()) {
            return true;
        }
        
        return false;
    }

    // Get featured rooms
    public function getFeaturedRooms() {
        $stmt = $this->room->readFeatured();
        $rooms = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $room_item = [
                "id" => $id,
                "branch_id" => $branch_id,
                "branch_name" => $branch_name,
                "name" => $name,
                "description" => $description,
                "price" => $price,
                "capacity" => $capacity,
                "image" => $image,
                "is_featured" => $is_featured,
                "is_popular" => $is_popular,
                "status" => $status ?? 'available',
                "created_at" => $created_at,
                "updated_at" => $updated_at,
                "amenities" => $this->getRoomAmenities($id)
            ];
            
            array_push($rooms, $room_item);
        }
        
        return $rooms;
    }

    // Get popular rooms
    public function getPopularRooms() {
        $stmt = $this->room->readPopular();
        $rooms = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $room_item = [
                "id" => $id,
                "branch_id" => $branch_id,
                "branch_name" => $branch_name,
                "name" => $name,
                "description" => $description,
                "price" => $price,
                "capacity" => $capacity,
                "image" => $image,
                "is_featured" => $is_featured,
                "is_popular" => $is_popular,
                "status" => $status ?? 'available',
                "created_at" => $created_at,
                "updated_at" => $updated_at,
                "amenities" => $this->getRoomAmenities($id)
            ];
            
            array_push($rooms, $room_item);
        }
        
        return $rooms;
    }

    // Get available rooms
    public function getAvailableRooms() {
        $stmt = $this->room->readAvailable();
        $rooms = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $room_item = [
                "id" => $id,
                "branch_id" => $branch_id,
                "branch_name" => $branch_name,
                "name" => $name,
                "description" => $description,
                "price" => $price,
                "capacity" => $capacity,
                "image" => $image,
                "is_featured" => $is_featured,
                "is_popular" => $is_popular,
                "status" => 'available',
                "created_at" => $created_at,
                "updated_at" => $updated_at,
                "amenities" => $this->getRoomAmenities($id)
            ];
            
            array_push($rooms, $room_item);
        }
        
        return $rooms;
    }

    // Get rooms under maintenance
    public function getMaintenanceRooms() {
        $stmt = $this->room->readMaintenance();
        $rooms = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            
            $room_item = [
                "id" => $id,
                "branch_id" => $branch_id,
                "branch_name" => $branch_name,
                "name" => $name,
                "description" => $description,
                "price" => $price,
                "capacity" => $capacity,
                "image" => $image,
                "is_featured" => $is_featured,
                "is_popular" => $is_popular,
                "status" => 'maintenance',
                "created_at" => $created_at,
                "updated_at" => $updated_at,
                "amenities" => $this->getRoomAmenities($id)
            ];
            
            array_push($rooms, $room_item);
        }
        
        return $rooms;
    }
}
?>
