<?php
class User {
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * Create a new user    
     * @param array $data User data
     * @return bool Success status
     */
    /**
 * Find user by Facebook ID
 * @param string $facebookId Facebook user ID
 * @return array|false User data or false if not found
 */
public function findByFacebookId($facebookId) {
    try {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE facebook_id = :facebook_id");
        $stmt->bindParam(":facebook_id", $facebookId);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        return false;
    } catch (PDOException $e) {
        error_log("Error finding user by Facebook ID: " . $e->getMessage());
        return false;
    }
}

/**
 * Create a new user from Facebook authentication
 * @param array $data User data from Facebook
 * @return bool Success status
 */
public function createFacebookUser($data) {
    try {
        // Hash the password (even though it won't be used for login)
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
    
        // Prepare SQL statement with facebook_id field
        $stmt = $this->db->prepare("
            INSERT INTO users 
            (first_name, last_name, email, phone, password, facebook_id, created_at) 
            VALUES (:first_name, :last_name, :email, :phone, :password, :facebook_id, NOW())
        ");
        
        // Bind parameters
        $stmt->bindParam(":first_name", $data['firstName']);
        $stmt->bindParam(":last_name", $data['lastName']);
        $stmt->bindParam(":email", $data['email']);
        $stmt->bindParam(":phone", $data['phone']);
        $stmt->bindParam(":password", $hashedPassword);
        $stmt->bindParam(":facebook_id", $data['facebook_id']);
        
        // Execute statement
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error creating Facebook user: " . $e->getMessage());
        return false;
    }
}
    public function create($data) {
        try {
            // Hash password
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            
            // Prepare SQL statement
            $stmt = $this->db->prepare("
                INSERT INTO users (first_name, last_name, email, phone, password, created_at)
                VALUES (:first_name, :last_name, :email, :phone, :password, NOW())
            ");
            
            // Bind parameters
            $stmt->bindParam(':first_name', $data['firstName']);
            $stmt->bindParam(':last_name', $data['lastName']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':phone', $data['phone']);
            $stmt->bindParam(':password', $hashedPassword);
            
            // Execute statement
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error creating user: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create a new user from Google authentication
     * @param array $data User data from Google
     * @return bool Success status
     */
    public function createGoogleUser($data) {
        try {
            // Hash the password (even though it won't be used for login)
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
        
            // Prepare SQL statement with google_id field
            $stmt = $this->db->prepare("
                INSERT INTO users 
                (first_name, last_name, email, phone, password, google_id, created_at) 
                VALUES (:first_name, :last_name, :email, :phone, :password, :google_id, NOW())
            ");
            
            // Bind parameters
            $stmt->bindParam(":first_name", $data['firstName']);
            $stmt->bindParam(":last_name", $data['lastName']);
            $stmt->bindParam(":email", $data['email']);
            $stmt->bindParam(":phone", $data['phone']);
            $stmt->bindParam(":password", $hashedPassword);
            $stmt->bindParam(":google_id", $data['google_id']);
            
            // Execute statement
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error creating Google user: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Find user by email
     * @param string $email User email
     * @return array|bool User data or false if not found
     */
    public function findByEmail($email) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                return false;
            }
        } catch (PDOException $e) {
            error_log("Error finding user by email: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user by ID
     * @param int $id User ID
     * @return array|bool User data or false if not found
     */
    public function getUserById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                return false;
            }
        } catch (PDOException $e) {
            error_log("Error getting user by ID: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get total number of users
     * @return int Total number of users
     */
    public function getTotalUsers() {
        try {
            $sql = "SELECT COUNT(*) as total FROM users";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'];
        } catch (PDOException $e) {
            error_log("Error getting total users: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Update user profile
     * @param int $id User ID
     * @param array $data Profile data
     * @return bool Success status
     */
    public function updateProfile($id, $data) {
        try {
            $stmt = $this->db->prepare("
                UPDATE users SET 
                first_name = :first_name,
                last_name = :last_name,
                email = :email,
                phone = :phone,
                street_address = :street_address,
                barangay = :barangay,
                city = :city,
                province = :province,
                postal_code = :postal_code,
                country = :country,
                updated_at = NOW()
                WHERE id = :id
            ");
            
            // Bind parameters
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':first_name', $data['first_name']);
            $stmt->bindParam(':last_name', $data['last_name']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':phone', $data['phone']);
            $stmt->bindParam(':street_address', $data['street_address']);
            $stmt->bindParam(':barangay', $data['barangay']);
            $stmt->bindParam(':city', $data['city']);
            $stmt->bindParam(':province', $data['province']);
            $stmt->bindParam(':postal_code', $data['postal_code']);
            $stmt->bindParam(':country', $data['country']);
            
            // Execute statement
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error updating profile: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update user by ID with specific fields
     * @param int $id User ID
     * @param array $data Fields to update
     * @return bool Success status
     */
    public function updateUserById($id, $data) {
        try {
            // Build the SQL query dynamically based on the fields in $data
            $sql = "UPDATE users SET ";
            $updateFields = [];
            $params = [':id' => $id];
            
            foreach ($data as $field => $value) {
                $updateFields[] = "$field = :$field";
                $params[":$field"] = $value;
            }
            
            $sql .= implode(', ', $updateFields);
            $sql .= ", updated_at = NOW() WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            
            // Execute statement with all parameters
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Error updating user: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update user password
     * @param int $id User ID
     * @param string $currentPassword Current password
     * @param string $newPassword New password
     * @return bool Success status
     */
    public function updatePassword($id, $currentPassword, $newPassword) {
        try {
            // First, verify current password
            $stmt = $this->db->prepare("SELECT password FROM users WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (password_verify($currentPassword, $user['password'])) {
                    // Current password is correct, update to new password
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    
                    $updateStmt = $this->db->prepare("
                        UPDATE users SET 
                        password = :password,
                        updated_at = NOW()
                        WHERE id = :id
                    ");
                    
                    $updateStmt->bindParam(':password', $hashedPassword);
                    $updateStmt->bindParam(':id', $id);
                    
                    return $updateStmt->execute();
                } else {
                    // Current password is incorrect
                    return false;
                }
            } else {
                // User not found
                return false;
            }
        } catch (PDOException $e) {
            error_log("Error updating password: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create password reset token
     * @param string $email User email
     * @return array|bool Token data or false if failed
     */
    public function createPasswordResetToken($email) {
        try {
            // Generate a random 6-digit OTP
            $token = sprintf("%06d", mt_rand(1, 999999));
            $expiryTime = date('Y-m-d H:i:s', strtotime('+15 minutes'));
            
            // First, check if user exists
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() == 0) {
                return false; // User not found
            }
            
            // Delete any existing tokens for this email
            $deleteStmt = $this->db->prepare("DELETE FROM password_resets WHERE email = :email");
            $deleteStmt->bindParam(':email', $email);
            $deleteStmt->execute();
            
            // Insert new token
            $insertStmt = $this->db->prepare("
                INSERT INTO password_resets (email, token, expiry_time, created_at)
                VALUES (:email, :token, :expiry_time, NOW())
            ");
            
            $insertStmt->bindParam(':email', $email);
            $insertStmt->bindParam(':token', $token);
            $insertStmt->bindParam(':expiry_time', $expiryTime);
            
            if ($insertStmt->execute()) {
                return [
                    'token' => $token,
                    'expiry_time' => $expiryTime
                ];
            } else {
                return false;
            }
        } catch (PDOException $e) {
            error_log("Error creating password reset token: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Verify password reset token
     * @param string $email User email
     * @param string $token Reset token
     * @return bool Valid status
     */
    public function verifyPasswordResetToken($email, $token) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM password_resets 
                WHERE email = :email 
                AND token = :token 
                AND expiry_time > NOW()
            ");
            
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':token', $token);
            $stmt->execute();
            
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Error verifying password reset token: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Reset password using email and token
     * @param string $email User email
     * @param string $token Reset token
     * @param string $newPassword New password
     * @return bool Success status
     */
    public function resetPassword($email, $token, $newPassword) {
        try {
            // First verify token
            if (!$this->verifyPasswordResetToken($email, $token)) {
                return false;
            }
            
            // Hash new password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Update password
            $updateStmt = $this->db->prepare("
                UPDATE users SET 
                password = :password,
                updated_at = NOW()
                WHERE email = :email
            ");
            
            $updateStmt->bindParam(':password', $hashedPassword);
            $updateStmt->bindParam(':email', $email);
            
            if ($updateStmt->execute()) {
                // Delete used token
                $deleteStmt = $this->db->prepare("DELETE FROM password_resets WHERE email = :email");
                $deleteStmt->bindParam(':email', $email);
                $deleteStmt->execute();
                
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            error_log("Error resetting password: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Find user by Google ID
     * @param string $googleId Google user ID
     * @return array|false User data or false if not found
     */
    public function findByGoogleId($googleId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM users WHERE google_id = :google_id");
            $stmt->bindParam(":google_id", $googleId);
            $stmt->execute();
        
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error finding user by Google ID: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Reset password using token
     * @param string $token Reset token
     * @param string $newPassword New password
     * @return bool Success status
     */
    public function resetPasswordByToken($token, $newPassword) {
        // First, verify the token
        $stmt = $this->db->prepare("SELECT email FROM password_resets WHERE token = :token AND expiry_time > NOW()");
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $email = $stmt->fetchColumn(); // Get the email associated with the token
            
            // Hash the new password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Update the user's password
            $updateStmt = $this->db->prepare("UPDATE users SET password = :password WHERE email = :email");
            $updateStmt->bindParam(':password', $hashedPassword);
            $updateStmt->bindParam(':email', $email);
            
            if ($updateStmt->execute()) {
                // Delete the used token
                $deleteStmt = $this->db->prepare("DELETE FROM password_resets WHERE email = :email");
                $deleteStmt->bindParam(':email', $email);
                $deleteStmt->execute();
                
                return true; // Password reset successful
            }
        }
        
        return false; // Token invalid or password reset failed
    }

    /**
     * Verify token for password reset
     * @param string $token Reset token
     * @return bool Valid status
     */
    public function verifyToken($token) {
        try {
            $stmt = $this->db->prepare("SELECT email FROM password_resets WHERE token = :token AND expiry_time > NOW()");
            $stmt->bindParam(':token', $token);
            $stmt->execute();
            
            return $stmt->rowCount() > 0; // Returns true if token is valid and not expired
        } catch (PDOException $e) {
            error_log("Error verifying token: " . $e->getMessage());
            return false; // Return false on error
        }
    }



    
public function deleteUserByFacebookId($facebook_id) {
    try {
        // First, find the user with this Facebook ID
        $query = "SELECT id FROM users WHERE facebook_id = :facebook_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':facebook_id', $facebook_id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $user_id = $row['id'];
            
            // Option 1: Delete the user completely
            // $query = "DELETE FROM users WHERE id = :id";
            
            // Option 2: Anonymize the user data (better for maintaining referential integrity)
            $query = "UPDATE users SET 
                      name = 'Deleted User', 
                      email = 'deleted_" . $user_id . "@example.com', 
                      password = NULL, 
                      google_id = NULL, 
                      facebook_id = NULL, 
                      profile_picture = NULL, 
                      updated_at = NOW() 
                      WHERE id = :id";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $user_id);
            return $stmt->execute();
        }
        return false;
    } catch (PDOException $e) {
        error_log("Error deleting user by Facebook ID: " . $e->getMessage());
        return false;
    }
}

}



?>
