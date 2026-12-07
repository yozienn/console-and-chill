<?php
session_start();

// Define constants
define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('APP_PATH', ROOT_PATH . 'app' . DIRECTORY_SEPARATOR);

// Load core files
require_once APP_PATH . 'core/Config.php';
require_once APP_PATH . 'core/App.php';
require_once APP_PATH . 'core/Controller.php';
require_once APP_PATH . 'core/Database.php';

// Check which namespace is used in each file
// You might need to adjust these based on your actual namespace usage
$configClass = class_exists('App\\Core\\Config') ? 'App\\Core\\Config' : 'Config';
$appClass = class_exists('App\\Core\\App') ? 'App\\Core\\App' : 'App';

// Load configuration
$configClass::load(APP_PATH . 'config/config.php');

// Start the application
$app = new $appClass();