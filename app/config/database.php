<?php
namespace App\Config;

use PDO;
use PDOException;

class Database {
    private $host;
    private $db_name; // Make sure this matches your actual database name
    private $username;
    private $password;
    private $conn;
    private static $instance = null;

    private function __construct() {
        $this->host = getenv('DB_HOST') ?: '127.0.0.1';
        $this->db_name = getenv('DB_NAME') ?: 'consoleandchill';
        $this->username = getenv('DB_USER') ?: 'root';
        $this->password = (getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}", 
                $this->username, 
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
            $this->conn->exec("SET NAMES 'utf8'");
            error_log("Database connection established successfully");
        } catch(PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            die("Database Connection Failed: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }

    // Helper method to debug database queries
    public function debugQuery($query, $params = []) {
        $keys = [];
        $values = [];
        
        // Build a regular expression for each parameter
        foreach ($params as $key => $value) {
            if (is_string($key)) {
                $keys[] = '/:' . $key . '/';
            } else {
                $keys[] = '/[?]/';
            }
            
            if (is_numeric($value)) {
                $values[] = $value;
            } else {
                $values[] = '"' . $value . '"';
            }
        }
        
        $query = preg_replace($keys, $values, $query, 1, $count);
        return $query;
    }
}

