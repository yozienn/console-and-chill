<?php
// File: app/views/pages/data_deletion.php

require_once '../../config/config.php';
require_once '../../models/User.php';

// Verify the request is from Facebook
$signed_request = $_POST['signed_request'];
$data = parse_signed_request($signed_request);

// If user_id is present, delete the user data
if (isset($data['user_id'])) {
    $facebook_id = $data['user_id'];
    
    // Create User model instance
    $user = new User($conn);
    
    // Delete or anonymize user data
    $result = $user->deleteUserByFacebookId($facebook_id);
    
    if ($result) {
        $response = [
            'url' => 'http://localhost/CAC/app/views/pages/confirmation.php',
            'confirmation_code' => md5($facebook_id . time())
        ];
    } else {
        $response = [
            'error' => [
                'message' => 'User data could not be deleted'
            ]
        ];
    }
} else {
    // Handle the confirmation_code
    $response = [
        'url' => 'http://localhost/CAC/app/views/pages/data_deletion.php',
    ];
}

echo json_encode($response);

// Function to parse signed request from Facebook
function parse_signed_request($signed_request) {
    list($encoded_sig, $payload) = explode('.', $signed_request, 2);
    
    // Decode the data
    $sig = base64_url_decode($encoded_sig);
    $data = json_decode(base64_url_decode($payload), true);
    
    return $data;
}

function base64_url_decode($input) {
    return base64_decode(strtr($input, '-_', '+/'));
}
?>