<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session ONCE
session_start();

// Include necessary files
require_once __DIR__ . '/../../config/db_connect.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../controllers/AuthController.php';
require_once __DIR__ . '/../../config/google-auth.php';

// Log the start of the callback process
error_log('Google callback started: ' . date('Y-m-d H:i:s'));
error_log('Session ID: ' . session_id());

// Create AuthController instance
$authController = new AuthController($conn);

// Check if we have an authorization code
if (isset($_GET['code'])) {
    // Log the auth code (partially masked for security)
    $codeLength = strlen($_GET['code']);
    $maskedCode = substr($_GET['code'], 0, 5) . '...' . substr($_GET['code'], -5);
    error_log('Google Auth Code received: ' . $maskedCode . ' (length: ' . $codeLength . ')');

    try {
        // Get user info from Google
        $googleUser = getGoogleUserInfo($_GET['code']);

        // Log the Google user info (without sensitive data)
        error_log('Google User Info received: ' . json_encode([
            'id' => substr($googleUser['id'], 0, 5) . '...',
            'email' => $googleUser['email'],
            'first_name' => $googleUser['first_name'],
            'last_name' => $googleUser['last_name'],
            'verified_email' => $googleUser['verified_email'] ? 'yes' : 'no'
        ]));
        
        // Check if user exists in our database
        $user = new User($conn);
        
        // First try to find by Google ID
        $existingUser = $user->findByGoogleId($googleUser['id']);
        
        // If not found by Google ID, try by email
        if (!$existingUser) {
            $existingUser = $user->findByEmail($googleUser['email']);
        }
        
        if ($existingUser) {
            // Log successful login
            error_log('User exists, logging in: ' . $existingUser['email']);

            // User exists, log them in
            $_SESSION["loggedin"] = true;
            $_SESSION["id"] = $existingUser['id'];
            $_SESSION["email"] = $existingUser['email'];
            $_SESSION["first_name"] = $existingUser['first_name'];
            $_SESSION["last_name"] = $existingUser['last_name'];
            $_SESSION["phone"] = $existingUser['phone'] ?? '';
            $_SESSION["street_address"] = $existingUser['street_address'] ?? '';
            $_SESSION["barangay"] = $existingUser['barangay'] ?? '';
            $_SESSION["city"] = $existingUser['city'] ?? '';
            $_SESSION["province"] = $existingUser['province'] ?? '';
            $_SESSION["postal_code"] = $existingUser['postal_code'] ?? '';
            $_SESSION["country"] = $existingUser['country'] ?? 'Philippines';
            
            // Update Google ID if not already set
            if (empty($existingUser['google_id'])) {
                $updateData = ['google_id' => $googleUser['id']];
                $user->updateUserById($existingUser['id'], $updateData);
                error_log('Updated Google ID for existing user: ' . $existingUser['email']);
            }
            
            // Make sure to flush and close the session before redirecting
            session_write_close();
            
            // Redirect to home page - Use absolute URL
            error_log('Redirecting to home page after successful login');
            header("Location: " . $config['base_url'] . "/public/index.php");
            exit;
        } else {
            // Log new user registration
            error_log('User does not exist, registering: ' . $googleUser['email']);

            // User doesn't exist, register them
            // Make sure all required fields are provided
            $userData = [
                'firstName' => $googleUser['first_name'] ?? '',
                'lastName' => $googleUser['last_name'] ?? '',
                'email' => $googleUser['email'] ?? '',
                'phone' => '', // Google doesn't provide phone
                'password' => bin2hex(random_bytes(16)), // Generate a random password
                'google_id' => $googleUser['id'] ?? '',
                'confirmPassword' => bin2hex(random_bytes(16)) // Add this if your validation requires it
            ];
            
            // Log the user data being sent to registerWithGoogle
            error_log('Sending user data to registerWithGoogle: ' . json_encode(array_diff_key($userData, ['password' => '', 'confirmPassword' => ''])));
            
            // DIRECT REGISTRATION APPROACH - Bypass AuthController if it's causing issues
            try {
                // Create the user directly using the User model
                if ($user->createGoogleUser($userData)) {
                    // Get the newly created user
                    $newUser = $user->findByEmail($googleUser['email']);
                    
                    if ($newUser) {
                        // Set session variables
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $newUser['id'];
                        $_SESSION["email"] = $newUser['email'];
                        $_SESSION["first_name"] = $newUser['first_name'];
                        $_SESSION["last_name"] = $newUser['last_name'];
                        $_SESSION["phone"] = '';
                        
                        // Log successful registration
                        error_log('Successfully registered and logged in new Google user directly: ' . $userData['email']);
                        
                        // Redirect to home page
                        session_write_close();
                        header("Location: " . $config['base_url'] . "/public/index.php");
                        exit;
                    } else {
                        throw new Exception("User created but could not be retrieved");
                    }
                } else {
                    throw new Exception("Failed to create user directly");
                }
            } catch (Exception $e) {
                // If direct registration fails, log the error
                error_log('Direct Google user registration failed: ' . $e->getMessage());
                
                // Fall back to using AuthController
                $result = $authController->registerWithGoogle($userData);
                
                if ($result['success']) {
                    // Registration successful, log them in
                    $_SESSION["loggedin"] = true;
                    $_SESSION["id"] = $result['user_id'];
                    $_SESSION["email"] = $userData['email'];
                    $_SESSION["first_name"] = $userData['firstName'];
                    $_SESSION["last_name"] = $userData['lastName'];
                    
                    // Log successful registration and login
                    error_log('Successfully registered and logged in new Google user via AuthController: ' . $userData['email']);
                    
                    // Make sure to flush and close the session before redirecting
                    session_write_close();
                    
                    // Redirect to home page
                    header("Location: " . $config['base_url'] . "/public/index.php");
                    exit;
                } else {
                    // Registration failed
                    error_log('Failed to register Google user: ' . $result['message']);
                    $_SESSION['error'] = 'Failed to register with Google: ' . $result['message'];
                    session_write_close();
                    header("Location: " . $config['base_url'] . "/app/views/auth/login.php");
                    exit;
                }
            }
        }
    } catch (Exception $e) {
        // Handle error
        error_log('Google authentication error: ' . $e->getMessage());
        $_SESSION['error'] = 'Google authentication error: ' . $e->getMessage();
        session_write_close();
        header("Location: " . $config['base_url'] . "/app/views/auth/login.php");
        exit;
    }
} else {
    // No authorization code, redirect to login page
    error_log('No Google auth code received in callback');
    $_SESSION['error'] = 'Google authentication failed. Please try again.';
    session_write_close();
    header("Location: " . $config['base_url'] . "/app/views/auth/login.php");
    exit;
}
