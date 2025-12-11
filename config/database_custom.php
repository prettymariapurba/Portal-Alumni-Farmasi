<?php
/**
 * Database Configuration
 */

class Database {
    private static $instance = null;
    private $connection;
    
    private $host = 'localhost';
    private $username = 'root';
    private $password = '';
    private $database = 'portal_alumni_farmasi';
    private $port = 3306;
    
    private function __construct() {
        try {
            // Try SQLite first, then MySQL
            $databasePath = __DIR__ . '/../database/database.sqlite';
            
            if (file_exists($databasePath) || !$this->isMySQLAvailable()) {
                $this->connection = new PDO(
                    "sqlite:" . $databasePath,
                    null,
                    null,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } else {
                $this->connection = new PDO(
                    "mysql:host={$this->host};port={$this->port};dbname={$this->database};charset=utf8mb4",
                    $this->username,
                    $this->password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            }
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    private function isMySQLAvailable() {
        try {
            $testConnection = new PDO(
                "mysql:host={$this->host};port={$this->port}",
                $this->username,
                $this->password
            );
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    // Prevent cloning
    private function __clone() {}
    
    // Prevent unserialization
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
