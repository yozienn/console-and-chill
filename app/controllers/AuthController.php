<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new User($db);
    }
    
    /**
     * Handle user login
     * @param array $data Login form data
     * @return array Result with status and message
     */
    public function login($data) {
        $result = [
            'success' => false,
            'message' => '',
            'errors' => []
        ];
        
        // Validate email
        if (empty($data['email'])) {
            $result['errors']['email'] = 'Email is required';
        } else {
            $email = $this->sanitizeInput($data['email']);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $result['errors']['email'] = 'Invalid email format';
            }
        }
        
        // Validate password
        if (empty($data['password'])) {
            $result['errors']['password'] = 'Password is required';
        }
        
        // If no validation errors, attempt login
        if (empty($result['errors'])) {
            $user = $this->userModel->findByEmail($email);
            
            if ($user && password_verify($data['password'], $user['password'])) {
                // Password is correct, set session variables
                $_SESSION['loggedin'] = true;
                $_SESSION['id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['phone'] = $user['phone'];
                $_SESSION['street_address'] = $user['street_address'];
                $_SESSION['barangay'] = $user['barangay'];
                $_SESSION['city'] = $user['city'];
                $_SESSION['province'] = $user['province'];
                $_SESSION['postal_code'] = $user['postal_code'];
                $_SESSION['country'] = $user['country'];
                $_SESSION['role'] = $user['role']; // Add user role to session
                
                $result['success'] = true;
                $result['message'] = 'Login successful';
            } else {
                $result['message'] = 'Invalid email or password. Please try again.';
            }
        }
        
        return $result;
    }
    
    /**
     * Handle user registration
     * @param array $data Registration form data
     * @return array Result with status and message
     */
    public function register($data) {
        $result = [
            'success' => false,
            'message' => '',
            'errors' => []
        ];
        
        // Validate first name
        if (empty($data['firstName'])) {
            $result['errors']['firstName'] = 'First name is required';
        } else {
            $data['firstName'] = $this->sanitizeInput($data['firstName']);
        }
        
        // Validate last name
        if (empty($data['lastName'])) {
            $result['errors']['lastName'] = 'Last name is required';
        } else {
            $data['lastName'] = $this->sanitizeInput($data['lastName']);
        }
        
        // Validate email
        if (empty($data['email'])) {
            $result['errors']['email'] = 'Email is required';
        } else {
            $data['email'] = $this->sanitizeInput($data['email']);
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $result['errors']['email'] = 'Invalid email format';
            } else {
                // Check if email already exists
                $existingUser = $this->userModel->findByEmail($data['email']);
                if ($existingUser) {
                    $result['errors']['email'] = 'This email is already registered. Please use a different email or login.';
                }
            }
        }
        
        // Validate phone - Updated for Philippines format (11 digits with +63 prefix)
        if (empty($data['phone'])) {
            $result['errors']['phone'] = 'Phone number is required';
        } else {
            $data['phone'] = $this->sanitizeInput($data['phone']);
            // Remove any spaces, dashes, or other non-numeric characters except the + sign
            $cleanPhone = preg_replace('/[^0-9+]/', '', $data['phone']);
            
            // Check if it starts with +63 and has exactly 13 characters (+63 + 10 digits)
            if (!preg_match('/^\+63[0-9]{10}$/', $cleanPhone)) {
                $result['errors']['phone'] = 'Please enter a valid Philippines phone number (+63 followed by 10 digits)';
            } else {
                $data['phone'] = $cleanPhone; // Store the cleaned phone number
            }
        }
        
        // Validate password - Updated to require 8 characters and 1 special character
        if (empty($data['password'])) {
            $result['errors']['password'] = 'Password is required';
        } else {
            // Check password length
            if (strlen($data['password']) < 8) {
                $result['errors']['password'] = 'Password must be at least 8 characters';
            }
            
            // Check for at least one special character
            if (!preg_match('/[^a-zA-Z0-9]/', $data['password'])) {
                $result['errors']['password'] = 'Password must contain at least one special character';
            }
        }
        
        // Validate confirm password
        if (empty($data['confirmPassword'])) {
            $result['errors']['confirmPassword'] = 'Please confirm your password';
        } else if ($data['password'] !== $data['confirmPassword']) {
            $result['errors']['confirmPassword'] = 'Passwords do not match';
        }
        
        // If no errors, process registration
        if (empty($result['errors'])) {
            if ($this->userModel->create($data)) {
                $result['success'] = true;
                $result['message'] = 'Registration successful! Please login with your credentials.';
            } else {
                $result['message'] = 'Registration failed. Please try again later.';
            }
        }
        
        return $result;
    }
    
    /**
     * Log out user
     */
    public function logout() {
        // Unset all session variables
        $_SESSION = [];
        
        // If it's desired to kill the session, also delete the session cookie.
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Finally, destroy the session.
        session_destroy();
    }
    
    /**
     * Handle forgot password request
     * @param string $email User email
     * @return array Result with status, message, and token info
     */
    public function forgotPassword($email) {
        $result = [
            'success' => false,
            'message' => '',
            'showOtpForm' => false,
            'errors' => []
        ];
        
        // Validate email
        if (empty($email)) {
            $result['errors']['email'] = 'Email is required';
            return $result;
        }
        
        $email = $this->sanitizeInput($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $result['errors']['email'] = 'Invalid email format';
            return $result;
        }
        
        // Check if email exists
        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            $result['errors']['email'] = 'No account found with that email address.';
            return $result;
        }
        
        // Create password reset token
        $tokenData = $this->userModel->createPasswordResetToken($email);
        if (!$tokenData) {
            $result['errors']['email'] = 'System error: Unable to process reset request. Please contact support.';
            return $result;
        }
        
        // Email content
        $subject = "Password Reset OTP - Console and Chill";
        $message = "Hello,\n\n";
        $message .= "You have requested to reset your password. Your OTP code is:\n\n";
        $message .= $tokenData['token'] . "\n\n";
        $message .= "This code will expire in 15 minutes.\n\n";
        $message .= "If you did not request this, please ignore this email and your password will remain unchanged.\n\n";
        $message .= "Regards,\nConsole and Chill Team";
        $headers = "From: contact@example.com";
        
        // Try to send email
        $mailSent = mail($email, $subject, $message, $headers);
        
        if ($mailSent) {
            $result['success'] = true;
            $result['showOtpForm'] = true;
            $result['message'] = "An OTP has been sent to your email address. Please check your inbox and spam folder.";
        } else {
            // If mail() fails, log the error and show a message
            error_log("Failed to send OTP email to $email");
            
            // For demonstration purposes, show the OTP directly
            // In production, you would want to handle this differently
            $result['success'] = true;
            $result['showOtpForm'] = true;
            $result['message'] = "Email sending failed. For testing purposes, here is your OTP: " . $tokenData['token'];
        }
        
        return $result;
    }
    
    /**
     * Verify OTP for password reset
     * @param string $email User email
     * @param string $otp OTP code
     * @return array Result with status and message
     */
    public function verifyOtp($email, $otp) {
        $result = [
            'success' => false,
            'message' => '',
            'showResetForm' => false,
            'errors' => []
        ];
        
        // Validate OTP
        if (empty($otp)) {
            $result['errors']['otp'] = 'OTP is required';
            return $result;
        }
        
        $otp = $this->sanitizeInput($otp);
        
        // Verify OTP
        if ($this->userModel->verifyPasswordResetToken($email, $otp)) {
            $result['success'] = true;
            $result['showResetForm'] = true;
        } else {
            $result['errors']['otp'] = 'Invalid or expired OTP. Please try again.';
        }
        
        return $result;
    }
    
    /**
     * Reset password
     * @param string $email User email
     * @param string $token Reset token
     * @param string $password New password
     * @param string $confirmPassword Confirm new password
     * @return array Result with status and message
     */
    public function resetPassword($email, $token, $password, $confirmPassword) {
        $result = [
            'success' => false,
            'message' => '',
            'errors' => []
        ];
        
        // Validate password
        if (empty($password)) {
            $result['errors']['password'] = 'Password is required';
        } else {
            // Check password length
            if (strlen($password) < 8) {
                $result['errors']['password'] = 'Password must be at least 8 characters';
            }
            
            // Check for at least one special character
            if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
                $result['errors']['password'] = 'Password must contain at least one special character';
            }
        }
        
        // Validate confirm password
        if (empty($confirmPassword)) {
            $result['errors']['confirmPassword'] = 'Please confirm your password';
        } else if ($password !== $confirmPassword) {
            $result['errors']['confirmPassword'] = 'Passwords do not match';
        }
        
        // If no validation errors, reset password
        if (empty($result['errors'])) {
            if ($this->userModel->resetPassword($email, $token, $password)) {
                $result['success'] = true;
                $result['message'] = 'Your password has been reset successfully. You can now login with your new password.';
            } else {
                $result['errors']['password'] = 'Failed to update password. Please try again.';
            }
        }
        
        return $result;
    }
    
    /**
     * Reset password by token (for reset-password.php)
     * @param string $token Reset token
     * @param string $password New password
     * @param string $confirmPassword Confirm new password
     * @return array Result with status and message
     */
    public function resetPasswordByToken($token, $password, $confirmPassword) {
        $result = [
            'success' => false,
            'message' => '',
            'errors' => []
        ];
        
        // Verify token
        $user = $this->userModel->verifyToken($token);
        if (!$user) {
            $result['errors']['token'] = 'Invalid or expired reset link. Please request a new one.';
            return $result;
        }
        
        // Validate password
        if (empty($password)) {
            $result['errors']['password'] = 'Password is required';
        } else {
            // Check password length
            if (strlen($password) < 8) {
                $result['errors']['password'] = 'Password must be at least 8 characters';
            }
            
            // Check for at least one special character
            if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
                $result['errors']['password'] = 'Password must contain at least one special character';
            }
        }
        
        // Validate confirm password
        if (empty($confirmPassword)) {
            $result['errors']['confirmPassword'] = 'Please confirm your password';
        } else if ($password !== $confirmPassword) {
            $result['errors']['confirmPassword'] = 'Passwords do not match';
        } 
        
        // If no validation errors, reset password
        if (empty($result['errors'])) {
            if ($this->userModel->resetPasswordByToken($token, $password)) {
                $result['success'] = true;
                $result['message'] = 'Your password has been reset successfully. You can now login with your new password.';
            } else {
                $result['errors']['password'] = 'Failed to update password. Please try again.';
            }
        }
        
        return $result;
    }
    
    /**
     * Update user profile
     * @param int $userId User ID
     * @param array $data Profile data
     * @return array Result with status and message
     */
    public function updateProfile($userId, $data) {
        $result = [
            'success' => false,
            'message' => '',
            'errors' => []
        ];
        
        // Validate required fields
        $requiredFields = ['first_name', 'last_name', 'email', 'phone'];
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                $result['errors'][$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
            }
        }
        
        // Validate email format
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $result['errors']['email'] = 'Invalid email format';
        }
        
        // Validate phone format
        if (!empty($data['phone'])) {
            $cleanPhone = preg_replace('/[^0-9+]/', '', $data['phone']);
            if (!preg_match('/^\+63[0-9]{10}$/', $cleanPhone)) {
                $result['errors']['phone'] = 'Please enter a valid Philippines phone number (+63 followed by 10 digits)';
            } else {
                $data['phone'] = $cleanPhone;
            }
        }
        
        // If no validation errors, update profile
        if (empty($result['errors'])) {
            if ($this->userModel->updateProfile($userId, $data)) {
                $result['success'] = true;
                $result['message'] = 'Profile updated successfully.';
                
                // Update session variables
                $_SESSION['first_name'] = $data['first_name'];
                $_SESSION['last_name'] = $data['last_name'];
                $_SESSION['email'] = $data['email'];
                $_SESSION['phone'] = $data['phone'];
                $_SESSION['street_address'] = $data['street_address'];
                $_SESSION['barangay'] = $data['barangay'];
                $_SESSION['city'] = $data['city'];
                $_SESSION['province'] = $data['province'];
                $_SESSION['postal_code'] = $data['postal_code'];
                $_SESSION['country'] = $data['country'];
            } else {
                $result['message'] = 'Failed to update profile. Please try again.';
            }
        }
        
        return $result;
    }
    
    /**
     * Change user password
     * @param int $userId User ID
     * @param string $currentPassword Current password
     * @param string $newPassword New password
     * @param string $confirmPassword Confirm new password
     * @return array Result with status and message
     */
    public function changePassword($userId, $currentPassword, $newPassword, $confirmPassword) {
        $result = [
            'success' => false,
            'message' => '',
            'errors' => []
        ];
        
        // Validate current password
        if (empty($currentPassword)) {
            $result['errors']['currentPassword'] = 'Current password is required';
        }
        
        // Validate new password
        if (empty($newPassword)) {
            $result['errors']['newPassword'] = 'New password is required';
        } else {
            // Check password length
            if (strlen($newPassword) < 8) {
                $result['errors']['newPassword'] = 'Password must be at least 8 characters';
            }
            
            // Check for at least one special character
            if (!preg_match('/[^a-zA-Z0-9]/', $newPassword)) {
                $result['errors']['newPassword'] = 'Password must contain at least one special character';
            }
        }
        
        // Validate confirm password
        if (empty($confirmPassword)) {
            $result['errors']['confirmPassword'] = 'Please confirm your new password';
        } else if ($newPassword !== $confirmPassword) {
            $result['errors']['confirmPassword'] = 'Passwords do not match';
        }
        
        // If no validation errors, change password
        if (empty($result['errors'])) {
            if ($this->userModel->updatePassword($userId, $currentPassword, $newPassword)) {
                $result['success'] = true;
                $result['message'] = 'Password changed successfully.';
            } else {
                $result['errors']['currentPassword'] = 'Current password is incorrect.';
            }
        }
        
        return $result;
    }
    
    /**
     * Sanitize input data
     * @param string $data Input data
     * @return string Sanitized data
     */
    private function sanitizeInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    
    /**
     * Handle user registration via Google
     * @param array $userData User data from Google
     * @return array Result with status and message
     */
    public function registerWithGoogle($userData) {
        $result = [
            'success' => false,
            'message' => '',
            'errors' => [],
            'user_id' => null
        ];
        
        // Validate required fields
        if (empty($userData['email']) || empty($userData['firstName']) || empty($userData['lastName'])) {
            $result['errors'] = [
                'email' => empty($userData['email']) ? 'Email is required' : '',
                'firstName' => empty($userData['firstName']) ? 'First name is required' : '',
                'lastName' => empty($userData['lastName']) ? 'Last name is required' : ''
            ];
            $result['message'] = 'Missing required fields for Google registration';
            return $result;
        }
        
        try {
            // Check if user already exists by email
            $existingUser = $this->userModel->findByEmail($userData['email']);
            
            if ($existingUser) {
                // User exists, check if they have a Google ID
                if (empty($existingUser['google_id'])) {
                    // Update user with Google ID
                    $updateData = [
                        'google_id' => $userData['google_id']
                    ];
                    $this->userModel->updateUserById($existingUser['id'], $updateData);
                
                    // Log the update
                    error_log("Updated existing user {$existingUser['email']} with Google ID {$userData['google_id']}");
                }
            
                // Set session variables for the existing user
                $_SESSION['loggedin'] = true;
                $_SESSION['id'] = $existingUser['id'];
                $_SESSION['email'] = $existingUser['email'];
                $_SESSION['first_name'] = $existingUser['first_name'];
                $_SESSION['last_name'] = $existingUser['last_name'];
                $_SESSION['phone'] = $existingUser['phone'] ?? '';
                $_SESSION['street_address'] = $existingUser['street_address'] ?? '';
                $_SESSION['barangay'] = $existingUser['barangay'] ?? '';
                $_SESSION['city'] = $existingUser['city'] ?? '';
                $_SESSION['province'] = $existingUser['province'] ?? '';
                $_SESSION['postal_code'] = $existingUser['postal_code'] ?? '';
                $_SESSION['country'] = $existingUser['country'] ?? 'Philippines';
                $_SESSION['role'] = $existingUser['role'] ?? 'customer'; // Add role to session
            
                // Return success with existing user ID
                $result['success'] = true;
                $result['message'] = 'User already exists';
                $result['user_id'] = $existingUser['id'];
                return $result;
            }
        
            // Create new user
            if ($this->userModel->createGoogleUser($userData)) {
                $newUser = $this->userModel->findByEmail($userData['email']);
                
                // Set session variables for the new user
                $_SESSION['loggedin'] = true;
                $_SESSION['id'] = $newUser['id'];
                $_SESSION['email'] = $newUser['email'];
                $_SESSION['first_name'] = $newUser['first_name'];
                $_SESSION['last_name'] = $newUser['last_name'];
                $_SESSION['phone'] = $newUser['phone'] ?? '';
                $_SESSION['street_address'] = $newUser['street_address'] ?? '';
                $_SESSION['barangay'] = $newUser['barangay'] ?? '';
                $_SESSION['city'] = $newUser['city'] ?? '';
                $_SESSION['province'] = $newUser['province'] ?? '';
                $_SESSION['postal_code'] = $newUser['postal_code'] ?? '';
                $_SESSION['country'] = $newUser['country'] ?? 'Philippines';
                $_SESSION['role'] = $newUser['role'] ?? 'customer'; // Add role to session
                
                $result['success'] = true;
                $result['message'] = 'User registered successfully with Google';
                $result['user_id'] = $newUser['id'];
            
                // Log the creation
                error_log("Created new user {$userData['email']} with Google ID {$userData['google_id']}");
            } else {
                $result['message'] = 'Failed to register user with Google';
                error_log("Failed to create user with Google: " . print_r($userData, true));
            }
        
        } catch (Exception $e) {
            error_log('Google Registration Error: ' . $e->getMessage());
            $result['message'] = 'An error occurred during registration: ' . $e->getMessage();
        }
        
        return $result;
    }
    
    /**
 * Handle user registration via Facebook
 * @param array $userData User data from Facebook
 * @return array Result with status and message
 */
public function registerWithFacebook($userData) {
    $result = [
        'success' => false,
        'message' => '',
        'errors' => [],
        'user_id' => null
    ];
    
    // Validate required fields
    if (empty($userData['email']) || empty($userData['firstName']) || empty($userData['lastName'])) {
        $result['errors'] = [
            'email' => empty($userData['email']) ? 'Email is required' : '',
            'firstName' => empty($userData['firstName']) ? 'First name is required' : '',
            'lastName' => empty($userData['lastName']) ? 'Last name is required' : ''
        ];
        $result['message'] = 'Missing required fields for Facebook registration';
        return $result;
    }
    
    try {
        // Check if user already exists by email
        $existingUser = $this->userModel->findByEmail($userData['email']);
        
        if ($existingUser) {
            // User exists, check if they have a Facebook ID
            if (empty($existingUser['facebook_id'])) {
                // Update user with Facebook ID
                $updateData = [
                    'facebook_id' => $userData['facebook_id']
                ];
                $this->userModel->updateUserById($existingUser['id'], $updateData);
            
                // Log the update
                error_log("Updated existing user {$existingUser['email']} with Facebook ID {$userData['facebook_id']}");
            }
        
            // Set session variables for the existing user
            $_SESSION['loggedin'] = true;
            $_SESSION['id'] = $existingUser['id'];
            $_SESSION['email'] = $existingUser['email'];
            $_SESSION['first_name'] = $existingUser['first_name'];
            $_SESSION['last_name'] = $existingUser['last_name'];
            $_SESSION['phone'] = $existingUser['phone'] ?? '';
            $_SESSION['street_address'] = $existingUser['street_address'] ?? '';
            $_SESSION['barangay'] = $existingUser['barangay'] ?? '';
            $_SESSION['city'] = $existingUser['city'] ?? '';
            $_SESSION['province'] = $existingUser['province'] ?? '';
            $_SESSION['postal_code'] = $existingUser['postal_code'] ?? '';
            $_SESSION['country'] = $existingUser['country'] ?? 'Philippines';
            $_SESSION['role'] = $existingUser['role'] ?? 'customer'; // Add role to session
        
            // Return success with existing user ID
            $result['success'] = true;
            $result['message'] = 'User already exists';
            $result['user_id'] = $existingUser['id'];
            return $result;
        }
    
        // Create new user
        if ($this->userModel->createFacebookUser($userData)) {
            $newUser = $this->userModel->findByEmail($userData['email']);
            
            // Set session variables for the new user
            $_SESSION['loggedin'] = true;
            $_SESSION['id'] = $newUser['id'];
            $_SESSION['email'] = $newUser['email'];
            $_SESSION['first_name'] = $newUser['first_name'];
            $_SESSION['last_name'] = $newUser['last_name'];
            $_SESSION['phone'] = $newUser['phone'] ?? '';
            $_SESSION['street_address'] = $newUser['street_address'] ?? '';
            $_SESSION['barangay'] = $newUser['barangay'] ?? '';
            $_SESSION['city'] = $newUser['city'] ?? '';
            $_SESSION['province'] = $newUser['province'] ?? '';
            $_SESSION['postal_code'] = $newUser['postal_code'] ?? '';
            $_SESSION['country'] = $newUser['country'] ?? 'Philippines';
            $_SESSION['role'] = $newUser['role'] ?? 'customer'; // Add role to session
            
            $result['success'] = true;
            $result['message'] = 'User registered successfully with Facebook';
            $result['user_id'] = $newUser['id'];
        
            // Log the creation
            error_log("Created new user {$userData['email']} with Facebook ID {$userData['facebook_id']}");
        } else {
            $result['message'] = 'Failed to register user with Facebook';
            error_log("Failed to create user with Facebook: " . print_r($userData, true));
        }
    
    } catch (Exception $e) {
        error_log('Facebook Registration Error: ' . $e->getMessage());
        $result['message'] = 'An error occurred during registration: ' . $e->getMessage();
    }
    
    return $result;
}
}

?>