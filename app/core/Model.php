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

    // ============ CRUD METHODS ============

    // Get all readings
    public function getAllReadings() {
        $query = "SELECT * FROM {$this->table} ORDER BY waktu DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Get latest readings with limit
    public function getLatestReadings($limit = 100) {
        $query = "SELECT * FROM {$this->table} ORDER BY waktu DESC LIMIT :limit";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Get reading by ID
    public function getReadingById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    // Create new reading
    public function createReading($suhu, $kelembapan) {
        $query = "INSERT INTO {$this->table} (suhu, kelembapan, waktu) 
                  VALUES (:suhu, :kelembapan, NOW())";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':suhu', $suhu);
        $stmt->bindParam(':kelembapan', $kelembapan);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        
        throw new \Exception("Gagal menyimpan data sensor");
    }

    // Update reading
    public function updateReading($id, $suhu = null, $kelembapan = null) {
        $fields = [];
        $params = [':id' => $id];

        if ($suhu !== null) {
            $fields[] = "suhu = :suhu";
            $params[':suhu'] = $suhu;
        }

        if ($kelembapan !== null) {
            $fields[] = "kelembapan = :kelembapan";
            $params[':kelembapan'] = $kelembapan;
        }

        if (empty($fields)) {
            return false;
        }

        $fields[] = "waktu = NOW()";
        $setClause = implode(', ', $fields);
        
        $query = "UPDATE {$this->table} SET {$setClause} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        
        return $stmt->execute($params);
    }

    // Delete reading
    public function deleteReading($id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    // Clear all data
    public function clearAll() {
        $query = "DELETE FROM {$this->table}";
        $stmt = $this->db->prepare($query);
        return $stmt->execute();
    }

    // ============ STATISTICS METHODS ============

    // Get statistics - FIXED METHOD
    public function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_data,
                    COALESCE(AVG(suhu), 0) as avg_suhu,
                    COALESCE(AVG(kelembapan), 0) as avg_kelembapan,
                    MAX(waktu) as last_update
                  FROM {$this->table}";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        return [
            'total_data' => (int)($result['total_data'] ?? 0),
            'avg_suhu' => round($result['avg_suhu'] ?? 0, 2),
            'avg_kelembapan' => round($result['avg_kelembapan'] ?? 0, 2),
            'last_update' => $result['last_update'] ?? null
        ];
    }

    // Get total count
    public function getTotalCount() {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return (int)($result['total'] ?? 0);
    }

    // Get readings by date range
    public function getReadingsByDateRange($startDate, $endDate) {
        $query = "SELECT * FROM {$this->table} 
                  WHERE waktu BETWEEN :start_date AND :end_date 
                  ORDER BY waktu DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Get average temperature
    public function getAverageTemperature() {
        $query = "SELECT AVG(suhu) as avg_temp FROM {$this->table}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return round($result['avg_temp'] ?? 0, 2);
    }

    // Get average humidity
    public function getAverageHumidity() {
        $query = "SELECT AVG(kelembapan) as avg_humidity FROM {$this->table}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return round($result['avg_humidity'] ?? 0, 2);
    }

    // Get min and max values
    public function getMinMaxValues() {
        $query = "SELECT 
                    MIN(suhu) as min_suhu,
                    MAX(suhu) as max_suhu,
                    MIN(kelembapan) as min_kelembapan,
                    MAX(kelembapan) as max_kelembapan
                  FROM {$this->table}";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    // ============ VALIDATION METHODS ============

    // Check if ID exists
    public function idExists($id) {
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return ($result['count'] ?? 0) > 0;
    }

    // Get last inserted ID
    public function getLastInsertedId() {
        return $this->db->lastInsertId();
    }

    // ============ DATABASE HEALTH ============

    // Check database connection
    public function checkConnection() {
        try {
            $stmt = $this->db->query("SELECT 1");
            return $stmt->fetchColumn() === '1';
        } catch (\PDOException $e) {
            return false;
        }
    }

    // Get table info
    public function getTableInfo() {
        $query = "SHOW TABLE STATUS LIKE '{$this->table}'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    // ============ TEST DATA ============

    // Insert test data
    public function insertTestData() {
        $testData = [
            ['suhu' => 25.5, 'kelembapan' => 65.0],
            ['suhu' => 26.0, 'kelembapan' => 62.5],
            ['suhu' => 24.8, 'kelembapan' => 68.0],
            ['suhu' => 25.2, 'kelembapan' => 66.5],
            ['suhu' => 26.5, 'kelembapan' => 60.0]
        ];

        $count = 0;
        foreach ($testData as $data) {
            try {
                $this->createReading($data['suhu'], $data['kelembapan']);
                $count++;
            } catch (\Exception $e) {
                // Skip error
            }
        }

        return $count;
    }
}