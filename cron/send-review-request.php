<?php
// This script should be run by a cron job daily

// Define constants
define('SITE_URL', 'http://localhost'); // Change to your site URL

// Autoload classes
spl_autoload_register(function ($class) {
    // Convert namespace to file path
    $class = str_replace('\\', '/', $class);
    $file = __DIR__ . '/../' . $class . '.php';
    
    if (file_exists($file)) {
        require_once $file;
    }
});

// Load Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';

// Initialize database connection
$database = new App\Core\Database();
$db = $database->getConnection();

// Initialize booking controller
$bookingController = new App\Controllers\BookingController($db);

// Send review requests
$bookingController->sendReviewRequests();