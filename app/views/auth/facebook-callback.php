<?php
// facebook-callback.php - Place this in your app/views/auth folder

// Suppress deprecation warnings to prevent "headers already sent" errors
error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING);

// Start session
session_start();

// Include necessary files
require_once __DIR__ . '/../../config/db_connect.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../controllers/AuthController.php';
require_once __DIR__ . '/../../config/facebook-auth.php';

// Log the start of the callback process
error_log('Facebook callback started: ' . date('Y-m-d H:i:s'));
error_log('Session ID: ' . session_id());

// Create AuthController instance
$authController = new AuthController($conn);

try {
    $fb = getFacebookClient();
    $helper = $fb->getRedirectLoginHelper();
    
    // Get access token
    try {
        $accessToken = $helper->getAccessToken();
    } catch(Facebook\Exceptions\FacebookResponseException $e) {
        // When Graph returns an error
        error_log('Graph returned an error: ' . $e->getMessage());
        $_SESSION['error'] = 'Facebook authentication error: ' . $e->getMessage();
        header("Location: " . $config['base_url'] . "/app/views/auth/login.php");
        exit;
    } catch(Facebook\Exceptions\FacebookSDKException $e) {
        // When validation fails or other local issues
        error_log('Facebook SDK returned an error: ' . $e->getMessage());
        $_SESSION['error'] = 'Facebook authentication error: ' . $e->getMessage();
        header("Location: " . $config['base_url'] . "/app/views/auth/login.php");
        exit;
    }
    
    if (!isset($accessToken)) {
        // No access token received
        error_log('No Facebook access token received in callback');
        $_SESSION['error'] = 'Facebook authentication failed. Please try again.';
        header("Location: " . $config['base_url'] . "/app/views/auth/login.php");
        exit;
    }
    
    // Get user info from Facebook
    $facebookUser = getFacebookUserInfo($accessToken);
    
    // Log the Facebook user info (without sensitive data)
    error_log('Facebook User Info received: ' . json_encode([
        'id' => substr($facebookUser['id'], 0, 5) . '...',
        'email' => $facebookUser['email'],
        'first_name' => $facebookUser['first_name'],
        'last_name' => $facebookUser['last_name']
    ]));
    
    // Check if user exists in our database
    $user = new User($conn);
    
    // First try to find by Facebook ID
    $existingUser = $user->findByFacebookId($facebookUser['id']);
    
    // If not found by Facebook ID, try by email
    if (!$existingUser && isset($facebookUser['email'])) {
        $existingUser = $user->findByEmail($facebookUser['email']);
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
        
        // Update Facebook ID if not already set
        if (empty($existingUser['facebook_id'])) {
            $updateData = ['facebook_id' => $facebookUser['id']];
            $user->updateUserById($existingUser['id'], $updateData);
            error_log('Updated Facebook ID for existing user: ' . $existingUser['email']);
        }
        
        // Make sure to flush and close the session before redirecting
        session_write_close();
        
        // Redirect to home page
        error_log('Redirecting to home page after successful login');
        header("Location: " . $config['base_url'] . "/public/index.php");
        exit;
    } else {
        // Log new user registration
        error_log('User does not exist, registering: ' . ($facebookUser['email'] ?? 'No email provided'));
        
        // User doesn't exist, register them
        $userData = [
            'firstName' => $facebookUser['first_name'] ?? '',
            'lastName' => $facebookUser['last_name'] ?? '',
            'email' => $facebookUser['email'] ?? '',
            'phone' => '', // Facebook doesn't provide phone
            'password' => bin2hex(random_bytes(16)), // Generate a random password
            'facebook_id' => $facebookUser['id'] ?? '',
            'confirmPassword' => bin2hex(random_bytes(16)) // Add this if your validation requires it
        ];
        
        // Log the user data being sent to registerWithFacebook
        error_log('Sending user data to registerWithFacebook: ' . json_encode(array_diff_key($userData, ['password' => '', 'confirmPassword' => ''])));
        
        // DIRECT REGISTRATION APPROACH - Similar to your Google implementation
        try {
            // Create the user directly using the User model
            if ($user->createFacebookUser($userData)) {
                // Get the newly created user
                $newUser = $user->findByEmail($userData['email']);
                
                if ($newUser) {
                    // Set session variables
                    $_SESSION["loggedin"] = true;
                    $_SESSION["id"] = $newUser['id'];
                    $_SESSION["email"] = $newUser['email'];
                    $_SESSION["first_name"] = $newUser['first_name'];
                    $_SESSION["last_name"] = $newUser['last_name'];
                    $_SESSION["phone"] = '';
                    
                    // Log successful registration
                    error_log('Successfully registered and logged in new Facebook user directly: ' . $userData['email']);
                    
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
            error_log('Direct Facebook user registration failed: ' . $e->getMessage());
            
            // Fall back to using AuthController
            $result = $authController->registerWithFacebook($userData);
            
            if ($result['success']) {
                // Registration successful, log them in
                $_SESSION["loggedin"] = true;
                $_SESSION["id"] = $result['user_id'];
                $_SESSION["email"] = $userData['email'];
                $_SESSION["first_name"] = $userData['firstName'];
                $_SESSION["last_name"] = $userData['lastName'];
                
                // Log successful registration and login
                error_log('Successfully registered and logged in new Facebook user via AuthController: ' . $userData['email']);
                
                // Make sure to flush and close the session before redirecting
                session_write_close();
                
                // Redirect to home page
                header("Location: " . $config['base_url'] . "/public/index.php");
                exit;
            } else {
                // Registration failed
                error_log('Failed to register Facebook user: ' . $result['message']);
                $_SESSION['error'] = 'Failed to register with Facebook: ' . $result['message'];
                session_write_close();
                header("Location: " . $config['base_url'] . "/app/views/auth/login.php");
                exit;
            }
        }
    }
} catch (Exception $e) {
    // Handle error
    error_log('Facebook authentication error: ' . $e->getMessage());
    $_SESSION['error'] = 'Facebook authentication error: ' . $e->getMessage();
    session_write_close();
    header("Location: " . $config['base_url'] . "/app/views/auth/login.php");
    exit;
}