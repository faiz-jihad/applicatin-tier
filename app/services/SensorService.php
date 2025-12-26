<?php
namespace App\Services;

use App\Models\Sensor;

class SensorService {
    private $sensorModel;

    public function __construct() {
        $this->sensorModel = new Sensor();
    }

    // ========= READ =========
    public function getAllSensorReadings() {
        return $this->sensorModel->getAllReadings();
    }

    public function getLatestSensorReadings($limit = 100) {
        return $this->sensorModel->getLatestReadings($limit);
    }

    public function getById($id) {
        if (!$id) {
            throw new \Exception("ID tidak boleh kosong");
        }
        
        if (!is_numeric($id)) {
            throw new \Exception("ID harus berupa angka");
        }
        
        return $this->sensorModel->getReadingById($id);
    }

    // ========= CREATE =========
    public function createSensorReading($suhu, $kelembapan) {
        if ($suhu === null || $kelembapan === null) {
            throw new \Exception("Suhu dan kelembapan wajib diisi");
        }

        if (!is_numeric($suhu)) {
            throw new \Exception("Suhu harus berupa angka");
        }
        
        if (!is_numeric($kelembapan)) {
            throw new \Exception("Kelembapan harus berupa angka");
        }

        $suhu = floatval($suhu);
        $kelembapan = floatval($kelembapan);

        if ($suhu < -10 || $suhu > 50) {
            throw new \Exception("Suhu harus antara -10°C dan 50°C");
        }
        
        if ($kelembapan < 0 || $kelembapan > 100) {
            throw new \Exception("Kelembapan harus antara 0% dan 100%");
        }

        return $this->sensorModel->createReading($suhu, $kelembapan);
    }

    // ========= UPDATE =========
    public function update($id, $data) {
        if (!$id) {
            throw new \Exception("ID wajib diisi");
        }
        
        if (!is_numeric($id)) {
            throw new \Exception("ID harus berupa angka");
        }

        $allowedFields = ['suhu', 'kelembapan'];
        $updateData = [];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field]) && $data[$field] !== null) {
                if (!is_numeric($data[$field])) {
                    throw new \Exception("$field harus berupa angka");
                }
                
                $value = floatval($data[$field]);
                
                if ($field === 'suhu' && ($value < -10 || $value > 50)) {
                    throw new \Exception("Suhu harus antara -10°C dan 50°C");
                }
                
                if ($field === 'kelembapan' && ($value < 0 || $value > 100)) {
                    throw new \Exception("Kelembapan harus antara 0% dan 100%");
                }
                
                $updateData[$field] = $value;
            }
        }

        if (empty($updateData)) {
            throw new \Exception("Tidak ada data yang akan diupdate");
        }

        return $this->sensorModel->updateReading(
            $id,
            $updateData['suhu'] ?? null,
            $updateData['kelembapan'] ?? null
        );
    }

    // ========= DELETE =========
    public function delete($id) {
        if (!$id) {
            throw new \Exception("ID wajib diisi");
        }
        
        if (!is_numeric($id)) {
            throw new \Exception("ID harus berupa angka");
        }

        if (!$this->sensorModel->idExists($id)) {
            throw new \Exception("Data sensor dengan ID $id tidak ditemukan");
        }

        return $this->sensorModel->deleteReading($id);
    }

    // ========= STATISTICS =========
    public function getSensorStatistics() {
        // Method ini sekarang akan bekerja karena getStatistics() ada
        return $this->sensorModel->getStatistics();
    }

    // ========= CLEAR ALL =========
    public function clearAllSensorData() {
        return $this->sensorModel->clearAll();
    }

    // ========= GET TOTAL COUNT =========
    public function getTotalCount() {
        return $this->sensorModel->getTotalCount();
    }

    // ========= ADDITIONAL STATS =========
    public function getAverageTemperature() {
        return $this->sensorModel->getAverageTemperature();
    }

    public function getAverageHumidity() {
        return $this->sensorModel->getAverageHumidity();
    }

    public function getMinMaxValues() {
        return $this->sensorModel->getMinMaxValues();
    }

    // ========= DATABASE HEALTH =========
    public function checkDatabaseConnection() {
        return $this->sensorModel->checkConnection();
    }

    // ========= TEST DATA =========
    public function insertTestData() {
        return $this->sensorModel->insertTestData();
    }

    // ========= VALIDATION =========
    public function validateSensorData($suhu, $kelembapan) {
        $errors = [];
        
        if (!is_numeric($suhu)) {
            $errors[] = "Suhu harus berupa angka";
        } else {
            $suhu = floatval($suhu);
            if ($suhu < -10 || $suhu > 50) {
                $errors[] = "Suhu harus antara -10°C dan 50°C";
            }
        }
        
        if (!is_numeric($kelembapan)) {
            $errors[] = "Kelembapan harus berupa angka";
        } else {
            $kelembapan = floatval($kelembapan);
            if ($kelembapan < 0 || $kelembapan > 100) {
                $errors[] = "Kelembapan harus antara 0% dan 100%";
            }
        }
        
        return $errors;
    }
}