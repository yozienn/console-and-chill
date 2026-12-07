<?php
// Define base paths
if (!defined('APPROOT')) {
    define('APPROOT', dirname(dirname(__FILE__)));
}
define('VIEWS_PATH', APPROOT . '/views');

// Create the config array
$config = [
    'db_host' => getenv('DB_HOST') ?: '127.0.0.1',
    'db_name' => getenv('DB_NAME') ?: 'consoleandchill',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => (getenv('DB_PASS') !== false ? getenv('DB_PASS') : ''),
    'base_url' => getenv('APP_URL') ?: '/CAC',
    'site_name' => 'Console and Chill',
    'email' => [
        'from_address' => getenv('SMTP_FROM') ?: 'noreply@example.com',
        'from_name' => 'Console and Chill'
    ]
];

// Make config globally accessible
global $config;

// Function to get config values
function config($key, $default = null) {
    global $config;
    return isset($config[$key]) ? $config[$key] : $default;
}

// Return the config array for require_once usage
return $config;
