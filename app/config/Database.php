<?php
namespace App\Config;

class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "smart_farming_db";
    private $connection;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        try {
            $this->connection = new \PDO(
                "mysql:host={$this->host};dbname={$this->database}",
                $this->username,
                $this->password,
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                    \PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (\PDOException $e) {
            // Untuk development, tampilkan error
            die("Koneksi database gagal: " . $e->getMessage());
            
            // Untuk production, gunakan ini:
            // error_log("Database Connection Error: " . $e->getMessage());
            // throw new \Exception("Database connection failed");
        }
    }

    public function getConnection() {
        return $this->connection;
    }

    public function closeConnection() {
        $this->connection = null;
    }
}