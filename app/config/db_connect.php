<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define APPROOT constant if not already defined
if (!defined('APPROOT')) {
    define('APPROOT', dirname(dirname(__FILE__))); // Points to the app directory
}

// Define path to the config file
$configPath = APPROOT . '/config/config.php';

// Load configuration
try {
    // Define database credentials directly as a fallback
    $dbHost = getenv('DB_HOST') ?: '127.0.0.1';
    $dbName = getenv('DB_NAME') ?: 'consoleandchill';
    $dbUser = getenv('DB_USER') ?: 'root';
    $dbPass = (getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
    
    // Try to load config file
    if (file_exists($configPath)) {
        $config = require $configPath;
        
        // Check if config is valid and has database settings
        if (is_array($config) && isset($config['db_host'])) {
            $dbHost = $config['db_host'];
            $dbName = $config['db_name'];
            $dbUser = $config['db_user'];
            $dbPass = $config['db_pass'];
        } else {
            error_log("Config file loaded but database settings are missing or invalid");
        }
    } else {
        // Try parent directory if config not found in app/config
        $parentConfigPath = dirname(APPROOT) . '/config/config.php';
        if (file_exists($parentConfigPath)) {
            $config = require $parentConfigPath;
            
            // Check if config is valid and has database settings
            if (is_array($config) && isset($config['db_host'])) {
                $dbHost = $config['db_host'];
                $dbName = $config['db_name'];
                $dbUser = $config['db_user'];
                $dbPass = $config['db_pass'];
            } else {
                error_log("Parent config file loaded but database settings are missing or invalid");
            }
        } else {
            error_log("Configuration file not found at {$configPath} or {$parentConfigPath}");
        }
    }

    // Make config globally accessible
    global $config;

    // Create PDO instance with explicit credentials
    $conn = new PDO(
        "mysql:host={$dbHost};dbname={$dbName}", 
        $dbUser, 
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    // Make connection globally accessible
    global $conn;
    
} catch(Exception $e) {
    die("Configuration error: " . $e->getMessage());
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
