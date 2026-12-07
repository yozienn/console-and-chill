

<?php
// Include database connection
require_once __DIR__ . '/../../config/db_connect.php';

// Include User model and AuthController
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

// Create AuthController instance
$authController = new AuthController($conn);

// Log out the user
$authController->logout();

// Redirect to home page
header("Location: " . $config['base_url'] . "/public/index.php");
exit;
?>
