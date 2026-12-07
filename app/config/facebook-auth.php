<?php
// facebook-auth.php - Place this in your config folder

// Suppress deprecation warnings
error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING);

// Require the Facebook SDK
require_once __DIR__ . '/../../vendor/autoload.php';

// Use Facebook SDK classes
use Facebook\Facebook;
use Facebook\Exceptions\FacebookResponseException;
use Facebook\Exceptions\FacebookSDKException;

// Create Facebook client
function createFacebookClient() {
    $fb = new Facebook([
        'app_id' => getenv('FACEBOOK_APP_ID') ?: '', // Your Facebook App ID
        'app_secret' => getenv('FACEBOOK_APP_SECRET') ?: '', // Your Facebook App Secret
        'default_graph_version' => 'v18.0',
    ]);
    
    return $fb;
}

// Define the getFacebookClient function
function getFacebookClient() {
    return createFacebookClient(); // Call the existing function to create the client
}

// Get Facebook login URL
function getFacebookLoginUrl() {
    try {
        $fb = getFacebookClient();
        $helper = $fb->getRedirectLoginHelper();
        
        // IMPORTANT: Only request public_profile permission initially
        $permissions = ['public_profile'];
        
        // Generate the login URL
        return $helper->getLoginUrl(getenv('FACEBOOK_REDIRECT_URI') ?: '', $permissions);
    } catch (Exception $e) {
        error_log('Facebook Auth Error: ' . $e->getMessage());
        return '#error-creating-auth-url';
    }
}

// Get Facebook user info from access token
function getFacebookUserInfo($accessToken) {
    try {
        $fb = getFacebookClient();
        
        // Get user profile data - only request fields available with public_profile
        $response = $fb->get('/me?fields=id,first_name,last_name,picture', $accessToken);
        $user = $response->getGraphUser();
        
        // Create a placeholder email if not available
        $email = null;
        try {
            $email = $user->getEmail();
        } catch (Exception $e) {
            // Email not available, create a placeholder
            $email = 'facebook_' . $user->getId() . '@placeholder.com';
            error_log('Facebook email not available, using placeholder: ' . $email);
        }
        
        // Return user data in the same format as Google for consistency
        return [
            'id' => $user->getId(),
            'email' => $email,
            'first_name' => $user->getFirstName(),
            'last_name' => $user->getLastName(),
            'picture' => $user->getPicture()->getUrl() ?? null,
            'verified_email' => true // Facebook doesn't provide this directly
        ];
    } catch(FacebookResponseException $e) {
        // Graph API returned an error
        error_log('Facebook Graph API Error: ' . $e->getMessage());
        throw new Exception('Facebook API Error: ' . $e->getMessage());
    } catch(FacebookSDKException $e) {
        // SDK returned an error
        error_log('Facebook SDK Error: ' . $e->getMessage());
        throw new Exception('Facebook SDK Error: ' . $e->getMessage());
    } catch(Exception $e) {
        error_log('Facebook User Info Error: ' . $e->getMessage());
        throw $e; // Re-throw to be handled by the caller
    }
}