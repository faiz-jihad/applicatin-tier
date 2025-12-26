<?php
// app/config/Database.php - Enhanced version

namespace App\Config;

class Database {
    private $host;
    private $username;
    private $password;
    private $database;
    private $port;
    private $charset;
    private $connection;
    private $options;

    public function __construct() {
        $this->loadConfig();
        $this->connect();
    }

    private function loadConfig() {
        // In production, load from environment variables or config file
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->username = getenv('DB_USERNAME') ?: 'smart_farming_user';
        $this->password = getenv('DB_PASSWORD') ?: 'SecurePass123!';
        $this->database = getenv('DB_DATABASE') ?: 'smart_farming_db';
        $this->port = getenv('DB_PORT') ?: 3306;
        $this->charset = 'utf8mb4';
        
        $this->options = [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES => false,
            \PDO::ATTR_PERSISTENT => false,
            \PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
            \PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
            \PDO::MYSQL_ATTR_FOUND_ROWS => true
        ];
    }

    private function connect() {
        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->database};charset={$this->charset}";
            
            $this->connection = new \PDO(
                $dsn,
                $this->username,
                $this->password,
                $this->options
            );
            
            // Set timezone
            $this->connection->exec("SET time_zone = '+07:00'");
            
        } catch (\PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            throw new \Exception("Database connection failed: " . $e->getMessage());
        }
    }

    public function getConnection() {
        // Reconnect if connection is lost
        if (!$this->connection || $this->connection->errorCode() !== null) {
            $this->connect();
        }
        return $this->connection;
    }

    public function beginTransaction() {
        return $this->connection->beginTransaction();
    }

    public function commit() {
        return $this->connection->commit();
    }

    public function rollBack() {
        return $this->connection->rollBack();
    }

    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }

    public function closeConnection() {
        $this->connection = null;
    }

    public function testConnection() {
        try {
            $stmt = $this->connection->query("SELECT 1");
            return $stmt->fetchColumn() === '1';
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function getDatabaseInfo() {
        try {
            $stmt = $this->connection->query("
                SELECT 
                    DATABASE() as db_name,
                    VERSION() as db_version,
                    NOW() as server_time,
                    @@time_zone as timezone
            ");
            return $stmt->fetch();
        } catch (\PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }
}