<?php
namespace App\Models;

use App\Config\Database;

class Sensor {
    private $db;
    private $table = 'sensor_data';

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getAllReadings() {
        $query = "SELECT * FROM {$this->table} ORDER BY waktu DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function clearAll() {
        $query = "DELETE FROM {$this->table}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->rowCount();
    }
}