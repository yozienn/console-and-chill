<?php

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $conn;

    // Get database connection
    public function getConnection() {
        $this->host = getenv('DB_HOST') ?: '127.0.0.1';
        $this->db_name = getenv('DB_NAME') ?: 'consoleandchill';
        $this->username = getenv('DB_USER') ?: 'root';
        $this->password = (getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
        $this->conn = null;

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $e) {
            echo "Connection error: " . $e->getMessage();
        }

        return $this->conn;
    }
}

