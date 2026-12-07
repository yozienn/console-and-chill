<?php
// Google OAuth Configuration
require_once __DIR__ . '/../../vendor/autoload.php';

// Use namespaced classes to avoid editor highlighting issues
function createGoogleClient() {
    $client = new Google\Client();
    $client->setClientId(getenv('GOOGLE_CLIENT_ID') ?: '');
    $client->setClientSecret(getenv('GOOGLE_CLIENT_SECRET') ?: '');
    $client->setRedirectUri(getenv('GOOGLE_REDIRECT_URI') ?: '');
    $client->addScope("email");
    $client->addScope("profile");
    
    // Add state parameter for CSRF protection
    $client->setState(bin2hex(random_bytes(16)));
    
    // Add access_type and prompt parameters to request refresh token
    $client->setAccessType('offline');
    $client->setPrompt('consent');
    
    return $client;
}

// Define the getGoogleClient function
function getGoogleClient() {
    return createGoogleClient(); // Call the existing function to create the client
}

// Get Google login URL
function getGoogleLoginUrl() {
    try {
        $client = getGoogleClient();
        return $client->createAuthUrl();
    } catch (Exception $e) {
        error_log('Google Auth Error: ' . $e->getMessage());
        return '#error-creating-auth-url';
    }
}

// Get Google user info from auth code
function getGoogleUserInfo($authCode) {
    try {
        $client = getGoogleClient();
        
        // Exchange auth code for access token
        $token = $client->fetchAccessTokenWithAuthCode($authCode);
        
        if (isset($token['error'])) {
            throw new Exception('Token Error: ' . $token['error_description'] ?? $token['error']);
        }
        
        $client->setAccessToken($token);
        
        // Get user info
        $oauth2 = new Google\Service\Oauth2($client);
        $userInfo = $oauth2->userinfo->get();
        
        return [
            'id' => $userInfo->getId(),
            'email' => $userInfo->getEmail(),
            'first_name' => $userInfo->getGivenName(),
            'last_name' => $userInfo->getFamilyName(),
            'picture' => $userInfo->getPicture(),
            'verified_email' => $userInfo->getVerifiedEmail()
        ];
    } catch (Exception $e) {
        error_log('Google User Info Error: ' . $e->getMessage());
        throw $e; // Re-throw to be handled by the caller
    }
}
